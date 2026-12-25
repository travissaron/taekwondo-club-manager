<?php
/** @var ?string $error */
?>
<div class="auth">
  <div class="auth-card">
    <div class="auth-header">
      <div class="auth-seal">
        <img src="<?= e(club_image('kakuin')) ?>?v=<?= APP_VERSION ?>" width="60" height="60" class="hanko-seal-stamp" alt="Dojo Kaku-in Seal">
      </div>
      <div class="eyebrow">Dojo Portal · 柔道</div>
      <h1>Sign In</h1>
      <p class="lede">Access your personal Judo syllabus and track your technique completions.</p>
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
      <button class="btn primary" type="submit">Sign In to Tatami &rarr;</button>
    </form>
  </div>
</div>
