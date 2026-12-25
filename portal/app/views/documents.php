<?php
/** @var array $user @var array $docs */
?>

<div class="crumbs">
  <a href="<?= e(url('/')) ?>"><?= e(term('nav_curriculum')) ?></a> &nbsp;/&nbsp; Documents Library
</div>

<div class="mod-head">
  <div class="eyebrow">Reference Library</div>
  <h1>Syllabus &amp; Governance Documents</h1>
  <p class="lede">
    Official grading requirements, technique taxonomies, referee exam guides, and club code of conduct.
  </p>
</div>

<div class="docs-grid">
  <?php foreach ($docs as $key => $d):
    $pdfName = $d['pdf'] ?? $d['filename'] ?? '';
    $hasPdf = $pdfName !== '';
    $filePath = $hasPdf ? (APP_ROOT . '/docs/' . $pdfName) : '';
    $exists = $hasPdf && is_file($filePath);
    $extUrl = trim((string)($d['url'] ?? ''));
    $sizeStr = $exists ? round(filesize($filePath) / 1024) . ' KB' : ($extUrl !== '' ? 'External Resource' : 'Not synced yet');
  ?>
  <article class="doc-card">
    <div class="doc-meta">
      <span class="badge"><?= e($d['category']) ?></span>
      <span class="muted small"><?= e($sizeStr) ?></span>
    </div>
    <h3><?= e($d['title']) ?></h3>
    <p><?= e($d['desc'] ?? $d['description'] ?? '') ?></p>
    <div class="doc-actions">
      <?php if ($exists): ?>
        <a href="<?= e(url("/doc/download/$key")) ?>" target="_blank" rel="noopener" class="btn primary btn-sm">
          📥 Open / Download (PDF)
        </a>
      <?php elseif ($extUrl !== ''): ?>
        <a href="<?= e($extUrl) ?>" target="_blank" rel="noopener" class="btn primary btn-sm">
          🔗 Open Official Resource &rarr;
        </a>
      <?php else: ?>
        <span class="btn btn-sm disabled">PDF Pending Sync</span>
      <?php endif; ?>
    </div>
  </article>
  <?php endforeach; ?>
</div>

<?php if (!empty($officiating)): ?>
<div class="panel" style="margin-top:32px;">
  <div class="eyebrow" style="margin-bottom:4px;">External Governing Bodies</div>
  <h2>Refereeing &amp; Coaching Official Links</h2>
  <p class="intro small">Direct links to International Judo Federation (IJF) regulations and Judo Australia (JA) officiating &amp; coaching portals.</p>

  <div class="docs-grid" style="margin-top:14px;">
    <?php foreach (array_merge($officiating['refereeing'] ?? [], $officiating['coaching'] ?? []) as $res): ?>
    <article class="doc-card">
      <div class="doc-meta">
        <span class="badge"><?= e($res['category']) ?></span>
        <span class="muted small mono" style="font-size:11px;"><?= e($res['filename']) ?></span>
      </div>
      <h3><?= e($res['title']) ?></h3>
      <p><?= e($res['desc']) ?></p>
      <div class="doc-actions">
        <a href="<?= e($res['url']) ?>" target="_blank" rel="noopener" class="btn primary btn-sm">
          🔗 Open Official Link &rarr;
        </a>
      </div>
    </article>
    <?php endforeach; ?>
  </div>
</div>
<?php endif; ?>
