<?php
/** @var ?string $error */
?>
<div class="auth">
  <div class="auth-card">
    <div class="auth-header">
      <div class="auth-seal">
        <img src="<?= e(club_image('kakuin')) ?>?v=<?= APP_VERSION ?>" width="60" height="60" class="hanko-seal-stamp" alt="<?= e(term('venue')) ?> Seal">
      </div>
      <div class="eyebrow"><?= e(t('login.eyebrow')) ?></div>
      <h1>Sign In</h1>
      <p class="lede"><?= e(t('login.lede')) ?></p>
    </div>

    <?php if ($error): ?>
      <div class="flash error"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="post" action="<?= e(url('/login')) ?>" class="stack">
      <?= csrf_field() ?>
      <label>
        Email address
        <input type="email" name="email" required autofocus autocomplete="username">
      </label>
      <label>
        Password
        <input type="password" name="password" required autocomplete="current-password">
      </label>
      <button class="btn primary" type="submit"><?= e(t('login.submit')) ?> &rarr;</button>
    </form>
    <div style="margin-top:14px; text-align:center;">
      <a href="<?= e(url('/forgot-password')) ?>" class="small muted">Forgot your password?</a>
    </div>
  </div>
</div>
