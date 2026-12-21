<main id="page-top" class="ee-shell home-shell">
  <header class="ee-page-head home-head">
    <div class="hero-intro">
      <img class="hero-logo" src="/assets/images/branding/hi_res_banner_3d.png" alt="Explorer's Eden">
    </div>
  </header>

  <div class="ee-bento">
    <!-- SMP: live lineup + community totals -->
    <section class="ee-panel home-smp" data-tone="smp" style="--span: 8">
      <i class="bi bi-broadcast-pin ee-panel__mark" aria-hidden="true"></i>
      <div class="ee-panel__head">
        <span class="ee-icon"><i class="bi bi-broadcast-pin" aria-hidden="true"></i></span>
        <div>
          <p class="ee-eyebrow">Java SMP</p>
          <h2>A Realm Recrafted</h2>
          <p>A small Minecraft survival server we put together as a place to play, build, and share some time together.</p>
        </div>
        <a class="ee-action" href="/overview/"><span class="ee-action__icon"><i class="bi bi-arrow-right" aria-hidden="true"></i></span>View details</a>
      </div>
      <div class="ee-panel__body home-smp__body">
        <p class="home-live">
          <span class="ee-live" aria-hidden="true"></span>
          <span><b class="sip" data-ip="play.explorerseden.eu" data-port="25569">0</b> playing now</span>
          <span class="home-live__sep" aria-hidden="true">·</span>
          <span class="home-live__ip">play.explorerseden.eu</span>
        </p>

        <div class="skin-row" id="skin-row" aria-hidden="true"></div>

        <div class="profile-stat-grid smp-stat-grid">
          <div class="profile-stat-tile">
            <i class="bi bi-clock-history"></i>
            <div>
              <p class="profile-stat-tile__value" id="smp-stat-playtime">-</p>
              <p class="profile-stat-tile__label">Hours Played</p>
            </div>
          </div>
          <div class="profile-stat-tile">
            <i class="bi bi-trophy-fill"></i>
            <div>
              <p class="profile-stat-tile__value" id="smp-stat-advancements">-</p>
              <p class="profile-stat-tile__label">Advancements</p>
            </div>
          </div>
          <div class="profile-stat-tile">
            <i class="bi bi-hammer"></i>
            <div>
              <p class="profile-stat-tile__value" id="smp-stat-blocks">-</p>
              <p class="profile-stat-tile__label">Blocks Mined</p>
            </div>
          </div>
          <div class="profile-stat-tile">
            <i class="bi bi-crosshair"></i>
            <div>
              <p class="profile-stat-tile__value" id="smp-stat-mobs">-</p>
              <p class="profile-stat-tile__label">Mobs Killed</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <div class="ee-stack home-side" style="--span: 4; --gap: var(--sp-3)">
      <a class="ee-panel home-tile" data-tone="packs" href="https://modrinth.com/organization/explorers-eden" target="_blank" rel="noreferrer">
        <i class="bi bi-box-seam ee-panel__mark" aria-hidden="true"></i>
        <span class="ee-icon"><i class="bi bi-box-seam" aria-hidden="true"></i></span>
        <span class="home-tile__text">
          <span class="ee-eyebrow">Modrinth</span>
          <span class="home-tile__title">Our data packs</span>
          <span class="home-tile__meta" id="feature-modrinth-downloads">Browse &amp; download our packs</span>
        </span>
        <i class="bi bi-box-arrow-up-right home-tile__go" aria-hidden="true"></i>
      </a>

      <a class="ee-panel home-tile" data-tone="gold" href="https://wiki.explorerseden.eu/" target="_blank" rel="noreferrer">
        <i class="bi bi-journal-bookmark-fill ee-panel__mark" aria-hidden="true"></i>
        <span class="ee-icon"><i class="bi bi-journal-bookmark-fill" aria-hidden="true"></i></span>
        <span class="home-tile__text">
          <span class="ee-eyebrow">Wiki</span>
          <span class="home-tile__title">Documentation &amp; reference</span>
          <span class="home-tile__meta">Every pack, explained</span>
        </span>
        <i class="bi bi-box-arrow-up-right home-tile__go" aria-hidden="true"></i>
      </a>

      <!-- Translations: overall XP bar, open votes, the five most translated packs -->
      <section class="ee-panel home-translate" data-tone="translate">
        <i class="bi bi-translate ee-panel__mark" aria-hidden="true"></i>
        <div class="ee-panel__head">
          <span class="ee-icon"><i class="bi bi-translate" aria-hidden="true"></i></span>
          <div>
            <p class="ee-eyebrow">Community</p>
            <h2>Translations</h2>
          </div>
          <span class="ee-panel__aside ee-big home-translate__pct" id="translate-overview-percent">-</span>
        </div>
        <div class="ee-panel__body ee-stack">
          <div class="ee-progress ee-progress--xp" role="presentation">
            <div class="ee-progress__fill" id="translate-overview-fill" style="width:0%"></div>
          </div>
          <p class="home-translate__votes"><i class="bi bi-hourglass-split" aria-hidden="true"></i> <b id="translate-overview-open">-</b> suggestions open for voting</p>
          <div class="translate-top-packs" id="translate-top-packs" aria-label="Most translated data packs"></div>
          <a class="ee-btn ee-btn--sm home-translate__go" href="/translate/"><i class="bi bi-arrow-right" aria-hidden="true"></i> Help translate</a>
        </div>
      </section>
    </div>
  </div>

  <section class="ee-panel home-packs" data-tone="packs">
    <i class="bi bi-box-seam ee-panel__mark" aria-hidden="true"></i>
    <div class="ee-panel__head">
      <span class="ee-icon"><i class="bi bi-box-seam" aria-hidden="true"></i></span>
      <div>
        <p class="ee-eyebrow">On Modrinth</p>
        <h2>Data Packs</h2>
        <p>Our current projects published on Modrinth. Built with passion, forever free to enjoy.</p>
      </div>
      <a class="ee-action" href="https://modrinth.com/organization/explorers-eden" target="_blank" rel="noreferrer"><span class="ee-action__icon"><i class="bi bi-box-arrow-up-right" aria-hidden="true"></i></span>View on Modrinth</a>
    </div>
    <div class="ee-panel__body">
      <div class="mod-list" id="mod-list" aria-label="Explorer's Eden data packs" data-modrinth-source="modrinth-projects.php">
        <div class="ee-loading" aria-live="polite" aria-label="Loading data packs"><span></span><span></span><span></span></div>
      </div>
    </div>
  </section>
</main>
