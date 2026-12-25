<?php
/** @var array $user @var array $terms */
?>

<div class="crumbs">
  <a href="<?= e(url('/')) ?>">Syllabus</a> &nbsp;/&nbsp; Terminology &amp; Referee Rules
</div>

<div class="mod-head">
  <div class="eyebrow">Dojo Vocabulary &amp; Competition Rules · 用語集</div>
  <h1>Japanese Terminology &amp; Referee Signals</h1>
  <p class="lede">
    Essential Japanese terms, commands, and referee rules required for Senior Kyu and Dan examinations.
  </p>
</div>

<div class="panel">
  <div class="search-wrap">
    <input type="text" id="term-search" placeholder="Search terminology (Japanese, Romaji, English)..." class="term-search-box">
  </div>

  <div class="throw-table-wrap">
    <table class="throw-table" id="terms-table">
      <thead>
        <tr>
          <th>Kanji / Kana</th>
          <th>Rōmaji</th>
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
