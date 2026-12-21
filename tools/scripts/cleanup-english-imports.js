#!/usr/bin/env node
// Removes "accepted translations" that the Crowdin bootstrap import seeded
// from values that are really English (see lib/english-copy.js for why the
// old exact-match guard let them through).
//
// Such a row blocks the key/locale twice over: the site shows English as the
// current translation, and every real suggestion counts as a follow-up, which
// never auto-resolves (see resolveExpiredPending in export-translations.js).
// Withdrawing the row makes the key/locale "fresh" again, so pending
// suggestions get the normal 31-day accept and the string shows as
// untranslated. purge-old-suggestions.js deletes the withdrawn rows a week
// later, and import-translation-keys.js now uses the same check, so they are
// not seeded again.
//
// Only rows from the system:crowdin-import user are touched - never a
// translation a person submitted or voted in.
//
// Usage:
//   node tools/scripts/cleanup-english-imports.js           # report only
//   node tools/scripts/cleanup-english-imports.js --apply   # withdraw them
// DRY_RUN=true (as set by sync-translations.yml) forces report only.
const { Client } = require('pg');
const { looksLikeEnglishCopy, buildEnglishVocab } = require('./lib/english-copy');

const connectionString = process.env.TRANSLATIONS_DATABASE_URL || process.env.DATABASE_URL;
const dryRun = String(process.env.DRY_RUN || '').toLowerCase() === 'true';
const apply = process.argv.includes('--apply') && !dryRun;
const verbose = process.argv.includes('--verbose');

async function main() {
  if (!connectionString) {
    console.warn('TRANSLATIONS_DATABASE_URL / DATABASE_URL not set - skipping English import cleanup.');
    return;
  }

  const client = new Client({ connectionString });
  await client.connect();

  try {
    const sources = await client.query('SELECT datapack_id, source_text FROM translation_keys WHERE removed_at IS NULL');
    const textsByDatapack = new Map();
    for (const r of sources.rows) {
      if (!textsByDatapack.has(r.datapack_id)) textsByDatapack.set(r.datapack_id, []);
      textsByDatapack.get(r.datapack_id).push(r.source_text);
    }
    const vocabByDatapack = new Map([...textsByDatapack].map(([id, texts]) => [id, buildEnglishVocab(texts)]));

    const res = await client.query(`
      SELECT ts.id, ts.locale_code, ts.body, tk.key_path, tk.source_text, tk.datapack_id, d.slug AS datapack_slug
      FROM translation_suggestions ts
      JOIN users u ON u.id = ts.user_id
      JOIN translation_keys tk ON tk.id = ts.translation_key_id
      JOIN datapacks d ON d.id = tk.datapack_id
      WHERE ts.status = 'accepted' AND u.discord_id = 'system:crowdin-import'
    `);

    const copies = res.rows.filter(r => looksLikeEnglishCopy(r.body, r.source_text, r.locale_code, vocabByDatapack.get(r.datapack_id)));

    const byGroup = new Map();
    for (const r of copies) {
      const group = `${r.datapack_slug} / ${r.locale_code}`;
      byGroup.set(group, (byGroup.get(group) || 0) + 1);
      if (verbose) console.log(`  ${group}  ${r.key_path}\n    ${JSON.stringify(r.body).slice(0, 160)}`);
    }
    for (const [group, count] of [...byGroup].sort()) console.log(`${group}: ${count}`);
    console.log(`English copies among ${res.rowCount} imported accepted translations: ${copies.length}`);

    if (!copies.length) return;
    if (!apply) {
      console.log(dryRun ? 'DRY_RUN - nothing changed.' : 'Report only - run with --apply to withdraw them.');
      return;
    }

    const ids = copies.map(r => r.id);
    const upd = await client.query(`
      UPDATE translation_suggestions SET status = 'withdrawn', decided_at = now()
      WHERE id = ANY($1::bigint[]) AND status = 'accepted'
    `, [ids]);
    console.log(`Withdrew ${upd.rowCount} English copies.`);
  } finally {
    await client.end();
  }
}

main().catch(err => {
  console.error(err);
  process.exit(1);
});
