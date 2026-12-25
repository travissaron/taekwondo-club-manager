<?php
/** @var array $user @var array $terms */
?>

<div class="crumbs">
  <a href="<?= e(url('/')) ?>"><?= e(term('nav_curriculum')) ?></a> &nbsp;/&nbsp; Terminology &amp; Commands
</div>

<div class="mod-head">
  <div class="eyebrow"><?= e(term('venue')) ?> Vocabulary &amp; Competition Commands</div>
  <h1>Terminology &amp; Commands</h1>
  <p class="lede">
    Essential Korean terms, stances, and referee commands used in Taekwondo.
  </p>
</div>

<div class="panel">
  <div class="search-wrap">
    <input type="text" id="term-search" placeholder="Search terminology (Hangul, Romanized, English)..." class="term-search-box">
  </div>

  <div class="throw-table-wrap">
    <table class="throw-table" id="terms-table">
      <thead>
        <tr>
          <th>Hangul</th>
          <th>Romanized</th>
          <th>English Meaning</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($terms as $t): ?>
        <tr class="term-row">
          <td class="kanji-col bold"><?= e($t['jp']) ?></td>
          <td class="bold"><?= e($t['rom']) ?></td>
          <td><?= e($t['en']) ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
