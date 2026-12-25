<?php
/** @var array $user @var array $resources */
?>

<div class="crumbs">
  <a href="<?= e(url('/')) ?>">Syllabus</a> &nbsp;/&nbsp; Refereeing &amp; Coaching
</div>

<div class="mod-head">
  <div class="eyebrow">Officiating &amp; Instruction · 審判・指導者資格</div>
  <h1>Refereeing &amp; Coaching Resources</h1>
  <p class="lede">
    Official International Judo Federation (IJF) competition regulations and Judo Australia (JA) accreditation portals
    required for Senior Kyu knowledge progression, Shodan theoretical refereeing exams, and coaching qualifications.
  </p>
</div>

<!-- Refereeing Section -->
<div class="panel">
  <div class="eyebrow" style="margin-bottom:4px;">審判 · Shinpan</div>
  <h2>Refereeing (IJF &amp; Judo Australia)</h2>
  <p class="intro small">
    Official rulesets, referee hand signals, scoring standards, and Australian accreditation requirements.
  </p>

  <div class="docs-grid" style="margin-top:14px;">
    <?php foreach ($resources['refereeing'] as $r): ?>
    <article class="doc-card">
      <div class="doc-meta">
        <span class="badge"><?= e($r['category']) ?></span>
        <span class="muted small mono" style="font-size:11.5px;"><?= e($r['filename']) ?></span>
      </div>
      <h3><?= e($r['title']) ?></h3>
      <p><?= e($r['desc']) ?></p>
      <div class="doc-actions">
        <a href="<?= e($r['url']) ?>" target="_blank" rel="noopener" class="btn primary btn-sm">
          🔗 Open Official Resource &rarr;
        </a>
      </div>
    </article>
    <?php endforeach; ?>
  </div>

  <div class="callout" style="margin-top:18px;">
    <strong>Related Portal Tools:</strong>
    Review the <a href="<?= e(url('/terminology')) ?>">Japanese Terminology &amp; Referee Signals Glossary</a> or browse local PDFs in the <a href="<?= e(url('/documents')) ?>">Documents Library</a>.
  </div>
</div>

<!-- Coaching Section -->
<div class="panel">
  <div class="eyebrow" style="margin-bottom:4px;">指導者資格 · Shidōsha</div>
  <h2>Coaching Accreditation (Judo Australia)</h2>
  <p class="intro small">
    National coaching accreditation courses, instructional methodology, safety governance, and Shodan coaching prerequisites.
  </p>

  <div class="docs-grid" style="margin-top:14px;">
    <?php foreach ($resources['coaching'] as $c): ?>
    <article class="doc-card">
      <div class="doc-meta">
        <span class="badge"><?= e($c['category']) ?></span>
        <span class="muted small mono" style="font-size:11.5px;"><?= e($c['filename']) ?></span>
      </div>
      <h3><?= e($c['title']) ?></h3>
      <p><?= e($c['desc']) ?></p>
      <div class="doc-actions">
        <a href="<?= e($c['url']) ?>" target="_blank" rel="noopener" class="btn primary btn-sm">
          🔗 Open Coach Accreditation Portal &rarr;
        </a>
      </div>
    </article>
    <?php endforeach; ?>
  </div>
</div>
