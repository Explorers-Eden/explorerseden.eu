// Detects lang file values that are really English text sitting in another
// locale's file. That happens for two reasons:
//
// - Crowdin (and our own export fallback) fills untranslated keys with the
//   English source text.
// - The English source text changes later, so that copy is now OLD English.
//   It no longer matches the current source exactly, which used to let it be
//   bootstrap-seeded as an "accepted translation" - and that turned every
//   real suggestion for the string into a follow-up that never times out.
//
// So an exact comparison isn't enough. We compare words instead: if nearly
// every word of the value also appears in the English source, it's a copy.
// Real translations share a few words (names, numbers, "Compatible") but
// nowhere near all of them.
//
// Some copies are of a much older English text that was rewritten since,
// so they share too few words with the CURRENT source. For longer values we
// also compare against every English word the data pack uses (pass
// englishVocab from buildEnglishVocab). Checked against the live database
// (2026-12): real translations scored at most 0.80 there, English copies
// 0.85 or more.

// Words this short ("de", "la", "to", "a") are too common across languages
// to say anything, so only longer words count.
const MIN_WORD_LENGTH = 3;
// Share of the value's words that must also be in the English source.
const COPY_WORD_SHARE = 0.85;
// The data-pack-wide check only runs on values this long: a short string
// with one translated word ("Inventário Nice Keep: Menu Admin") would
// otherwise score too close to the line.
const VOCAB_MIN_WORDS = 8;

function normalize(text) {
  return String(text ?? '')
    .replace(/§./g, ' ') // Minecraft formatting codes
    .replace(/\\n|\n/g, ' ') // real and literal line breaks
    .replace(/%(\d+\$)?[sd]/g, ' ') // placeholders
    .toLowerCase()
    .replace(/[^\p{L}\p{N}]+/gu, ' ')
    .trim();
}

function words(text) {
  return normalize(text).split(' ').filter(w => w.length >= MIN_WORD_LENGTH);
}

// English locale variants (en_gb, en_my, ...) are allowed to match English.
function isEnglishLocale(localeCode) {
  return /^en[_-]/i.test(String(localeCode || ''));
}

// All words used in a data pack's English source texts.
function buildEnglishVocab(sourceTexts) {
  const vocab = new Set();
  for (const text of sourceTexts) for (const w of words(text)) vocab.add(w);
  return vocab;
}

function shareIn(valueWords, set) {
  return valueWords.filter(w => set.has(w)).length / valueWords.length;
}

function looksLikeEnglishCopy(value, sourceText, localeCode, englishVocab = null) {
  if (isEnglishLocale(localeCode)) return false;
  if (typeof value !== 'string' || typeof sourceText !== 'string') return false;

  const a = normalize(value);
  const b = normalize(sourceText);
  if (!a) return false;
  if (a === b) return true;

  const valueWords = words(value);
  // Too few meaningful words to judge (e.g. a name like "Sonic"): only the
  // exact match above counts, so short names that are the same in every
  // language are left alone.
  if (valueWords.length < 3) return false;

  if (shareIn(valueWords, new Set(words(sourceText))) >= COPY_WORD_SHARE) return true;

  return Boolean(englishVocab)
    && valueWords.length >= VOCAB_MIN_WORDS
    && shareIn(valueWords, englishVocab) >= COPY_WORD_SHARE;
}

module.exports = { looksLikeEnglishCopy, buildEnglishVocab, isEnglishLocale };
