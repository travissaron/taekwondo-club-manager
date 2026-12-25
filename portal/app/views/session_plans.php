<?php
/**
 * @var array $user
 * @var array $templates
 * @var array $plans
 * @var array $members
 */
$isSensei = user_is_sensei($user);
$tplJson = [];
foreach ($templates as $t) {
    $tplJson[(int)$t['id']] = ['name' => $t['name'], 'drills' => $t['drills_text']];
}
?>

<div class="crumbs">
  <a href="<?= e(url('/')) ?>"><?= e(term('nav_curriculum')) ?></a> &nbsp;/&nbsp; Session Plans &amp; Templates
</div>

<div class="mod-head">
  <div class="eyebrow"><?= e(t('session_plans.eyebrow')) ?></div>
  <h1>Session Plans &amp; Templates</h1>
  <p class="lede">
    Select from the 6 training templates (<strong>Kyorugi &amp; Footwork</strong>, <strong>Poomsae &amp; Technique</strong>, <strong>Endurance</strong>, <strong>Speed</strong>, <strong>Strength</strong>, <strong>Flexibility</strong>), customise for a group or individual, and record <strong>Plan vs Actual</strong> outcomes after the session.
  </p>
</div>

<div class="two-col">
  <div>
    <div class="panel">
      <h2>Session Plans (<?= count($plans) ?>)</h2>
      <?php if (empty($plans)): ?>
        <p class="muted">No session plans created yet.</p>
      <?php else: ?>
        <div style="display:flex; flex-direction:column; gap:12px;">
          <?php foreach ($plans as $sp):
            $isDone = ($sp['status'] === 'Completed');
          ?>
          <article class="panel" style="margin-bottom:0; background:var(--surface);">
            <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:8px; flex-wrap:wrap;">
              <div>
                <h3 style="margin:0;"><?= e($sp['title']) ?></h3>
                <div class="small muted" style="margin-top:2px;">
                  <?= e($sp['plan_date']) ?> ·
                  <span class="badge" style="font-size:11px;"><?= $sp['scope'] === 'group' ? 'Group: ' . e($sp['target_group'] ?? 'All') : 'Individual: ' . e($sp['member_name'] ?? 'Member') ?></span>
                  <?php if (!empty($sp['template_name'])): ?>
                    · <span class="badge" style="font-size:11px;"><?= e($sp['template_name']) ?></span>
                  <?php endif; ?>
                </div>
              </div>
              <div style="display:flex; align-items:center; gap:8px;">
                <span class="status <?= $isDone ? 'done' : 'active' ?>"><?= e($sp['status']) ?></span>
                <?php if ($isSensei || (int)$sp['created_by'] === (int)$user['id']): ?>
                <form method="post" action="<?= e(url('/session-plans')) ?>" class="inline">
                  <?= csrf_field() ?>
                  <input type="hidden" name="action" value="delete">
                  <input type="hidden" name="plan_id" value="<?= (int)$sp['id'] ?>">
                  <button type="submit" class="link small" title="Delete">&times;</button>
                </form>
                <?php endif; ?>
              </div>
            </div>

            <div class="two-col" style="margin-top:10px; gap:12px;">
              <div>
                <strong class="small">Planned Drills:</strong>
                <pre style="white-space:pre-wrap; font-family:inherit; font-size:13px; margin:4px 0 0; color:var(--text-2);"><?= e($sp['planned_drills']) ?></pre>
              </div>
              <div>
                <strong class="small">Actual Executed &amp; Outcome:</strong>
                <?php if (!empty($sp['actual_drills']) || !empty($sp['outcome_notes'])): ?>
                  <?php if (!empty($sp['actual_drills'])): ?>
                    <pre style="white-space:pre-wrap; font-family:inherit; font-size:13px; margin:4px 0 0; color:var(--text-2);"><?= e($sp['actual_drills']) ?></pre>
                  <?php endif; ?>
                  <?php if (!empty($sp['outcome_notes'])): ?>
                    <div class="small muted" style="margin-top:4px;"><strong>Outcome:</strong> <?= e($sp['outcome_notes']) ?></div>
                  <?php endif; ?>
                <?php else: ?>
                  <p class="small muted" style="margin:4px 0 0;">Not yet updated with actuals.</p>
                <?php endif; ?>
              </div>
            </div>

            <details style="margin-top:10px; font-size:13px;">
              <summary class="muted" style="cursor:pointer; font-weight:600;">✎ Record Actuals / Plan vs Actual Differences</summary>
              <form method="post" action="<?= e(url('/session-plans')) ?>" class="stack" style="margin-top:8px; gap:8px;">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="update_actual">
                <input type="hidden" name="plan_id" value="<?= (int)$sp['id'] ?>">
                <label>Actual Drills Executed (modify differences from plan)
                  <textarea name="actual_drills" rows="4"><?= e($sp['actual_drills'] ?: $sp['planned_drills']) ?></textarea>
                </label>
                <div style="display:flex; gap:8px; flex-wrap:wrap; align-items:end;">
                  <label style="flex:1; min-width:200px;">Outcome Notes <input type="text" name="outcome_notes" value="<?= e($sp['outcome_notes'] ?? '') ?>" placeholder="What worked, what changed, target outcomes..." class="input-text"></label>
                  <label>Status
                    <select name="status" class="select-box">
                      <option value="Planned" <?= !$isDone ? 'selected' : '' ?>>Planned</option>
                      <option value="Completed" <?= $isDone ? 'selected' : '' ?>>Completed</option>
                    </select>
                  </label>
                  <button type="submit" class="btn-sm primary">Save Actuals</button>
                </div>
              </form>
            </details>
          </article>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>

  <aside>
    <div class="panel highlight-panel">
      <h2>Create Session Plan</h2>
      <form method="post" action="<?= e(url('/session-plans')) ?>" class="stack">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="add">

        <label>
          Load Template (6 Core Templates)
          <select name="template_id" id="sp-template-select" class="select-box">
            <option value="">— Custom / Blank —</option>
            <?php foreach ($templates as $tpl): ?>
              <option value="<?= (int)$tpl['id'] ?>"><?= e($tpl['name']) ?> (<?= e($tpl['category']) ?>)</option>
            <?php endforeach; ?>
          </select>
        </label>

        <div class="cert-field-row" style="margin-bottom:0;">
          <label>Scope
            <select name="scope" id="sp-scope-select" class="select-box">
              <?php if ($isSensei): ?>
                <option value="group">Group / Squad</option>
              <?php endif; ?>
              <option value="individual">Individual</option>
            </select>
          </label>
          <label>Date <input type="date" name="plan_date" value="<?= date('Y-m-d') ?>" required class="input-text"></label>
        </div>

        <label id="sp-group-wrap" style="<?= !$isSensei ? 'display:none;' : '' ?>">
          Target Group / Cohort
          <select name="target_group" class="select-box">
            <?php foreach (['All', 'Kids', 'Teens', 'Adults', 'Performance'] as $g): ?>
              <option value="<?= e($g) ?>"><?= e($g) ?></option>
            <?php endforeach; ?>
          </select>
        </label>

        <label id="sp-user-wrap" style="<?= $isSensei ? 'display:none;' : '' ?>">
          Target <?= e(term('member')) ?>
          <select name="user_id" class="select-box">
            <?php if ($isSensei): ?>
              <?php foreach ($members as $m): ?>
                <option value="<?= (int)$m['id'] ?>" <?= ((int)$m['id'] === (int)$user['id']) ? 'selected' : '' ?>><?= e($m['name']) ?></option>
              <?php endforeach; ?>
            <?php else: ?>
              <option value="<?= (int)$user['id'] ?>" selected><?= e($user['name']) ?></option>
            <?php endif; ?>
          </select>
        </label>

        <label>Plan Title <input type="text" name="title" id="sp-title-input" required placeholder="e.g. Wednesday Kyorugi &amp; Footwork" class="input-text"></label>
        <label>Planned Drills &amp; Exercises <textarea name="planned_drills" id="sp-drills-input" rows="7" required placeholder="Select a template above or enter drills..."></textarea></label>
        <button type="submit" class="btn primary">+ Save Session Plan</button>
      </form>
    </div>
  </aside>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
  var tpls = <?= json_encode($tplJson, JSON_UNESCAPED_UNICODE) ?>;
  var tplSel = document.getElementById('sp-template-select');
  var titleEl = document.getElementById('sp-title-input');
  var drillsEl = document.getElementById('sp-drills-input');
  if (tplSel) {
    tplSel.addEventListener('change', function () {
      var t = tpls[tplSel.value];
      if (t) {
        if (!titleEl.value.trim()) titleEl.value = t.name;
        drillsEl.value = t.drills;
      }
    });
  }
  var scopeSel = document.getElementById('sp-scope-select');
  var grpWrap = document.getElementById('sp-group-wrap');
  var usrWrap = document.getElementById('sp-user-wrap');
  if (scopeSel && grpWrap && usrWrap) {
    scopeSel.addEventListener('change', function () {
      var isInd = scopeSel.value === 'individual';
      grpWrap.style.display = isInd ? 'none' : '';
      usrWrap.style.display = isInd ? '' : 'none';
    });
  }
});
</script>
