<?php
/** @var array $user @var array $shimmeisho */
$uwa = $shimmeisho['uwa_shimmeisho'];
$k67 = $shimmeisho['kodokan_67_less_gokyo'];
$k100 = $shimmeisho['kodokan_100_less_gokyo'];

function time_to_sec(string $t): int {
    if ($t === '') return 0;
    $p = explode(':', $t);
    if (count($p) === 3) return ((int)$p[0] * 3600) + ((int)$p[1] * 60) + (int)$p[2];
    if (count($p) === 2) return ((int)$p[0] * 60) + (int)$p[1];
    return 0;
}
?>

<div class="crumbs">
  <a href="<?= e(url('/')) ?>"><?= e(term('nav_curriculum')) ?></a> &nbsp;/&nbsp; Shimmeisho-no-Waza (新名称の技)
</div>

<div class="mod-head">
  <div class="eyebrow">Extended Kodokan Throwing &amp; Grappling Taxonomy</div>
  <h1>Shimmeisho-no-Waza, Kodokan 67 &amp; Kodokan 100</h1>
  <p class="lede">
    Complete reference of throws and techniques beyond the 40 classical <a href="<?= e(url('/gokyo')) ?>">Gokyo-no-Waza</a>:
    the <strong>UWA Judo Syllabus Shimmeisho-no-Waza</strong>, the <strong>Kodokan 67 Nage-Waza (less 40 Gokyo = 27 throws)</strong> with official Kodokan video timestamps,
    and the <strong>2017 Kodokan 100 Techniques (less 40 Gokyo = 28 Nage-Waza + 32 Katame-Waza)</strong>.
  </p>
  <div class="tab-pills">
    <a href="#uwa-shimmeisho" class="tab-pill active">1. UWA Judo Shimmeisho-no-Waza</a>
    <a href="#kodokan-67" class="tab-pill">2. Kodokan 67 (Less Gokyo · 27 Throws)</a>
    <a href="#kodokan-100" class="tab-pill">3. Kodokan 100 (Less Gokyo · 2017 Revision)</a>
  </div>
</div>

<!-- 1. UWA Judo Syllabus Shimmeisho-no-Waza -->
<div class="panel" id="uwa-shimmeisho">
  <h2><?= e($uwa['title']) ?></h2>
  <div class="small" style="color:var(--accent-mid); margin-bottom:6px;"><span class="kanji-col" style="font-size:15px;"><?= e($uwa['japanese']) ?></span></div>
  <p class="intro small"><?= e($uwa['desc']) ?></p>

  <?php foreach ($uwa['groups'] as $grpTitle => $rows): ?>
    <h3 style="margin-top:20px; color:var(--accent);"><?= e($grpTitle) ?></h3>
    <div class="throw-table-wrap">
      <table class="throw-table">
        <thead>
          <tr>
            <th>Technique (Rōmaji)</th>
            <th>Kanji</th>
            <th>English Translation</th>
            <th>Notes &amp; Status</th>
            <th>Kodokan 67 Video</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($rows as $r):
            $secs = time_to_sec($r['vid_time'] ?? '');
          ?>
          <tr>
            <td class="bold"><?= e($r['name']) ?></td>
            <td class="kanji-col"><?= e($r['kanji']) ?></td>
            <td><?= e($r['en']) ?></td>
            <td class="muted small"><?= e($r['note']) ?></td>
            <td>
              <?php if (!empty($r['vid_time'])): ?>
                <a href="https://youtu.be/RTPxyhdy4qs?t=<?= $secs ?>" target="_blank" rel="noopener" class="time-jump-link">⏱️ <?= e($r['vid_time']) ?> ↗</a>
              <?php else: ?>
                <span class="muted small">—</span>
              <?php endif; ?>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endforeach; ?>
</div>

<!-- 2. Kodokan 67 (Less Gokyo = 27 Throws) -->
<div class="panel" id="kodokan-67">
  <h2><?= e($k67['title']) ?></h2>
  <div class="small" style="color:var(--accent-mid); margin-bottom:6px;"><span class="kanji-col" style="font-size:15px;"><?= e($k67['japanese']) ?></span></div>
  <p class="intro small"><?= e($k67['desc']) ?></p>

  <h3 style="margin-top:16px; color:var(--accent);">A. Habukareta-Waza (省かれた技 — 8 Throws Preserved from 1895 Gokyo)</h3>
  <div class="throw-table-wrap">
    <table class="throw-table">
      <thead>
        <tr>
          <th>#</th>
          <th>Technique</th>
          <th>Kanji</th>
          <th>Classification</th>
          <th>English</th>
          <th>Kodokan 67 Marker</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($k67['habukareta'] as $i => $t): ?>
        <tr>
          <td class="muted bold"><?= $i + 1 ?></td>
          <td class="bold"><?= e($t['name']) ?></td>
          <td class="kanji-col"><?= e($t['kanji']) ?></td>
          <td><span class="type-tag"><?= e($t['type']) ?></span></td>
          <td class="muted"><?= e($t['en']) ?></td>
          <td><a href="https://youtu.be/RTPxyhdy4qs?t=<?= time_to_sec($t['vid_time']) ?>" target="_blank" rel="noopener" class="time-jump-link">⏱️ <?= e($t['vid_time']) ?> ↗</a></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <h3 style="margin-top:24px; color:var(--accent);">B. Shinmeisho-no-Waza (新名称の技 — 19 Newly Designated Kodokan Throws)</h3>
  <div class="throw-table-wrap">
    <table class="throw-table">
      <thead>
        <tr>
          <th>#</th>
          <th>Technique</th>
          <th>Kanji</th>
          <th>Classification</th>
          <th>English</th>
          <th>Kodokan 67 Marker</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($k67['shinmeisho_19'] as $i => $t): ?>
        <tr>
          <td class="muted bold"><?= $i + 1 ?></td>
          <td class="bold"><?= e($t['name']) ?></td>
          <td class="kanji-col"><?= e($t['kanji']) ?></td>
          <td><span class="type-tag"><?= e($t['type']) ?></span></td>
          <td class="muted"><?= e($t['en']) ?></td>
          <td><a href="https://youtu.be/RTPxyhdy4qs?t=<?= time_to_sec($t['vid_time']) ?>" target="_blank" rel="noopener" class="time-jump-link">⏱️ <?= e($t['vid_time']) ?> ↗</a></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- 3. Kodokan 100 (2017 Revision — Less Gokyo) -->
<div class="panel" id="kodokan-100">
  <h2><?= e($k100['title']) ?></h2>
  <div class="small" style="color:var(--accent-mid); margin-bottom:6px;"><span class="kanji-col" style="font-size:15px;"><?= e($k100['japanese']) ?></span></div>
  <p class="intro small"><?= e($k100['desc']) ?></p>

  <div class="callout" style="margin-bottom:20px;">
    <strong>2017 Kodokan 100 Revision Summary (Effective 1 April 2017):</strong>
    40 Gokyo + 8 Habukareta + 18 Retained Shinmeisho + <strong>2 New Nage-Waza</strong> (<em>Obi-tori-gaeshi</em> &amp; <em>Ko-uchi-makikomi</em>) = <strong>68 Nage-Waza</strong> (with <em>Daki-age</em> retired),
    plus <strong>32 Katame-Waza</strong> (adding <em>Uki-gatame</em> &amp; <em>Ura-gatame</em>) = <strong>100 Official Kodokan Techniques</strong>.
    <a href="<?= e(url('/doc/download/names')) ?>" target="_blank" rel="noopener" style="margin-left:8px; font-weight:600;">📄 View Official Kodokan 100 Chart (PDF) &rarr;</a>
  </div>

  <h3 style="color:var(--accent);">2017 Additions &amp; Changes (vs. Kodokan 67)</h3>
  <div class="throw-table-wrap">
    <table class="throw-table">
      <thead>
        <tr>
          <th>Technique</th>
          <th>Kanji</th>
          <th>Revision Category</th>
          <th>English Translation</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($k100['new_2017_additions'] as $t): ?>
        <tr style="background:var(--ok-bg);">
          <td class="bold"><?= e($t['name']) ?></td>
          <td class="kanji-col"><?= e($t['kanji']) ?></td>
          <td><span class="status done"><?= e($t['type']) ?></span></td>
          <td><?= e($t['en']) ?></td>
        </tr>
        <?php endforeach; ?>
        <?php foreach ($k100['retired_2017'] as $t): ?>
        <tr style="background:var(--warn-bg);">
          <td class="bold"><?= e($t['name']) ?></td>
          <td class="kanji-col"><?= e($t['kanji']) ?></td>
          <td><span class="status active"><?= e($t['type']) ?></span></td>
          <td><?= e($t['en']) ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <h3 style="margin-top:24px; color:var(--accent);">Official Kodokan 32 Katame-Waza (Included in Kodokan 100)</h3>
  <div class="kata-sets-grid">
    <?php foreach ($k100['katame_32'] as $catTitle => $list): ?>
    <div class="kata-set-card">
      <div class="set-num"><?= e($catTitle) ?></div>
      <ol class="kata-tech-list" style="margin-top:8px;">
        <?php foreach ($list as $k): ?>
        <li>
          <strong><?= e($k['name']) ?></strong> · <span class="kanji-col" style="font-size:14px;"><?= e($k['kanji']) ?></span>
          <div class="muted" style="font-size:12px;"><?= e($k['en']) ?></div>
        </li>
        <?php endforeach; ?>
      </ol>
    </div>
    <?php endforeach; ?>
  </div>
</div>
