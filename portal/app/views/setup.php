<?php
/** @var ?string $error */
?>
<div class="auth">
  <div class="auth-card">
    <div class="auth-header">
      <div class="auth-seal">
        <img src="<?= e(club_image('kakuin')) ?>?v=<?= APP_VERSION ?>" width="60" height="60" class="hanko-seal-stamp" alt="Dojo Kaku-in Seal">
      </div>
      <div class="eyebrow">Initial <?= e(term('venue')) ?> Setup</div>
      <h1>Create Sensei Account</h1>
      <p class="lede">No accounts exist in the database yet. Set up the first administrator (Head Sensei) account.</p>
    </div>

    <?php if ($error): ?>
      <div class="flash error"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="post" action="<?= e(url('/setup')) ?>" class="stack">
      <?= csrf_field() ?>
      <label>
        Sensei Full Name
        <input type="text" name="name" required placeholder="Head Sensei" value="<?= e(env('JUDO_ADMIN_NAME', '')) ?>">
      </label>
      <label>
        Email Address
        <input type="email" name="email" required placeholder="admin@yourclub.org" value="<?= e(env('JUDO_ADMIN_EMAIL', '')) ?>">
      </label>
      <label>
        Password (min 8 characters)
        <input type="password" name="password" required autocomplete="new-password">
      </label>
      <label>
        Confirm Password
        <input type="password" name="password2" required autocomplete="new-password">
      </label>
      <label>
        Global Dojo Kiosk PIN (min 4 characters)
        <input type="text" name="kiosk_global_pin" required minlength="4" maxlength="12" placeholder="Choose a unique kiosk PIN (not 1882)">
      </label>
      <button class="btn primary" type="submit">Initialize Dojo &amp; Sign In &rarr;</button>
    </form>
  </div>
</div>
