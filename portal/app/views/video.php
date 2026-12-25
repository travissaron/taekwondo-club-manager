<?php
/** @var array $user */
$videoDir = APP_ROOT . '/videos';
$localVideos = [];
if (is_dir($videoDir)) {
    foreach (scandir($videoDir) as $f) {
        if (preg_match('/\.(mp4|webm)$/i', $f)) {
            $localVideos[] = $f;
        }
    }
}
?>

<div class="crumbs">
  <a href="<?= e(url('/')) ?>"><?= e(term('nav_curriculum')) ?></a> &nbsp;/&nbsp; Video Vault
</div>

<div class="mod-head">
  <div class="eyebrow">Technical Video Vault</div>
  <h1>Video Demonstrations &amp; Analysis</h1>
  <p class="lede">
    Place local MP4/WebM Poomsae or Kyorugi clips in <code>portal/videos/</code> for byte-range streaming, or embed your dojang's YouTube references below.
  </p>
</div>

<div class="card" style="margin-bottom:20px;">
  <h2>Local Video Library (<code>portal/videos/</code>)</h2>
  <?php if (empty($localVideos)): ?>
    <p class="muted">No local <code>.mp4</code> or <code>.webm</code> files found in <code>portal/videos/</code> yet. Drop video files into that folder on your host to stream them here with byte-range seek support.</p>
  <?php else: ?>
    <div style="display:grid; gap:16px;">
      <?php foreach ($localVideos as $vf): ?>
        <div>
          <strong><?= e($vf) ?></strong>
          <video controls preload="metadata" style="width:100%; max-width:640px; border-radius:8px; margin-top:6px; display:block;">
            <source src="<?= e(url('/video/stream/' . rawurlencode($vf))) ?>">
          </video>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>

<div class="card">
  <h2>Adding YouTube Technique Links</h2>
  <p class="small">
    To embed club or federation YouTube demonstrations directly on this page or on individual grade pages, edit <code>portal/app/views/video.php</code> or <code>portal/app/views/grade.php</code> with your trusted instructor YouTube URLs.
  </p>
</div>
