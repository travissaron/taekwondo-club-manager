<?php
/** @var ?string $error */
?>
<div class="auth-card" style="max-width:480px; margin:24px auto;">
  <div class="eyebrow" style="margin-bottom:4px;"><?= e(club_setting('club_name')) ?> Store · ストア登録</div>
  <h1 style="margin-top:0;">Create Store Account</h1>
  <p class="small muted">
    Create a Store account to order uniforms, gear, and memberships. (Creating a Store account does not grant grading portal access unless invited by a Sensei.)
  </p>
  <?php if (!empty($error)): ?>
    <div class="flash error"><?= e($error) ?></div>
  <?php endif; ?>
  <form method="post" action="<?= e(url('/store/register')) ?>" class="stack">
    <?= csrf_field() ?>
    <label>Full Name <input type="text" name="name" required class="input-text"></label>
    <label>Email Address <input type="email" name="email" required class="input-text"></label>
    <label>Password (min 8 chars) <input type="password" name="password" required minlength="8" class="input-text"></label>
    <button type="submit" class="btn primary">Create Store Account &rarr;</button>
  </form>
  <p class="small muted" style="margin-top:12px;">
    Already have an account? <a href="<?= e(url('/login')) ?>">Sign in here</a> &middot; <a href="<?= e(url('/store')) ?>">Back to Store</a>
  </p>
</div>
