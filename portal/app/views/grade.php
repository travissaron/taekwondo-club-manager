<?php
/** @var array $user @var array $grade @var array $progress @var array $stats @var array $overallStats */
$slug = $grade['slug'];
$allGrades = array_keys(grades());
$currentIndex = array_search($slug, $allGrades, true);
$prevSlug = ($currentIndex > 0) ? $allGrades[$currentIndex - 1] : null;
$nextSlug = ($currentIndex < count($allGrades) - 1) ? $allGrades[$currentIndex + 1] : null;
?>

<div class="crumbs">
  <a href="<?= e(url('/')) ?>">All Grades</a> &nbsp;/&nbsp; <?= e($grade['name']) ?>
</div>

<div class="mod-head" style="--belt-color: <?= e($grade['belt_color']) ?>; --belt-text: <?= e($grade['belt_text']) ?>;">
  <div class="grade-banner">
    <span class="belt-pill"><?= e($grade['belt']) ?></span>
    <span class="kanji-title"><?= e($grade['japanese']) ?></span>
    <?php if (!empty($grade['equivalency'])): ?>
      <span class="badge"><?= e($grade['equivalency']) ?></span>
    <?php endif; ?>
  </div>
  <h1><?= e($grade['name']) ?></h1>
  <p class="lede"><?= e($grade['purpose']) ?></p>
  <div class="meta">
    <span><b><?= $stats['done'] ?> of <?= $stats['total'] ?></b> requirements in this grade (<?= $stats['pct'] ?>%)</span>
    <span> · Overall to Shodan: <b><?= $overallStats['done'] ?> of <?= $overallStats['total'] ?></b> (<?= $overallStats['pct'] ?>%)</span>
    <span> · ⏳ Minimum Time: <b><?= e($grade['min_time']) ?></b></span>
    <?php if ($grade['points_required'] > 0): ?>
      <span> · 🏆 Contest Pathway Points: <b><?= $grade['points_required'] ?> pts</b></span>
    <?php endif; ?>
  </div>

  <?php if (!empty($grade['previous_gokyo_plus'])): ?>
    <div class="callout" style="margin-top:12px; border-left-color:var(--gold); background:var(--gold-bg);">
      <strong>🥋 Previous Belt Gokyu Plus:</strong> <?= e($grade['previous_gokyo_plus']) ?>
    </div>
  <?php endif; ?>

  <?php if (!empty($grade['advanced_criteria'])): ?>
    <div class="callout" style="margin-top:12px;">
      <strong>🌟 Advanced Grade Option:</strong> <?= e($grade['advanced_criteria']) ?>
      <span class="muted small">(If attempted and not passed, the Standard Grade is still awarded with constructive feedback.)</span>
    </div>
  <?php endif; ?>

  <div class="grade-progress-wrap" style="display:grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 16px;">
    <?= progress_bar($stats['done'], $stats['total'], $grade['name'] . " Progress: " . $stats['done'] . " of " . $stats['total']) ?>
    <?= progress_bar($overallStats['done'], $overallStats['total'], "Overall Shodan Progress: " . $overallStats['done'] . " of " . $overallStats['total']) ?>
  </div>
</div>

<div class="two-col">
  <!-- Left column: Interactive Checklist Sections -->
  <div class="checklist-container">
    <?php foreach ($grade['sections'] as $secKey => $sec): ?>
    <div class="panel">
      <h2><?= e($sec['title']) ?></h2>
      <?php if (!empty($sec['intro'])): ?>
        <p class="intro"><?= e($sec['intro']) ?></p>
      <?php endif; ?>

      <ul class="ticklist" data-grade="<?= e($slug) ?>">
        <?php foreach ($sec['items'] as $itemKey => $item):
          $prog = $progress[$itemKey] ?? null;
          $status = $prog['status'] ?? null;
          $isFailed = ($status === 'failed');
          $isDone = ($prog !== null && !$isFailed);
          $isSensei = ($prog && $prog['source'] === 'sensei');
        ?>
        <li class="tick-row <?= $isDone ? 'ok' : '' ?> <?= $isFailed ? 'failed-row' : '' ?> <?= $isSensei ? 'sensei-verified' : '' ?>"
            id="row-<?= e(str_replace(':', '-', $itemKey)) ?>"
            style="<?= $isFailed ? 'background: var(--err-bg); border-color: rgba(163,56,42,0.35); border-left: 4px solid var(--err);' : '' ?>">
          <form method="post" action="<?= e(url("/grade/$slug/toggle")) ?>" class="inline-tick-form">
            <?= csrf_field() ?>
            <input type="hidden" name="item_key" value="<?= e($itemKey) ?>">
            <input type="hidden" name="done" value="<?= $isDone ? '0' : '1' ?>">
            <button class="tick <?= $isDone ? 'ticked' : '' ?>" type="submit" aria-label="<?= $isDone ? 'Mark incomplete' : 'Mark complete' ?>">
              <?= $isDone ? tick_svg() : ($isFailed ? '✕' : '') ?>
            </button>
          </form>

          <div class="tick-text">
            <strong><?= e($item['label']) ?></strong>
            <?php if (!empty($item['sub'])): ?>
              <small class="sub-text"><?= e($item['sub']) ?></small>
            <?php endif; ?>

            <?php if ($prog): ?>
              <div class="tick-meta">
                <?php if ($isFailed): ?>
                  <span class="badge" style="background:var(--err); color:#fff;">
                    ⚠️ Requires Work / Failed on <?= e(fmt_dt($prog['completed_at'], 'j M Y')) ?>
                  </span>
                <?php elseif ($isSensei): ?>
                  <span class="badge sensei-badge">
                    <img src="<?= e(club_image('sensei_hanko')) ?>?v=<?= APP_VERSION ?>" width="16" height="16" alt="Sensei Mitome-in">
                    <?= e(term('instructor')) ?> Verified <?= e(fmt_dt($prog['completed_at'], 'j M Y')) ?>
                  </span>
                <?php else: ?>
                  <span class="badge self-badge">Self-checked <?= e(fmt_dt($prog['completed_at'], 'j M Y')) ?></span>
                <?php endif; ?>
                <?php if (!empty($prog['notes'])): ?>
                  <div class="prog-notes" style="<?= $isFailed ? 'color:var(--err); font-weight:600; font-style:normal; margin-top:4px;' : '' ?>">
                    Assessor Feedback: "<?= e($prog['notes']) ?>"
                  </div>
                <?php endif; ?>
              </div>
            <?php endif; ?>
          </div>
        </li>
        <?php endforeach; ?>
      </ul>
    </div>
    <?php endforeach; ?>
  </div>

  <!-- Right column: Guidance, Video Resources, and Sensei Endorsement -->
  <aside>
    <div class="panel">
      <h2>Dojang Grading Protocol</h2>
      <p class="intro small">
        Grading standards in <?= e(club_setting('club_name')) ?> for <strong><?= e($grade['name']) ?></strong>:
      </p>
      <ul class="small muted" style="padding-left:18px;">
        <li><strong>Commands &amp; Etiquette:</strong> Respond crisply to Korean commands (<em>Charyeot, Gyeongnye, Joonbi, Shijak, Baro, Geuman</em>) with proper dobok and belt.</li>
        <li><strong>Kibon &amp; Poomsae:</strong> Execute stances (<em>Seogi</em>), blocks (<em>Makgi</em>), strikes, and kicks (<em>Chagi</em>) with clean balance and rhythm.</li>
        <li><strong>Kyorugi &amp; Kyokpa:</strong> Wear full protective gear for sparring and demonstrate focused, accurate technique on board breaks.</li>
      </ul>
      <div class="callout">
        <strong>Sensei Verification &amp; Feedback</strong>: Self-checked items record your personal mat practice.
        During formal grading, your Sensei will stamp verified items or record specific technical feedback if an item needs work before a resit.
      </div>
    </div>

    <div class="panel">
      <h2>Taekwondo Reference Libraries</h2>
      <p class="intro small">Jump to the Kibon basics, Taegeuk &amp; Yudanja Poomsae, and Kyorugi scoring references:</p>
      <div class="companion">
        <a href="<?= e(url('/kibon')) ?>" class="video-link">
          <span>🥋 Kibon — Stances, Blocks &amp; Kicks</span>
          <small>All Kup/Dan</small>
        </a>
        <a href="<?= e(url('/kata')) ?>" class="video-link">
          <span>📜 Taegeuk &amp; Yudanja Poomsae</span>
          <small>Forms Library</small>
        </a>
        <a href="<?= e(url('/officiating')) ?>" class="video-link">
          <span>⚖️ Kyorugi Scoring &amp; Kyokpa Breaking</span>
          <small>WT Rules</small>
        </a>
      </div>
    </div>

    <div class="panel">
      <h2>Related Resources</h2>
      <div class="companion">
        <a href="<?= e(url('/fundamentals')) ?>">
          <span>⛩️ Five Tenets &amp; Dojang Etiquette</span>
          <small>Foundation</small>
        </a>
        <a href="<?= e(url('/terminology')) ?>">
          <span>📖 Korean Terminology Glossary</span>
          <small>Reference</small>
        </a>
        <a href="<?= e(url('/adaptive')) ?>">
          <span>♿ Adaptive Taekwondo (Para-TKD)</span>
          <small>Inclusive</small>
        </a>
        <a href="<?= e(url('/certificate')) ?>">
          <span>🪪 View Your Grading Slip</span>
          <small>Printable Assessment</small>
        </a>
      </div>
    </div>
  </aside>
</div>

<nav class="pager">
  <?php if ($prevSlug):
    $prev = grade_get($prevSlug); ?>
    <a href="<?= e(url("/grade/$prevSlug")) ?>" class="prev">
      <small>&larr; Previous Grade</small>
      <span><?= e($prev['name']) ?></span>
    </a>
  <?php else: ?>
    <div></div>
  <?php endif; ?>

  <?php if ($nextSlug):
    $next = grade_get($nextSlug); ?>
    <a href="<?= e(url("/grade/$nextSlug")) ?>" class="next">
      <small>Next Grade &rarr;</small>
      <span><?= e($next['name']) ?></span>
    </a>
  <?php else: ?>
    <a href="<?= e(url('/')) ?>" class="next">
      <small>Completed</small>
      <span>Return to Dashboard</span>
    </a>
  <?php endif; ?>
</nav>
