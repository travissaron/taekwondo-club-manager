<?php
/** @var bool $sent @var ?string $error */
?>
<div class="auth">
  <div class="auth-card">
    <div class="auth-header">
      <div class="auth-seal">
        <img src="<?= e(club_image('kakuin')) ?>?v=<?= APP_VERSION ?>" width="60" height="60" class="hanko-seal-stamp" alt="<?= e(term('venue')) ?> Seal">
      </div>
      <div class="eyebrow">Account Recovery</div>
      <h1>Forgot Password</h1>
      <p class="lede">Enter your account email and we will send you a one-time password reset link.</p>
    </div>

    <?php if ($error): ?>
      <div class="flash error"><?= e($error) ?></div>
    <?php endif; ?>

    <?php if ($sent): ?>
      <div class="flash ok">If an account with that email exists, a password reset link has been sent. Please check your inbox (and spam folder).</div>
      <p class="small muted" style="margin-top:12px;">If your server does not have outbound email configured, ask your Administrator to reset your password or run <code>php reset-password.php</code> on the host.</p>
      <div style="margin-top:16px;"><a href="<?= e(url('/login')) ?>" class="btn">&larr; Back to Sign In</a></div>
    <?php else: ?>
      <form method="post" action="<?= e(url('/forgot-password')) ?>" class="stack">
        <?= csrf_field() ?>
        <label>
          Email address
          <input type="email" name="email" required autofocus autocomplete="email">
        </label>
        <button class="btn primary" type="submit">Send Reset Link &rarr;</button>
      </form>
      <div style="margin-top:14px; text-align:center;">
        <a href="<?= e(url('/login')) ?>" class="small muted">&larr; Back to Sign In</a>
      </div>
    <?php endif; ?>
  </div>
</div>
