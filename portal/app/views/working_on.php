<?php
/**
 * @var array $user
 * @var array $targetUser
 * @var array $items
 * @var array $resultMap
 * @var array $techniqueNames
 */
$isOther = ((int)$targetUser['id'] !== (int)$user['id']);
$qSuffix = $isOther ? '?user_id=' . (int)$targetUser['id'] : '';
?>

<div class="crumbs">
  <?php if ($isOther): ?>
    <a href="<?= e(url('/admin')) ?>"><?= e(term('nav_instructor_portal')) ?></a> &nbsp;/&nbsp;
    <a href="<?= e(url('/admin/student/' . $targetUser['id'])) ?>"><?= e($targetUser['name']) ?></a> &nbsp;/&nbsp; Current Techniques
  <?php else: ?>
    <a href="<?= e(url('/')) ?>"><?= e(term('nav_curriculum')) ?></a> &nbsp;/&nbsp; Current Techniques Working On
  <?php endif; ?>
</div>

<div class="mod-head">
  <div class="eyebrow">Skill Acquisition &amp; Deliberate Practice</div>
  <h1>Current Techniques Working On — <?= e($targetUser['name']) ?></h1>
  <p class="lede">
    Track specific throws, holds, transitions, or kata elements you are actively refining, with clear objectives, start/end dates, and mastery outcomes.
  </p>
</div>

<div class="two-col">
  <div>
    <div class="panel">
      <h2>Technique Focus List (<?= count($items) ?>)</h2>
      <?php if (empty($items)): ?>
        <p class="muted">No focus techniques added yet. Add one using the form on the right.</p>
      <?php else: ?>
        <div class="throw-table-wrap">
          <table class="throw-table">
            <thead>
              <tr>
                <th>Dates</th>
                <th>Technique &amp; Description</th>
                <th>Objective</th>
                <th>Result</th>
                <th></th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($items as $it):
                $resKey = $it['result'] ?? 'in_progress';
                $resMeta = $resultMap[$resKey] ?? ['label' => ucfirst($resKey), 'badge' => 'active'];
              ?>
              <tr>
                <td class="small" style="white-space:nowrap;">
                  <div><strong>Start:</strong> <?= e($it['start_date']) ?></div>
                  <?php if (!empty($it['end_date'])): ?>
                    <div class="muted"><strong>End:</strong> <?= e($it['end_date']) ?></div>
                  <?php endif; ?>
                </td>
                <td>
                  <strong><?= e($it['title']) ?></strong>
                  <?php if (!empty($it['description'])): ?>
                    <div class="small muted" style="margin-top:3px;"><?= e($it['description']) ?></div>
                  <?php endif; ?>
                </td>
                <td class="small muted"><?= e($it['objective'] ?? '—') ?></td>
                <td>
                  <span class="status <?= e($resMeta['badge']) ?>"><?= e($resMeta['label']) ?></span>
                </td>
                <td style="white-space:nowrap;">
                  <button type="button" class="link small" title="Edit" onclick="var r=document.getElementById('edit-wt-<?= (int)$it['id'] ?>'); r.style.display=(r.style.display==='none'?'table-row':'none');">✎</button>
                  <form method="post" action="<?= e(url('/working-on' . $qSuffix)) ?>" class="inline">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="item_id" value="<?= (int)$it['id'] ?>">
                    <button type="submit" class="link small" title="Delete">&times;</button>
                  </form>
                </td>
              </tr>
              <tr id="edit-wt-<?= (int)$it['id'] ?>" style="display:none; background:var(--surface);">
                <td colspan="5" style="padding:12px;">
                  <form method="post" action="<?= e(url('/working-on' . $qSuffix)) ?>" class="stack" style="gap:8px;">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="edit">
                    <input type="hidden" name="item_id" value="<?= (int)$it['id'] ?>">
                    <div class="cert-field-row" style="margin-bottom:0;">
                      <label>Title <input type="text" name="title" list="wt-tech-list" value="<?= e($it['title']) ?>" required class="input-text"></label>
                      <label>Start Date <input type="date" name="start_date" value="<?= e($it['start_date']) ?>" required class="input-text"></label>
                      <label>End Date <input type="date" name="end_date" value="<?= e($it['end_date'] ?? '') ?>" class="input-text"></label>
                      <label>Result
                        <select name="result" class="select-box">
                          <?php foreach ($resultMap as $rk => $rm): ?>
                            <option value="<?= e($rk) ?>" <?= ($resKey === $rk) ? 'selected' : '' ?>><?= e($rm['label']) ?></option>
                          <?php endforeach; ?>
                        </select>
                      </label>
                    </div>
                    <label>Description <input type="text" name="description" value="<?= e($it['description'] ?? '') ?>" class="input-text"></label>
                    <div style="display:flex; gap:8px; align-items:end; flex-wrap:wrap;">
                      <label style="flex:1; min-width:220px;">Objective <input type="text" name="objective" value="<?= e($it['objective'] ?? '') ?>" class="input-text"></label>
                      <button type="submit" class="btn-sm primary">Save</button>
                      <button type="button" class="btn-sm" onclick="document.getElementById('edit-wt-<?= (int)$it['id'] ?>').style.display='none';">Cancel</button>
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
      <h2>Add Focus Technique</h2>
      <form method="post" action="<?= e(url('/working-on' . $qSuffix)) ?>" class="stack">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="add">

        <label>
          Technique / Focus Title
          <input type="text" name="title" list="wt-tech-list" required placeholder="e.g. Dollyo Chagi (Turning Kick), Dwit Chagi Counter" class="input-text">
          <datalist id="wt-tech-list">
            <?php foreach ($techniqueNames as $tn): ?>
              <option value="<?= e($tn) ?>"></option>
            <?php endforeach; ?>
          </datalist>
        </label>

        <div class="cert-field-row" style="margin-bottom:0;">
          <label>
            Start Date
            <input type="date" name="start_date" value="<?= date('Y-m-d') ?>" required class="input-text">
          </label>
          <label>
            Target / End Date
            <input type="date" name="end_date" class="input-text">
          </label>
        </div>

        <label>
          Description
          <textarea name="description" rows="2" placeholder="Specific grip, entry footwork, or variation being practiced..."></textarea>
        </label>

        <label>
          Objective / Success Criteria
          <input type="text" name="objective" placeholder="e.g. Hit cleanly 3x in randori from kenka-yotsu" class="input-text">
        </label>

        <label>
          Result / Status
          <select name="result" class="select-box">
            <?php foreach ($resultMap as $rk => $rm): ?>
              <option value="<?= e($rk) ?>"><?= e($rm['label']) ?></option>
            <?php endforeach; ?>
          </select>
        </label>

        <button type="submit" class="btn primary">+ Add Focus Technique</button>
      </form>
    </div>
  </aside>
</div>
