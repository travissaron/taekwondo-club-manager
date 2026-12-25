<?php
/**
 * @var array $user
 * @var array $targetUser
 * @var array $logs
 * @var array $trainStats
 * @var array $perfSummary
 * @var array $weeklyWorkload
 * @var ?float $latestWeight
 * @var array $weightClasses
 * @var array $exercisePresets
 * @var array $strengthTemplates
 * @var array $metricPresets
 */
$isOther = ((int)$targetUser['id'] !== (int)$user['id']);
$qSuffix = $isOther ? '?user_id=' . (int)$targetUser['id'] : '';
$activityTypes = [
    'Dojang Class',
    'Kyorugi / Sparring',
    'Poomsae Practice',
    'Weights / Strength & Conditioning',
    'Plyometrics &amp; Kicking Power',
    'Running / Cardio / Roadwork',
    'Mobility / Stretching / Recovery',
    'Breaking / Padwork Session',
    'Grading Seminar / Coaching Clinic',
];

$lw = $perfSummary['latest_weight'] ?? null;
$wDelta = $perfSummary['weight_delta_kg'] ?? null;
$targetClass = $perfSummary['target_weight_class'] ?? '';
$classLimitKg = $perfSummary['class_limit_kg'] ?? null;
$classDelta = $perfSummary['class_delta_kg'] ?? null;
$peakRel = $perfSummary['peak_relative_strength'] ?? null;
$bestMetrics = $perfSummary['best_metrics'] ?? [];
$recentMetrics = $perfSummary['recent_metrics'] ?? [];
$weightHistory = $perfSummary['weight_history'] ?? [];
$weeklyWorkload = $weeklyWorkload ?? [];
$strengthTemplates = $strengthTemplates ?? [];
?>

<div class="crumbs">
  <?php if ($isOther): ?>
    <a href="<?= e(url('/admin')) ?>"><?= e(term('nav_instructor_portal')) ?></a> &nbsp;/&nbsp;
    <a href="<?= e(url('/admin/student/' . $targetUser['id'])) ?>"><?= e($targetUser['name']) ?></a> &nbsp;/&nbsp; Training &amp; Performance Log
  <?php else: ?>
    <a href="<?= e(url('/')) ?>"><?= e(term('nav_curriculum')) ?></a> &nbsp;/&nbsp; Training, Strength &amp; Performance Log
  <?php endif; ?>
</div>

<div class="mod-head">
  <div class="eyebrow">Dojang Training, Strength Load &amp; Performance Characteristics</div>
  <h1>Training &amp; Performance Log — <?= e($targetUser['name']) ?></h1>
  <p class="lede">
    Track dojo mat hours, body weight trends, strength session loads (sets &times; reps &times; kg &amp; tonnage),
    session RPE workload, and weight-normalized performance characteristics (<code>&times; BW</code>).
  </p>

  <div class="user-status-strip">
    <div class="status-item">
      <span class="muted small">Current Weight &amp; Class</span>
      <strong>
        <?php if ($lw): ?>
          <?= e(number_format((float)$lw['weight_kg'], 1)) ?> kg
          <?php if ($wDelta !== null && abs($wDelta) >= 0.05): ?>
            <span class="small muted" style="font-weight:500;">(<?= $wDelta > 0 ? '+' : '' ?><?= e(number_format($wDelta, 1)) ?>)</span>
          <?php endif; ?>
        <?php else: ?>
          <span class="muted">Not recorded</span>
        <?php endif; ?>
      </strong>
      <?php if ($targetClass !== ''): ?>
        <span class="small muted">
          Target: <strong><?= e($targetClass) ?></strong>
          <?php if ($classDelta !== null): ?>
            · <span style="font-weight:700; color:<?= $classDelta <= 0 ? 'var(--ok)' : 'var(--warn)' ?>;">
              <?= $classDelta > 0 ? '+' . number_format($classDelta, 1) . ' kg over' : number_format(abs($classDelta), 1) . ' kg under' ?>
            </span>
          <?php endif; ?>
        </span>
      <?php endif; ?>
    </div>

    <div class="status-item">
      <span class="muted small">Sessions &amp; Mat Time</span>
      <strong><?= (int)$trainStats['total_sessions'] ?> sessions · <?= $trainStats['total_hours'] ?> hrs</strong>
      <span class="small muted">Mat: <?= (int)$trainStats['mat_sessions'] ?> · S&amp;C/Cond: <?= (int)$trainStats['conditioning_sessions'] ?></span>
    </div>

    <div class="status-item">
      <span class="muted small">7-Day Workload &amp; Tonnage</span>
      <strong>
        <?= (int)($trainStats['load_au_7d'] ?? 0) ?> AU
        <?php if (($trainStats['volume_load_7d_kg'] ?? 0) > 0): ?>
          · <?= e(number_format((float)$trainStats['volume_load_7d_kg'], 0)) ?> kg
        <?php endif; ?>
      </strong>
      <span class="small muted">
        28d: <?= (int)($trainStats['load_au_28d'] ?? 0) ?> AU
        <?php if (($trainStats['total_volume_load_kg'] ?? 0) > 0): ?>
          · All-time vol: <?= e(number_format((float)$trainStats['total_volume_load_kg'], 0)) ?> kg
        <?php endif; ?>
      </span>
    </div>

    <div class="status-item">
      <span class="muted small">Peak Relative Strength</span>
      <strong>
        <?php if ($peakRel): ?>
          <?= e(number_format((float)$peakRel['relative_to_bw'], 2)) ?>&times; BW
        <?php else: ?>
          <span class="muted">—</span>
        <?php endif; ?>
      </strong>
      <?php if ($peakRel): ?>
        <span class="small muted">
          <?= e($peakRel['metric_name']) ?> (<?= $peakRel['includes_bw'] ? '+' : '' ?><?= e(number_format((float)$peakRel['value'], 1)) ?> <?= e($peakRel['unit']) ?>)
        </span>
      <?php else: ?>
        <span class="small muted">Log strength load + weight</span>
      <?php endif; ?>
    </div>
  </div>
</div>

<div class="two-col">
  <div>
    <!-- Performance Characteristics & Weight Readiness Panel -->
    <div class="panel">
      <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:12px;">
        <div>
          <h2 style="margin:0;">Performance Characteristics &amp; Weight Profile</h2>
          <span class="small muted">Strength &amp; athletic benchmarks normalized to your body weight (<code>&times; BW</code>)</span>
        </div>
        <form method="post" action="<?= e(url('/training' . $qSuffix)) ?>" style="display:flex; gap:6px; align-items:center; flex-wrap:wrap;">
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="update_weight_target">
          <select name="target_weight_class" class="select-box" style="padding:6px 10px; font-size:13px;" aria-label="Target Weight Class">
            <?php foreach ($weightClasses as $wk => $wl): ?>
              <option value="<?= e($wk) ?>" <?= ($targetClass === $wk) ? 'selected' : '' ?>><?= e($wl) ?></option>
            <?php endforeach; ?>
          </select>
          <input type="number" name="current_weight_kg" step="0.1" min="15" max="300" placeholder="Weigh-in (kg)" style="width:118px; padding:6px 10px; font-size:13px;">
          <button type="submit" class="btn-sm">Save Target</button>
        </form>
      </div>

      <?php
        $chronWeights = array_reverse(array_slice($weightHistory, 0, 16));
        $hasWorkloadData = false;
        $maxAu = 0;
        $maxVol = 0.0;
        foreach ($weeklyWorkload as $ww) {
            if ((int)$ww['load_au'] > 0 || (float)$ww['volume_load_kg'] > 0 || (int)$ww['sessions'] > 0) {
                $hasWorkloadData = true;
            }
            if ((int)$ww['load_au'] > $maxAu) $maxAu = (int)$ww['load_au'];
            if ((float)$ww['volume_load_kg'] > $maxVol) $maxVol = (float)$ww['volume_load_kg'];
        }
      ?>
      <?php if (!empty($chronWeights) || $hasWorkloadData): ?>
        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(250px, 1fr)); gap:12px; margin-bottom:14px;">
          <?php if (!empty($chronWeights)):
            $wVals = array_map(static fn($x) => (float)$x['weight_kg'], $chronWeights);
            $minW = min($wVals);
            $maxW = max($wVals);
            if ($classLimitKg !== null) {
                $minW = min($minW, $classLimitKg);
                $maxW = max($maxW, $classLimitKg);
            }
            $padW = max(1.0, ($maxW - $minW) * 0.2);
            $yMin = $minW - $padW;
            $yMax = $maxW + $padW;
            $svgW = 300;
            $svgH = 88;
            $padX = 14;
            $padY = 12;
            $plotW = $svgW - 2 * $padX;
            $plotH = $svgH - 2 * $padY;
            $nPts = count($chronWeights);
            $pts = [];
            foreach ($chronWeights as $idx => $cw) {
                $x = ($nPts === 1) ? ($svgW / 2) : ($padX + ($idx / ($nPts - 1)) * $plotW);
                $y = $padY + (1 - (((float)$cw['weight_kg'] - $yMin) / max(0.1, $yMax - $yMin))) * $plotH;
                $pts[] = ['x' => round($x, 1), 'y' => round($y, 1), 'w' => (float)$cw['weight_kg'], 'd' => $cw['date'], 's' => $cw['source']];
            }
            $polyPts = implode(' ', array_map(static fn($p) => $p['x'] . ',' . $p['y'], $pts));
            $limitY = null;
            if ($classLimitKg !== null) {
                $limitY = round($padY + (1 - (($classLimitKg - $yMin) / max(0.1, $yMax - $yMin))) * $plotH, 1);
            }
          ?>
          <div style="padding:10px 12px; background:var(--surface); border:1px solid var(--border); border-radius:9px;">
            <div style="display:flex; justify-content:space-between; align-items:baseline; gap:6px; margin-bottom:4px;">
              <strong class="small">Weight Trend (<?= count($chronWeights) ?> pts)</strong>
              <span class="small muted">
                <?= e(number_format(min($wVals), 1)) ?>–<?= e(number_format(max($wVals), 1)) ?> kg
                <?= $classLimitKg !== null ? ' · Limit ' . e(number_format($classLimitKg, 0)) . ' kg' : '' ?>
              </span>
            </div>
            <svg viewBox="0 0 <?= $svgW ?> <?= $svgH ?>" width="100%" height="88" role="img" aria-label="Body weight trend sparkline" style="display:block; overflow:visible;">
              <?php if ($limitY !== null): ?>
                <line x1="<?= $padX ?>" y1="<?= $limitY ?>" x2="<?= $svgW - $padX ?>" y2="<?= $limitY ?>" stroke="var(--warn)" stroke-width="1.5" stroke-dasharray="4 3" />
                <text x="<?= $svgW - $padX ?>" y="<?= max(9, $limitY - 3) ?>" text-anchor="end" font-size="9.5" fill="var(--warn)" font-weight="700">-<?= e(number_format($classLimitKg, 0)) ?>kg</text>
              <?php endif; ?>
              <?php if ($nPts > 1): ?>
                <polyline fill="none" stroke="var(--accent)" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" points="<?= e($polyPts) ?>" />
              <?php endif; ?>
              <?php foreach ($pts as $i => $p):
                $isLast = ($i === $nPts - 1);
              ?>
                <circle cx="<?= $p['x'] ?>" cy="<?= $p['y'] ?>" r="<?= $isLast ? '4' : '2.8' ?>" fill="<?= $isLast ? 'var(--ok)' : 'var(--accent)' ?>" stroke="#fff" stroke-width="1.2">
                  <title><?= e($p['d']) ?> · <?= e(number_format($p['w'], 1)) ?> kg (<?= e($p['s']) ?>)</title>
                </circle>
              <?php endforeach; ?>
            </svg>
            <div style="display:flex; justify-content:space-between; font-size:11px; color:var(--text-3); margin-top:2px;">
              <span><?= e($chronWeights[0]['date']) ?></span>
              <span>Latest: <strong style="color:var(--text-1);"><?= e(number_format((float)$chronWeights[$nPts - 1]['weight_kg'], 1)) ?> kg</strong> (<?= e($chronWeights[$nPts - 1]['date']) ?>)</span>
            </div>
          </div>
          <?php endif; ?>

          <?php if ($hasWorkloadData):
            $wSvgW = 300;
            $wSvgH = 88;
            $nWk = count($weeklyWorkload);
            $colW = ($wSvgW - 16) / max(1, $nWk);
            $barMaxH = 56;
            $useAu = ($maxAu > 0);
          ?>
          <div style="padding:10px 12px; background:var(--surface); border:1px solid var(--border); border-radius:9px;">
            <div style="display:flex; justify-content:space-between; align-items:baseline; gap:6px; margin-bottom:4px;">
              <strong class="small">8-Week <?= $useAu ? 'Workload (AU)' : ($maxVol > 0 ? 'Strength Volume (kg)' : 'Mat Hours') ?></strong>
              <span class="small muted">
                <?php if ($maxAu > 0): ?>Peak: <?= $maxAu ?> AU<?php endif; ?>
                <?php if ($maxVol > 0): ?><?= $maxAu > 0 ? ' · ' : '' ?>Peak Vol: <?= e(number_format($maxVol, 0)) ?> kg<?php endif; ?>
              </span>
            </div>
            <svg viewBox="0 0 <?= $wSvgW ?> <?= $wSvgH ?>" width="100%" height="88" role="img" aria-label="8-week training workload chart" style="display:block;">
              <?php foreach ($weeklyWorkload as $idx => $ww):
                $metricVal = $useAu ? (float)$ww['load_au'] : ($maxVol > 0 ? (float)$ww['volume_load_kg'] : (float)$ww['hours']);
                $metricMax = $useAu ? (float)$maxAu : ($maxVol > 0 ? (float)$maxVol : max(1.0, max(array_column($weeklyWorkload, 'hours'))));
                $bh = ($metricMax > 0 && $metricVal > 0) ? max(4, round(($metricVal / $metricMax) * $barMaxH, 1)) : 2;
                $bx = round(8 + $idx * $colW + $colW * 0.18, 1);
                $bw = round($colW * 0.64, 1);
                $by = round(64 - $bh, 1);
                $isCurr = ($idx === $nWk - 1);
              ?>
                <rect x="<?= $bx ?>" y="<?= $by ?>" width="<?= $bw ?>" height="<?= $bh ?>" rx="3" fill="<?= $metricVal > 0 ? ($isCurr ? 'var(--ok)' : 'var(--accent)') : 'var(--border)' ?>">
                  <title>Week of <?= e($ww['label']) ?>: <?= (int)$ww['sessions'] ?> sess · <?= $ww['hours'] ?>h · <?= (int)$ww['load_au'] ?> AU · <?= e(number_format((float)$ww['volume_load_kg'], 0)) ?> kg vol</title>
                </rect>
                <text x="<?= round($bx + $bw / 2, 1) ?>" y="80" text-anchor="middle" font-size="9" fill="var(--text-3)"><?= e($ww['label']) ?></text>
              <?php endforeach; ?>
            </svg>
          </div>
          <?php endif; ?>
        </div>
      <?php endif; ?>

      <?php if (!empty($weightHistory)): ?>
        <div style="margin-bottom:14px; padding:10px 12px; background:var(--surface); border:1px solid var(--border); border-radius:9px;">
          <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:6px; margin-bottom:6px;">
            <strong class="small">Recent Body Weight Weigh-Ins (Competition, Training &amp; Check-Ins)</strong>
            <span class="small muted"><?= count($weightHistory) ?> recorded weigh-in<?= count($weightHistory) === 1 ? '' : 's' ?></span>
          </div>
          <div style="display:flex; gap:8px; flex-wrap:wrap;">
            <?php foreach (array_slice($weightHistory, 0, 8) as $wh): ?>
              <span class="badge" style="background:var(--surface-2); border:1px solid var(--border); color:var(--text-1); font-weight:500;">
                <strong><?= e(number_format((float)$wh['weight_kg'], 1)) ?> kg</strong>
                <span class="muted">· <?= e($wh['date']) ?> · <?= e($wh['source']) ?></span>
              </span>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endif; ?>

      <?php if (empty($bestMetrics)): ?>
        <p class="muted small" style="margin-bottom:0;">
          No strength loads or performance benchmarks recorded yet. Log a <strong>Weights / Strength &amp; Conditioning</strong> session with exercises, or record a benchmark in the <strong>Performance Characteristic</strong> form.
        </p>
      <?php else: ?>
        <div class="throw-table-wrap">
          <table class="throw-table">
            <thead>
              <tr>
                <th>Category</th>
                <th>Characteristic / Exercise</th>
                <th>Best Load / Score</th>
                <th>Relative (&times; BW)</th>
                <th>Latest</th>
                <th>Body Weight</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($bestMetrics as $bm):
                $incBw = !empty($bm['includes_bw']);
                $bestBw = $bm['best_user_weight_kg'];
                $bestEff = ($incBw && $bestBw) ? ($bestBw + $bm['best_value']) : $bm['best_value'];
              ?>
              <tr>
                <td><span class="badge"><?= e($bm['category']) ?></span></td>
                <td class="bold">
                  <?= e($bm['metric_name']) ?>
                  <div class="small muted" style="font-weight:500;"><?= (int)$bm['count'] ?> record<?= (int)$bm['count'] === 1 ? '' : 's' ?></div>
                </td>
                <td class="bold">
                  <?= $incBw ? '+' : '' ?><?= e(number_format((float)$bm['best_value'], ($bm['unit'] === 'kg' ? 1 : 2))) ?> <?= e($bm['unit']) ?>
                  <?php if ($incBw && $bestBw): ?>
                    <div class="small muted" style="font-weight:500;"><?= e(number_format($bestEff, 1)) ?> kg total</div>
                  <?php endif; ?>
                </td>
                <td>
                  <?php if ($bm['best_relative_bw'] !== null): ?>
                    <span class="status done"><?= e(number_format((float)$bm['best_relative_bw'], 2)) ?>&times; BW</span>
                  <?php else: ?>
                    <span class="muted small">—</span>
                  <?php endif; ?>
                </td>
                <td class="small">
                  <strong><?= $incBw ? '+' : '' ?><?= e(number_format((float)$bm['latest_value'], ($bm['unit'] === 'kg' ? 1 : 2))) ?> <?= e($bm['unit']) ?></strong>
                  <div class="muted"><?= e($bm['latest_date']) ?></div>
                </td>
                <td class="small muted">
                  <?= $bm['latest_user_weight_kg'] !== null ? e(number_format((float)$bm['latest_user_weight_kg'], 1)) . ' kg' : '—' ?>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>

        <?php if (!empty($recentMetrics)): ?>
        <details style="margin-top:12px; font-size:13px;">
          <summary class="muted" style="cursor:pointer; font-weight:600;">View Individual Performance &amp; Weigh-In Entries (<?= count($recentMetrics) ?>)</summary>
          <div class="throw-table-wrap" style="margin-top:8px;">
            <table class="throw-table">
              <thead>
                <tr>
                  <th>Date</th>
                  <th>Metric</th>
                  <th>Value</th>
                  <th>User Weight</th>
                  <th>&times; BW</th>
                  <th>Notes</th>
                  <th></th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($recentMetrics as $rm):
                  $rmIncBw = !empty($rm['includes_bw']);
                ?>
                <tr>
                  <td class="small"><?= e($rm['recorded_date']) ?></td>
                  <td><span class="badge" style="font-size:11px;"><?= e($rm['category']) ?></span> <strong><?= e($rm['metric_name']) ?></strong></td>
                  <td class="bold"><?= $rmIncBw ? '+' : '' ?><?= e((string)$rm['value']) ?> <?= e($rm['unit']) ?></td>
                  <td class="small muted"><?= $rm['user_weight_kg'] !== null ? e(number_format((float)$rm['user_weight_kg'], 1)) . ' kg' : '—' ?></td>
                  <td class="small bold" style="color:var(--ok);"><?= $rm['relative_to_bw'] !== null ? e(number_format((float)$rm['relative_to_bw'], 2)) . '×' : '—' ?></td>
                  <td class="small muted"><?= e($rm['notes'] ?? '') ?></td>
                  <td style="white-space:nowrap;">
                    <button type="button" class="link small" title="Edit metric" onclick="var r=document.getElementById('edit-metric-<?= (int)$rm['id'] ?>'); r.style.display = (r.style.display==='none' ? 'table-row' : 'none');">✎</button>
                    <form method="post" action="<?= e(url('/training' . $qSuffix)) ?>" class="inline">
                      <?= csrf_field() ?>
                      <input type="hidden" name="action" value="delete_metric">
                      <input type="hidden" name="metric_id" value="<?= (int)$rm['id'] ?>">
                      <button type="submit" class="link small" title="Remove metric">&times;</button>
                    </form>
                  </td>
                </tr>
                <tr id="edit-metric-<?= (int)$rm['id'] ?>" style="display:none; background:var(--surface);">
                  <td colspan="7" style="padding:10px;">
                    <form method="post" action="<?= e(url('/training' . $qSuffix)) ?>" style="display:flex; gap:8px; flex-wrap:wrap; align-items:end;">
                      <?= csrf_field() ?>
                      <input type="hidden" name="action" value="edit_metric">
                      <input type="hidden" name="metric_id" value="<?= (int)$rm['id'] ?>">
                      <label style="font-size:12px;">Date <input type="date" name="recorded_date" value="<?= e($rm['recorded_date']) ?>" class="input-text" style="padding:4px 6px;"></label>
                      <label style="font-size:12px;">Metric <input type="text" name="metric_name" value="<?= e($rm['metric_name']) ?>" class="input-text" style="padding:4px 6px;"></label>
                      <label style="font-size:12px;">Value <input type="number" step="0.01" name="value" value="<?= e((string)$rm['value']) ?>" class="input-text" style="width:90px; padding:4px 6px;"></label>
                      <label style="font-size:12px;">Unit <input type="text" name="unit" value="<?= e($rm['unit']) ?>" class="input-text" style="width:65px; padding:4px 6px;"></label>
                      <label style="font-size:12px; flex:1; min-width:140px;">Notes <input type="text" name="notes" value="<?= e($rm['notes'] ?? '') ?>" class="input-text" style="padding:4px 6px;"></label>
                      <input type="hidden" name="category" value="<?= e($rm['category']) ?>">
                      <input type="hidden" name="includes_bw" value="<?= $rmIncBw ? '1' : '0' ?>">
                      <button type="submit" class="btn-sm primary">Save</button>
                      <button type="button" class="btn-sm" onclick="document.getElementById('edit-metric-<?= (int)$rm['id'] ?>').style.display='none';">Cancel</button>
                    </form>
                  </td>
                </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </details>
        <?php endif; ?>
      <?php endif; ?>
    </div>

    <!-- Training History Table -->
    <div class="panel">
      <h2>Training History (<?= count($logs) ?>)</h2>
      <?php if (empty($logs)): ?>
        <p class="muted">No training sessions recorded yet. Log your dojo attendance, strength session, or running session using the form.</p>
      <?php else: ?>
        <div class="throw-table-wrap">
          <table class="throw-table">
            <thead>
              <tr>
                <th>Date</th>
                <th>Category &amp; Weight</th>
                <th>Location</th>
                <th>Session, Exercises &amp; Load</th>
                <th>Duration / RPE</th>
                <th></th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($logs as $l):
                $exercises = !empty($l['exercises_json']) ? json_decode((string)$l['exercises_json'], true) : [];
                if (!is_array($exercises)) $exercises = [];
                $hasWeight = isset($l['user_weight_kg']) && $l['user_weight_kg'] !== null && (float)$l['user_weight_kg'] > 0;
                $hasRpe = isset($l['rpe']) && $l['rpe'] !== null && (int)$l['rpe'] > 0;
                $sessionAu = $hasRpe ? ((int)$l['duration_mins'] * (int)$l['rpe']) : null;
                $volKg = isset($l['volume_load_kg']) && $l['volume_load_kg'] !== null ? (float)$l['volume_load_kg'] : 0.0;
                $peakKg = isset($l['load_kg']) && $l['load_kg'] !== null ? (float)$l['load_kg'] : 0.0;
              ?>
              <tr>
                <td class="small" style="white-space:nowrap;"><?= e($l['log_date']) ?></td>
                <td>
                  <span class="type-tag"><?= e($l['activity_type']) ?></span>
                  <?php if ($hasWeight): ?>
                    <div style="margin-top:4px;">
                      <span class="badge" style="font-size:10.5px; background:#f1f5f9; color:#0f172a; border:1px solid #cbd5e1;">⚖️ <?= e(number_format((float)$l['user_weight_kg'], 1)) ?> kg</span>
                    </div>
                  <?php endif; ?>
                </td>
                <td class="small muted"><?= e($l['location'] ?: '—') ?></td>
                <td>
                  <strong><?= e($l['title']) ?></strong>
                  <?php if (!empty($exercises)): ?>
                    <div style="display:flex; flex-direction:column; gap:3px; margin-top:5px;">
                      <?php foreach ($exercises as $ex):
                        $incBw = !empty($ex['includes_bw']);
                        $eff = (float)($ex['effective_load_kg'] ?? $ex['load_kg'] ?? 0);
                      ?>
                        <div class="small" style="color:var(--text-2);">
                          <strong><?= e($ex['name']) ?></strong>:
                          <?= (int)$ex['sets'] ?>&times;<?= (int)$ex['reps'] ?>
                          @ <?= $incBw ? '+' : '' ?><?= e(number_format((float)($ex['load_kg'] ?? 0), 1)) ?> kg
                          <?php if ($incBw && $eff > (float)($ex['load_kg'] ?? 0)): ?>
                            <span class="muted">(<?= e(number_format($eff, 1)) ?> kg total)</span>
                          <?php endif; ?>
                          <?php if (!empty($ex['bw_ratio'])): ?>
                            <span class="badge" style="font-size:10.5px; background:var(--ok-bg); color:var(--ok);"><?= e(number_format((float)$ex['bw_ratio'], 2)) ?>&times; BW</span>
                          <?php endif; ?>
                          <?php if (!empty($ex['est_1rm_kg'])): ?>
                            <span class="muted">· e1RM <?= e(number_format((float)$ex['est_1rm_kg'], 1)) ?> kg</span>
                          <?php endif; ?>
                        </div>
                      <?php endforeach; ?>
                    </div>
                  <?php elseif ($peakKg > 0 || $volKg > 0): ?>
                    <div class="small" style="margin-top:4px; color:var(--text-2);">
                      <?php if (!empty($l['sets']) && !empty($l['reps'])): ?>
                        <?= (int)$l['sets'] ?>&times;<?= (int)$l['reps'] ?> @
                      <?php endif; ?>
                      <?= e(number_format($peakKg, 1)) ?> kg
                    </div>
                  <?php endif; ?>
                  <?php if ($volKg > 0): ?>
                    <div style="display:flex; gap:6px; flex-wrap:wrap; margin-top:4px;">
                      <span class="badge" style="font-size:10.5px;">🏋️ Vol: <?= e(number_format($volKg, 0)) ?> kg</span>
                      <?php if ($peakKg > 0): ?>
                        <span class="badge" style="font-size:10.5px;">Peak: <?= e(number_format($peakKg, 1)) ?> kg</span>
                      <?php endif; ?>
                    </div>
                  <?php endif; ?>
                  <?php if (!empty($l['notes'])): ?>
                    <div class="muted small" style="margin-top:3px;"><?= e($l['notes']) ?></div>
                  <?php endif; ?>
                </td>
                <td class="small">
                  <div class="bold"><?= (int)$l['duration_mins'] ?>m</div>
                  <div class="muted"><?= e($l['intensity']) ?></div>
                  <?php if ($hasRpe): ?>
                    <div style="margin-top:3px;">
                      <span class="badge" style="font-size:10.5px;">RPE <?= (int)$l['rpe'] ?> · <?= (int)$sessionAu ?> AU</span>
                    </div>
                  <?php endif; ?>
                </td>
                <td style="white-space:nowrap;">
                  <button type="button" class="link small" title="Edit session" onclick="var r=document.getElementById('edit-log-<?= (int)$l['id'] ?>'); r.style.display = (r.style.display==='none' ? 'table-row' : 'none');">✎</button>
                  <form method="post" action="<?= e(url('/training' . $qSuffix)) ?>" class="inline">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="log_id" value="<?= (int)$l['id'] ?>">
                    <button type="submit" class="link small" title="Delete session">&times;</button>
                  </form>
                </td>
              </tr>
              <tr id="edit-log-<?= (int)$l['id'] ?>" style="display:none; background:var(--surface);">
                <td colspan="5" style="padding:12px;">
                  <form method="post" action="<?= e(url('/training' . $qSuffix)) ?>" class="stack" style="gap:8px;">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="edit">
                    <input type="hidden" name="log_id" value="<?= (int)$l['id'] ?>">
                    <div class="cert-field-row" style="margin-bottom:0;">
                      <label>Date <input type="date" name="log_date" value="<?= e($l['log_date']) ?>" required class="input-text"></label>
                      <label>Category
                        <select name="activity_type" class="select-box">
                          <?php foreach ($activityTypes as $at): ?>
                            <option value="<?= e($at) ?>" <?= ($l['activity_type'] === $at) ? 'selected' : '' ?>><?= e($at) ?></option>
                          <?php endforeach; ?>
                        </select>
                      </label>
                      <label>Title <input type="text" name="title" value="<?= e($l['title']) ?>" required class="input-text"></label>
                      <label>Location <input type="text" name="location" value="<?= e($l['location'] ?? '') ?>" class="input-text"></label>
                    </div>
                    <div class="cert-field-row" style="margin-bottom:0;">
                      <label>Duration (mins) <input type="number" name="duration_mins" value="<?= (int)$l['duration_mins'] ?>" min="1" class="input-text"></label>
                      <label>Intensity
                        <select name="intensity" class="select-box">
                          <?php foreach (['Light / Technical', 'Moderate', 'High / Hard Kyorugi', 'Maximal / Competition'] as $intOpt): ?>
                            <option value="<?= e($intOpt) ?>" <?= (($l['intensity'] ?? '') === $intOpt) ? 'selected' : '' ?>><?= e($intOpt) ?></option>
                          <?php endforeach; ?>
                        </select>
                      </label>
                      <label>RPE (1–10) <input type="number" name="rpe" min="1" max="10" value="<?= e((string)($l['rpe'] ?? '')) ?>" class="input-text"></label>
                      <label>Weight (kg) <input type="number" step="0.1" name="user_weight_kg" value="<?= e((string)($l['user_weight_kg'] ?? '')) ?>" class="input-text"></label>
                    </div>
                    <div style="display:flex; gap:8px; align-items:end; flex-wrap:wrap;">
                      <label style="flex:1; min-width:220px;">Notes <input type="text" name="notes" value="<?= e($l['notes'] ?? '') ?>" class="input-text"></label>
                      <button type="submit" class="btn-sm primary">Save Changes</button>
                      <button type="button" class="btn-sm" onclick="document.getElementById('edit-log-<?= (int)$l['id'] ?>').style.display='none';">Cancel</button>
                    </div>
                  </form>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </div>
  </div>

  <aside>
    <!-- Form 1: Log Training / Strength Session -->
    <div class="panel highlight-panel">
      <h2>Log Training / Strength Session</h2>
      <form method="post" action="<?= e(url('/training' . $qSuffix)) ?>" class="stack" id="training-session-form">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="add">

        <div class="cert-field-row" style="margin-bottom:0;">
          <label>
            Date
            <input type="date" name="log_date" value="<?= date('Y-m-d') ?>" required class="input-text">
          </label>
          <label>
            Body Weight (kg)
            <input type="number" name="user_weight_kg" id="train-user-weight" step="0.1" min="15" max="300" value="<?= $latestWeight !== null ? e((string)$latestWeight) : '' ?>" placeholder="e.g. 72.8" class="input-text">
          </label>
        </div>

        <label>
          Training Category
          <select name="activity_type" id="train-activity-type" class="select-box">
            <?php foreach ($activityTypes as $at): ?>
              <option value="<?= e($at) ?>"><?= e($at) ?></option>
            <?php endforeach; ?>
          </select>
        </label>

        <label>
          Session Title / Focus
          <input type="text" name="title" id="train-title" required placeholder="e.g. Kicking Speed &amp; Plyometrics, or Evening Kyorugi" class="input-text">
        </label>

        <label>
          Location (Dojo / Club / Gym / Venue)
          <input type="text" name="location" list="training-locations" placeholder="e.g. <?= e(club_setting('club_location', term('venue'))) ?>, Strength Gym" class="input-text">
          <datalist id="training-locations">
            <option value="<?= e(club_setting('club_location', club_setting('club_name'))) ?>"></option>
            <option value="State / National Training Centre"></option>
            <option value="Home / Strength Gym"></option>
            <option value="Outdoor / Running Track"></option>
          </datalist>
        </label>

        <div class="cert-field-row" style="margin-bottom:0;">
          <label>
            Duration (Mins)
            <input type="number" name="duration_mins" id="train-duration" value="60" min="5" max="600" class="input-text">
          </label>
          <label>
            Intensity
            <select name="intensity" class="select-box">
              <option value="Light / Technical">Light / Technical</option>
              <option value="Moderate" selected>Moderate</option>
              <option value="High / Hard Kyorugi">High / Hard Kyorugi</option>
              <option value="Maximal / Competition">Maximal / Competition</option>
            </select>
          </label>
          <label>
            RPE (1–10)
            <select name="rpe" id="train-rpe" class="select-box">
              <option value="">—</option>
              <?php for ($r = 1; $r <= 10; $r++): ?>
                <option value="<?= $r ?>"><?= $r ?><?= $r === 1 ? ' (Very Easy)' : ($r === 5 ? ' (Moderate)' : ($r === 8 ? ' (Hard)' : ($r === 10 ? ' (Max)' : ''))) ?></option>
              <?php endfor; ?>
            </select>
          </label>
        </div>

        <!-- Strength & Load Section -->
        <div style="border:1px solid var(--border); border-radius:10px; padding:12px; background:var(--surface);">
          <div style="display:flex; justify-content:space-between; align-items:center; gap:8px; flex-wrap:wrap;">
            <label style="flex-direction:row; align-items:center; gap:8px; font-weight:700; cursor:pointer; margin:0; color:var(--accent);">
              <input type="checkbox" id="toggle-strength-block">
              Strength Exercises &amp; Load (kg / &times; BW)
            </label>
            <span class="small muted" id="session-load-preview">Load: —</span>
          </div>

          <div id="strength-exercises-wrap" style="display:none; margin-top:10px;">
            <?php if (!empty($strengthTemplates)): ?>
              <div style="margin-bottom:10px;">
                <span class="small muted" style="display:block; margin-bottom:4px; font-weight:600;">One-Click Strength Templates:</span>
                <div style="display:flex; flex-wrap:wrap; gap:6px;">
                  <?php foreach ($strengthTemplates as $tpl): ?>
                    <button type="button" class="btn-sm strength-tpl-btn" data-tpl-id="<?= e($tpl['id']) ?>" style="font-size:11.5px; padding:4px 9px;">
                      + <?= e($tpl['label']) ?>
                    </button>
                  <?php endforeach; ?>
                </div>
              </div>
            <?php endif; ?>

            <datalist id="strength-exercise-presets">
              <?php foreach ($exercisePresets as $ep): ?>
                <option value="<?= e($ep) ?>"></option>
              <?php endforeach; ?>
            </datalist>

            <div id="exercise-rows" style="display:flex; flex-direction:column; gap:8px;"></div>

            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px; margin-top:10px;">
              <button type="button" id="add-exercise-row-btn" class="btn-sm">+ Add Exercise</button>
              <span class="small bold" id="strength-totals-readout">Vol: 0 kg</span>
            </div>

            <label style="flex-direction:row; align-items:center; gap:6px; font-weight:500; font-size:12.5px; margin-top:10px; cursor:pointer;">
              <input type="checkbox" name="sync_performance" value="1" checked>
              Sync exercises to Performance Characteristics (&times; BW benchmarks)
            </label>
          </div>
        </div>

        <label>
          Notes (Optional)
          <textarea name="notes" rows="2" placeholder="e.g. Crisp turning kick chamber; 5x2min kyorugi rounds with footwork focus."></textarea>
        </label>

        <button type="submit" class="btn primary">+ Log Session</button>
      </form>
    </div>

    <!-- Form 2: Log Weight Check-In or Performance Characteristic -->
    <div class="panel">
      <h2>Log Weight or Performance Metric</h2>
      <p class="small muted" style="margin-top:0;">
        Record a standalone body weight check-in, strength 1RM test, grip hang, or conditioning benchmark.
      </p>
      <form method="post" action="<?= e(url('/training' . $qSuffix)) ?>" class="stack" id="perf-metric-form">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="add_metric">

        <div class="cert-field-row" style="margin-bottom:0;">
          <label>
            Date
            <input type="date" name="recorded_date" value="<?= date('Y-m-d') ?>" required class="input-text">
          </label>
          <label>
            Category
            <select name="category" id="perf-category" class="select-box">
              <?php foreach (array_keys($metricPresets) as $cat): ?>
                <option value="<?= e($cat) ?>"><?= e($cat) ?></option>
              <?php endforeach; ?>
            </select>
          </label>
        </div>

        <label>
          Characteristic / Metric Name
          <input type="text" name="metric_name" id="perf-metric-name" list="perf-metric-datalist" required placeholder="e.g. Body Weight, Back Squat, Gi Dead Hang" class="input-text">
          <datalist id="perf-metric-datalist">
            <?php foreach ($metricPresets as $cat => $items): ?>
              <?php foreach ($items as $it): ?>
                <option value="<?= e($it['name']) ?>"></option>
              <?php endforeach; ?>
            <?php endforeach; ?>
          </datalist>
        </label>

        <div class="cert-field-row" style="margin-bottom:0;">
          <label>
            Value / Load
            <input type="number" name="value" id="perf-value" step="0.1" min="0" required placeholder="e.g. 72.4" class="input-text">
          </label>
          <label>
            Unit
            <select name="unit" id="perf-unit" class="select-box">
              <option value="kg">kg</option>
              <option value="reps">reps</option>
              <option value="sec">sec</option>
              <option value="min">min</option>
              <option value="cm">cm</option>
              <option value="m">m</option>
              <option value="level">level</option>
              <option value="bpm">bpm</option>
            </select>
          </label>
          <label>
            User Weight (kg)
            <input type="number" name="user_weight_kg" id="perf-user-weight" step="0.1" min="15" max="300" value="<?= $latestWeight !== null ? e((string)$latestWeight) : '' ?>" placeholder="kg" class="input-text">
          </label>
        </div>

        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px;">
          <label style="flex-direction:row; align-items:center; gap:6px; font-weight:500; font-size:13px; margin:0; cursor:pointer;">
            <input type="checkbox" name="includes_bw" id="perf-includes-bw" value="1">
            Includes Body Weight (e.g. Pull-Up + added kg)
          </label>
          <span class="small bold" id="perf-rel-preview" style="color:var(--ok);"></span>
        </div>

        <label>
          Notes (Optional)
          <input type="text" name="notes" placeholder="e.g. Morning fasted weigh-in, or belt-tested 1RM" class="input-text">
        </label>

        <button type="submit" class="btn">+ Record Metric</button>
      </form>
    </div>
  </aside>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
  var activityEl = document.getElementById('train-activity-type');
  var toggleStrengthEl = document.getElementById('toggle-strength-block');
  var strengthWrap = document.getElementById('strength-exercises-wrap');
  var rowsContainer = document.getElementById('exercise-rows');
  var addRowBtn = document.getElementById('add-exercise-row-btn');
  var totalsReadout = document.getElementById('strength-totals-readout');
  var userWeightEl = document.getElementById('train-user-weight');
  var durEl = document.getElementById('train-duration');
  var rpeEl = document.getElementById('train-rpe');
  var loadPreviewEl = document.getElementById('session-load-preview');

  function createExerciseRow(defaults) {
    var d = defaults || {};
    var row = document.createElement('div');
    row.className = 'ex-row';
    row.style.cssText = 'border:1px solid var(--border); border-radius:8px; padding:8px; background:var(--surface-2);';
    row.innerHTML =
      '<div style="display:flex; gap:6px; align-items:center; margin-bottom:6px;">' +
        '<input type="text" name="exercise_name[]" list="strength-exercise-presets" placeholder="Exercise (e.g. Back Squat)" value="' + (d.name || '') + '" style="flex:1; padding:6px 9px; font-size:13.5px;">' +
        '<button type="button" class="link small remove-ex-row" title="Remove exercise" style="padding:2px 6px;">&times;</button>' +
      '</div>' +
      '<div style="display:grid; grid-template-columns: 1fr 1fr 1.25fr auto; gap:6px; align-items:center;">' +
        '<input type="number" name="exercise_sets[]" min="1" max="50" value="' + (d.sets || '4') + '" placeholder="Sets" title="Sets" style="padding:5px 8px; font-size:13px;">' +
        '<input type="number" name="exercise_reps[]" min="1" max="200" value="' + (d.reps || '5') + '" placeholder="Reps" title="Reps" style="padding:5px 8px; font-size:13px;">' +
        '<input type="number" name="exercise_load[]" step="0.5" min="0" value="' + (d.load || '') + '" placeholder="Load (kg)" title="Load in kg" style="padding:5px 8px; font-size:13px;">' +
        '<label style="flex-direction:row; align-items:center; gap:4px; font-size:11.5px; font-weight:600; margin:0; cursor:pointer; white-space:nowrap;" title="Add User Body Weight (e.g. Weighted Pull-Ups)">' +
          '<input type="checkbox" class="ex-bw-cb"> +BW' +
          '<input type="hidden" name="exercise_includes_bw[]" class="ex-bw-hidden" value="0">' +
        '</label>' +
      '</div>' +
      '<div class="ex-row-meta small muted" style="margin-top:4px; font-size:11.5px;">Enter sets, reps &amp; load (kg)</div>';

    var bwCb = row.querySelector('.ex-bw-cb');
    var bwHidden = row.querySelector('.ex-bw-hidden');
    if (d.includes_bw) {
      bwCb.checked = true;
      bwHidden.value = '1';
    }
    bwCb.addEventListener('change', function () {
      bwHidden.value = bwCb.checked ? '1' : '0';
      recalcStrength();
    });
    row.querySelector('.remove-ex-row').addEventListener('click', function () {
      row.remove();
      recalcStrength();
    });
    row.querySelectorAll('input').forEach(function (inp) {
      inp.addEventListener('input', recalcStrength);
    });
    rowsContainer.appendChild(row);
    recalcStrength();
  }

  function recalcStrength() {
    var bw = parseFloat(userWeightEl && userWeightEl.value) || 0;
    var dur = parseInt(durEl && durEl.value, 10) || 0;
    var rpe = parseInt(rpeEl && rpeEl.value, 10) || 0;
    if (loadPreviewEl) {
      loadPreviewEl.textContent = (dur > 0 && rpe > 0) ? ('sRPE Load: ' + (dur * rpe) + ' AU') : 'sRPE Load: —';
    }

    var totalVol = 0;
    var peakLoad = 0;
    rowsContainer.querySelectorAll('.ex-row').forEach(function (row) {
      var sets = parseInt(row.querySelector('[name="exercise_sets[]"]').value, 10) || 0;
      var reps = parseInt(row.querySelector('[name="exercise_reps[]"]').value, 10) || 0;
      var load = parseFloat(row.querySelector('[name="exercise_load[]"]').value);
      if (isNaN(load)) load = 0;
      var incBw = row.querySelector('.ex-bw-cb').checked;
      var eff = (incBw && bw > 0) ? (bw + load) : load;
      var vol = (sets > 0 && reps > 0 && eff > 0) ? (sets * reps * eff) : 0;
      totalVol += vol;
      if (eff > peakLoad) peakLoad = eff;

      var meta = row.querySelector('.ex-row-meta');
      if (meta) {
        if (eff > 0) {
          var parts = ['Vol: ' + Math.round(vol) + ' kg'];
          if (bw > 0) parts.push((eff / bw).toFixed(2) + '× BW');
          if (reps >= 1) {
            var e1rm = reps === 1 ? eff : eff * (1 + reps / 30);
            parts.push('e1RM: ' + e1rm.toFixed(1) + ' kg' + (bw > 0 ? ' (' + (e1rm / bw).toFixed(2) + '× BW)' : ''));
          }
          meta.textContent = parts.join(' · ');
        } else {
          meta.textContent = 'Enter sets, reps & load (kg)';
        }
      }
    });

    if (totalsReadout) {
      var txt = 'Total Vol: ' + Math.round(totalVol) + ' kg';
      if (peakLoad > 0) {
        txt += ' · Peak: ' + peakLoad.toFixed(1) + ' kg';
        if (bw > 0) txt += ' (' + (peakLoad / bw).toFixed(2) + '× BW)';
      }
      totalsReadout.textContent = txt;
    }
  }

  function syncStrengthVisibility(forceOpen) {
    if (!toggleStrengthEl || !strengthWrap) return;
    if (forceOpen) toggleStrengthEl.checked = true;
    var show = toggleStrengthEl.checked;
    strengthWrap.style.display = show ? '' : 'none';
    if (show && rowsContainer.children.length === 0) {
      createExerciseRow();
    }
  }

  if (activityEl) {
    activityEl.addEventListener('change', function () {
      var v = activityEl.value.toLowerCase();
      var isStrength = v.indexOf('strength') !== -1 || v.indexOf('weight') !== -1 || v.indexOf('power') !== -1;
      if (isStrength) syncStrengthVisibility(true);
    });
  }
  if (toggleStrengthEl) {
    toggleStrengthEl.addEventListener('change', function () { syncStrengthVisibility(false); });
  }
  if (addRowBtn) {
    addRowBtn.addEventListener('click', function () { createExerciseRow(); });
  }

  var strengthTemplates = <?= json_encode($strengthTemplates, JSON_UNESCAPED_UNICODE) ?>;
  var titleEl = document.getElementById('train-title');
  document.querySelectorAll('.strength-tpl-btn').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var tplId = btn.getAttribute('data-tpl-id');
      var tpl = null;
      for (var i = 0; i < strengthTemplates.length; i++) {
        if (strengthTemplates[i].id === tplId) { tpl = strengthTemplates[i]; break; }
      }
      if (!tpl) return;
      if (activityEl) activityEl.value = 'Weights / Strength & Conditioning';
      if (titleEl && (!titleEl.value.trim() || titleEl.getAttribute('data-from-tpl') === '1')) {
        titleEl.value = tpl.title;
        titleEl.setAttribute('data-from-tpl', '1');
      }
      if (durEl && tpl.duration) durEl.value = String(tpl.duration);
      syncStrengthVisibility(true);
      rowsContainer.innerHTML = '';
      (tpl.exercises || []).forEach(function (ex) {
        createExerciseRow(ex);
      });
      var firstLoad = rowsContainer.querySelector('[name="exercise_load[]"]');
      if (firstLoad) firstLoad.focus();
    });
  });

  [userWeightEl, durEl, rpeEl].forEach(function (el) {
    if (el) el.addEventListener('input', recalcStrength);
    if (el) el.addEventListener('change', recalcStrength);
  });
  recalcStrength();

  // Performance Metric Form Smart Presets & Relative Strength Preview
  var metricPresets = <?= json_encode($metricPresets, JSON_UNESCAPED_UNICODE) ?>;
  var perfCatEl = document.getElementById('perf-category');
  var perfNameEl = document.getElementById('perf-metric-name');
  var perfValEl = document.getElementById('perf-value');
  var perfUnitEl = document.getElementById('perf-unit');
  var perfBwEl = document.getElementById('perf-user-weight');
  var perfIncBwEl = document.getElementById('perf-includes-bw');
  var perfPreviewEl = document.getElementById('perf-rel-preview');

  function updatePerfPreview() {
    if (!perfPreviewEl) return;
    var name = (perfNameEl && perfNameEl.value || '').trim().toLowerCase();
    var unit = perfUnitEl ? perfUnitEl.value : 'kg';
    var val = parseFloat(perfValEl && perfValEl.value);
    var bw = parseFloat(perfBwEl && perfBwEl.value);
    var incBw = !!(perfIncBwEl && perfIncBwEl.checked);
    if (unit === 'kg' && name !== 'body weight' && !isNaN(val) && val > 0 && !isNaN(bw) && bw > 0) {
      var eff = incBw ? (bw + val) : val;
      perfPreviewEl.textContent = (eff / bw).toFixed(2) + '× BW' + (incBw ? ' (' + eff.toFixed(1) + ' kg total)' : '');
    } else {
      perfPreviewEl.textContent = '';
    }
  }

  if (perfNameEl) {
    perfNameEl.addEventListener('input', function () {
      var typed = perfNameEl.value.trim().toLowerCase();
      Object.keys(metricPresets).forEach(function (cat) {
        metricPresets[cat].forEach(function (it) {
          if (it.name.toLowerCase() === typed) {
            if (perfCatEl) perfCatEl.value = cat;
            if (perfUnitEl) perfUnitEl.value = it.unit;
            if (perfIncBwEl) perfIncBwEl.checked = !!it.includes_bw;
          }
        });
      });
      updatePerfPreview();
    });
  }
  [perfValEl, perfUnitEl, perfBwEl, perfIncBwEl].forEach(function (el) {
    if (el) {
      el.addEventListener('input', updatePerfPreview);
      el.addEventListener('change', updatePerfPreview);
    }
  });
  updatePerfPreview();
});
</script>
