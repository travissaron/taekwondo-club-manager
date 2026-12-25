<?php /** @var array $poomsae */ ?>
<section class="page-head">
  <div class="eyebrow">Poomsae · 품새 · Formal Patterns</div>
  <h1>Taegeuk &amp; Yudanja Poomsae Library</h1>
  <p class="lede">
    The eight Taegeuk colour-belt forms (<em>Il Jang</em> to <em>Pal Jang</em>) and Black Belt Yudanja patterns.
  </p>
</section>

<div class="card">
  <div class="table-wrap" style="overflow-x:auto;">
    <table class="data-table" style="width:100%; border-collapse:collapse;">
      <thead>
        <tr>
          <th style="text-align:left; padding:10px 12px; border-bottom:1px solid var(--border);">Poomsae</th>
          <th style="text-align:left; padding:10px 12px; border-bottom:1px solid var(--border);">Trigram / Meaning</th>
          <th style="text-align:left; padding:10px 12px; border-bottom:1px solid var(--border); white-space:nowrap;">Grade</th>
          <th style="text-align:left; padding:10px 12px; border-bottom:1px solid var(--border);">Key Focus</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($poomsae as $p): ?>
          <tr>
            <td style="padding:10px 12px; border-bottom:1px solid var(--border); font-weight:600;"><?= e($p['name']) ?></td>
            <td style="padding:10px 12px; border-bottom:1px solid var(--border);"><em><?= e($p['meaning']) ?></em></td>
            <td style="padding:10px 12px; border-bottom:1px solid var(--border); white-space:nowrap;"><span class="pill"><?= e($p['grade']) ?></span></td>
            <td style="padding:10px 12px; border-bottom:1px solid var(--border);"><?= e($p['focus']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
