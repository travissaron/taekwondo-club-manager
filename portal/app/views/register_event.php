<?php
/** @var ?string $error */
?>
<div class="auth-card" style="max-width:520px; margin:24px auto;">
  <div class="eyebrow" style="margin-bottom:4px;">Guest &amp; Competitor Access · 大会登録</div>
  <h1 style="margin-top:0;">Event Registration Account</h1>
  <p class="small muted">
    Create an <strong>Event Registration</strong> profile to register for <?= e(club_setting('club_name')) ?> tournaments, seminars, and open-mat events without needing full club grading syllabus access.
  </p>
  <?php if (!empty($error)): ?>
    <div class="flash error"><?= e($error) ?></div>
  <?php endif; ?>
  <form method="post" action="<?= e(url('/register-event')) ?>" class="stack">
    <?= csrf_field() ?>
    <label>Full Name <input type="text" name="name" required class="input-text"></label>
    <label>Email <input type="email" name="email" required class="input-text"></label>
    <label>Password (min 8 chars) <input type="password" name="password" required minlength="8" class="input-text"></label>
    <label>Affiliated Club / Dojo <input type="text" name="club" placeholder="e.g. UWA Judo Club" class="input-text"></label>
    <div class="cert-field-row" style="margin-bottom:0;">
      <label>Current Grade / Belt <input type="text" name="belt_rank" placeholder="e.g. 3rd Kyu / Shodan" class="input-text"></label>
      <label>Emergency Contact <input type="text" name="emergency_contact_phone" placeholder="Phone number" class="input-text"></label>
    </div>
    <button type="submit" class="btn primary">Create Event Registration Account &rarr;</button>
  </form>
  <p class="small muted" style="margin-top:12px;">
    Already have an account? <a href="<?= e(url('/login')) ?>">Sign in here</a>.
  </p>
</div>
