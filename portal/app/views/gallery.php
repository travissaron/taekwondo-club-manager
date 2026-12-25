<?php
/**
 * @var array $user
 * @var array $targetUser
 * @var array $items
 * @var array $clubItems
 */
$isOther = ((int)$targetUser['id'] !== (int)$user['id']);
$qSuffix = $isOther ? '?user_id=' . (int)$targetUser['id'] : '';

if (!function_exists('gallery_youtube_id')) {
    function gallery_youtube_id(?string $url): ?string {
        if (!$url) return null;
        if (preg_match('~(?:youtu\.be/|youtube\.com/(?:watch\?v=|embed/|shorts/))([A-Za-z0-9_-]{11})~', $url, $m)) {
            return $m[1];
        }
        return null;
    }
}
?>

<div class="crumbs">
  <?php if ($isOther): ?>
    <a href="<?= e(url('/admin')) ?>">Sensei Portal</a> &nbsp;/&nbsp;
    <a href="<?= e(url('/admin/student/' . $targetUser['id'])) ?>"><?= e($targetUser['name']) ?></a> &nbsp;/&nbsp; Video &amp; Photo Gallery
  <?php else: ?>
    <a href="<?= e(url('/')) ?>">Syllabus</a> &nbsp;/&nbsp; Video &amp; Photo Gallery
  <?php endif; ?>
</div>

<div class="mod-head">
  <div class="eyebrow">Training Clips, Photos &amp; Technical Annotations · 映像・写真ギャラリー</div>
  <h1>Video &amp; Photo Gallery — <?= e($targetUser['name']) ?></h1>
  <p class="lede">
    Upload training photos or videos (or link YouTube clips), share with your Sensei or the club, and add timestamped coaching comments &amp; annotations.
  </p>
</div>

<div class="two-col">
  <div>
    <div class="panel">
      <h2><?= e($targetUser['name']) ?>'s Gallery (<?= count($items) ?>)</h2>
      <?php if (empty($items)): ?>
        <p class="muted">No photos or videos uploaded yet.</p>
      <?php else: ?>
        <div style="display:flex; flex-direction:column; gap:16px;">
          <?php foreach ($items as $it):
            $comments = gallery_comments_list((int)$it['id']);
            $ytId = gallery_youtube_id($it['youtube_url'] ?? null);
          ?>
          <article class="panel" style="margin-bottom:0; background:var(--surface);">
            <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:10px; flex-wrap:wrap; margin-bottom:8px;">
              <div>
                <h3 style="margin:0;"><?= e($it['title']) ?></h3>
                <small class="muted">
                  <?= e(fmt_dt($it['created_at'], 'j M Y')) ?> ·
                  <span class="badge" style="font-size:11px;"><?= e(ucfirst($it['visibility'])) ?></span>
                </small>
              </div>
              <?php if (!$isOther || user_is_sensei($user)): ?>
              <form method="post" action="<?= e(url('/gallery' . $qSuffix)) ?>" class="inline">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="item_id" value="<?= (int)$it['id'] ?>">
                <button type="submit" class="link small" title="Delete">&times;</button>
              </form>
              <?php endif; ?>
            </div>

            <?php if ($ytId): ?>
              <div class="player" style="margin-bottom:10px;">
                <iframe width="100%" height="100%" src="https://www.youtube.com/embed/<?= e($ytId) ?>?rel=0" frameborder="0" allowfullscreen></iframe>
              </div>
            <?php elseif (!empty($it['file_path'])): ?>
              <?php if ($it['media_type'] === 'video_file'): ?>
                <video controls style="width:100%; max-height:360px; border-radius:8px; margin-bottom:10px; background:#000;">
                  <source src="<?= e(asset($it['file_path'])) ?>">
                </video>
              <?php else: ?>
                <img src="<?= e(asset($it['file_path'])) ?>" alt="<?= e($it['title']) ?>" style="max-width:100%; max-height:380px; border-radius:8px; margin-bottom:10px; display:block;">
              <?php endif; ?>
            <?php endif; ?>

            <?php if (!empty($it['caption'])): ?>
              <p class="small" style="margin:0 0 10px; color:var(--text-2);"><?= e($it['caption']) ?></p>
            <?php endif; ?>

            <!-- Comments & Timestamp Annotations -->
            <div style="border-top:1px solid var(--border); padding-top:10px;">
              <strong class="small">Commentary &amp; Annotations (<?= count($comments) ?>)</strong>
              <?php if (!empty($comments)): ?>
                <div style="display:flex; flex-direction:column; gap:6px; margin:8px 0;">
                  <?php foreach ($comments as $cm): ?>
                    <div style="padding:6px 10px; background:var(--surface-2); border-radius:6px; font-size:13px;">
                      <div style="display:flex; justify-content:space-between; gap:8px;">
                        <strong><?= e($cm['author_name']) ?></strong>
                        <small class="muted"><?= e(fmt_dt($cm['created_at'], 'j M, g:i a')) ?></small>
                      </div>
                      <div style="margin-top:2px;">
                        <?php if (!empty($cm['timestamp_label'])): ?>
                          <span class="badge" style="font-size:11px; margin-right:4px;">⏱ <?= e($cm['timestamp_label']) ?></span>
                        <?php endif; ?>
                        <?= e($cm['comment']) ?>
                      </div>
                    </div>
                  <?php endforeach; ?>
                </div>
              <?php endif; ?>

              <form method="post" action="<?= e(url('/gallery' . $qSuffix)) ?>" style="display:flex; gap:6px; flex-wrap:wrap; margin-top:8px;">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="add_comment">
                <input type="hidden" name="item_id" value="<?= (int)$it['id'] ?>">
                <input type="text" name="timestamp_label" placeholder="Time (e.g. 0:42)" style="width:110px; padding:5px 8px; font-size:12.5px;" class="input-text">
                <input type="text" name="comment" required placeholder="Add coaching note or annotation..." style="flex:1; min-width:180px; padding:5px 8px; font-size:12.5px;" class="input-text">
                <button type="submit" class="btn-sm primary">Post</button>
              </form>
            </div>
          </article>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>

    <?php if (!$isOther && !empty($clubItems)): ?>
    <div class="panel">
      <h2>Club-Shared Gallery Highlights (<?= count($clubItems) ?>)</h2>
      <div style="display:flex; flex-direction:column; gap:12px;">
        <?php foreach ($clubItems as $ci): ?>
          <div style="padding:10px; border:1px solid var(--border); border-radius:8px;">
            <strong><?= e($ci['title']) ?></strong> <small class="muted">by <?= e($ci['owner_name']) ?> · <?= e(fmt_dt($ci['created_at'], 'j M Y')) ?></small>
            <?php if (!empty($ci['caption'])): ?>
              <div class="small muted" style="margin-top:3px;"><?= e($ci['caption']) ?></div>
            <?php endif; ?>
            <div style="margin-top:6px;">
              <a href="<?= e(url('/gallery?user_id=' . (int)$ci['user_id'])) ?>" class="btn-sm">View &amp; Comment &rarr;</a>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endif; ?>
  </div>

  <?php if (!$isOther): ?>
  <aside>
    <div class="panel highlight-panel">
      <h2>Add Photo or Video</h2>
      <form method="post" action="<?= e(url('/gallery')) ?>" enctype="multipart/form-data" class="stack">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="add">
        <label>Title <input type="text" name="title" required placeholder="e.g. Wednesday Randori — Uchi-mata entry" class="input-text"></label>
        <label>Upload Photo or Video (JPG/PNG/WEBP/MP4)
          <input type="file" name="media_file" accept="image/png,image/jpeg,image/webp,video/mp4,video/quicktime" class="input-text">
        </label>
        <label>Or YouTube URL (Optional)
          <input type="url" name="youtube_url" placeholder="https://www.youtube.com/watch?v=..." class="input-text">
        </label>
        <label>Caption / Context
          <textarea name="caption" rows="2" placeholder="Session notes or what you'd like feedback on..."></textarea>
        </label>
        <label>Visibility / Sharing
          <select name="visibility" class="select-box">
            <option value="sensei">Shared with Senseis</option>
            <option value="club">Shared with Club Members</option>
            <option value="private">Private (Only Me)</option>
          </select>
        </label>
        <button type="submit" class="btn primary">+ Add to Gallery</button>
      </form>
    </div>
  </aside>
  <?php endif; ?>
</div>
