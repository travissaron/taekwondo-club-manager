<?php
/** @var array $inviteUser @var string $token @var ?string $error */
?>
<div class="auth">
  <div class="auth-card">
    <div class="auth-header">
      <div class="auth-seal">
        <img src="<?= e(club_image('kakuin')) ?>?v=<?= APP_VERSION ?>" width="60" height="60" class="hanko-seal-stamp" alt="Dojo Kaku-in Seal">
      </div>
      <div class="eyebrow"><?= e(term('venue')) ?> Invitation</div>
      <h1>Welcome, <?= e($inviteUser['name']) ?></h1>
      <p class="lede">You have been invited to track your progress on the Judo Grading Syllabus. Set your password to activate your account.</p>
    </div>

    <?php if ($error): ?>
      <div class="flash error"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="post" action="<?= e(url('/invite/' . $token)) ?>" class="stack">
      <?= csrf_field() ?>
      <label>
        Choose a Password (min 8 characters)
        <input type="password" name="password" required autocomplete="new-password" autofocus>
      </label>
      <label>
        Confirm Password
        <input type="password" name="password2" required autocomplete="new-password">
      </label>
      <button class="btn primary" type="submit">Activate Account &amp; Enter Tatami &rarr;</button>
    </form>
  </div>
</div>
