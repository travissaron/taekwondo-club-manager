<?php
/** @var array $user @var array $historical @var array $kappo */
$tsr = $historical['tenjin_shinyo_ryu'];
$katori = $historical['katori_shinto_ryu'];
?>

<div class="crumbs">
  <a href="<?= e(url('/')) ?>">Syllabus</a> &nbsp;/&nbsp; Historical Forms (古流武術)
</div>

<div class="mod-head">
  <div class="eyebrow">Classical Koryū Martial Lineage · 古流・歴史的武術</div>
  <h1>Historical Forms — Classical Japanese Bugei &amp; Kappō</h1>
  <p class="lede">
    Study of the classical <em>Koryū</em> (古流) martial traditions that preceded and shaped modern Budō —
    including <strong>Tenjin Shin'yō-ryū Jūjutsu</strong> (a direct parent school of Kodokan Judo studied by Jigoro Kano),
    <strong>Kappō (活法)</strong> traditional resuscitation arts, and
    <strong>Tenshin Shōden Katori Shintō-ryū</strong> (Japan's comprehensive Muromachi-period battlefield tradition).
  </p>
  <div class="tab-pills">
    <a href="#tenjin-shinyo-ryu" class="tab-pill active">Tenjin Shin'yō-ryū · 天神真楊流</a>
    <a href="#kappo-historical" class="tab-pill">Kappō (Resuscitation Arts) · 活法</a>
    <a href="#katori-shinto-ryu" class="tab-pill">Tenshin Shōden Katori Shintō-ryū · 天真正伝香取神道流</a>
  </div>
</div>

<!-- Tenjin Shin'yo-ryu -->
<div class="panel" id="tenjin-shinyo-ryu">
  <div style="display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:10px;">
    <div>
      <div class="eyebrow" style="margin-bottom:4px;">Direct Kodokan Parent School · 古流柔術</div>
      <h2 style="margin:0;"><?= e($tsr['name']) ?></h2>
    </div>
    <span class="kanji-title" style="font-size:22px;"><?= e($tsr['kanji']) ?></span>
  </div>

  <?php if (!empty($tsr['motto_kanji'])): ?>
  <div class="motto-card" style="margin:14px 0 16px; border-top-color:var(--accent);">
    <div class="motto-kanji" style="font-size:20px; line-height:1.5;"><?= e($tsr['motto_kanji']) ?></div>
    <div class="motto-romaji" style="text-transform:none; letter-spacing:0.01em; margin-top:4px;"><?= e($tsr['motto_romaji']) ?></div>
    <div class="motto-trans" style="font-size:14.5px; font-weight:500; margin-top:6px;"><?= e($tsr['motto_english']) ?></div>
    <div class="motto-sub" style="margin-top:4px;">— <?= e($tsr['motto_author']) ?></div>
  </div>
  <?php endif; ?>

  <p class="small muted" style="margin:8px 0 4px;"><strong>Origins:</strong> <?= e($tsr['founded']) ?></p>
  <p class="small" style="color:var(--text-2); margin-top:4px;"><?= e($tsr['lineage']) ?></p>

  <div class="throw-table-wrap" style="margin-top:16px;">
    <table class="throw-table">
      <thead>
        <tr>
          <th style="width:6%;">#</th>
          <th style="width:26%;">Curriculum Level</th>
          <th style="width:18%;">Kanji</th>
          <th>Japanese Breakdown, English &amp; Classical Scope</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($tsr['levels'] as $lvl): ?>
        <tr>
          <td class="bold muted"><?= e($lvl['num']) ?></td>
          <td>
            <div class="bold" style="color:var(--accent);"><?= e($lvl['title']) ?></div>
            <div class="muted small"><?= e($lvl['romaji']) ?></div>
          </td>
          <td class="kanji-col"><?= e($lvl['kanji']) ?></td>
          <td>
            <div class="bold small"><?= e($lvl['english']) ?></div>
            <div class="small" style="color:var(--text-2); margin-top:3px;"><?= e($lvl['summary']) ?></div>
            <div class="muted" style="font-size:12.5px; margin-top:4px;"><em>Classical forms:</em> <?= e($lvl['examples']) ?></div>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Kappō (Traditional Resuscitation Arts) -->
<?php if (!empty($kappo)): ?>
<div class="panel" id="kappo-historical">
  <div style="display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:10px;">
    <div>
      <div class="eyebrow" style="margin-bottom:4px;"><?= e($kappo['discipline'] ?? 'Kodokan Judo') ?> · Counterpart to Sappō (殺法)</div>
      <h2 style="margin:0;"><?= e($kappo['category'] ?? 'Kappō (活法)') ?> — Traditional Resuscitation Arts</h2>
    </div>
    <span class="kanji-title" style="font-size:22px;">活法</span>
  </div>

  <p class="small" style="color:var(--text-2); margin-top:10px;">
    <strong>Historical Context:</strong> <?= e($kappo['historical_context'] ?? '') ?>
  </p>
  <p class="small" style="color:var(--text-2); margin-top:6px;">
    <strong>Status in Modern Judo:</strong> <?= e($kappo['status_in_modern_judo'] ?? '') ?>
  </p>

  <?php if (!empty($kappo['major_historical_classifications'])): ?>
  <div class="throw-table-wrap" style="margin-top:14px;">
    <table class="throw-table">
      <thead>
        <tr>
          <th style="width:24%;">Method Group (Rōmaji)</th>
          <th style="width:16%;">Kanji</th>
          <th>Historical Description</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($kappo['major_historical_classifications'] as $cls): ?>
        <tr>
          <td class="bold" style="color:var(--accent);"><?= e($cls['method_group']) ?></td>
          <td class="kanji-col"><?= e($cls['kanji']) ?></td>
          <td><?= e($cls['description']) ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php endif; ?>

  <?php if (!empty($kappo['safety_note'])): ?>
  <div class="callout" style="margin-top:16px; border-left-color:var(--err); background:var(--err-bg); color:var(--err);">
    <strong>⚠️ Medical &amp; Safety Notice:</strong> <?= e($kappo['safety_note']) ?>
  </div>
  <?php endif; ?>
</div>
<?php endif; ?>

<!-- Tenshin Shoden Katori Shinto-ryu -->
<div class="panel" id="katori-shinto-ryu">
  <div style="display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:10px;">
    <div>
      <div class="eyebrow" style="margin-bottom:4px;">Comprehensive Classical Martial Tradition · 総合武術</div>
      <h2 style="margin:0;"><?= e($katori['name']) ?></h2>
    </div>
    <span class="kanji-title" style="font-size:22px;"><?= e($katori['kanji']) ?></span>
  </div>

  <?php if (!empty($katori['motto_kanji'])): ?>
  <div class="motto-card motto-fukuda" style="margin:14px 0 16px;">
    <div style="display:flex; align-items:baseline; gap:14px; flex-wrap:wrap;">
      <div class="motto-kanji" style="font-size:32px; margin-bottom:2px;"><?= e($katori['motto_kanji']) ?></div>
      <div class="motto-romaji" style="text-transform:none; letter-spacing:0.02em; font-size:14px;"><?= e($katori['motto_kanji_note']) ?></div>
    </div>
    <div class="motto-trans" style="font-size:16px; margin-top:8px;"><?= e($katori['motto_quote']) ?></div>
    <div class="motto-sub" style="margin-top:4px;">— <?= e($katori['motto_author']) ?></div>
  </div>
  <?php endif; ?>

  <p class="small muted" style="margin:8px 0 4px;"><strong>Origins:</strong> <?= e($katori['founded']) ?></p>
  <p class="small" style="color:var(--text-2); margin-top:4px;"><?= e($katori['lineage']) ?></p>

  <div class="throw-table-wrap" style="margin-top:16px;">
    <table class="throw-table">
      <thead>
        <tr>
          <th style="width:5%;">#</th>
          <th style="width:20%;">Discipline (Rōmaji)</th>
          <th style="width:14%;">Kanji</th>
          <th style="width:22%;">English Translation</th>
          <th>Classical Scope &amp; Curriculum</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($katori['disciplines'] as $idx => $d): ?>
        <tr>
          <td class="muted bold"><?= $idx + 1 ?></td>
          <td class="bold" style="color:var(--accent);"><?= e($d['romaji']) ?></td>
          <td class="kanji-col"><?= e($d['kanji']) ?></td>
          <td class="bold small"><?= e($d['english']) ?></td>
          <td class="small" style="color:var(--text-2);"><?= e($d['desc']) ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
