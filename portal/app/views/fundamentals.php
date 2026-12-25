<?php /** @var array $tenets */ ?>
<section class="page-head">
  <div class="eyebrow">Tenets &amp; Dojang Etiquette · 태권도</div>
  <h1>Five Tenets of Taekwondo &amp; Dojang Etiquette</h1>
  <p class="lede">
    The moral and behavioural foundation of Taekwondo training inside and outside the dojang.
  </p>
</section>

<div class="grid-2" style="display:grid; grid-template-columns:repeat(auto-fit, minmax(300px, 1fr)); gap:16px;">
  <div class="card">
    <h2>The Five Tenets</h2>
    <ul style="line-height:1.65;">
      <?php foreach ($tenets['tenets'] as $t): ?>
        <li style="margin-bottom:8px;">
          <strong><?= e($t['en']) ?> (<?= e($t['kr']) ?>):</strong> <?= e($t['desc']) ?>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
  <div class="card">
    <h2>Dojang Etiquette &amp; Safety</h2>
    <ul style="line-height:1.65;">
      <?php foreach ($tenets['etiquette'] as $rule): ?>
        <li style="margin-bottom:8px;"><?= e($rule) ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
</div>
