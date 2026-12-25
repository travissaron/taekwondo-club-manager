<?php
/**
 * Public Landing Page & Syllabus Overview — Taekwondo Club Manager (Whitelabel)
 */
declare(strict_types=1);

define('ROOT_LANDING', true);
require __DIR__ . '/portal/app/bootstrap.php';

$clubName = club_setting('club_name', 'Your Taekwondo Dojang');
$clubKanji = club_setting('club_kanji', '태권도');
$accentColor = club_setting('accent_color', '#1B2A4A');
?><!DOCTYPE html>
<html lang="en-AU">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($clubName) ?> — Taekwondo Grading Syllabus &amp; Training Portal</title>
  <meta name="description" content="<?= e($clubName) ?> Taekwondo Kup &amp; Dan grading syllabus: Kibon basics, Taegeuk &amp; Yudanja Poomsae, Kyorugi sparring logs, and QR-verified certificates.">
  <link rel="icon" href="<?= e(club_image('emblem')) ?>?v=<?= APP_VERSION ?>" sizes="any">
  <meta name="theme-color" content="<?= e($accentColor) ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700&family=Noto+Serif+JP:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= e(asset('style.css')) ?>?v=<?= APP_VERSION ?>">
  <?php if ($accentColor !== '#1B2A4A'): ?>
  <style>:root { --accent: <?= e($accentColor) ?>; }</style>
  <?php endif; ?>
  <style>
    .landing-hero { display: grid; grid-template-columns: 1.25fr 1fr; gap: 40px; align-items: center; padding: 30px 0 50px; border-bottom: 1px solid var(--border); margin-bottom: 40px; }
    .landing-poster { border-radius: var(--radius); box-shadow: var(--shadow); overflow: hidden; border: 1px solid var(--border); }
    .landing-poster img { width: 100%; height: auto; display: block; }
    .feature-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 24px; margin: 30px 0 48px; }
    .feature-box { background: var(--surface-2); border: 1px solid var(--border); border-radius: var(--radius); padding: 24px; box-shadow: var(--shadow); }
    .feature-box h3 { display: flex; align-items: center; gap: 10px; font-size: 19px; margin-bottom: 10px; }
    .prose-section { max-width: 820px; margin: 0 auto 48px; }
    .prose-section h2 { font-size: 26px; margin-top: 36px; margin-bottom: 14px; color: var(--accent); }
    .prose-section ul { padding-left: 24px; color: var(--text-2); }
    .prose-section li { margin: 8px 0; }
    .prose-section li strong { color: var(--text-1); }
    @media (max-width: 820px) { .landing-hero { grid-template-columns: 1fr; } }
  </style>
</head>
<body>
<a href="#main-content" class="skip-link">Skip to main content</a>

<header class="topbar" role="banner">
  <div class="topbar-brand">
    <a class="wordmark" href="./">
      <span class="kanji-mark"><?= e($clubKanji) ?></span>
      <span><?= e(club_setting('club_wordmark_main', 'Taekwondo')) ?><span class="dot">.</span><span class="sub"><?= e(club_setting('club_wordmark_sub', 'Dojang')) ?></span></span>
    </a>
    <span class="club-badge"><?= e(club_setting('club_badge', $clubName)) ?></span>
  </div>
  <nav>
    <a href="#tenets">Tenets</a>
    <a href="#curriculum">Kup &amp; Dan</a>
    <a href="<?= e(url('/documents')) ?>">Documents</a>
    <a href="<?= e(url('/login')) ?>" class="btn primary">Student Sign In &rarr;</a>
  </nav>
</header>

<main id="main-content" role="main" tabindex="-1">
<section id="tenets" class="motto-showcase">
  <div class="motto-card">
    <div class="motto-kanji">예의 · 염치</div>
    <div class="motto-romaji">Courtesy &amp; Integrity</div>
    <div class="motto-trans">Respect Others &amp; Know Right from Wrong</div>
    <div class="motto-sub">Tenets of Taekwondo</div>
  </div>
  <div class="motto-card">
    <div class="motto-kanji">인내 · 극기</div>
    <div class="motto-romaji">Perseverance &amp; Self-Control</div>
    <div class="motto-trans">Patience Under Effort &amp; Composure</div>
    <div class="motto-sub">Tenets of Taekwondo</div>
  </div>
  <div class="motto-card motto-fukuda">
    <div class="motto-kanji">백절불굴</div>
    <div class="motto-romaji">Indomitable Spirit</div>
    <div class="motto-trans">Courage &amp; Conviction in Every Challenge</div>
    <div class="motto-sub">Tenets of Taekwondo</div>
  </div>
</section>

<section class="landing-hero">
  <div>
    <div class="eyebrow"><?= e(club_setting('hero_eyebrow', 'Taekwondo · Kup & Dan Grading Portal')) ?></div>
    <h1><?= e(club_setting('hero_headline', 'Poomsae, Kyorugi & Disciplined Progression.')) ?></h1>
    <p class="lede"><?= e(club_setting('hero_lede', 'An independent, English-first digital syllabus, Poomsae checklist, Kyorugi bout log, and kiosk portal for Taekwondo dojangs.')) ?></p>
    <p>
      <a href="<?= e(url('/login')) ?>" class="btn primary" style="padding: 12px 22px; font-size: 16px;">Enter Dojang Portal &rarr;</a>
      <a href="<?= e(url('/store')) ?>" class="btn" style="padding: 12px 22px; font-size: 16px;">Dojang Store</a>
      <a href="<?= e(url('/kiosk')) ?>" class="btn" style="padding: 12px 22px; font-size: 16px;">Mat Kiosk</a>
    </p>
  </div>
  <div class="landing-poster">
    <img src="<?= e(club_image('poster')) ?>?v=<?= APP_VERSION ?>" alt="<?= e($clubName) ?> Hero Image" loading="lazy">
  </div>
</section>

<section class="feature-grid">
  <div class="feature-box">
    <h3>🥋 Kibon &amp; Kup/Dan Checklists</h3>
    <p>Structured belt progression from 10th Kup White Belt through 1st Dan Black Belt covering stances, blocks, strikes, and kicks.</p>
  </div>
  <div class="feature-box">
    <h3>📜 Taegeuk &amp; Yudanja Poomsae</h3>
    <p>Complete reference for Taegeuk 1–8 (Il Jang to Pal Jang) plus Koryo, Keumgang, Taebaek, and senior Dan forms.</p>
  </div>
  <div class="feature-box">
    <h3>🥊 Kyorugi &amp; Kyokpa Logs</h3>
    <p>Track WT-aligned Olympic weight divisions, sparring rounds, Hanbon Kyorugi, and board-breaking milestones.</p>
  </div>
  <div class="feature-box">
    <h3>♿ Para-TKD &amp; QR Certificates</h3>
    <p>Includes Adaptive Taekwondo (Para-Poomsae &amp; Para-Kyorugi) guidelines and instructor-sealed QR certificates.</p>
  </div>
</section>

<section id="curriculum" class="prose-section">
  <h2>Kup &amp; Dan Progression</h2>
  <ul>
    <li><strong>10th–9th Kup (White &amp; Yellow Stripe)</strong>: Five Tenets, <em>Ap Seogi</em> / <em>Ap Kubi</em>, basic blocks, <em>Ap Chagi</em>, and <em>Dollyo Chagi</em>.</li>
    <li><strong>8th–6th Kup (Yellow &amp; Green Belts)</strong>: <em>Taegeuk 1–4</em>, <em>Dwit Kubi</em>, <em>Yop Chagi</em>, <em>Sonnal Makgi</em>, and introductory Kyorugi.</li>
    <li><strong>4th–2nd Kup (Blue &amp; Red Belts)</strong>: <em>Taegeuk 5–8</em>, spinning/jumping kicks (<em>Dwit / Dwi Huryo / Twio Chagi</em>), and board breaking.</li>
    <li><strong>1st Dan (Black Belt)</strong>: <em>Koryo Poomsae</em>, multi-station <em>Kyokpa</em>, Kyorugi endurance, and assistant coaching.</li>
  </ul>
</section>
</main>

<footer class="site-footer" role="contentinfo">
  <div class="footer-legal">
    <div class="footer-hanko">
      <img src="<?= e(club_image('kakuin')) ?>?v=<?= APP_VERSION ?>" alt="<?= e($clubName) ?> Dojang Seal" width="46" height="46" class="hanko-seal-stamp" loading="lazy">
      <span><?= e(club_setting('kakuin_label', 'Official Dojang Seal · 태권도')) ?></span>
    </div>
    <span><?= e($clubName) ?> · <?= e(club_setting('footer_note')) ?> · <a href="<?= e(url('/verify')) ?>">Verify a Certificate</a></span>
    <span style="margin-left:auto; font-weight:500;">Taekwondo Club Manager v<?= e(APP_VERSION) ?></span>
  </div>
</footer>
</body>
</html>
