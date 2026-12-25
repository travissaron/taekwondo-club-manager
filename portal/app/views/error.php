<?php
/** @var string $title @var string $message */
?>
<div class="auth">
  <div class="auth-card">
    <div class="eyebrow">Notice</div>
    <h1><?= e($title) ?></h1>
    <p class="lede"><?= e($message) ?></p>
    <p style="margin-top: 24px;"><a href="<?= e(url('/')) ?>" class="btn primary">&larr; Return to Dashboard</a></p>
  </div>
</div>
