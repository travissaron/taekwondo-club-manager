<?php
/**
 * @var array $user
 * @var array $targetUser
 * @var array $fights
 * @var array $fightStats
 * @var array $fields
 * @var ?array $lastFightCtx
 * @var ?float $latestUserWeight
 * @var array $winMap
 * @var array $lossMap
 * @var array $rankOptions
 * @var array $rankMatrix
 * @var array $eventLevels
 * @var array $divisionPresets
 * @var array $techniqueNames
 */
$isOther = ((int)$targetUser['id'] !== (int)$user['id']);
$contestPathwayPoints = $fields['points'] ?? '0';
$qSuffix = $isOther ? '?user_id=' . (int)$targetUser['id'] : '';
$resetUrlSuffix = $isOther ? '?user_id=' . (int)$targetUser['id'] . '&new_comp=1' : '?new_comp=1';
$defaultUserRank = fight_rank_option_for_slug($targetUser['belt_rank'] ?? 'white');
$userRankLevel = fight_rank_level($defaultUserRank) ?? 0;
$rankLevelMap = [];
foreach ($rankOptions as $rk => $rl) {
    if ($rk !== '') {
        $rankLevelMap[$rk] = fight_rank_level($rk);
    }
}
$priorScoringWins = [];
$compFirstWeights = [];
$compNamesMap = [];
// Walk oldest-to-newest so the FIRST record for a competition sets the canonical weigh-in weight
foreach (array_reverse($fights) as $f) {
    $cName = trim((string)($f['competition'] ?? ''));
    if ($cName !== '') {
        $compNamesMap[strtolower($cName)] = $cName;
    }
    if (isset($f['weight_kg']) && $f['weight_kg'] !== null && (float)$f['weight_kg'] > 0 && $cName !== '') {
        $compFirstWeights[] = [
            'competition' => strtolower($cName),
            'bout_date' => (string)($f['bout_date'] ?? ''),
            'weight_kg' => round((float)$f['weight_kg'], 2),
        ];
    }
    if (strtolower((string)($f['outcome'] ?? '')) === 'win' && ((int)($f['bout_points'] ?? 0) > 0 || (int)($f['modified_points'] ?? 0) > 0)) {
        $priorScoringWins[] = [
            'competition' => strtolower($cName),
            'bout_date' => (string)($f['bout_date'] ?? ''),
            'opponent' => strtolower(trim((string)($f['opponent'] ?? ''))),
        ];
    }
}
$recentCompetitions = array_values($compNamesMap);
$ctxDate = $lastFightCtx['bout_date'] ?? date('Y-m-d');
$ctxLevel = $lastFightCtx['event_level'] ?? 'Club';
$ctxComp = $lastFightCtx['competition'] ?? '';
$ctxDiv = $lastFightCtx['division'] ?? '';
$ctxWeight = isset($lastFightCtx['weight_kg']) && $lastFightCtx['weight_kg'] !== null ? (string)$lastFightCtx['weight_kg'] : '';
$ctxRuleset = $lastFightCtx['ruleset'] ?? 'IJF';
$ctxRulesetVer = $lastFightCtx['ruleset_version'] ?? '2025-01 (2025–2028 Cycle · Yuko restored)';
$ctxUserRank = !empty($lastFightCtx['user_rank']) ? $lastFightCtx['user_rank'] : $defaultUserRank;
$byLevel = $fightStats['by_level'] ?? [];
$byDivision = $fightStats['by_division'] ?? [];
$levelOrderDisplay = [
    'Club' => ['label' => 'Club Points', 'scope' => 'Club + State + National + International', 'badge_bg' => '#eef2f6', 'badge_fg' => '#334155'],
    'State' => ['label' => 'State Points', 'scope' => 'State + National + International', 'badge_bg' => '#e0f2fe', 'badge_fg' => '#075985'],
    'National' => ['label' => 'National Points', 'scope' => 'National + International', 'badge_bg' => '#fef3c7', 'badge_fg' => '#92400e'],
    'International' => ['label' => 'International Points', 'scope' => 'International only', 'badge_bg' => '#dcfce7', 'badge_fg' => '#166534'],
];
?>

<div class="crumbs">
  <?php if ($isOther): ?>
    <a href="<?= e(url('/admin')) ?>">Sensei Portal</a> &nbsp;/&nbsp;
    <a href="<?= e(url('/admin/student/' . $targetUser['id'])) ?>"><?= e($targetUser['name']) ?></a> &nbsp;/&nbsp; Fight Record
  <?php else: ?>
    <a href="<?= e(url('/')) ?>">Syllabus</a> &nbsp;/&nbsp; Fight Record &amp; Shiai Log
  <?php endif; ?>
</div>

<div class="mod-head">
  <div class="eyebrow">Shiai &amp; Tournament History · 試合記録</div>
  <h1>Fight Record — <?= e($targetUser['name']) ?></h1>
  <p class="lede">
    Comprehensive log of competition bouts, divisions, match times, opponent clubs &amp; ranks, winning techniques,
    <strong>rank-modified grading points</strong> (<em>-2</em> to <em>+2</em> grades), and cascading
    <strong>Club / State / National / International</strong> points summaries.
  </p>

  <div class="user-status-strip">
    <div class="status-item">
      <span class="muted small">Bouts Recorded</span>
      <strong><?= $fightStats['total'] ?> (<?= $fightStats['wins'] ?>W – <?= $fightStats['losses'] ?>L<?= $fightStats['draws'] > 0 ? ' – ' . $fightStats['draws'] . 'D' : '' ?>)</strong>
    </div>
    <div class="status-item">
      <span class="muted small">Raw Bout Points</span>
      <strong><?= $fightStats['bout_points'] ?> pts</strong>
    </div>
    <div class="status-item">
      <span class="muted small">Modified Points (Rank-Adjusted)</span>
      <strong style="color:var(--ok);"><?= (int)($fightStats['modified_points'] ?? 0) ?> pts</strong>
    </div>
    <div class="status-item">
      <span class="muted small">Event Participation Points</span>
      <strong><?= $fightStats['participation_points'] ?> pts</strong>
    </div>
    <div class="status-item">
      <span class="muted small">Combined Total (Modified + Event)</span>
      <strong><?= (int)($fightStats['combined_modified_points'] ?? $fightStats['combined_shiai_points']) ?> pts</strong>
    </div>
    <div class="status-item">
      <span class="muted small">Latest Comp Weigh-In</span>
      <strong>
        <?php if (!empty($fightStats['latest_weight_kg'])): ?>
          <?= e(number_format((float)$fightStats['latest_weight_kg'], 1)) ?> kg
          <?php if (!empty($fightStats['latest_weight_competition'])): ?>
            <span class="muted small" style="font-weight:500;">(<?= e($fightStats['latest_weight_competition']) ?>)</span>
          <?php endif; ?>
        <?php else: ?>
          <span class="muted">Not recorded</span>
        <?php endif; ?>
      </strong>
    </div>
    <div class="status-item" style="border-left: 2px solid var(--accent-border); padding-left: 16px;">
      <span class="muted small">Assessor Contest Pathway Points (Unconnected)</span>
      <strong style="color:var(--accent);"><?= e($contestPathwayPoints) ?> pts</strong>
    </div>
  </div>
</div>

<!-- Cascading Points Summary by Competition Level -->
<div class="panel" style="margin-bottom:20px;">
  <div style="display:flex; justify-content:space-between; align-items:baseline; flex-wrap:wrap; gap:8px; margin-bottom:10px;">
    <h2 style="margin:0;">Points Summary by Level (Club / State / National / International)</h2>
    <span class="small muted">Cascading eligibility: International counts for all · National for National &amp; below · State for State &amp; Club · Club for Club only</span>
  </div>
  <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(195px, 1fr)); gap:12px;">
    <?php foreach ($levelOrderDisplay as $lvlKey => $meta):
      $st = $byLevel[$lvlKey] ?? [
          'direct_bouts' => 0, 'direct_wins' => 0, 'direct_modified_points' => 0, 'direct_combined_points' => 0,
          'eligible_bouts' => 0, 'eligible_wins' => 0, 'eligible_modified_points' => 0, 'eligible_combined_points' => 0,
      ];
    ?>
      <div style="border:1px solid var(--border); border-radius:10px; padding:12px 14px; background:var(--surface-soft, #fafbfc);">
        <div style="display:flex; justify-content:space-between; align-items:center; gap:6px; margin-bottom:6px;">
          <span class="badge" style="background:<?= $meta['badge_bg'] ?>; color:<?= $meta['badge_fg'] ?>; font-weight:700;"><?= e($lvlKey) ?></span>
          <span class="small muted"><?= (int)$st['eligible_wins'] ?>W / <?= (int)$st['eligible_bouts'] ?> bouts</span>
        </div>
        <div style="font-size:22px; font-weight:800; color:var(--ink); line-height:1.2;">
          <?= (int)$st['eligible_combined_points'] ?> <span class="small muted" style="font-weight:500;">eligible pts</span>
        </div>
        <div class="small muted" style="margin-top:4px;">
          Mod. Bout: <strong><?= (int)$st['eligible_modified_points'] ?></strong> · Direct at <?= e($lvlKey) ?>: <strong><?= (int)$st['direct_combined_points'] ?> pts</strong> (<?= (int)$st['direct_bouts'] ?>)
        </div>
        <div style="font-size:11px; color:var(--muted); margin-top:4px;"><?= e($meta['scope']) ?></div>
      </div>
    <?php endforeach; ?>
  </div>
  <p class="small muted" style="margin:10px 0 0;">
    <em>Tip:</em> Under Judo Australia's National Grading Policy, Senior Dan / Veterans grading points require State Championships, State International Opens, National, Oceania, or IJF events (check the <strong>State</strong> or higher column).
  </p>
</div>

<!-- Points Summary Grouped by Division -->
<div class="panel" style="margin-bottom:20px;">
  <h2 style="margin-top:0;">Points Summary by Division</h2>
  <?php if (empty($byDivision)): ?>
    <p class="muted small" style="margin-bottom:0;">No bouts recorded yet. Once bouts are added with a Division, your totals grouped by division and competition level will appear here.</p>
  <?php else: ?>
    <div class="throw-table-wrap">
      <table class="throw-table">
        <thead>
          <tr>
            <th>Division</th>
            <th>Record (W–L–D)</th>
            <th>Raw Pts</th>
            <th>Mod. Pts</th>
            <th>Event Pts</th>
            <th>Club Eligible</th>
            <th>State Eligible</th>
            <th>National Eligible</th>
            <th>International</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($byDivision as $div):
            $el = $div['eligible_by_level'] ?? ['Club' => 0, 'State' => 0, 'National' => 0, 'International' => 0];
          ?>
          <tr>
            <td class="bold">
              <?= e($div['division']) ?>
              <?php if (!empty($div['latest_weight_kg'])): ?>
                <div class="small muted" style="font-weight:500;">⚖️ Latest: <?= e(number_format((float)$div['latest_weight_kg'], 1)) ?> kg</div>
              <?php endif; ?>
            </td>
            <td class="small">
              <?= (int)$div['bouts'] ?>
              <span class="muted">(<?= (int)$div['wins'] ?>W–<?= (int)$div['losses'] ?>L<?= (int)$div['draws'] > 0 ? '–' . (int)$div['draws'] . 'D' : '' ?>)</span>
            </td>
            <td class="muted"><?= (int)$div['bout_points'] ?></td>
            <td class="bold" style="color:var(--ok);"><?= (int)$div['modified_points'] ?></td>
            <td><?= (int)$div['participation_points'] ?></td>
            <td class="bold"><?= (int)$el['Club'] ?> pts</td>
            <td class="bold" style="color:#075985;"><?= (int)$el['State'] ?> pts</td>
            <td class="bold" style="color:#92400e;"><?= (int)$el['National'] ?> pts</td>
            <td class="bold" style="color:#166534;"><?= (int)$el['International'] ?> pts</td>
          </tr>
          <?php endforeach; ?>
        </tbody>
        <tfoot>
          <tr style="border-top:2px solid var(--border); background:var(--surface-soft, #fafbfc);">
            <td class="bold">All Divisions Total</td>
            <td class="small bold">
              <?= (int)$fightStats['total'] ?>
              (<?= (int)$fightStats['wins'] ?>W–<?= (int)$fightStats['losses'] ?>L<?= (int)$fightStats['draws'] > 0 ? '–' . (int)$fightStats['draws'] . 'D' : '' ?>)
            </td>
            <td class="bold muted"><?= (int)$fightStats['bout_points'] ?></td>
            <td class="bold" style="color:var(--ok);"><?= (int)$fightStats['modified_points'] ?></td>
            <td class="bold"><?= (int)$fightStats['participation_points'] ?></td>
            <td class="bold"><?= (int)($byLevel['Club']['eligible_combined_points'] ?? 0) ?> pts</td>
            <td class="bold" style="color:#075985;"><?= (int)($byLevel['State']['eligible_combined_points'] ?? 0) ?> pts</td>
            <td class="bold" style="color:#92400e;"><?= (int)($byLevel['National']['eligible_combined_points'] ?? 0) ?> pts</td>
            <td class="bold" style="color:#166534;"><?= (int)($byLevel['International']['eligible_combined_points'] ?? 0) ?> pts</td>
          </tr>
        </tfoot>
      </table>
    </div>
  <?php endif; ?>
</div>

<div class="two-col">
  <div>
    <!-- Fight Log Table -->
    <div class="panel">
      <h2>Recorded Bouts &amp; Event Participation (<?= count($fights) ?>)</h2>
      <?php if (empty($fights)): ?>
        <p class="muted">No competition bouts or shiai records logged yet. Use the form to record your first bout.</p>
      <?php else: ?>
        <div class="throw-table-wrap">
          <table class="throw-table">
            <thead>
              <tr>
                <th>Date / Time</th>
                <th>Competition · Level · Division</th>
                <th>Rule Set</th>
                <th>Opponent · Club · Rank</th>
                <th>Outcome</th>
                <th>Score &amp; Technique</th>
                <th>Raw</th>
                <th>Mod.</th>
                <th>Evt</th>
                <th></th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($fights as $f):
                $isWin = (strtolower($f['outcome']) === 'win');
                $rawPts = (int)$f['bout_points'];
                $modPts = isset($f['modified_points']) ? (int)$f['modified_points'] : $rawPts;
                $evtLvl = fight_normalize_event_level($f['event_level'] ?? 'Club');
                $lvlMeta = $levelOrderDisplay[$evtLvl] ?? $levelOrderDisplay['Club'];
              ?>
              <tr>
                <td class="small" style="white-space:nowrap;">
                  <div><?= e($f['bout_date']) ?></div>
                  <?php if (!empty($f['match_time'])): ?>
                    <div class="muted" style="font-size:11px; margin-top:2px;">⏱ <?= e($f['match_time']) ?></div>
                  <?php endif; ?>
                </td>
                <td>
                  <strong><?= e($f['competition']) ?></strong>
                  <div style="display:flex; flex-wrap:wrap; gap:4px; margin-top:3px; align-items:center;">
                    <span class="badge" style="font-size:10.5px; background:<?= $lvlMeta['badge_bg'] ?>; color:<?= $lvlMeta['badge_fg'] ?>; font-weight:700;"><?= e($evtLvl) ?></span>
                    <?php if (!empty($f['division'])): ?>
                      <span class="badge" style="font-size:10.5px;"><?= e($f['division']) ?></span>
                    <?php endif; ?>
                    <?php if (isset($f['weight_kg']) && $f['weight_kg'] !== null && (float)$f['weight_kg'] > 0): ?>
                      <span class="badge" style="font-size:10.5px; background:#f1f5f9; color:#0f172a; border:1px solid #cbd5e1;" title="Competition Weigh-In Weight">⚖️ <?= e(number_format((float)$f['weight_kg'], 1)) ?> kg</span>
                    <?php endif; ?>
                  </div>
                  <?php if (!empty($f['notes'])): ?>
                    <div class="muted small" style="margin-top:3px;"><?= e($f['notes']) ?></div>
                  <?php endif; ?>
                  <details style="margin-top:4px; font-size:11.5px;">
                    <summary class="muted" style="cursor:pointer;">
                      <?= (isset($f['weight_kg']) && $f['weight_kg'] !== null) ? 'Edit weigh-in' : '+ Add weigh-in weight' ?>
                    </summary>
                    <form method="post" action="<?= e(url('/fights' . $qSuffix)) ?>" style="display:flex; flex-wrap:wrap; gap:6px; align-items:center; margin-top:5px;">
                      <?= csrf_field() ?>
                      <input type="hidden" name="action" value="update_weight">
                      <input type="hidden" name="fight_id" value="<?= (int)$f['id'] ?>">
                      <input type="number" name="weight_kg" step="0.1" min="10" max="300" value="<?= isset($f['weight_kg']) && $f['weight_kg'] !== null ? e((string)$f['weight_kg']) : '' ?>" placeholder="kg" style="width:82px; padding:3px 7px; font-size:12px;">
                      <label style="flex-direction:row; align-items:center; gap:4px; font-size:11.5px; font-weight:500; cursor:pointer;">
                        <input type="checkbox" name="apply_to_competition" value="1" checked>
                        Copy to all bouts at this event
                      </label>
                      <button type="submit" class="btn-sm" style="padding:3px 9px; font-size:11.5px;">Save</button>
                    </form>
                  </details>
                </td>
                <td>
                  <span class="badge" style="font-size:11.5px;"><?= e($f['ruleset'] ?? 'IJF') ?></span>
                  <?php if (!empty($f['ruleset_version'])): ?>
                    <div class="muted" style="font-size:11px; margin-top:2px;"><?= e($f['ruleset_version']) ?></div>
                  <?php endif; ?>
                </td>
                <td>
                  <div class="bold"><?= e($f['opponent']) ?></div>
                  <?php if (!empty($f['opponent_club'])): ?>
                    <div class="small" style="font-size:11.5px; margin-top:2px;"><?= e($f['opponent_club']) ?></div>
                  <?php endif; ?>
                  <?php if (!empty($f['opponent_rank'])): ?>
                    <div class="muted" style="font-size:11px; margin-top:2px;">Opp: <?= e($f['opponent_rank']) ?></div>
                  <?php endif; ?>
                  <?php if (!empty($f['user_rank'])): ?>
                    <div class="muted" style="font-size:11px; margin-top:1px;">You: <?= e($f['user_rank']) ?></div>
                  <?php endif; ?>
                  <?php if (isset($f['opponent_weight_kg']) && $f['opponent_weight_kg'] !== null && (float)$f['opponent_weight_kg'] > 0):
                    $oppW = (float)$f['opponent_weight_kg'];
                    $myW = (isset($f['weight_kg']) && $f['weight_kg'] !== null && (float)$f['weight_kg'] > 0) ? (float)$f['weight_kg'] : null;
                    $wDiff = ($myW !== null) ? round($oppW - $myW, 1) : null;
                  ?>
                    <div class="small" style="font-size:11px; margin-top:3px;">
                      Opp Wt: <strong><?= e(number_format($oppW, 1)) ?> kg</strong>
                      <?php if ($wDiff !== null): ?>
                        <span class="badge" style="font-size:10px; margin-left:3px; <?= $wDiff > 0 ? 'background:#fef3c7; color:#92400e;' : ($wDiff < 0 ? 'background:#dcfce7; color:#166534;' : '') ?>">
                          <?= $wDiff > 0 ? '+' . number_format($wDiff, 1) . ' kg' : ($wDiff < 0 ? number_format($wDiff, 1) . ' kg' : 'Even') ?>
                        </span>
                      <?php endif; ?>
                    </div>
                  <?php endif; ?>
                </td>
                <td>
                  <span class="status <?= $isWin ? 'done' : '' ?>">
                    <?= e($f['outcome']) ?>
                  </span>
                  <?php if (!empty($f['repeat_opponent_zeroed'])): ?>
                    <div style="margin-top:4px;">
                      <span class="badge" style="font-size:10px; background:#fef3c7; color:#92400e; font-weight:700;" title="Repeat win against the same opponent in the same tournament (best-of-3 / single-score rule)">Repeat Opp · 0 pts</span>
                    </div>
                  <?php endif; ?>
                </td>
                <td>
                  <span class="type-tag"><?= e($f['result_method']) ?></span>
                  <?php if (!empty($f['winning_technique'])): ?>
                    <div class="small" style="margin-top:3px; color:var(--accent-mid); font-weight:600;"><?= e($f['winning_technique']) ?></div>
                  <?php endif; ?>
                </td>
                <td class="muted"><?= $rawPts ?></td>
                <td class="bold" style="color:var(--ok);"><?= $modPts ?></td>
                <td><?= (int)$f['participation_points'] ?></td>
                <td style="white-space:nowrap;">
                  <button type="button" class="link small" title="Edit entry" onclick="var r=document.getElementById('edit-fight-<?= (int)$f['id'] ?>'); r.style.display = (r.style.display==='none' ? 'table-row' : 'none');">✎</button>
                  <form method="post" action="<?= e(url('/fights' . $qSuffix)) ?>" class="inline">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="fight_id" value="<?= (int)$f['id'] ?>">
                    <button type="submit" class="link small" title="Remove entry">&times;</button>
                  </form>
                </td>
              </tr>
              <tr id="edit-fight-<?= (int)$f['id'] ?>" style="display:none; background:var(--surface);">
                <td colspan="10" style="padding:12px;">
                  <form method="post" action="<?= e(url('/fights' . $qSuffix)) ?>" class="stack" style="gap:8px;">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="edit">
                    <input type="hidden" name="fight_id" value="<?= (int)$f['id'] ?>">
                    <div class="cert-field-row" style="margin-bottom:0;">
                      <label>Date <input type="date" name="bout_date" value="<?= e($f['bout_date']) ?>" required class="input-text"></label>
                      <label>Event Level
                        <select name="event_level" class="select-box">
                          <?php foreach ($eventLevels as $elk => $ell): ?>
                            <option value="<?= e($elk) ?>" <?= ($evtLvl === $elk) ? 'selected' : '' ?>><?= e($ell) ?></option>
                          <?php endforeach; ?>
                        </select>
                      </label>
                      <label>Competition <input type="text" name="competition" value="<?= e($f['competition']) ?>" required class="input-text"></label>
                      <label>Division <input type="text" name="division" value="<?= e($f['division'] ?? '') ?>" class="input-text"></label>
                    </div>
                    <div class="cert-field-row" style="margin-bottom:0;">
                      <label>Opponent <input type="text" name="opponent" value="<?= e($f['opponent']) ?>" required class="input-text"></label>
                      <label>Opponent Club <input type="text" name="opponent_club" value="<?= e($f['opponent_club'] ?? '') ?>" class="input-text"></label>
                      <label>Match Time <input type="text" name="match_time" value="<?= e($f['match_time'] ?? '') ?>" class="input-text"></label>
                      <label>Weigh-In (kg) <input type="number" step="0.1" name="weight_kg" value="<?= isset($f['weight_kg']) && $f['weight_kg'] !== null ? e((string)$f['weight_kg']) : '' ?>" class="input-text"></label>
                    </div>
                    <div class="cert-field-row" style="margin-bottom:0;">
                      <label>Outcome
                        <select name="outcome" class="select-box">
                          <?php foreach (['Win', 'Loss', 'Draw'] as $oc): ?>
                            <option value="<?= e($oc) ?>" <?= ($f['outcome'] === $oc) ? 'selected' : '' ?>><?= e($oc) ?></option>
                          <?php endforeach; ?>
                        </select>
                      </label>
                      <label>Result Method <input type="text" name="result_method" value="<?= e($f['result_method']) ?>" class="input-text"></label>
                      <label>Winning Technique <input type="text" name="winning_technique" list="judo-techniques-list" value="<?= e($f['winning_technique'] ?? '') ?>" class="input-text"></label>
                      <label>Raw Pts <input type="number" name="bout_points" value="<?= $rawPts ?>" min="0" class="input-text"></label>
                      <label>Mod Pts <input type="number" name="modified_points" value="<?= $modPts ?>" min="0" class="input-text"></label>
                      <label>Evt Pts <input type="number" name="participation_points" value="<?= (int)$f['participation_points'] ?>" min="0" class="input-text"></label>
                    </div>
                    <div style="display:flex; gap:8px; align-items:end; flex-wrap:wrap;">
                      <label style="flex:1; min-width:220px;">Notes <input type="text" name="notes" value="<?= e($f['notes'] ?? '') ?>" class="input-text"></label>
                      <button type="submit" class="btn-sm primary">Save Changes</button>
                      <button type="button" class="btn-sm" onclick="document.getElementById('edit-fight-<?= (int)$f['id'] ?>').style.display='none';">Cancel</button>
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

    <!-- Rank-Modified Competition Points Matrix -->
    <div class="panel">
      <h2>Rank-Modified Competition Points Matrix (When Opponent Rank is Considered)</h2>
      <p class="small muted">
        Aligned with the Judo Australia (2025) &amp; UWA Senior Kyu Grading Points table. Points scale by opponent rank differential
        compared to your current held belt (<strong><?= e(ucfirst(str_replace('-', ' ', $targetUser['belt_rank']))) ?></strong>):
      </p>
      <div class="throw-table-wrap">
        <table class="throw-table">
          <thead>
            <tr>
              <th>Score Category</th>
              <th>−2 Grades</th>
              <th>−1 Grade</th>
              <th>Same Grade</th>
              <th>+1 Grade</th>
              <th>+2 Grades</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($rankMatrix as $label => $vals): ?>
            <tr>
              <td class="bold"><?= e($label) ?></td>
              <td><?= (int)$vals[-2] ?> pts</td>
              <td><?= (int)$vals[-1] ?> pts</td>
              <td class="bold"><?= (int)$vals[0] ?> pts</td>
              <td class="bold" style="color:var(--ok);"><?= (int)$vals[1] ?> pts</td>
              <td class="bold" style="color:var(--ok);"><?= (int)$vals[2] ?> pts</td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Classical & Modern Scoring Matrix -->
    <div class="panel">
      <h2>Classical &amp; Modern Raw Scoring Matrix</h2>
      <p class="small muted">
        Both modern IJF scores and classical Kodokan scores (Koka, Yuko, Chui, Keikoku, Hantei) are supported so historical bouts or rule reintroductions are accurately captured.
      </p>
      <div class="cert-field-row" style="margin-bottom:0;">
        <div>
          <strong class="small">Win Result Points Array (Unmodified):</strong>
          <ul class="small muted" style="margin:6px 0 0; padding-left:18px;">
            <?php foreach ($winMap as $m => $pts): ?>
              <li><strong><?= e($m) ?></strong> = <?= $pts ?> pts</li>
            <?php endforeach; ?>
          </ul>
        </div>
        <div>
          <strong class="small">Loss Result Points Array:</strong>
          <ul class="small muted" style="margin:6px 0 0; padding-left:18px;">
            <?php foreach ($lossMap as $m => $pts): ?>
              <li><strong><?= e($m) ?></strong> = <?= $pts ?> pts</li>
            <?php endforeach; ?>
          </ul>
          <p class="small muted" style="margin-top:10px;">
            <em>Note:</em> These fight table totals are separate from the official <strong>Contest Pathway Points</strong> entered by an Assessor.
          </p>
        </div>
      </div>
    </div>
  </div>

  <!-- Add Fight Form -->
  <aside>
    <div class="panel highlight-panel">
      <div style="display:flex; justify-content:space-between; align-items:center; gap:8px; flex-wrap:wrap;">
        <h2 style="margin:0;">Record Bout / Event</h2>
        <?php if (!empty($lastFightCtx) && $ctxComp !== ''): ?>
          <a href="<?= e(url('/fights' . $resetUrlSuffix)) ?>" class="btn-sm" title="Clear pre-filled competition details for a new event">New Event / Clear</a>
        <?php endif; ?>
      </div>
      <?php if (!empty($lastFightCtx) && $ctxComp !== ''): ?>
        <div class="small" style="margin:10px 0 12px; padding:8px 10px; border-radius:8px; background:var(--accent-ghost); border:1px solid var(--accent-border);">
          Continuing <strong><?= e($ctxComp) ?></strong><?= $ctxWeight !== '' ? ' · Weigh-in copied: <strong>' . e($ctxWeight) . ' kg</strong>' : '' ?>. Enter the next opponent below.
        </div>
      <?php endif; ?>
      <form method="post" action="<?= e(url('/fights' . $qSuffix)) ?>" class="stack" id="fight-form">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="add">

        <div class="cert-field-row" style="margin-bottom:0;">
          <label>
            Date
            <input type="date" name="bout_date" id="fight-date" value="<?= e($ctxDate) ?>" required class="input-text">
          </label>
          <label>
            Points Type / Level
            <select name="event_level" class="select-box">
              <?php foreach ($eventLevels as $lk => $ll): ?>
                <option value="<?= e($lk) ?>" <?= ($lk === $ctxLevel) ? 'selected' : '' ?>><?= e($ll) ?></option>
              <?php endforeach; ?>
            </select>
          </label>
        </div>

        <label>
          Competition / Event Name
          <input type="text" name="competition" id="fight-competition" list="fight-competitions-list" value="<?= e($ctxComp) ?>" required placeholder="e.g. WA State Open / Perth International Open" class="input-text">
          <datalist id="fight-competitions-list">
            <?php foreach ($recentCompetitions as $rc): ?>
              <option value="<?= e($rc) ?>"></option>
            <?php endforeach; ?>
          </datalist>
        </label>

        <div class="cert-field-row" style="margin-bottom:0;">
          <label>
            Division
            <input type="text" name="division" list="division-presets" value="<?= e($ctxDiv) ?>" placeholder="e.g. Senior Men -73kg, Veterans M3 -81kg" class="input-text">
            <datalist id="division-presets">
              <?php foreach ($divisionPresets as $dp): ?>
                <option value="<?= e($dp) ?>"></option>
              <?php endforeach; ?>
            </datalist>
          </label>
          <label>
            Weigh-In Weight (kg)
            <input type="number" name="weight_kg" id="fight-weight-kg" step="0.1" min="10" max="300" value="<?= e($ctxWeight) ?>" placeholder="e.g. 72.4" class="input-text">
          </label>
        </div>
        <div style="display:flex; justify-content:space-between; align-items:center; gap:8px; flex-wrap:wrap; margin-top:-8px;">
          <small class="muted" id="fight-weight-hint">
            Enter weigh-in on your 1st bout — subsequent bouts at the same event copy it automatically.
          </small>
          <?php if ($latestUserWeight !== null): ?>
            <button type="button" class="link small" id="use-latest-weight-btn" data-weight="<?= e((string)$latestUserWeight) ?>" style="color:var(--accent); font-weight:600;">
              Use latest (<?= e(number_format($latestUserWeight, 1)) ?> kg)
            </button>
          <?php endif; ?>
        </div>

        <div class="cert-field-row" style="margin-bottom:0;">
          <label>
            Opponent's Weight (kg, Optional)
            <input type="number" name="opponent_weight_kg" id="fight-opp-weight-kg" step="0.1" min="10" max="300" placeholder="e.g. 84.0 (Open Wt)" class="input-text">
          </label>
          <label>
            Match Time
            <input type="text" name="match_time" placeholder="e.g. 1:45, 4:00, GS 0:42" class="input-text">
          </label>
        </div>
        <small class="muted" id="fight-opp-weight-diff" style="display:none; margin-top:-8px;"></small>

        <label>
          Rule Set
          <select name="ruleset" class="select-box">
            <?php foreach (fight_rulesets() as $rk => $rl): ?>
              <option value="<?= e($rk) ?>" <?= ($rk === $ctxRuleset) ? 'selected' : '' ?>><?= e($rl) ?></option>
            <?php endforeach; ?>
          </select>
        </label>

        <label>
          Rule Set Version Date / Modifications (+/- Rules)
          <input type="text" name="ruleset_version" list="ruleset-versions" value="<?= e($ctxRulesetVer) ?>" placeholder="e.g. 2025-01 + Leg Grabs, or 2008 Pre-Koka Removal" class="input-text">
          <datalist id="ruleset-versions">
            <?php foreach (fight_ruleset_version_presets() as $vp): ?>
              <option value="<?= e($vp) ?>"></option>
            <?php endforeach; ?>
          </datalist>
        </label>

        <div class="cert-field-row" style="margin-bottom:0;">
          <label>
            Opponent Name
            <input type="text" name="opponent" id="fight-opponent" required placeholder="e.g. M. Hashimoto" class="input-text">
          </label>
          <label>
            Opponent's Club / Affiliation
            <input type="text" name="opponent_club" placeholder="e.g. UWA Judo Club, Perth Judo" class="input-text">
          </label>
        </div>

        <div class="cert-field-row" style="margin-bottom:0;">
          <label>
            Your Grade at Tournament
            <select name="user_rank" id="fight-user-rank" class="select-box">
              <?php foreach ($rankOptions as $rk => $rl):
                if ($rk === '') continue;
              ?>
                <option value="<?= e($rk) ?>" <?= ($rk === $ctxUserRank) ? 'selected' : '' ?>><?= e($rl) ?></option>
              <?php endforeach; ?>
            </select>
          </label>
          <label>
            Opponent's Rank
            <select name="opponent_rank" id="fight-opp-rank" class="select-box">
              <?php foreach ($rankOptions as $rk => $rl): ?>
                <option value="<?= e($rk) ?>"><?= e($rl) ?></option>
              <?php endforeach; ?>
            </select>
          </label>
        </div>

        <div class="cert-field-row" style="margin-bottom:0;">
          <label>
            Outcome
            <select name="outcome" id="fight-outcome" class="select-box">
              <option value="Win">Win</option>
              <option value="Loss">Loss</option>
              <option value="Draw">Draw / Participation</option>
            </select>
          </label>

          <label>
            Result Score / Method
            <select name="result_method" id="fight-method" class="select-box">
              <?php foreach ($winMap as $method => $pts): ?>
                <option value="<?= e($method) ?>" data-win-pts="<?= $pts ?>"><?= e($method) ?> (Base: <?= $pts ?>)</option>
              <?php endforeach; ?>
            </select>
          </label>
        </div>

        <label>
          Winning Technique (Kimarite · 決まり技)
          <input type="text" name="winning_technique" list="judo-techniques-list" placeholder="e.g. Uchi Mata, Seoi Nage, Kesa Gatame, Okuri Eri Jime" class="input-text">
          <datalist id="judo-techniques-list">
            <?php foreach ($techniqueNames as $tn): ?>
              <option value="<?= e($tn) ?>"></option>
            <?php endforeach; ?>
          </datalist>
          <small class="muted">Type to search all Gokyo, Shimmeisho, and Katame-waza techniques, or enter any custom technique.</small>
        </label>

        <div id="fight-repeat-warning" style="display:none; padding:10px 12px; border-radius:8px; background:#fef3c7; border:1px solid #f59e0b; color:#92400e; font-size:12.5px; line-height:1.45;">
          <strong>Repeat Opponent in Same Tournament (Best-of-3 Cap):</strong>
          You already have a point-scoring win against this opponent at this event, so bout &amp; modified points have been auto-set to <strong>0 pts</strong>.
          <label style="display:flex; flex-direction:row; align-items:center; gap:6px; margin:6px 0 0; font-size:12px; cursor:pointer;">
            <input type="checkbox" name="allow_repeat_points" id="fight-allow-repeat" value="1">
            Override and award points anyway
          </label>
        </div>
        <input type="hidden" name="repeat_opponent_zeroed" id="fight-repeat-zeroed" value="0">

        <div class="cert-field-row" style="margin-bottom:0;">
          <label>
            Raw Bout Pts
            <input type="number" name="bout_points" id="fight-bout-pts" value="10" min="0" class="input-text">
          </label>

          <label>
            Modified Pts (Rank)
            <input type="number" name="modified_points" id="fight-mod-pts" value="10" min="0" class="input-text">
          </label>

          <label>
            Event Pts
            <input type="number" name="participation_points" value="0" min="0" placeholder="0" class="input-text">
          </label>
        </div>
        <small class="muted" id="fight-rank-diff-hint" style="margin-top:-8px;">
          Select Your Grade at Tournament &amp; Opponent's Rank to auto-calculate rank-modified points.
        </small>

        <label>
          Notes (Optional)
          <input type="text" name="notes" placeholder="e.g. Pool B round 2, Golden Score grip fighting notes" class="input-text">
        </label>

        <button type="submit" class="btn primary">+ Add to Fight Record</button>
      </form>
    </div>
  </aside>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
  var defaultUserRankLevel = <?= (int)$userRankLevel ?>;
  var rankLevels = <?= json_encode($rankLevelMap, JSON_UNESCAPED_UNICODE) ?>;
  var rankMatrix = <?= json_encode($rankMatrix, JSON_UNESCAPED_UNICODE) ?>;
  var priorWins = <?= json_encode($priorScoringWins, JSON_UNESCAPED_UNICODE) ?>;
  var compFirstWeights = <?= json_encode($compFirstWeights, JSON_UNESCAPED_UNICODE) ?>;

  var dateEl = document.getElementById('fight-date');
  var compEl = document.getElementById('fight-competition');
  var weightEl = document.getElementById('fight-weight-kg');
  var oppWeightEl = document.getElementById('fight-opp-weight-kg');
  var oppWeightDiffEl = document.getElementById('fight-opp-weight-diff');
  var weightHintEl = document.getElementById('fight-weight-hint');
  var useLatestBtn = document.getElementById('use-latest-weight-btn');
  var weightManuallyEdited = false;
  var oppEl = document.getElementById('fight-opponent');
  var userRankEl = document.getElementById('fight-user-rank');
  var outcomeEl = document.getElementById('fight-outcome');
  var methodEl = document.getElementById('fight-method');
  var oppRankEl = document.getElementById('fight-opp-rank');
  var ptsEl = document.getElementById('fight-bout-pts');
  var modEl = document.getElementById('fight-mod-pts');
  var hintEl = document.getElementById('fight-rank-diff-hint');
  var repeatWarnEl = document.getElementById('fight-repeat-warning');
  var allowRepeatEl = document.getElementById('fight-allow-repeat');
  var repeatZeroedEl = document.getElementById('fight-repeat-zeroed');

  function hasPriorWinSameTournament() {
    if (!compEl || !oppEl || !outcomeEl || outcomeEl.value !== 'Win') return false;
    var comp = compEl.value.trim().toLowerCase();
    var opp = oppEl.value.trim().toLowerCase();
    if (!comp || !opp) return false;
    var dStr = dateEl ? dateEl.value : '';
    var targetMs = dStr ? Date.parse(dStr + 'T00:00:00Z') : Date.now();
    for (var i = 0; i < priorWins.length; i++) {
      var pw = priorWins[i];
      if (pw.competition === comp && pw.opponent === opp) {
        var pwMs = pw.bout_date ? Date.parse(pw.bout_date + 'T00:00:00Z') : NaN;
        if (isNaN(pwMs) || isNaN(targetMs) || Math.abs(targetMs - pwMs) <= 3 * 86400000) {
          return true;
        }
      }
    }
    return false;
  }

  function calcModified(outcome, method, basePts, userRank, oppRank) {
    if (outcome !== 'Win') return { pts: 0, note: 'Loss / Draw awards 0 modified points.' };
    if (!oppRank || rankLevels[oppRank] === undefined) {
      return { pts: basePts, note: 'No opponent rank selected — using unmodified bout points (' + basePts + ' pts).' };
    }
    var uLvl = (userRank && rankLevels[userRank] !== undefined) ? rankLevels[userRank] : defaultUserRankLevel;
    var rawDiff = rankLevels[oppRank] - uLvl;
    var diff = Math.max(-2, Math.min(2, rawDiff));
    var m = method.toLowerCase();
    var bucket = 'Golden Score / Minor';
    if (m === 'ippon' || m === 'hansokumake' || m.indexOf('disqualification') === 0) {
      bucket = 'Ippon';
    } else if (m === 'wazari' || m === 'waza-ari' || m === 'keikoku') {
      bucket = 'Waza-ari';
    } else if (m === 'yuko') {
      bucket = 'Yuko';
    }
    var val = (rankMatrix[bucket] && rankMatrix[bucket][diff] !== undefined) ? rankMatrix[bucket][diff] : basePts;
    var diffLabel = diff === 0 ? 'Same Grade' : (diff > 0 ? '+' + diff + ' Grade' + (diff > 1 ? 's' : '') : diff + ' Grade' + (diff < -1 ? 's' : ''));
    return { pts: val, note: 'Rank differential (' + (userRank || 'Current') + ' vs ' + oppRank + '): ' + diffLabel + ' (' + bucket + ' = ' + val + ' modified pts).' };
  }

  function syncPoints() {
    if (!outcomeEl || !methodEl || !ptsEl || !modEl) return;
    var isRepeat = hasPriorWinSameTournament();
    if (repeatWarnEl) repeatWarnEl.style.display = isRepeat ? '' : 'none';
    var override = !!(allowRepeatEl && allowRepeatEl.checked);

    if (isRepeat && !override) {
      ptsEl.value = '0';
      modEl.value = '0';
      if (repeatZeroedEl) repeatZeroedEl.value = '1';
      if (hintEl) hintEl.textContent = 'Repeat opponent in same tournament (best-of-3 / single-score rule) — 0 pts awarded.';
      return;
    }

    if (repeatZeroedEl) repeatZeroedEl.value = '0';
    var basePts = 0;
    if (outcomeEl.value === 'Win') {
      var opt = methodEl.options[methodEl.selectedIndex];
      basePts = parseInt((opt && opt.getAttribute('data-win-pts')) || '0', 10);
    }
    ptsEl.value = String(basePts);
    var res = calcModified(
      outcomeEl.value,
      methodEl.value,
      basePts,
      userRankEl ? userRankEl.value : '',
      oppRankEl ? oppRankEl.value : ''
    );
    modEl.value = String(res.pts);
    if (hintEl) hintEl.textContent = res.note;
  }

  function findCompetitionFirstWeight() {
    if (!compEl) return null;
    var comp = compEl.value.trim().toLowerCase();
    if (!comp) return null;
    var dStr = dateEl ? dateEl.value : '';
    var targetMs = dStr ? Date.parse(dStr + 'T00:00:00Z') : Date.now();
    for (var i = 0; i < compFirstWeights.length; i++) {
      var cw = compFirstWeights[i];
      if (cw.competition === comp) {
        var cwMs = cw.bout_date ? Date.parse(cw.bout_date + 'T00:00:00Z') : NaN;
        if (isNaN(cwMs) || isNaN(targetMs) || Math.abs(targetMs - cwMs) <= 3 * 86400000) {
          return cw.weight_kg;
        }
      }
    }
    return null;
  }

  function syncCompetitionWeight() {
    if (!weightEl) return;
    var copied = findCompetitionFirstWeight();
    if (copied !== null) {
      if (!weightManuallyEdited || weightEl.value.trim() === '') {
        weightEl.value = String(copied);
        if (weightHintEl) {
          weightHintEl.innerHTML = '✓ Copied weigh-in (<strong>' + copied + ' kg</strong>) from first bout at this competition.';
        }
      }
    } else if (!weightManuallyEdited) {
      if (weightHintEl) {
        weightHintEl.textContent = 'Enter weigh-in on your 1st bout — subsequent bouts at the same event copy it automatically.';
      }
    }
  }

  function syncWeightDiff() {
    if (!oppWeightDiffEl || !weightEl || !oppWeightEl) return;
    var myW = parseFloat(weightEl.value);
    var oppW = parseFloat(oppWeightEl.value);
    if (!isNaN(myW) && myW > 0 && !isNaN(oppW) && oppW > 0) {
      var diff = oppW - myW;
      oppWeightDiffEl.style.display = '';
      if (Math.abs(diff) < 0.05) {
        oppWeightDiffEl.textContent = 'Weight differential: Even weight (' + myW.toFixed(1) + ' kg vs ' + oppW.toFixed(1) + ' kg).';
      } else if (diff > 0) {
        oppWeightDiffEl.innerHTML = 'Weight differential: Opponent is <strong>+' + diff.toFixed(1) + ' kg heavier</strong>.';
      } else {
        oppWeightDiffEl.innerHTML = 'Weight differential: Opponent is <strong>' + Math.abs(diff).toFixed(1) + ' kg lighter</strong>.';
      }
    } else {
      oppWeightDiffEl.style.display = 'none';
    }
  }

  if (weightEl) {
    weightEl.addEventListener('input', function () {
      weightManuallyEdited = (weightEl.value.trim() !== '');
      if (!weightManuallyEdited) syncCompetitionWeight();
      syncWeightDiff();
    });
  }
  if (oppWeightEl) {
    oppWeightEl.addEventListener('input', syncWeightDiff);
  }
  if (useLatestBtn && weightEl) {
    useLatestBtn.addEventListener('click', function () {
      var w = useLatestBtn.getAttribute('data-weight');
      if (w) {
        weightEl.value = w;
        weightManuallyEdited = true;
        if (weightHintEl) {
          weightHintEl.textContent = 'Filled from your latest recorded weight (' + w + ' kg).';
        }
        syncWeightDiff();
      }
    });
  }

  [outcomeEl, methodEl, userRankEl, oppRankEl, dateEl, allowRepeatEl].forEach(function (el) {
    if (el) el.addEventListener('change', syncPoints);
  });
  [compEl, oppEl].forEach(function (el) {
    if (el) el.addEventListener('input', syncPoints);
  });
  if (compEl) compEl.addEventListener('input', syncCompetitionWeight);
  if (dateEl) dateEl.addEventListener('change', syncCompetitionWeight);
  syncCompetitionWeight();
  syncWeightDiff();
  syncPoints();
});
</script>
