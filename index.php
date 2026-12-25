<?php
/**
 * Public Landing Page & Syllabus Overview (Whitelabel)
 */
declare(strict_types=1);

define('ROOT_LANDING', true);
require __DIR__ . '/portal/app/bootstrap.php';

$clubName = club_setting('club_name', 'Your Judo Club');
$clubKanji = club_setting('club_kanji', '柔道場');
$accentColor = club_setting('accent_color', '#1B2A4A');
?><!DOCTYPE html>
<html lang="en-AU">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($clubName) ?> — Grading Syllabus &amp; Training Portal</title>
  <meta name="description" content="<?= e($clubName) ?> Grading Syllabus and Training Portal. Aligned with Kodokan Judo and national grading frameworks, featuring Gokyo-no-waza recitation, Katame-waza, Kata, competition fight logs, and training records.">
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
    .landing-hero {
      display: grid;
      grid-template-columns: 1.25fr 1fr;
      gap: 40px;
      align-items: center;
      padding: 30px 0 50px;
      border-bottom: 1px solid var(--border);
      margin-bottom: 40px;
    }
    .landing-poster {
      border-radius: var(--radius);
      box-shadow: var(--shadow);
      overflow: hidden;
      border: 1px solid var(--border);
    }
    .landing-poster img {
      width: 100%;
      height: auto;
      display: block;
    }
    .feature-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 24px;
      margin: 30px 0 48px;
    }
    .feature-box {
      background: var(--surface-2);
      border: 1px solid var(--border);
      border-radius: var(--radius);
      padding: 24px;
      box-shadow: var(--shadow);
    }
    .feature-box h3 {
      display: flex;
      align-items: center;
      gap: 10px;
      font-size: 19px;
      margin-bottom: 10px;
    }
    .prose-section {
      max-width: 820px;
      margin: 0 auto 48px;
    }
    .prose-section h2 {
      font-size: 26px;
      margin-top: 36px;
      margin-bottom: 14px;
      color: var(--accent);
    }
    .prose-section ul, .prose-section ol {
      padding-left: 24px;
      color: var(--text-2);
    }
    .prose-section li { margin: 8px 0; }
    .prose-section li strong { color: var(--text-1); }
    @media (max-width: 820px) {
      .landing-hero { grid-template-columns: 1fr; }
    }
  </style>
</head>
<body>
<a href="#main-content" class="skip-link">Skip to main content</a>

<header class="topbar" role="banner">
  <div class="topbar-brand">
    <a class="wordmark" href="./">
      <span class="kanji-mark"><?= e($clubKanji) ?></span>
      <span><?= e(club_setting('club_wordmark_main', 'Judo')) ?><span class="dot">.</span><span class="sub"><?= e(club_setting('club_wordmark_sub', 'Club')) ?></span></span>
    </a>
    <span class="club-badge"><?= e(club_setting('club_badge', $clubName)) ?></span>
  </div>
  <nav>
    <a href="#mottos">Philosophy</a>
    <a href="#curriculum">Syllabus</a>
    <a href="#pathways">Pathways</a>
    <a href="<?= e(url('/documents')) ?>">Documents</a>
    <a href="<?= e(url('/login')) ?>" class="btn primary">Judoka Sign In &rarr;</a>
  </nav>
</header>

<!-- Grand Showcase of the Three Mottos -->
<main id="main-content" role="main" tabindex="-1">
<section id="mottos" class="motto-showcase">
  <div class="motto-card">
    <div class="motto-kanji">精力善用</div>
    <div class="motto-romaji">Seiryoku Zen'yō</div>
    <div class="motto-trans">Maximum Efficiency, Minimum Effort</div>
    <div class="motto-sub">Jigoro Kano · Shihan (1860–1938) · Founder of Kodokan Judo</div>
  </div>
  <div class="motto-card">
    <div class="motto-kanji">自他共栄</div>
    <div class="motto-romaji">Jita Kyōei</div>
    <div class="motto-trans">Mutual Welfare &amp; Benefit</div>
    <div class="motto-sub">Jigoro Kano · Shihan (1860–1938) · Founder of Kodokan Judo</div>
  </div>
  <div class="motto-card motto-fukuda">
    <div class="motto-kanji">剛く 優しく 美しく</div>
    <div class="motto-romaji">Tsuyoku · Yasashiku · Utsukushiku</div>
    <div class="motto-trans">Be Strong · Be Gentle · Be Beautiful</div>
    <div class="motto-sub">Keiko Fukuda · Shihan (10th Dan US / 9th Dan Kodokan, 1913–2013)</div>
  </div>
</section>

<!-- Landing Hero -->
<section class="landing-hero">
  <div>
    <div class="eyebrow"><?= e(club_setting('hero_eyebrow')) ?></div>
    <h1><?= e(club_setting('hero_headline')) ?></h1>
    <p class="lede"><?= e(club_setting('hero_lede')) ?></p>
    <p>
      <a href="<?= e(url('/login')) ?>" class="btn primary" style="padding: 12px 22px; font-size: 16px;">Enter Grading Portal &rarr;</a>
      <a href="<?= e(url('/store')) ?>" class="btn" style="padding: 12px 22px; font-size: 16px;">Dojo Store</a>
      <a href="<?= e(url('/gokyo')) ?>" class="btn" style="padding: 12px 22px; font-size: 16px;">Gokyo Video Vault</a>
    </p>
  </div>
  <div class="landing-poster">
    <img src="<?= e(club_image('poster')) ?>?v=<?= APP_VERSION ?>" alt="<?= e($clubName) ?> Hero Image" loading="lazy">
  </div>
</section>

<!-- Feature Boxes -->
<section class="feature-grid">
  <div class="feature-box">
    <h3>🥋 Gokyo &amp; Sequential Recitation</h3>
    <p>All 40 traditional Kodokan throws mapped from 5th Kyu to 1st Kyu. From U13 upwards, candidates recite each throw in Japanese and execute in canonical order when the grade is called.</p>
  </div>
  <div class="feature-box">
    <h3>🌟 Standard &amp; Advanced Tracks</h3>
    <p>Recognises both Standard and Advanced grades—including Kodomo-no-Kata for Kids and extra Nage/Katame-no-Kata sets for Teens and Seniors.</p>
  </div>
  <div class="feature-box">
    <h3>🏆 Shiai Fight &amp; Training Logs</h3>
    <p>Track tournament bouts using both modern and classical scoring (Ippon, Waza-ari, Yuko, Koka, Chui, Keikoku, Shido, Hantei) alongside mat and strength &amp; conditioning logs.</p>
  </div>
  <div class="feature-box">
    <h3>🪪 Sensei Hanko &amp; Digital Seals</h3>
    <p>Instructors upload their own personal Hanko seal and signature to verify technique progression, record detailed grading assessments, and issue printable certificates.</p>
  </div>
</section>

<!-- Overview Content -->
<section id="curriculum" class="prose-section">
  <h2>Kyu &amp; Dan Progression (Cross-Mapped Equivalency)</h2>
  <p>The <?= e($clubName) ?> curriculum is structured so that passing any grade equates to national and senior club technical standards, plus traditional sequential recitation:</p>
  <ul>
    <li><strong>Foundations (Rokkyu · 礼法)</strong>: Dojo etiquette, bowing (Reiho), Gi care, breakfalls (Ukemi: Ushiro, Yoko, Mae, Mae-mawari), and breaking balance (Happo no Kuzushi). <em>Advanced Kids: Kodomo-no-Kata Set 1.</em></li>
    <li><strong>5th Kyu (Yellow Belt · 五級)</strong>: Foundations plus Dai-Ikkyo (8 throws recited &amp; demonstrated in order: De-ashi-harai to Seoi-nage), 2 hold-downs, 1 escape, 1 turnover, 1 armlock, 1 strangle. <em>Advanced: Kodomo-no-Kata Sets 1–2 / Intro Nage-no-Kata.</em></li>
    <li><strong>4th Kyu (Orange Belt · 四級)</strong>: <em>Previous belt Gokyu (5th Kyu) plus</em> Dai-Nikyo (8 throws recited &amp; demonstrated in order: Ko-soto-gari to Uchi-mata), 4 hold-downs, transitions from throw to mat, 1 combination, 1 counter.</li>
    <li><strong>3rd Kyu (Green Belt · 三級)</strong>: <em>Previous belt Gokyu (5th &amp; 4th Kyu) plus</em> Dai-Sankyo (8 throws recited &amp; demonstrated in order: Ko-soto-gake to Kata-guruma), 1st set Nage-no-Kata (Te-waza) as Tori, right and left demonstrations.</li>
    <li><strong>2nd Kyu (Blue Belt · 二級)</strong>: <em>Previous belt Gokyu (5th, 4th &amp; 3rd Kyu) plus</em> Dai-Yonkyo (8 throws recited &amp; demonstrated in order: Sumi-gaeshi to Uki-otoshi), 1st &amp; 2nd sets Nage-no-Kata (Te &amp; Koshi waza), 8 hold-downs, referee rules.</li>
    <li><strong>1st Kyu (Brown Belt · 一級)</strong>: <em>Previous belt Gokyu (5th, 4th, 3rd &amp; 2nd Kyu) plus</em> Dai-Gokyo (8 throws recited &amp; demonstrated in order: O-soto-guruma to Yoko-gake), 1st, 2nd &amp; 3rd sets Nage-no-Kata (Te, Koshi, Ashi waza), 10 hold-downs, 6 combinations &amp; counters.</li>
    <li><strong>1st Dan (Black Belt · 初段)</strong>: Complete 40 Gokyo throws recited in order, all 5 sets of Nage-no-Kata as Tori, Katame-waza mastery, theoretical refereeing examination, coaching accreditation.</li>
  </ul>

  <h2 id="pathways">Four Progression Pathways &amp; Traditional Examination</h2>
  <p>Commencing at Green Belt (3rd Kyu), judoka may progress along any of four recognized pathways:</p>
  <ol>
    <li>
      <strong>Competition (Contest) Pathway</strong>:
      Minimum 6 months between grades. Progression requires accumulating accredited Contest Pathway points:
      <strong>30 points</strong> for 3rd Kyu, <strong>50 points</strong> for 2nd Kyu, and <strong>100 points</strong> for 1st Kyu and Shodan.
    </li>
    <li>
      <strong>Knowledge (Technical) Pathway</strong>:
      Minimum 9 months between grades. Designed for technical practitioners and coaches, requiring comprehensive
      technical mastery, theoretical refereeing examinations, teaching assistant hours, and formal kata demonstration.
    </li>
    <li>
      <strong>Batsugun (抜群 — Instant / Line-Up Promotion by Ippon)</strong>:
      Earned by defeating a prescribed set of consecutive opponents of equal or higher rank <strong>by Ippon (一本)</strong> in sanctioned shiai or grading line-up.
      Standard minimum time-in-grade waiting periods are waived upon examiner verification.
    </li>
    <li>
      <strong>Complete (Combined Pathway)</strong>:
      Full all-round judoka pathway combining Contest Pathway shiai points and competitive results together with full
      Knowledge Pathway technical, right-and-left, officiating, and formal kata depth.
    </li>
  </ol>
</section>
</main>

<footer class="site-footer" role="contentinfo">
  <div class="footer-legal">
    <div class="footer-hanko">
      <img src="<?= e(club_image('kakuin')) ?>?v=<?= APP_VERSION ?>" alt="<?= e($clubName) ?> Kaku-in Seal" width="46" height="46" class="hanko-seal-stamp" loading="lazy">
      <span><?= e(club_setting('kakuin_label', 'Official Dojo Kaku-in · 柔道場角印')) ?></span>
    </div>
    <span><?= e($clubName) ?> · <?= e(club_setting('footer_note')) ?> · <a href="<?= e(url('/verify')) ?>">Verify a Certificate</a></span>
    <span style="margin-left:auto; font-weight:500;">Judo Club Manager v<?= e(APP_VERSION) ?></span>
  </div>
</footer>
</body>
</html>
