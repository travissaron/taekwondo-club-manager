<?php
/**
 * Master Page Layout for Judo Club Grading & Training Portal
 */
declare(strict_types=1);

function render(string $view, array $vars = []): void {
    extract($vars, EXTR_SKIP);
    $currentUser = current_user();
    $clubName = club_setting('club_name', 'Your Judo Club');
    $portalTitle = club_setting('portal_title', $clubName . ' Grading & Training Portal');
    $pageTitle = isset($title) ? $title . ' — ' . $clubName : $portalTitle;
    $accentColor = club_setting('accent_color', '#1B2A4A');
    $flashes = take_flashes();
    header('Cache-Control: private, no-store');
?><!doctype html>
<html lang="en-AU">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="robots" content="noindex, nofollow, noarchive">
<title><?= e($pageTitle) ?></title>
<link rel="icon" href="<?= e(club_image('emblem')) ?>?v=<?= APP_VERSION ?>">
<meta name="theme-color" content="<?= e($accentColor) ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,400&family=Noto+Serif+JP:wght@400;600;700&display=swap">
<link rel="stylesheet" href="<?= e(asset('style.css')) ?>?v=<?= APP_VERSION ?>">
<?php if ($accentColor !== '#1B2A4A'): ?>
<style>:root { --accent: <?= e($accentColor) ?>; }</style>
<?php endif; ?>
</head>
<body class="<?= e($bodyClass ?? '') ?>">
  <a href="#main-content" class="skip-link">Skip to main content</a>

  <header class="topbar <?= $currentUser ? 'has-subnav' : '' ?>" role="banner">
    <div class="topbar-brand">
      <a class="wordmark" href="<?= e(url('/')) ?>">
        <span class="kanji-mark" aria-hidden="true"><?= e(club_setting('club_kanji', '柔道場')) ?></span>
        <span><?= e(club_setting('club_wordmark_main', 'Judo')) ?><span class="dot">.</span><span class="sub"><?= e(club_setting('club_wordmark_sub', 'Club')) ?></span></span>
      </a>
      <span class="club-badge"><?= e(club_setting('club_badge', $clubName)) ?></span>
    </div>
    <nav aria-label="Primary Portal Navigation">
      <?php if (!empty($_SESSION['kiosk_unlocked'])): ?>
        <span class="badge" style="background:var(--warn); color:#1a180e; font-weight:700;">🔒 Kiosk Mode Locked</span>
      <?php elseif ($currentUser && ($currentUser['role'] ?? 'member') === 'store'): ?>
        <a href="<?= e(url('/store')) ?>" class="<?= ($view === 'store') ? 'active' : '' ?>">Dojo Store</a>
        <a href="<?= e(url('/profile')) ?>" class="<?= ($view === 'profile') ? 'active' : '' ?>">Profile</a>
        <form method="post" action="<?= e(url('/logout')) ?>" class="inline">
          <?= csrf_field() ?>
          <button class="link logout-link" type="submit">Sign out</button>
        </form>
      <?php elseif ($currentUser): ?>
        <a href="<?= e(url('/')) ?>" class="<?= ($view === 'index' || $view === 'grade') ? 'active' : '' ?>" <?= ($view === 'index' || $view === 'grade') ? 'aria-current="page"' : '' ?>>Syllabus</a>
        <details class="nav-drop">
          <summary class="<?= in_array($view, ['fights','training','working_on','journal','gallery','injuries','session_plans','reviews'], true) ? 'active' : '' ?>">Training ▾</summary>
          <div class="nav-drop-menu">
            <a href="<?= e(url('/fights')) ?>" class="<?= ($view === 'fights') ? 'active' : '' ?>">Fight Record</a>
            <span class="nav-sep" aria-hidden="true">|</span>
            <a href="<?= e(url('/training')) ?>" class="<?= ($view === 'training') ? 'active' : '' ?>">Training Log</a>
            <span class="nav-sep" aria-hidden="true">|</span>
            <a href="<?= e(url('/working-on')) ?>" class="<?= ($view === 'working_on') ? 'active' : '' ?>">Focus Techniques</a>
            <span class="nav-sep" aria-hidden="true">|</span>
            <a href="<?= e(url('/journal')) ?>" class="<?= ($view === 'journal') ? 'active' : '' ?>">Reflective Journal</a>
            <span class="nav-sep" aria-hidden="true">|</span>
            <a href="<?= e(url('/gallery')) ?>" class="<?= ($view === 'gallery') ? 'active' : '' ?>">Gallery</a>
            <span class="nav-sep" aria-hidden="true">|</span>
            <a href="<?= e(url('/injuries')) ?>" class="<?= ($view === 'injuries') ? 'active' : '' ?>">Injuries</a>
            <span class="nav-sep" aria-hidden="true">|</span>
            <a href="<?= e(url('/session-plans')) ?>" class="<?= ($view === 'session_plans') ? 'active' : '' ?>">Session Plans</a>
            <span class="nav-sep" aria-hidden="true">|</span>
            <a href="<?= e(url('/reviews')) ?>" class="<?= ($view === 'reviews') ? 'active' : '' ?>">Periodic Reviews</a>
          </div>
        </details>
        <details class="nav-drop">
          <summary class="<?= in_array($view, ['calendar','events','store','kiosk','certificate'], true) ? 'active' : '' ?>">Dojo ▾</summary>
          <div class="nav-drop-menu">
            <a href="<?= e(url('/calendar')) ?>" class="<?= ($view === 'calendar') ? 'active' : '' ?>">Calendar</a>
            <span class="nav-sep" aria-hidden="true">|</span>
            <a href="<?= e(url('/events')) ?>" class="<?= ($view === 'events') ? 'active' : '' ?>">Events</a>
            <span class="nav-sep" aria-hidden="true">|</span>
            <a href="<?= e(url('/store')) ?>" class="<?= ($view === 'store') ? 'active' : '' ?>">Dojo Store</a>
            <span class="nav-sep" aria-hidden="true">|</span>
            <a href="<?= e(url('/kiosk')) ?>" class="<?= ($view === 'kiosk') ? 'active' : '' ?>">Dojo Kiosk</a>
            <span class="nav-sep" aria-hidden="true">|</span>
            <a href="<?= e(url('/certificate')) ?>" class="<?= ($view === 'certificate') ? 'active' : '' ?>">Grading Slip</a>
          </div>
        </details>
        <a href="<?= e(url('/profile')) ?>" class="<?= ($view === 'profile') ? 'active' : '' ?>" <?= ($view === 'profile') ? 'aria-current="page"' : '' ?>>Profile</a>
        <?php if (user_is_sensei($currentUser)): ?>
          <a href="<?= e(url('/admin')) ?>" class="pill sensei-pill <?= str_starts_with($view, 'admin') ? 'active' : '' ?>" <?= str_starts_with($view, 'admin') ? 'aria-current="page"' : '' ?>>Sensei Portal</a>
        <?php endif; ?>
        <button type="button" id="a11y-bar-toggle" class="a11y-toggle-btn" aria-expanded="false" aria-controls="a11y-bar" title="Accessibility display options">
          <span aria-hidden="true">♿</span> A11y
        </button>
        <a href="<?= e(url('/profile')) ?>" class="who" style="text-decoration:none;" aria-label="My Profile: <?= e($currentUser['name']) ?>">
          <?= user_avatar_html($currentUser, 26) ?>
          <strong><?= e($currentUser['name']) ?></strong>
          <small class="rank-tag"><?= e(ucfirst(str_replace('-', ' ', $currentUser['belt_rank']))) ?><?= !empty($currentUser['advanced_track']) ? ' ★' : '' ?></small>
          <small class="muted" style="font-size:11px;"><?= e(format_user_role_badge($currentUser)) ?></small>
        </a>
        <form method="post" action="<?= e(url('/logout')) ?>" class="inline">
          <?= csrf_field() ?>
          <button class="link logout-link" type="submit">Sign out</button>
        </form>
      <?php else: ?>
        <button type="button" id="a11y-bar-toggle" class="a11y-toggle-btn" aria-expanded="false" aria-controls="a11y-bar" title="Accessibility display options">
          <span aria-hidden="true">♿</span> A11y
        </button>
        <a href="<?= e(url('/store')) ?>">Dojo Store</a>
        <a href="<?= e(url('/kiosk')) ?>">Dojo Kiosk</a>
        <a href="<?= e(url('/verify')) ?>">Verify Certificate</a>
        <a href="<?= e(url('/login')) ?>" class="btn">Sign In</a>
      <?php endif; ?>
    </nav>
  </header>

  <div id="a11y-bar" class="a11y-bar" role="region" aria-label="Accessibility Display Controls">
    <strong>Accessibility Display Settings:</strong>
    <div class="a11y-controls">
      <button type="button" class="a11y-chip" data-a11y-toggle="contrast" aria-pressed="false">High Contrast</button>
      <button type="button" class="a11y-chip" data-a11y-toggle="textSize" data-a11y-val="normal" aria-pressed="true">Text: 100%</button>
      <button type="button" class="a11y-chip" data-a11y-toggle="textSize" data-a11y-val="large" aria-pressed="false">Text: 115%</button>
      <button type="button" class="a11y-chip" data-a11y-toggle="textSize" data-a11y-val="xlarge" aria-pressed="false">Text: 125%</button>
      <button type="button" class="a11y-chip" data-a11y-toggle="spacing" aria-pressed="false">Wide Spacing</button>
      <button type="button" class="a11y-chip" data-a11y-toggle="motion" aria-pressed="false">Reduce Motion</button>
      <button type="button" class="a11y-chip" data-a11y-toggle="reset">Reset</button>
      <?php if ($currentUser): ?>
        <a href="<?= e(url('/adaptive')) ?>" class="small bold" style="margin-left:4px;">Adaptive Judo Hub &rarr;</a>
      <?php endif; ?>
    </div>
  </div>

  <?php if ($currentUser && empty($_SESSION['kiosk_unlocked']) && !in_array($currentUser['role'] ?? 'member', ['store', 'event_guest'], true)): ?>
  <nav class="subnav-bar" aria-label="Technical Curriculum Navigation">
    <span class="subnav-label">Curriculum · 技</span>
    <a href="<?= e(url('/fundamentals')) ?>" class="<?= ($view === 'fundamentals') ? 'active' : '' ?>" <?= ($view === 'fundamentals') ? 'aria-current="page"' : '' ?>>Fundamentals</a>
    <a href="<?= e(url('/gokyo')) ?>" class="<?= ($view === 'gokyo') ? 'active' : '' ?>" <?= ($view === 'gokyo') ? 'aria-current="page"' : '' ?>>Gokyo (40)</a>
    <a href="<?= e(url('/katame')) ?>" class="<?= ($view === 'katame') ? 'active' : '' ?>" <?= ($view === 'katame') ? 'aria-current="page"' : '' ?>>Katame-Waza</a>
    <a href="<?= e(url('/newaza')) ?>" class="<?= ($view === 'newaza') ? 'active' : '' ?>" <?= ($view === 'newaza') ? 'aria-current="page"' : '' ?>>Ne-Waza</a>
    <a href="<?= e(url('/shimmeisho')) ?>" class="<?= ($view === 'shimmeisho') ? 'active' : '' ?>" <?= ($view === 'shimmeisho') ? 'aria-current="page"' : '' ?>>Shimmeisho-no-Waza</a>
    <a href="<?= e(url('/additional-waza')) ?>" class="<?= ($view === 'additional_waza') ? 'active' : '' ?>" <?= ($view === 'additional_waza') ? 'aria-current="page"' : '' ?>>Additional Waza</a>
    <a href="<?= e(url('/kata')) ?>" class="<?= ($view === 'kata') ? 'active' : '' ?>" <?= ($view === 'kata') ? 'aria-current="page"' : '' ?>>Kata</a>
    <a href="<?= e(url('/historical')) ?>" class="<?= ($view === 'historical') ? 'active' : '' ?>" <?= ($view === 'historical') ? 'aria-current="page"' : '' ?>>Historical Forms</a>
    <a href="<?= e(url('/adaptive')) ?>" class="<?= ($view === 'adaptive') ? 'active' : '' ?>" <?= ($view === 'adaptive') ? 'aria-current="page"' : '' ?>>Adaptive</a>
    <a href="<?= e(url('/officiating')) ?>" class="<?= ($view === 'officiating') ? 'active' : '' ?>" <?= ($view === 'officiating') ? 'aria-current="page"' : '' ?>>Refereeing &amp; Coaching</a>
    <a href="<?= e(url('/terminology')) ?>" class="<?= ($view === 'terminology') ? 'active' : '' ?>" <?= ($view === 'terminology') ? 'aria-current="page"' : '' ?>>Terminology</a>
    <a href="<?= e(url('/documents')) ?>" class="<?= ($view === 'documents') ? 'active' : '' ?>" <?= ($view === 'documents') ? 'aria-current="page"' : '' ?>>Documents</a>
  </nav>
  <?php endif; ?>

  <?php foreach ($flashes as [$type, $msg]): ?>
    <div class="flash <?= e($type) ?>" role="status" aria-live="polite"><?= e($msg) ?></div>
  <?php endforeach; ?>

  <main id="main-content" role="main" tabindex="-1">
    <?php require APP_ROOT . '/app/views/' . $view . '.php'; ?>
  </main>

  <footer class="site-footer" role="contentinfo">
    <div class="footer-mottos">
      <div class="motto-item">
        <span class="kanji">精力善用</span>
        <span class="romaji">Seiryoku Zen'yō</span>
        <span class="en">Maximum Efficiency, Minimum Effort</span>
      </div>
      <div class="motto-divider">·</div>
      <div class="motto-item">
        <span class="kanji">自他共栄</span>
        <span class="romaji">Jita Kyōei</span>
        <span class="en">Mutual Welfare &amp; Benefit</span>
      </div>
      <div class="motto-divider">·</div>
      <div class="motto-item">
        <span class="kanji">剛く 優しく 美しく</span>
        <span class="romaji">Tsuyoku · Yasashiku · Utsukushiku</span>
        <span class="en">Be Strong, Be Gentle, Be Beautiful</span>
      </div>
    </div>
    <div class="footer-legal">
      <div class="footer-hanko">
        <img src="<?= e(club_image('kakuin')) ?>?v=<?= APP_VERSION ?>" alt="<?= e($clubName) ?> Kaku-in Seal" width="46" height="46" class="hanko-seal-stamp" loading="lazy">
        <span><?= e(club_setting('kakuin_label', 'Official Dojo Kaku-in · 柔道場角印')) ?></span>
      </div>
      <span><?= e($clubName) ?> · <?= e(club_setting('footer_note')) ?> · <a href="<?= e(url('/verify')) ?>">Verify a Certificate</a></span>
      <span style="margin-left:auto; font-weight:500;">Judo Club Manager v<?= e(APP_VERSION) ?></span>
    </div>
  </footer>

  <script src="<?= e(asset('app.js')) ?>?v=<?= APP_VERSION ?>"></script>
</body>
</html>
<?php
}

function progress_bar(int $done, int $total, string $label = ''): string {
    $pct = $total > 0 ? (int) round(($done / $total) * 100) : 0;
    return '<div class="progress-wrap">'
        . '<div class="progress" role="progressbar" aria-valuenow="' . $pct . '" aria-valuemin="0" aria-valuemax="100">'
        . '<div class="bar" style="width:' . $pct . '%"></div>'
        . '</div>'
        . ($label !== '' ? '<div class="progress-label">' . e($label) . ' <span class="pct">(' . $pct . '%)</span></div>' : '')
        . '</div>';
}

function tick_svg(): string {
    return '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9.2 16.6 4.8 12.2l1.4-1.4 3 3 8.6-8.6 1.4 1.4z"/></svg>';
}

function play_svg(): string {
    return '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>';
}

/** Belt-bordered circular user avatar with default SVG user icon when no photo is uploaded */
function user_avatar_html(array $u, int $size = 64): string {
    $rank = $u['belt_rank'] ?? 'white';
    $g = grade_get($rank);
    $beltColor = $g['belt_color'] ?? '#E8EEEC';
    $beltName = $g['belt'] ?? ucfirst(str_replace('-', ' ', $rank)) . ' Belt';
    $sizeCls = ($size >= 64) ? 'avatar-lg' : (($size >= 38) ? 'avatar-md' : 'avatar-sm');
    $advCls = !empty($u['advanced_track']) ? ' avatar-adv' : '';
    $name = $u['name'] ?? 'Judoka';
    $title = e($name . ' — ' . $beltName);
    $style = 'width:' . $size . 'px; height:' . $size . 'px; --avatar-belt:' . e($beltColor) . ';';

    if (!empty($u['photo_path'])) {
        $src = asset($u['photo_path']) . '?v=' . APP_VERSION;
        $inner = '<img src="' . e($src) . '" alt="' . $title . '" loading="lazy">';
    } else {
        $inner = '<svg class="default-user-icon" viewBox="0 0 24 24" aria-hidden="true">'
               . '<path d="M12 12c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm0 2c-3.33 0-10 1.67-10 5v2h20v-2c0-3.33-6.67-5-10-5z"/>'
               . '</svg>';
    }

    return '<span class="user-avatar ' . $sizeCls . $advCls . '" style="' . $style . '" title="' . $title . '" role="img" aria-label="' . $title . '">'
         . $inner
         . '</span>';
}
