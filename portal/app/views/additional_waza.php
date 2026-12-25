<?php
/** @var array $user @var array $additionalWaza @var array $tachiToNewaza @var array $atemiWaza @var array $kappo */
$atemiMeta = $atemiWaza['metadata'] ?? [];
$atemiBranches = $atemiWaza['atemi_waza'] ?? [];
$kyushoData = $atemiWaza['kyusho'] ?? [];
?>

<div class="crumbs">
  <a href="<?= e(url('/')) ?>"><?= e(term('nav_curriculum')) ?></a> &nbsp;/&nbsp; Additional Waza (連絡技 · 返し技 · 移行 · 当て身技 · 活法)
</div>

<div class="mod-head">
  <div class="eyebrow">Tactical Combinations, Counters, Transitions, Striking &amp; Resuscitation</div>
  <h1>Additional Waza — Renraku, Kaeshi, Transitions, Atemi-Waza &amp; Kappō</h1>
  <p class="lede">
    Action-reaction combinations (<strong>Renraku-Waza · 連絡技</strong>) into and out of each Gokyo throw,
    counter-techniques (<strong>Kaeshi-Waza · 返し技</strong>) against each Gokyo and resulting in each Gokyo,
    <strong>Transitions from Tachi-Waza to Ne-Waza (立技から寝技への移行)</strong>,
    Kodokan striking &amp; vital points (<strong>Atemi-Waza &amp; Kyūsho · 当て身技・急所</strong>), and
    traditional resuscitation arts (<strong>Kappō · 活法</strong>).
  </p>
  <div class="tab-pills">
    <a href="#renraku-into" class="tab-pill active">Renraku: Into Each Gokyo</a>
    <a href="#renraku-out" class="tab-pill">Renraku: Out of Each Gokyo</a>
    <a href="#kaeshi-against" class="tab-pill">Kaeshi: Against Each Gokyo</a>
    <a href="#kaeshi-resulting" class="tab-pill">Kaeshi: Resulting Each Gokyo</a>
    <a href="#tachi-to-newaza" class="tab-pill">Tachi &rarr; Ne-Waza Transitions</a>
    <a href="#atemi-waza" class="tab-pill">Atemi-Waza &amp; Kyūsho (当て身技・急所)</a>
    <a href="#kappo" class="tab-pill">Kappō (活法)</a>
  </div>
</div>

<!-- 1. Renraku-Waza: Into Each Gokyo -->
<div class="panel" id="renraku-into">
  <h2>Renraku-Waza (連絡技) — Combinations <em>Into</em> Each of the Gokyo</h2>
  <p class="intro small">Setup attack → follow-up transition flowing <strong>into</strong> each of the 40 Gokyo throws (Dai-Ikkyo through Dai-Gokyo).</p>
  <?php foreach ($additionalWaza as $grp): ?>
    <h3 style="margin-top:18px; color:var(--accent);"><?= e($grp['name']) ?> <span class="badge"><?= e($grp['grade']) ?></span></h3>
    <div class="throw-table-wrap">
      <table class="throw-table">
        <thead>
          <tr>
            <th style="width:22%;">Target Gokyo Throw</th>
            <th style="width:12%;">Kanji</th>
            <th>Combination Setup <em>Into</em> This Throw (連絡技)</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($grp['rows'] as $r): ?>
          <tr>
            <td class="bold"><?= e($r['throw']) ?></td>
            <td class="kanji-col"><?= e($r['kanji']) ?></td>
            <td><?= e($r['renraku_into']) ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endforeach; ?>
</div>

<!-- 2. Renraku-Waza: Out of Each Gokyo -->
<div class="panel" id="renraku-out">
  <h2>Renraku-Waza (連絡技) — Combinations <em>Out of</em> Each of the Gokyo</h2>
  <p class="intro small">Initiating with the Gokyo throw → chaining smoothly <strong>out of</strong> it when Uke blocks, steps over, or shifts weight.</p>
  <?php foreach ($additionalWaza as $grp): ?>
    <h3 style="margin-top:18px; color:var(--accent);"><?= e($grp['name']) ?> <span class="badge"><?= e($grp['grade']) ?></span></h3>
    <div class="throw-table-wrap">
      <table class="throw-table">
        <thead>
          <tr>
            <th style="width:22%;">Opening Gokyo Throw</th>
            <th style="width:12%;">Kanji</th>
            <th>Follow-Up Attack <em>Out Of</em> This Throw (連絡技)</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($grp['rows'] as $r): ?>
          <tr>
            <td class="bold"><?= e($r['throw']) ?></td>
            <td class="kanji-col"><?= e($r['kanji']) ?></td>
            <td><?= e($r['renraku_out']) ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endforeach; ?>
</div>

<!-- 3. Kaeshi-Waza: Against Each Gokyo -->
<div class="panel" id="kaeshi-against">
  <h2>Kaeshi-Waza (返し技) — Counters <em>Against</em> Each Gokyo</h2>
  <p class="intro small">Defensive timing reversals (<em>Go-no-sen · 後の先</em>) executed <strong>against</strong> an opponent attacking with each Gokyo throw.</p>
  <?php foreach ($additionalWaza as $grp): ?>
    <h3 style="margin-top:18px; color:var(--accent);"><?= e($grp['name']) ?> <span class="badge"><?= e($grp['grade']) ?></span></h3>
    <div class="throw-table-wrap">
      <table class="throw-table">
        <thead>
          <tr>
            <th style="width:22%;">Opponent's Gokyo Attack</th>
            <th style="width:12%;">Kanji</th>
            <th>Counter Technique <em>Against</em> It (返し技)</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($grp['rows'] as $r): ?>
          <tr>
            <td class="bold"><?= e($r['throw']) ?></td>
            <td class="kanji-col"><?= e($r['kanji']) ?></td>
            <td><?= e($r['kaeshi_against']) ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endforeach; ?>
</div>

<!-- 4. Kaeshi-Waza: Resulting Each Gokyo Against Any -->
<div class="panel" id="kaeshi-resulting">
  <h2>Kaeshi-Waza (返し技) — <em>Resulting</em> in Each Gokyo Against Any Attack</h2>
  <p class="intro small">Incoming opponent attacks that can be countered directly <strong>with</strong> each Gokyo throw as the resulting counter.</p>
  <?php foreach ($additionalWaza as $grp): ?>
    <h3 style="margin-top:18px; color:var(--accent);"><?= e($grp['name']) ?> <span class="badge"><?= e($grp['grade']) ?></span></h3>
    <div class="throw-table-wrap">
      <table class="throw-table">
        <thead>
          <tr>
            <th style="width:22%;">Resulting Counter (Gokyo)</th>
            <th style="width:12%;">Kanji</th>
            <th>Incoming Opponent Attack(s) Countered</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($grp['rows'] as $r): ?>
          <tr>
            <td class="bold"><?= e($r['throw']) ?></td>
            <td class="kanji-col"><?= e($r['kanji']) ?></td>
            <td><?= e($r['kaeshi_resulting']) ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endforeach; ?>
</div>

<!-- 4b. Transitions from Tachi-Waza to Ne-Waza -->
<?php if (!empty($tachiToNewaza)): ?>
<div class="panel" id="tachi-to-newaza">
  <div style="display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:10px;">
    <div>
      <div class="eyebrow" style="margin-bottom:4px;">立技から寝技への移行 · Nage-kara-Ne-Waza</div>
      <h2 style="margin:0;">Transitions from Tachi-Waza to Ne-Waza</h2>
    </div>
    <span class="badge">Standing &rarr; Ground Continuity</span>
  </div>
  <p class="intro small" style="margin-top:8px;">
    Seamless follow-through from standing throwing attacks (or defended/failed throw entries) directly into pins (<em>Osaekomi-waza</em>),
    strangles (<em>Shime-waza</em>), and armlocks (<em>Kansetsu-waza</em>) without pausing on the mat.
  </p>

  <?php foreach ($tachiToNewaza as $grp): ?>
    <h3 style="margin-top:18px; color:var(--accent);"><?= e($grp['category']) ?></h3>
    <div class="throw-table-wrap">
      <table class="throw-table">
        <thead>
          <tr>
            <th style="width:28%;">Standing Entry (Tachi-Waza)</th>
            <th style="width:28%;">Direct Ground Follow-Up (Ne-Waza)</th>
            <th>Transition Mechanics &amp; Cues</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($grp['items'] as $item): ?>
          <tr>
            <td class="bold"><?= e($item['entry']) ?></td>
            <td class="bold" style="color:var(--accent-mid);"><?= e($item['transition']) ?></td>
            <td class="muted small"><?= e($item['notes']) ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endforeach; ?>
</div>
<?php endif; ?>

<!-- 5. Atemi-Waza & Kyūsho (Illustrated Kodokan Judo, 1955) -->
<div class="panel highlight-panel" id="atemi-waza">
  <div style="display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:10px;">
    <div>
      <div class="eyebrow" style="margin-bottom:4px;"><?= e($atemiMeta['source'] ?? 'Illustrated Kodokan Judo (Kodansha, 1955)') ?></div>
      <h2 style="margin:0;"><?= e($atemiMeta['syllabus_module'] ?? 'Atemi-waza & Kyusho') ?> (<?= e($atemiMeta['kanji_title'] ?? '当て身技・急所') ?>)</h2>
    </div>
    <span class="badge">
      <?= count($atemiBranches['ude_ate']['techniques'] ?? []) ?> Ude-ate ·
      <?= count($atemiBranches['ashi_ate']['techniques'] ?? []) ?> Ashi-ate ·
      <?= count($kyushoData['points'] ?? []) ?> Kyūsho
    </span>
  </div>
  <p class="intro small" style="margin-top:8px;">
    Preserved in Kodokan Kata (<em>Kime-no-Kata</em>, <em>Kodokan Goshin-jutsu</em>, <em>Jū-no-Kata</em>, and <em>Seiryoku-Zen'yō-Kokumin-Taiiku</em>)
    for self-defense and martial completeness. Strictly prohibited in randori and shiai competition.
  </p>

  <?php foreach (['ude_ate', 'ashi_ate'] as $branchKey):
    if (empty($atemiBranches[$branchKey])) continue;
    $branch = $atemiBranches[$branchKey];
    $branchLabel = ($branchKey === 'ude_ate') ? 'Ude-ate' : 'Ashi-ate';
  ?>
    <h3 style="margin-top:20px; color:var(--accent);">
      <?= e($branchLabel) ?> (<?= e($branch['japanese'] ?? '') ?>) — <?= e($branch['english'] ?? '') ?>
      <span class="badge" style="margin-left:6px;"><?= count($branch['techniques'] ?? []) ?></span>
    </h3>
    <div class="throw-table-wrap">
      <table class="throw-table">
        <thead>
          <tr>
            <th style="width:6%;">#</th>
            <th style="width:28%;">Technique (Rōmaji)</th>
            <th style="width:20%;">Kanji</th>
            <th>English Description</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($branch['techniques'] ?? [] as $idx => $it): ?>
          <tr>
            <td class="muted bold"><?= $idx + 1 ?></td>
            <td class="bold"><?= e($it['romaji']) ?></td>
            <td class="kanji-col"><?= e($it['kanji']) ?></td>
            <td><?= e($it['english']) ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endforeach; ?>

  <?php if (!empty($kyushoData['points'])): ?>
  <h3 style="margin-top:26px; color:var(--accent);">
    Kyūsho (<?= e($kyushoData['japanese'] ?? '急所') ?>) — <?= e($kyushoData['english'] ?? 'Vital Points') ?>
    <span class="badge" style="margin-left:6px;"><?= count($kyushoData['points']) ?> Points</span>
  </h3>
  <div class="throw-table-wrap">
    <table class="throw-table">
      <thead>
        <tr>
          <th style="width:6%;">#</th>
          <th style="width:26%;">Vital Point (Rōmaji)</th>
          <th style="width:20%;">Kanji</th>
          <th>Anatomical Location</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($kyushoData['points'] as $idx => $k): ?>
        <tr>
          <td class="muted bold"><?= $idx + 1 ?></td>
          <td class="bold" style="color:var(--accent);"><?= e($k['romaji']) ?></td>
          <td class="kanji-col"><?= e($k['kanji']) ?></td>
          <td><?= e($k['location']) ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php endif; ?>
</div>

<!-- 6. Kappō (Traditional Resuscitation & Restoration Arts) -->
<?php if (!empty($kappo)): ?>
<div class="panel" id="kappo">
  <div style="display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:10px;">
    <div>
      <div class="eyebrow" style="margin-bottom:4px;"><?= e($kappo['discipline'] ?? 'Kodokan Judo') ?> · Traditional Restoration Arts</div>
      <h2 style="margin:0;"><?= e($kappo['category'] ?? 'Kappō (活法)') ?></h2>
    </div>
    <span class="kanji-title" style="font-size:22px;">活法</span>
  </div>

  <?php if (!empty($kappo['historical_context'])): ?>
    <p class="small" style="color:var(--text-2); margin-top:10px;">
      <strong>Historical Context:</strong> <?= e($kappo['historical_context']) ?>
    </p>
  <?php endif; ?>

  <?php if (!empty($kappo['status_in_modern_judo'])): ?>
    <p class="small" style="color:var(--text-2); margin-top:6px;">
      <strong>Status in Modern Judo:</strong> <?= e($kappo['status_in_modern_judo']) ?>
    </p>
  <?php endif; ?>

  <?php if (!empty($kappo['major_historical_classifications'])): ?>
  <h3 style="margin-top:18px; color:var(--accent);">Major Historical Classifications</h3>
  <div class="throw-table-wrap">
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
