<?php /** @var array $adaptiveDescs */ ?>
<?php $meta = $adaptiveDescs['meta'] ?? []; $pathways = $adaptiveDescs['pathways'] ?? []; ?>
<section class="page-head">
  <div class="eyebrow">Para-Taekwondo · Inclusive Dojang</div>
  <h1><?= e($meta['title'] ?? 'Adaptive & Inclusive Taekwondo Guidelines') ?></h1>
  <p class="lede"><?= e($meta['note'] ?? '') ?></p>
</section>

<div class="stack" style="display:grid; gap:16px;">
  <?php foreach ($pathways as $p): ?>
    <article class="card">
      <h2><?= e($p['title']) ?></h2>
      <p class="muted"><?= e($p['summary']) ?></p>
      <div class="grid-2" style="display:grid; grid-template-columns:repeat(auto-fit, minmax(260px, 1fr)); gap:12px; margin-top:12px;">
        <div>
          <strong>Kibon &amp; Poomsae</strong>
          <p class="small"><?= e($p['kibon_poomsae']) ?></p>
        </div>
        <div>
          <strong>Kyorugi &amp; Breaking</strong>
          <p class="small"><?= e($p['kyorugi_breaking']) ?></p>
        </div>
      </div>
    </article>
  <?php endforeach; ?>
</div>
