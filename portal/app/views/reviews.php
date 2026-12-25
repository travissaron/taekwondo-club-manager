<?php
/**
 * @var array $user
 * @var array $reviews
 * @var array $members
 */
$isSensei = user_is_sensei($user);
$latestReview = $reviews[0] ?? null;
$prevReview = $reviews[1] ?? null;
?>

<div class="crumbs">
  <a href="<?= e(url('/')) ?>"><?= e(term('nav_curriculum')) ?></a> &nbsp;/&nbsp; Periodic Reviews
</div>

<div class="mod-head">
  <div class="eyebrow"><?= e(t('reviews.eyebrow')) ?></div>
  <h1>Periodic Reviews (Group &amp; Individual)</h1>
  <p class="lede">
    Self-serve online periodic reviews (not intended for class time): set goals, record current level (grade, ranking, competition performance), outline steps to achieve goals, identify what needs work, and compare against your last review.
  </p>
</div>

<?php if ($latestReview && $prevReview): ?>
<div class="panel highlight-panel" style="margin-bottom:20px;">
  <h2 style="margin-top:0;">📊 Compare Latest vs Previous Review</h2>
  <div class="two-col" style="gap:16px;">
    <div style="padding:12px; background:var(--surface); border:1px solid var(--border); border-radius:8px;">
      <div class="eyebrow">Previous (<?= e($prevReview['review_date']) ?>)</div>
      <p class="small"><strong>Goals:</strong> <?= e($prevReview['goals']) ?></p>
      <p class="small"><strong>Current Level:</strong> <?= e($prevReview['current_level'] ?? '—') ?></p>
      <p class="small"><strong>Steps:</strong> <?= e($prevReview['steps_to_achieve'] ?? '—') ?></p>
      <p class="small" style="margin-bottom:0;"><strong>Needs Work:</strong> <?= e($prevReview['what_needs_work'] ?? '—') ?></p>
    </div>
    <div style="padding:12px; background:var(--surface); border:2px solid var(--ok); border-radius:8px;">
      <div class="eyebrow" style="color:var(--ok);">Latest (<?= e($latestReview['review_date']) ?>)</div>
      <p class="small"><strong>Goals:</strong> <?= e($latestReview['goals']) ?></p>
      <p class="small"><strong>Current Level:</strong> <?= e($latestReview['current_level'] ?? '—') ?></p>
      <p class="small"><strong>Steps:</strong> <?= e($latestReview['steps_to_achieve'] ?? '—') ?></p>
      <p class="small" style="margin-bottom:0;"><strong>Needs Work:</strong> <?= e($latestReview['what_needs_work'] ?? '—') ?></p>
    </div>
  </div>
</div>
<?php endif; ?>

<div class="two-col">
  <div>
    <div class="panel">
      <h2>Review History (<?= count($reviews) ?>)</h2>
      <?php if (empty($reviews)): ?>
        <p class="muted">No periodic reviews recorded yet.</p>
      <?php else: ?>
        <div style="display:flex; flex-direction:column; gap:12px;">
          <?php foreach ($reviews as $rv): ?>
          <article class="panel" style="margin-bottom:0; background:var(--surface);">
            <div style="display:flex; justify-content:space-between; align-items:center; gap:8px; flex-wrap:wrap;">
              <div>
                <strong><?= e($rv['review_date']) ?></strong>
                <span class="badge" style="font-size:11px; margin-left:6px;"><?= $rv['scope'] === 'group' ? 'Group: ' . e($rv['target_group'] ?? 'All') : 'Individual: ' . e($rv['member_name'] ?? $user['name']) ?></span>
              </div>
              <?php if ($isSensei || (int)$rv['created_by'] === (int)$user['id']): ?>
              <form method="post" action="<?= e(url('/reviews')) ?>" class="inline">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="review_id" value="<?= (int)$rv['id'] ?>">
                <button type="submit" class="link small" title="Delete">&times;</button>
              </form>
              <?php endif; ?>
            </div>
            <dl style="margin:8px 0 0; font-size:13.5px; line-height:1.5;">
              <dt style="font-weight:700; color:var(--accent-mid);">Goals:</dt><dd style="margin:0 0 6px 0;"><?= e($rv['goals']) ?></dd>
              <?php if (!empty($rv['current_level'])): ?>
                <dt style="font-weight:700; color:var(--accent-mid);">Current Level (Grade / Ranking / Comp):</dt><dd style="margin:0 0 6px 0;"><?= e($rv['current_level']) ?></dd>
              <?php endif; ?>
              <?php if (!empty($rv['steps_to_achieve'])): ?>
                <dt style="font-weight:700; color:var(--accent-mid);">Steps to Achieving Goals:</dt><dd style="margin:0 0 6px 0;"><?= e($rv['steps_to_achieve']) ?></dd>
              <?php endif; ?>
              <?php if (!empty($rv['what_needs_work'])): ?>
                <dt style="font-weight:700; color:var(--err);">What Needs Work:</dt><dd style="margin:0;"><?= e($rv['what_needs_work']) ?></dd>
              <?php endif; ?>
            </dl>
          </article>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>

  <aside>
    <div class="panel highlight-panel">
      <h2>New Periodic Review</h2>
      <form method="post" action="<?= e(url('/reviews')) ?>" class="stack">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="add">
        <div class="cert-field-row" style="margin-bottom:0;">
          <label>Scope
            <select name="scope" id="rv-scope-select" class="select-box">
              <option value="individual">Individual</option>
              <?php if ($isSensei): ?>
                <option value="group">Group / Squad</option>
              <?php endif; ?>
            </select>
          </label>
          <label>Review Date <input type="date" name="review_date" value="<?= date('Y-m-d') ?>" required class="input-text"></label>
        </div>
        <label id="rv-group-wrap" style="display:none;">
          Target Group
          <select name="target_group" class="select-box">
            <?php foreach (['All', 'Kids', 'Teens', 'Adults', 'Performance'] as $g): ?>
              <option value="<?= e($g) ?>"><?= e($g) ?></option>
            <?php endforeach; ?>
          </select>
        </label>
        <label id="rv-user-wrap">
          Judoka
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
        <label>Goals <textarea name="goals" rows="2" required placeholder="e.g. Achieve 3rd Kyu, medal at State Open, improve left-side throws"></textarea></label>
        <label>Current Level (Goal Measures: Grade / Ranking / Comp) <input type="text" name="current_level" placeholder="e.g. 4th Kyu, 3-2 record at Club Open" class="input-text"></label>
        <label>Steps to Achieving Goals <textarea name="steps_to_achieve" rows="2" placeholder="e.g. 2x/week mat + 1x S&C, drill Uchi-mata 50 reps/session"></textarea></label>
        <label>What Needs Work <textarea name="what_needs_work" rows="2" placeholder="e.g. Grip breaking against lefties, ne-waza turtle escapes"></textarea></label>
        <button type="submit" class="btn primary">+ Save Periodic Review</button>
      </form>
    </div>
  </aside>
</div>

<script>
document.getElementById('rv-scope-select')?.addEventListener('change', function () {
  var isInd = this.value === 'individual';
  document.getElementById('rv-group-wrap').style.display = isInd ? 'none' : '';
  document.getElementById('rv-user-wrap').style.display = isInd ? '' : 'none';
});
</script>
