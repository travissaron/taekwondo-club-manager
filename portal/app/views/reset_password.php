<?php
/** @var string $token @var bool $valid @var ?string $error */
?>
<div class="auth">
  <div class="auth-card">
    <div class="auth-header">
      <div class="auth-seal">
        <img src="<?= e(club_image('kakuin')) ?>?v=<?= APP_VERSION ?>" width="60" height="60" class="hanko-seal-stamp" alt="<?= e(term('venue')) ?> Seal">
      </div>
      <div class="eyebrow">Account Recovery</div>
      <h1>Reset Password</h1>
      <p class="lede">Choose a new password (at least 8 characters) for your account.</p>
    </div>

    <?php if (!$valid): ?>
      <div class="flash error">This password reset link is invalid or has expired.</div>
      <div style="margin-top:16px;"><a href="<?= e(url('/forgot-password')) ?>" class="btn primary">Request a New Link &rarr;</a></div>
    <?php else: ?>
      <?php if ($error): ?>
        <div class="flash error"><?= e($error) ?></div>
      <?php endif; ?>
      <form method="post" action="<?= e(url('/reset-password')) ?>" class="stack">
        <?= csrf_field() ?>
        <input type="hidden" name="token" value="<?= e($token) ?>">
        <label>
          New Password (min 8 chars)
          <input type="password" name="new_password" required minlength="8" autofocus autocomplete="new-password">
        </label>
        <label>
          Confirm New Password
          <input type="password" name="new_password2" required minlength="8" autocomplete="new-password">
        </label>
        <button class="btn primary" type="submit">Update Password &rarr;</button>
      </form>
    <?php endif; ?>
  </div>
</div>
