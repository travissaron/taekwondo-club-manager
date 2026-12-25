<?php
/**
 * @var array $user
 * @var array $settings
 * @var array $sysInfo
 */
?>

<div class="crumbs">
  <a href="<?= e(url('/')) ?>"><?= e(term('nav_curriculum')) ?></a> &nbsp;/&nbsp;
  <a href="<?= e(url('/admin')) ?>"><?= e(term('nav_instructor_portal')) ?></a> &nbsp;/&nbsp;
  Club &amp; Whitelabel Settings
</div>

<div class="mod-head">
  <div class="eyebrow">Administrator Configuration · 設定 · v<?= e(APP_VERSION) ?></div>
  <h1>Club Settings, Branding &amp; Updates</h1>
  <p class="lede">
    Customise your club name, Club mark / monogram, seals (Kaku-in &amp; default Sensei Hanko), landing page copy,
    certificate prefixes, and manage database backups and software updates.
  </p>
</div>

<div style="display:flex; gap:10px; flex-wrap:wrap; margin-bottom:20px;">
  <a href="<?= e(url('/admin')) ?>" class="btn">&larr; Back to <?= e(term('nav_instructor_portal')) ?></a>
  <a href="<?= e(url('/')) ?>" class="btn">View Dashboard</a>
  <a href="<?= e(url('/certificate')) ?>" class="btn">Preview Certificate Slip</a>
</div>

<form method="post" action="<?= e(url('/admin/settings')) ?>" enctype="multipart/form-data" class="stack">
  <?= csrf_field() ?>
  <input type="hidden" name="action" value="save_settings">

  <!-- 1. Club Identity & Branding -->
  <div class="panel">
    <h2 style="margin-top:0;">1. Club Identity &amp; Branding</h2>
    <div class="cert-field-row">
      <label>
        Club / Dojo Full Name
        <input type="text" name="club_name" value="<?= e($settings['club_name']) ?>" required class="input-text" placeholder="e.g. Apex Martial Arts">
      </label>
      <label>
        Club Mark / Monogram
        <input type="text" name="club_kanji" value="<?= e($settings['club_kanji']) ?>" class="input-text" placeholder="e.g. BJJ">
      </label>
      <label>
        Header Badge / Motto Tagline
        <input type="text" name="club_badge" value="<?= e($settings['club_badge']) ?>" class="input-text" placeholder="e.g. Brazilian Jiu-Jitsu · Gi &amp; No-Gi">
      </label>
    </div>

    <div class="cert-field-row">
      <label>
        Wordmark Primary Text
        <input type="text" name="club_wordmark_main" value="<?= e($settings['club_wordmark_main']) ?>" required class="input-text" placeholder="Judo">
      </label>
      <label>
        Wordmark Secondary Text
        <input type="text" name="club_wordmark_sub" value="<?= e($settings['club_wordmark_sub']) ?>" class="input-text" placeholder="Club">
      </label>
      <label>
        Browser Page Title Suffix
        <input type="text" name="portal_title" value="<?= e($settings['portal_title']) ?>" required class="input-text" placeholder="Judo Club Grading &amp; Training Portal">
      </label>
    </div>

    <div class="cert-field-row">
      <label>
        Default Dojo Location (Roll-Call &amp; Calendar)
        <input type="text" name="club_location" value="<?= e($settings['club_location']) ?>" class="input-text" placeholder="Main Dojo">
      </label>
      <label>
        Certificate &amp; Member ID Prefix (2–6 chars)
        <input type="text" name="cert_prefix" value="<?= e($settings['cert_prefix']) ?>" maxlength="6" pattern="[A-Za-z0-9]{2,6}" class="input-text" placeholder="JCM">
      </label>
      <label>
        Admin / Contact Email
        <input type="email" name="contact_email" value="<?= e($settings['contact_email']) ?>" class="input-text" placeholder="admin@yourclub.org">
      </label>
      <label>
        Primary Accent Colour
        <div style="display:flex; gap:8px; align-items:center;">
          <input type="color" name="accent_color" value="<?= e($settings['accent_color']) ?>" style="width:48px; height:38px; padding:2px; border:1px solid var(--border); border-radius:6px; cursor:pointer;">
          <code class="small"><?= e($settings['accent_color']) ?></code>
        </div>
      </label>
    </div>
  </div>

  <!-- 2. Seals, Emblem & Landing Media -->
  <div class="panel">
    <h2 style="margin-top:0;">2. Dojo Seals (Kaku-in), Emblem &amp; Media</h2>
    <p class="small muted">Upload PNG, JPG, or WEBP images (max 2 MB). Leave blank to keep the current image or generic placeholder.</p>

    <div class="two-col">
      <div class="panel" style="margin-bottom:0; background:var(--surface);">
        <h3 style="margin-top:0;"><?= e(term('venue')) ?> Seal</h3>
        <div style="display:flex; gap:14px; align-items:center; margin-bottom:12px;">
          <img src="<?= e(club_image('kakuin')) ?>?v=<?= APP_VERSION ?>" alt="Dojo Kaku-in Preview" width="68" height="68" class="hanko-seal-stamp" style="background:#fff; padding:4px; border-radius:8px; border:1px solid var(--border);">
          <div class="small muted">
            Shown on dashboard, footer, certificates, login, and public verification pages.
            <?php if (!empty($settings['kakuin_image_path'])): ?>
              <br><label style="flex-direction:row; gap:6px; margin-top:6px; font-weight:500;"><input type="checkbox" name="reset_kakuin" value="1"> Reset to generic placeholder</label>
            <?php endif; ?>
          </div>
        </div>
        <label>
          Upload Custom Kaku-in Seal
          <input type="file" name="kakuin_file" accept="image/png,image/jpeg,image/webp" class="input-text">
        </label>
        <label style="margin-top:10px;">
          Kaku-in Footer Caption
          <input type="text" name="kakuin_label" value="<?= e($settings['kakuin_label']) ?>" class="input-text">
        </label>
      </div>

      <div class="panel" style="margin-bottom:0; background:var(--surface);">
        <h3 style="margin-top:0;">Default <?= e(term('instructor')) ?> / Examiner Seal</h3>
        <div style="display:flex; gap:14px; align-items:center; margin-bottom:12px;">
          <img src="<?= e(club_image('sensei_hanko')) ?>?v=<?= APP_VERSION ?>" alt="Default Sensei Seal Preview" width="68" height="68" class="hanko-seal-stamp" style="background:#fff; padding:4px; border-radius:8px; border:1px solid var(--border);">
          <div class="small muted">
            Used on certificates when an examiner has not uploaded their own personal Hanko seal.
            <?php if (!empty($settings['sensei_hanko_default_path'])): ?>
              <br><label style="flex-direction:row; gap:6px; margin-top:6px; font-weight:500;"><input type="checkbox" name="reset_sensei_hanko" value="1"> Reset to generic placeholder</label>
            <?php endif; ?>
          </div>
        </div>
        <label>
          Upload Default Sensei Seal
          <input type="file" name="sensei_hanko_file" accept="image/png,image/jpeg,image/webp" class="input-text">
        </label>
      </div>

      <div class="panel" style="margin-bottom:0; background:var(--surface);">
        <h3 style="margin-top:0;">Club Emblem / Favicon</h3>
        <div style="display:flex; gap:14px; align-items:center; margin-bottom:12px;">
          <img src="<?= e(club_image('emblem')) ?>?v=<?= APP_VERSION ?>" alt="Club Emblem Preview" width="68" height="68" style="border-radius:10px; border:1px solid var(--border); object-fit:contain; background:#fff; padding:4px;">
          <div class="small muted">
            Used as the browser tab icon (favicon) and club crest.
            <?php if (!empty($settings['club_emblem_path'])): ?>
              <br><label style="flex-direction:row; gap:6px; margin-top:6px; font-weight:500;"><input type="checkbox" name="reset_emblem" value="1"> Reset to generic placeholder</label>
            <?php endif; ?>
          </div>
        </div>
        <label>
          Upload Club Emblem
          <input type="file" name="club_emblem_file" accept="image/png,image/jpeg,image/webp" class="input-text">
        </label>
      </div>

      <div class="panel" style="margin-bottom:0; background:var(--surface);">
        <h3 style="margin-top:0;">Public Landing Page Hero Image</h3>
        <div style="display:flex; gap:14px; align-items:center; margin-bottom:12px;">
          <img src="<?= e(club_image('poster')) ?>?v=<?= APP_VERSION ?>" alt="Landing Poster Preview" width="84" height="68" style="border-radius:8px; border:1px solid var(--border); object-fit:cover;">
          <div class="small muted">
            Displayed on the public landing page beside the welcome introduction.
            <?php if (!empty($settings['landing_poster_path'])): ?>
              <br><label style="flex-direction:row; gap:6px; margin-top:6px; font-weight:500;"><input type="checkbox" name="reset_poster" value="1"> Reset to Gokyo poster</label>
            <?php endif; ?>
          </div>
        </div>
        <label>
          Upload Landing Hero Image
          <input type="file" name="landing_poster_file" accept="image/png,image/jpeg,image/webp" class="input-text">
        </label>
      </div>
    </div>
  </div>

  <!-- 3. Customisable Copy & Equivalency -->
  <div class="panel">
    <h2 style="margin-top:0;">3. Customisable Landing Page, Dashboard &amp; Certificate Copy</h2>
    <div class="cert-field-row">
      <label>
        Landing / Dashboard Eyebrow
        <input type="text" name="hero_eyebrow" value="<?= e($settings['hero_eyebrow']) ?>" class="input-text">
      </label>
      <label>
        Landing Hero Headline
        <input type="text" name="hero_headline" value="<?= e($settings['hero_headline']) ?>" class="input-text">
      </label>
    </div>

    <label>
      Landing Page Introduction (Hero Lede)
      <textarea name="hero_lede" rows="2" class="input-text"><?= e($settings['hero_lede']) ?></textarea>
    </label>

    <div class="cert-field-row" style="margin-top:12px;">
      <label>
        Certificate Affiliation / Equivalency Subtitle
        <input type="text" name="club_affiliation" value="<?= e($settings['club_affiliation']) ?>" class="input-text">
      </label>
      <label>
        Dashboard Examination Card Title
        <input type="text" name="exam_card_title" value="<?= e($settings['exam_card_title']) ?>" class="input-text">
      </label>
    </div>

    <label>
      Dashboard Examination Card Description
      <textarea name="exam_card_body" rows="2" class="input-text"><?= e($settings['exam_card_body']) ?></textarea>
    </label>

    <label style="margin-top:12px;">
      Footer Legal / Lineage Note
      <input type="text" name="footer_note" value="<?= e($settings['footer_note']) ?>" class="input-text">
    </label>

  </div>

  <!-- 4. Terminology, Menu Labels & Language -->
  <div class="panel">
    <h2 style="margin-top:0;">4. Terminology, Menu Labels &amp; Language</h2>
    <p class="small muted">Customise venue, instructor, floor, and menu labels to match your club or federation, or select a language pack.</p>

    <div class="cert-field-row">
      <label>
        Language / Locale
        <select name="portal_locale" class="select-box">
          <?php foreach (portal_supported_locales() as $locCode => $locLabel): ?>
            <option value="<?= e($locCode) ?>" <?= (($settings['portal_locale'] ?? 'en') === $locCode) ? 'selected' : '' ?>><?= e($locLabel) ?> (<?= e($locCode) ?>)</option>
          <?php endforeach; ?>
        </select>
      </label>
      <label>
        Venue Term (e.g. Academy, Gym, Dojo, Dojang, Club)
        <input type="text" name="term_venue" value="<?= e($settings['term_venue'] ?? '') ?>" class="input-text">
      </label>
      <label>
        Training Surface (e.g. mats, tatami, dojang floor)
        <input type="text" name="term_floor" value="<?= e($settings['term_floor'] ?? '') ?>" class="input-text">
      </label>
    </div>

    <div class="cert-field-row">
      <label>
        Instructor Title (Singular: e.g. Coach, Sensei, Sabumnim)
        <input type="text" name="term_instructor" value="<?= e($settings['term_instructor'] ?? '') ?>" class="input-text">
      </label>
      <label>
        Instructor Title (Plural: e.g. Coaches, Senseis, Sabumnim)
        <input type="text" name="term_instructors" value="<?= e($settings['term_instructors'] ?? '') ?>" class="input-text">
      </label>
      <label>
        Member Term (Singular: e.g. Grappler, Judoka, Student, Fighter)
        <input type="text" name="term_member" value="<?= e($settings['term_member'] ?? '') ?>" class="input-text">
      </label>
      <label>
        Member Term (Plural)
        <input type="text" name="term_members" value="<?= e($settings['term_members'] ?? '') ?>" class="input-text">
      </label>
    </div>

    <div class="cert-field-row">
      <label>
        Menu: Curriculum / Syllabus
        <input type="text" name="nav_curriculum" value="<?= e($settings['nav_curriculum'] ?? '') ?>" class="input-text">
      </label>
      <label>
        Menu: Club Dropdown (supports {venue})
        <input type="text" name="nav_club_menu" value="<?= e($settings['nav_club_menu'] ?? '') ?>" class="input-text">
      </label>
      <label>
        Menu: Store (supports {venue})
        <input type="text" name="nav_store" value="<?= e($settings['nav_store'] ?? '') ?>" class="input-text">
      </label>
      <label>
        Menu: Kiosk (supports {venue})
        <input type="text" name="nav_kiosk" value="<?= e($settings['nav_kiosk'] ?? '') ?>" class="input-text">
      </label>
      <label>
        Menu: Instructor Portal (supports {instructor})
        <input type="text" name="nav_instructor_portal" value="<?= e($settings['nav_instructor_portal'] ?? '') ?>" class="input-text">
      </label>
    </div>

    <div style="margin-top:16px;">
      <button type="submit" class="btn primary" style="padding:11px 22px; font-size:15px;">💾 Save Club Settings</button>
    </div>
  </div>
</form>

<!-- 5. Backups & Software Updates -->
<div class="panel">
  <h2 style="margin-top:0;">5. System Status, Backups &amp; Updates</h2>
  <div class="cert-field-row">
    <div class="cert-field">
      <label>Installed Version</label>
      <div class="val bold"><code>v<?= e(APP_VERSION) ?></code></div>
    </div>
    <div class="cert-field">
      <label>PHP Runtime</label>
      <div class="val"><?= e($sysInfo['php_version']) ?> <?= $sysInfo['zip_enabled'] ? '· ZipArchive OK' : '· ZipArchive N/A' ?></div>
    </div>
    <div class="cert-field">
      <label>SQLite Database</label>
      <div class="val"><?= e($sysInfo['db_size']) ?></div>
    </div>
    <div class="cert-field">
      <label>Git Repository</label>
      <div class="val"><?= $sysInfo['has_git'] ? 'Connected (<code>./update.sh</code> ready)' : 'Standalone / Archive install' ?></div>
    </div>
  </div>

  <div class="two-col" style="margin-top:14px;">
    <div class="panel" style="margin-bottom:0; background:var(--surface);">
      <h3 style="margin-top:0;">📦 Database Backup</h3>
      <p class="small muted">Download a consistent snapshot of your club's SQLite database (<code>judo.sqlite</code>) before making major changes or updating.</p>
      <form method="post" action="<?= e(url('/admin/settings')) ?>">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="download_backup">
        <button type="submit" class="btn primary">⬇ Download SQLite Backup</button>
      </form>
    </div>

    <div class="panel" style="margin-bottom:0; background:var(--surface);">
      <h3 style="margin-top:0;">🔄 Apply Whitelabel Update Package (.zip)</h3>
      <p class="small muted">
        Upload a release <code>.zip</code> package to update application files while preserving your database (<code>portal/data/</code>),
        <code>.env</code>, custom uploads, and videos. A local backup is created automatically in <code>backups/</code> first.
      </p>
      <?php if ($sysInfo['zip_enabled']): ?>
        <form method="post" action="<?= e(url('/admin/settings')) ?>" enctype="multipart/form-data" style="display:flex; gap:8px; align-items:end; flex-wrap:wrap;">
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="upload_update_zip">
          <label style="flex:1; min-width:200px; margin:0;">
            Release ZIP Archive
            <input type="file" name="update_zip" accept=".zip,application/zip" required class="input-text">
          </label>
          <button type="submit" class="btn" onclick="return confirm('Create a database backup and apply this update package?');">Install Update</button>
        </form>
      <?php else: ?>
        <p class="small" style="color:var(--err);">PHP <code>ZipArchive</code> extension is not enabled on this host. Use <code>./update.sh</code> or <code>git pull</code> via SSH instead.</p>
      <?php endif; ?>
    </div>
  </div>

  <div class="panel" style="margin-top:14px; margin-bottom:0; background:var(--surface);">
    <h3 style="margin-top:0;">🖥 CLI / Git Update Command</h3>
    <p class="small muted" style="margin-bottom:6px;">
      If your server hosts this repository via Git, run the included updater script from the repository root. It backs up your database, pulls the latest release, and runs PHP syntax checks automatically:
    </p>
    <pre style="margin:0; padding:10px 12px; background:#0f172a; color:#e2e8f0; border-radius:8px; overflow-x:auto; font-size:13px;">./update.sh</pre>
  </div>
</div>
