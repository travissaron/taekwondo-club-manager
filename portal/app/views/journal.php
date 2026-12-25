<?php
/**
 * @var array $user
 * @var array $targetUser
 * @var array $entries
 */
$isOther = ((int)$targetUser['id'] !== (int)$user['id']);
$qSuffix = $isOther ? '?user_id=' . (int)$targetUser['id'] : '';
$moodOptions = ['Focused', 'Energized', 'Challenged', 'Frustrated', 'Breakthrough', 'Calm / Reflective'];
?>

<div class="crumbs">
  <?php if ($isOther): ?>
    <a href="<?= e(url('/admin')) ?>">Sensei Portal</a> &nbsp;/&nbsp;
    <a href="<?= e(url('/admin/student/' . $targetUser['id'])) ?>"><?= e($targetUser['name']) ?></a> &nbsp;/&nbsp; Reflective Journal
  <?php else: ?>
    <a href="<?= e(url('/')) ?>">Syllabus</a> &nbsp;/&nbsp; Reflective Journal
  <?php endif; ?>
</div>

<div class="mod-head">
  <div class="eyebrow">Personal Judo Reflection &amp; Mindset · 内省日誌</div>
  <h1>Reflective Journal — <?= e($targetUser['name']) ?></h1>
  <p class="lede">
    Record personal reflections after training, competitions, or kata practice. Entries can remain private or be shared with your Sensei for coaching feedback.
  </p>
</div>

<div class="two-col">
  <div>
    <div class="panel">
      <h2>Journal Entries (<?= count($entries) ?>)</h2>
      <?php if (empty($entries)): ?>
        <p class="muted">No reflective journal entries yet.</p>
      <?php else: ?>
        <div style="display:flex; flex-direction:column; gap:12px;">
          <?php foreach ($entries as $en): ?>
          <article class="panel" style="margin-bottom:0; background:var(--surface);">
            <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:10px; flex-wrap:wrap;">
              <div>
                <h3 style="margin:0;"><?= e($en['title']) ?></h3>
                <div class="small muted" style="margin-top:2px;">
                  <?= e($en['entry_date']) ?>
                  <?php if (!empty($en['mood'])): ?>
                    · <span class="badge" style="font-size:11px;"><?= e($en['mood']) ?></span>
                  <?php endif; ?>
                  · <?= !empty($en['shared_with_sensei']) ? '<span class="badge sensei-badge" style="font-size:11px;">Shared with Sensei</span>' : '<span class="badge" style="font-size:11px;">Private</span>' ?>
                </div>
              </div>
              <?php if (!$isOther): ?>
              <div style="white-space:nowrap;">
                <button type="button" class="link small" title="Edit" onclick="var r=document.getElementById('edit-j-<?= (int)$en['id'] ?>'); r.style.display=(r.style.display==='none'?'block':'none');">✎</button>
                <form method="post" action="<?= e(url('/journal')) ?>" class="inline">
                  <?= csrf_field() ?>
                  <input type="hidden" name="action" value="delete">
                  <input type="hidden" name="entry_id" value="<?= (int)$en['id'] ?>">
                  <button type="submit" class="link small" title="Delete">&times;</button>
                </form>
              </div>
              <?php endif; ?>
            </div>
            <p style="margin:10px 0 0; white-space:pre-wrap; line-height:1.6; color:var(--text-2);"><?= e($en['content']) ?></p>

            <?php if (!$isOther): ?>
            <div id="edit-j-<?= (int)$en['id'] ?>" style="display:none; margin-top:12px; padding-top:10px; border-top:1px solid var(--border);">
              <form method="post" action="<?= e(url('/journal')) ?>" class="stack" style="gap:8px;">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="entry_id" value="<?= (int)$en['id'] ?>">
                <div class="cert-field-row" style="margin-bottom:0;">
                  <label>Date <input type="date" name="entry_date" value="<?= e($en['entry_date']) ?>" required class="input-text"></label>
                  <label>Mood / State
                    <select name="mood" class="select-box">
                      <option value="">—</option>
                      <?php foreach ($moodOptions as $mo): ?>
                        <option value="<?= e($mo) ?>" <?= (($en['mood'] ?? '') === $mo) ? 'selected' : '' ?>><?= e($mo) ?></option>
                      <?php endforeach; ?>
                    </select>
                  </label>
                </div>
                <label>Title <input type="text" name="title" value="<?= e($en['title']) ?>" required class="input-text"></label>
                <label>Reflection <textarea name="content" rows="3" required><?= e($en['content']) ?></textarea></label>
                <label style="flex-direction:row; align-items:center; gap:6px; font-weight:500; cursor:pointer;">
                  <input type="checkbox" name="shared_with_sensei" value="1" <?= !empty($en['shared_with_sensei']) ? 'checked' : '' ?>>
                  Share with Sensei
                </label>
                <div style="display:flex; gap:8px;">
                  <button type="submit" class="btn-sm primary">Save Changes</button>
                  <button type="button" class="btn-sm" onclick="document.getElementById('edit-j-<?= (int)$en['id'] ?>').style.display='none';">Cancel</button>
                </div>
              </form>
            </div>
            <?php endif; ?>
          </article>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>

  <?php if (!$isOther): ?>
  <aside>
    <div class="panel highlight-panel">
      <h2>New Journal Entry</h2>
      <form method="post" action="<?= e(url('/journal')) ?>" class="stack">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="add">
        <div class="cert-field-row" style="margin-bottom:0;">
          <label>Date <input type="date" name="entry_date" value="<?= date('Y-m-d') ?>" required class="input-text"></label>
          <label>Mood / State
            <select name="mood" class="select-box">
              <option value="">—</option>
              <?php foreach ($moodOptions as $mo): ?>
                <option value="<?= e($mo) ?>"><?= e($mo) ?></option>
              <?php endforeach; ?>
            </select>
          </label>
        </div>
        <label>Title / Prompt <input type="text" name="title" required placeholder="e.g. What clicked in tonight's randori" class="input-text"></label>
        <label>Reflection <textarea name="content" rows="5" required placeholder="What went well? What felt awkward? What will you focus on next session?"></textarea></label>
        <label style="flex-direction:row; align-items:center; gap:6px; font-weight:500; cursor:pointer;">
          <input type="checkbox" name="shared_with_sensei" value="1" checked>
          Share this entry with my Sensei
        </label>
        <button type="submit" class="btn primary">+ Save Journal Entry</button>
      </form>
    </div>
  </aside>
  <?php endif; ?>
</div>
