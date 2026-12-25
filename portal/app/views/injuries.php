<?php
/**
 * @var array $user
 * @var array $targetUser
 * @var array $injuries
 */
$isOther = ((int)$targetUser['id'] !== (int)$user['id']);
$qSuffix = $isOther ? '?user_id=' . (int)$targetUser['id'] : '';
?>

<div class="crumbs">
  <?php if ($isOther): ?>
    <a href="<?= e(url('/admin')) ?>">Sensei Portal</a> &nbsp;/&nbsp;
    <a href="<?= e(url('/admin/student/' . $targetUser['id'])) ?>"><?= e($targetUser['name']) ?></a> &nbsp;/&nbsp; Injury &amp; Interventions
  <?php else: ?>
    <a href="<?= e(url('/')) ?>">Syllabus</a> &nbsp;/&nbsp; Injury &amp; Interventions
  <?php endif; ?>
</div>

<div class="mod-head">
  <div class="eyebrow">Mat Safety, Recovery &amp; Return-to-Tatami · 怪我・リハビリ管理</div>
  <h1>Injury &amp; Interventions — <?= e($targetUser['name']) ?></h1>
  <p class="lede">
    Track injuries, mat modifications, physiotherapy or medical interventions, and clearance dates so Senseis and training partners can keep you safe on the tatami.
  </p>
</div>

<div class="two-col">
  <div>
    <div class="panel">
      <h2>Injury &amp; Recovery Log (<?= count($injuries) ?>)</h2>
      <?php if (empty($injuries)): ?>
        <p class="muted">No injuries recorded.</p>
      <?php else: ?>
        <div class="throw-table-wrap">
          <table class="throw-table">
            <thead>
              <tr>
                <th>Date</th>
                <th>Area &amp; Type</th>
                <th>Mat Restrictions &amp; Interventions</th>
                <th>Status</th>
                <th></th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($injuries as $inj):
                $st = $inj['status'] ?? 'Active';
                $badgeCls = ($st === 'Cleared') ? 'done' : (($st === 'Modified Training') ? 'warn' : 'err');
              ?>
              <tr>
                <td class="small" style="white-space:nowrap;">
                  <div><strong><?= e($inj['injury_date']) ?></strong></div>
                  <?php if (!empty($inj['cleared_date'])): ?>
                    <div class="muted">Cleared: <?= e($inj['cleared_date']) ?></div>
                  <?php endif; ?>
                </td>
                <td>
                  <strong><?= e($inj['body_area']) ?></strong>
                  <?php if (!empty($inj['injury_type'])): ?>
                    <div class="small muted"><?= e($inj['injury_type']) ?></div>
                  <?php endif; ?>
                  <span class="badge" style="font-size:11px; margin-top:3px;"><?= e($inj['severity']) ?></span>
                </td>
                <td class="small">
                  <?php if (!empty($inj['mat_restrictions'])): ?>
                    <div><strong>Restrictions:</strong> <?= e($inj['mat_restrictions']) ?></div>
                  <?php endif; ?>
                  <?php if (!empty($inj['interventions'])): ?>
                    <div class="muted" style="margin-top:3px;"><strong>Interventions:</strong> <?= e($inj['interventions']) ?></div>
                  <?php endif; ?>
                </td>
                <td><span class="status <?= $badgeCls ?>"><?= e($st) ?></span></td>
                <td style="white-space:nowrap;">
                  <button type="button" class="link small" title="Edit" onclick="var r=document.getElementById('edit-inj-<?= (int)$inj['id'] ?>'); r.style.display=(r.style.display==='none'?'table-row':'none');">✎</button>
                  <form method="post" action="<?= e(url('/injuries' . $qSuffix)) ?>" class="inline">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="injury_id" value="<?= (int)$inj['id'] ?>">
                    <button type="submit" class="link small" title="Delete">&times;</button>
                  </form>
                </td>
              </tr>
              <tr id="edit-inj-<?= (int)$inj['id'] ?>" style="display:none; background:var(--surface);">
                <td colspan="5" style="padding:12px;">
                  <form method="post" action="<?= e(url('/injuries' . $qSuffix)) ?>" class="stack" style="gap:8px;">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="edit">
                    <input type="hidden" name="injury_id" value="<?= (int)$inj['id'] ?>">
                    <div class="cert-field-row" style="margin-bottom:0;">
                      <label>Injury Date <input type="date" name="injury_date" value="<?= e($inj['injury_date']) ?>" required class="input-text"></label>
                      <label>Body Area <input type="text" name="body_area" value="<?= e($inj['body_area']) ?>" required class="input-text"></label>
                      <label>Type <input type="text" name="injury_type" value="<?= e($inj['injury_type'] ?? '') ?>" class="input-text"></label>
                      <label>Severity
                        <select name="severity" class="select-box">
                          <?php foreach (['Mild', 'Moderate', 'Severe'] as $sv): ?>
                            <option value="<?= e($sv) ?>" <?= ($inj['severity'] === $sv) ? 'selected' : '' ?>><?= e($sv) ?></option>
                          <?php endforeach; ?>
                        </select>
                      </label>
                    </div>
                    <div class="cert-field-row" style="margin-bottom:0;">
                      <label>Status
                        <select name="status" class="select-box">
                          <?php foreach (['Active', 'Modified Training', 'Cleared'] as $stOpt): ?>
                            <option value="<?= e($stOpt) ?>" <?= ($st === $stOpt) ? 'selected' : '' ?>><?= e($stOpt) ?></option>
                          <?php endforeach; ?>
                        </select>
                      </label>
                      <label>Cleared Date <input type="date" name="cleared_date" value="<?= e($inj['cleared_date'] ?? '') ?>" class="input-text"></label>
                    </div>
                    <label>Mat Restrictions <input type="text" name="mat_restrictions" value="<?= e($inj['mat_restrictions'] ?? '') ?>" class="input-text"></label>
                    <div style="display:flex; gap:8px; align-items:end; flex-wrap:wrap;">
                      <label style="flex:1; min-width:220px;">Interventions / Physio <input type="text" name="interventions" value="<?= e($inj['interventions'] ?? '') ?>" class="input-text"></label>
                      <button type="submit" class="btn-sm primary">Save</button>
                      <button type="button" class="btn-sm" onclick="document.getElementById('edit-inj-<?= (int)$inj['id'] ?>').style.display='none';">Cancel</button>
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
    <div class="panel highlight-panel">
      <h2>Log Injury / Intervention</h2>
      <form method="post" action="<?= e(url('/injuries' . $qSuffix)) ?>" class="stack">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="add">
        <div class="cert-field-row" style="margin-bottom:0;">
          <label>Injury Date <input type="date" name="injury_date" value="<?= date('Y-m-d') ?>" required class="input-text"></label>
          <label>Severity
            <select name="severity" class="select-box">
              <option value="Mild">Mild</option>
              <option value="Moderate">Moderate</option>
              <option value="Severe">Severe</option>
            </select>
          </label>
        </div>
        <label>Body Area <input type="text" name="body_area" required placeholder="e.g. Left AC Joint, Right Knee, Lower Back" class="input-text"></label>
        <label>Injury Type <input type="text" name="injury_type" placeholder="e.g. Sprain, Strain, Bruising" class="input-text"></label>
        <label>Mat Restrictions / Modifications <input type="text" name="mat_restrictions" placeholder="e.g. No left-side ukemi, ne-waza only" class="input-text"></label>
        <label>Interventions / Treatment <textarea name="interventions" rows="2" placeholder="Physio exercises, strapping, ice, medical clearance plan..."></textarea></label>
        <div class="cert-field-row" style="margin-bottom:0;">
          <label>Status
            <select name="status" class="select-box">
              <option value="Active">Active</option>
              <option value="Modified Training">Modified Training</option>
              <option value="Cleared">Cleared</option>
            </select>
          </label>
          <label>Cleared Date (Optional) <input type="date" name="cleared_date" class="input-text"></label>
        </div>
        <button type="submit" class="btn primary">+ Log Injury / Intervention</button>
      </form>
    </div>
  </aside>
</div>
