<?php
/** @var array $user @var array $newaza */
?>

<div class="crumbs">
  <a href="<?= e(url('/')) ?>"><?= e(term('nav_curriculum')) ?></a> &nbsp;/&nbsp; Ne-Waza (寝技)
</div>

<div class="mod-head">
  <div class="eyebrow">Groundwork Transitions &amp; Control</div>
  <h1>Ne-Waza — Passing Guard, Guard &amp; Sweeps, Roll Overs &amp; Kinshi-Waza</h1>
  <p class="lede">
    Practical mat-work transitions complementing <a href="<?= e(url('/katame')) ?>">Katame-Waza (Pins, Strangles &amp; Armlocks)</a>:
    moving past the legs (<em>Ashi-Nuki / Gādo Pasu</em>), guard positions &amp; sweeps, turning over defensive turtle or prone opponents (<em>Kame-Tori / Hikkuri-Kaeshi</em>),
    and historical prohibited groundwork awareness (<em>Kinshi-Waza</em>).
    Where formal Kodokan taxonomy does not define a canonical name, standard/common dojo Japanese terminology is used.
  </p>
  <div class="tab-pills">
    <a href="#guard-passing" class="tab-pill active">Passing Guard · 足抜き / ガードパス</a>
    <a href="#guard-sweeps" class="tab-pill">Guard &amp; Sweeps · 引き込み・返し</a>
    <a href="#roll-overs" class="tab-pill">Roll Overs &amp; Turnovers · 亀取り / 返し</a>
    <a href="#newaza-kinshi" class="tab-pill">Kinshi-Waza · 禁止技 (Historical)</a>
    <a href="<?= e(url('/katame')) ?>" class="tab-pill">Katame-Waza Pins, Chokes &amp; Locks &rarr;</a>
  </div>
</div>

<!-- Passing Guard -->
<?php $gp = $newaza['guard_passing']; ?>
<div class="panel" id="guard-passing">
  <div class="panel-head-flex" style="display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:10px; margin-bottom:10px;">
    <div>
      <h2 style="margin:0;"><?= e($gp['title']) ?></h2>
      <div class="small" style="color:var(--accent-mid); margin-top:3px;">
        <span class="kanji-col" style="font-size:15px;"><?= e($gp['japanese']) ?></span> · <strong><?= e($gp['romaji']) ?></strong>
      </div>
    </div>
    <span class="badge"><?= count($gp['items']) ?> Core Drills</span>
  </div>
  <p class="small muted" style="margin-top:0;"><?= e($gp['note']) ?></p>

  <div class="throw-table-wrap">
    <table class="throw-table">
      <thead>
        <tr>
          <th>Japanese (Common / Standard)</th>
          <th>Kanji / Kana</th>
          <th>English Name</th>
          <th>Key Mechanics &amp; Transition</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($gp['items'] as $item): ?>
        <tr>
          <td class="bold"><?= e($item['romaji']) ?></td>
          <td class="kanji-col"><?= e($item['kanji']) ?></td>
          <td class="bold"><?= e($item['english']) ?></td>
          <td class="muted small"><?= e($item['desc']) ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Guard & Sweeps -->
<?php $gs = $newaza['guard_and_sweeps']; ?>
<div class="panel" id="guard-sweeps">
  <div class="panel-head-flex" style="display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:10px; margin-bottom:10px;">
    <div>
      <h2 style="margin:0;"><?= e($gs['title']) ?></h2>
      <div class="small" style="color:var(--accent-mid); margin-top:3px;">
        <span class="kanji-col" style="font-size:15px;"><?= e($gs['japanese']) ?></span> · <strong><?= e($gs['romaji']) ?></strong>
      </div>
    </div>
    <div style="display:flex; gap:8px; align-items:center; flex-wrap:wrap;">
      <span class="badge"><?= count($gs['items']) ?> Guard Techniques</span>
      <?php if (!empty($gs['video_url'])): ?>
        <a href="<?= e($gs['video_url']) ?>" target="_blank" rel="noopener" class="btn-sm">▶ Chadi YouTube Reference ↗</a>
      <?php endif; ?>
    </div>
  </div>
  <p class="small muted" style="margin-top:0;"><?= e($gs['note']) ?></p>

  <div class="throw-table-wrap">
    <table class="throw-table">
      <thead>
        <tr>
          <th>Japanese (Common / Standard)</th>
          <th>Kanji / Kana</th>
          <th>English Name</th>
          <th>Key Mechanics &amp; Rules Note</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($gs['items'] as $item): ?>
        <tr>
          <td class="bold"><?= e($item['romaji']) ?></td>
          <td class="kanji-col"><?= e($item['kanji']) ?></td>
          <td class="bold"><?= e($item['english']) ?></td>
          <td class="muted small"><?= e($item['desc']) ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Kinshi-Waza (Prohibited & Historical Groundwork) -->
<?php $kw = $newaza['kinshi_waza']; ?>
<div class="panel" id="newaza-kinshi" style="border-left:4px solid var(--err);">
  <div class="panel-head-flex" style="display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:10px; margin-bottom:10px;">
    <div>
      <h2 style="margin:0; color:var(--err);"><?= e($kw['title']) ?></h2>
      <div class="small" style="color:var(--accent-mid); margin-top:3px;">
        <span class="kanji-col" style="font-size:15px;"><?= e($kw['japanese']) ?></span> · <strong><?= e($kw['romaji']) ?></strong>
      </div>
    </div>
    <span class="badge" style="background:var(--err); color:#fff;">Banned in Shiai &amp; Randori</span>
  </div>
  <div class="callout" style="margin-top:0; margin-bottom:12px; border-left:3px solid var(--err); background:var(--err-bg);">
    <p class="small" style="margin:0;"><?= e($kw['note']) ?></p>
  </div>

  <div class="throw-table-wrap">
    <table class="throw-table">
      <thead>
        <tr>
          <th>Japanese Name</th>
          <th>Kanji</th>
          <th>English Name</th>
          <th>Historical Context &amp; Safety Reason for Ban</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($kw['items'] as $item): ?>
        <tr>
          <td class="bold"><?= e($item['romaji']) ?></td>
          <td class="kanji-col"><?= e($item['kanji']) ?></td>
          <td class="bold"><?= e($item['english']) ?></td>
          <td class="muted small"><?= e($item['desc']) ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Roll Overs / Turnovers -->
<?php $ro = $newaza['roll_overs']; ?>
<div class="panel" id="roll-overs">
  <div class="panel-head-flex" style="display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:10px; margin-bottom:10px;">
    <div>
      <h2 style="margin:0;"><?= e($ro['title']) ?></h2>
      <div class="small" style="color:var(--accent-mid); margin-top:3px;">
        <span class="kanji-col" style="font-size:15px;"><?= e($ro['japanese']) ?></span> · <strong><?= e($ro['romaji']) ?></strong>
      </div>
    </div>
    <span class="badge"><?= count($ro['items']) ?> Core Turnovers</span>
  </div>
  <p class="small muted" style="margin-top:0;"><?= e($ro['note']) ?></p>

  <div class="throw-table-wrap">
    <table class="throw-table">
      <thead>
        <tr>
          <th>Japanese (Common / Standard)</th>
          <th>Kanji / Kana</th>
          <th>English Name</th>
          <th>Key Mechanics &amp; Follow-Up</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($ro['items'] as $item): ?>
        <tr>
          <td class="bold"><?= e($item['romaji']) ?></td>
          <td class="kanji-col"><?= e($item['kanji']) ?></td>
          <td class="bold"><?= e($item['english']) ?></td>
          <td class="muted small"><?= e($item['desc']) ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Guard & Sweeps -->
<?php $gs = $newaza['guard_and_sweeps']; ?>
<div class="panel" id="guard-sweeps">
  <div class="panel-head-flex" style="display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:10px; margin-bottom:10px;">
    <div>
      <h2 style="margin:0;"><?= e($gs['title']) ?></h2>
      <div class="small" style="color:var(--accent-mid); margin-top:3px;">
        <span class="kanji-col" style="font-size:15px;"><?= e($gs['japanese']) ?></span> · <strong><?= e($gs['romaji']) ?></strong>
      </div>
    </div>
    <div style="display:flex; gap:8px; align-items:center; flex-wrap:wrap;">
      <span class="badge"><?= count($gs['items']) ?> Guard Techniques</span>
      <?php if (!empty($gs['video_url'])): ?>
        <a href="<?= e($gs['video_url']) ?>" target="_blank" rel="noopener" class="btn-sm">▶ Chadi YouTube Reference ↗</a>
      <?php endif; ?>
    </div>
  </div>
  <p class="small muted" style="margin-top:0;"><?= e($gs['note']) ?></p>

  <div class="throw-table-wrap">
    <table class="throw-table">
      <thead>
        <tr>
          <th>Japanese (Common / Standard)</th>
          <th>Kanji / Kana</th>
          <th>English Name</th>
          <th>Key Mechanics &amp; Rules Note</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($gs['items'] as $item): ?>
        <tr>
          <td class="bold"><?= e($item['romaji']) ?></td>
          <td class="kanji-col"><?= e($item['kanji']) ?></td>
          <td class="bold"><?= e($item['english']) ?></td>
          <td class="muted small"><?= e($item['desc']) ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Kinshi-Waza (Prohibited & Historical Groundwork) -->
<?php $kw = $newaza['kinshi_waza']; ?>
<div class="panel" id="newaza-kinshi" style="border-left:4px solid var(--err);">
  <div class="panel-head-flex" style="display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:10px; margin-bottom:10px;">
    <div>
      <h2 style="margin:0; color:var(--err);"><?= e($kw['title']) ?></h2>
      <div class="small" style="color:var(--accent-mid); margin-top:3px;">
        <span class="kanji-col" style="font-size:15px;"><?= e($kw['japanese']) ?></span> · <strong><?= e($kw['romaji']) ?></strong>
      </div>
    </div>
    <span class="badge" style="background:var(--err); color:#fff;">Banned in Shiai &amp; Randori</span>
  </div>
  <div class="callout" style="margin-top:0; margin-bottom:12px; border-left:3px solid var(--err); background:var(--err-bg);">
    <p class="small" style="margin:0;"><?= e($kw['note']) ?></p>
  </div>

  <div class="throw-table-wrap">
    <table class="throw-table">
      <thead>
        <tr>
          <th>Japanese Name</th>
          <th>Kanji</th>
          <th>English Name</th>
          <th>Historical Context &amp; Safety Reason for Ban</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($kw['items'] as $item): ?>
        <tr>
          <td class="bold"><?= e($item['romaji']) ?></td>
          <td class="kanji-col"><?= e($item['kanji']) ?></td>
          <td class="bold"><?= e($item['english']) ?></td>
          <td class="muted small"><?= e($item['desc']) ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
