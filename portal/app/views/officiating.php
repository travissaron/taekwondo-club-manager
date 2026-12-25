<?php /** @var array $kyorugi */ ?>
<section class="page-head">
  <div class="eyebrow">Kyorugi &amp; Kyokpa · 겨루기 · 격파</div>
  <h1>Kyorugi Scoring, Board Breaking &amp; Coaching</h1>
  <p class="lede">
    World Taekwondo (WT) style Kyorugi point values, penalties, and board-breaking (<em>Kyokpa</em>) progression.
  </p>
</section>

<div class="card" style="margin-bottom:20px;">
  <h2>WT-Aligned Kyorugi Scoring</h2>
  <div class="table-wrap" style="overflow-x:auto;">
    <table class="data-table" style="width:100%; border-collapse:collapse;">
      <thead>
        <tr>
          <th style="text-align:left; padding:10px 12px; border-bottom:1px solid var(--border);">Technique / Event</th>
          <th style="text-align:left; padding:10px 12px; border-bottom:1px solid var(--border); white-space:nowrap;">Points</th>
          <th style="text-align:left; padding:10px 12px; border-bottom:1px solid var(--border);">Notes</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($kyorugi['scoring'] as $row): ?>
          <tr>
            <td style="padding:10px 12px; border-bottom:1px solid var(--border); font-weight:600;"><?= e($row['action']) ?></td>
            <td style="padding:10px 12px; border-bottom:1px solid var(--border); white-space:nowrap;"><span class="pill"><?= e($row['pts']) ?></span></td>
            <td style="padding:10px 12px; border-bottom:1px solid var(--border);"><?= e($row['notes']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="card">
  <h2>Board Breaking (Kyokpa)</h2>
  <p><?= e($kyorugi['breaking']) ?></p>
</div>
