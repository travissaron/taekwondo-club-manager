<?php
/** @var array $user @var array $katame @var array $progress */
?>

<div class="crumbs">
  <a href="<?= e(url('/')) ?>"><?= e(term('nav_curriculum')) ?></a> &nbsp;/&nbsp; Katame-Waza Library
</div>

<div class="mod-head">
  <div class="eyebrow">Groundwork Curriculum</div>
  <h1>Katame-Waza (Groundwork Library)</h1>
  <p class="lede">
    Comprehensive classification of Kodokan groundwork techniques: Hold Downs (Osaekomi-waza),
    Strangles &amp; Chokes (Shime-waza), and Joint Locks (Kansetsu-waza).
  </p>
</div>

<div class="katame-sections">
  <?php foreach ($katame as $secKey => $sec): ?>
  <div class="panel">
    <div class="panel-head-flex">
      <div>
        <h2><?= e($sec['title']) ?></h2>
        <span class="muted small"><?= count($sec['techniques']) ?> Techniques</span>
      </div>
      <?php if (!empty($sec['video_url'])): ?>
        <a href="<?= e($sec['video_url']) ?>" target="_blank" rel="noopener" class="btn-sm">
          📹 Watch Demonstration &rarr;
        </a>
      <?php endif; ?>
    </div>

    <div class="throw-table-wrap">
      <table class="throw-table">
        <thead>
          <tr>
            <th>Technique</th>
            <th>Kanji</th>
            <th>English Translation</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($sec['techniques'] as $t): ?>
          <tr>
            <td class="bold"><?= e($t['name']) ?></td>
            <td class="kanji-col"><?= e($t['kanji']) ?></td>
            <td class="muted"><?= e($t['trans']) ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
  <?php endforeach; ?>
</div>
