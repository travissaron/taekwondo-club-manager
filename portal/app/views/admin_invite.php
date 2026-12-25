<?php
/** @var array $user @var ?string $error @var ?string $inviteLink */
?>

<div class="crumbs">
  <a href="<?= e(url('/admin')) ?>"><?= e(term('nav_instructor_portal')) ?></a> &nbsp;/&nbsp; Invite Member or Sensei
</div>

<div class="mod-head">
  <div class="eyebrow"><?= e(term('venue')) ?> Administration</div>
  <h1>Invite a Judoka, Sensei, Coach, or Trainer</h1>
  <p class="lede">Generate an invitation link to onboard a new member, sensei, coach, or specialist fitness trainer.</p>
</div>

<div class="auth-card" style="margin: 0 auto; max-width: 580px;">
  <?php if ($error): ?>
    <div class="flash error"><?= e($error) ?></div>
  <?php endif; ?>

  <?php if ($inviteLink): ?>
    <div class="flash ok">
      <strong>Invitation Ready!</strong> Copy and send this one-time activation link to the recipient:
    </div>
    <div class="stack" style="margin-bottom: 24px;">
      <input type="text" class="copy" value="<?= e($inviteLink) ?>" readonly onclick="this.select()">
      <small class="muted">Link expires in 14 days and allows the recipient to set their password.</small>
    </div>
    <p><a href="<?= e(url('/admin')) ?>" class="btn primary">&larr; Return to Dojo Roster</a></p>
  <?php else: ?>
    <form method="post" action="<?= e(url('/admin/invite')) ?>" enctype="multipart/form-data" class="stack">
      <?= csrf_field() ?>
      <div class="cert-field-row" style="margin-bottom:0;">
        <label>
          Full Name
          <input type="text" name="name" required placeholder="e.g. Alex Rivera" class="input-text">
        </label>
        <label>
          Email Address
          <input type="email" name="email" required placeholder="member@example.com" class="input-text">
        </label>
      </div>

      <div class="cert-field-row" style="margin-bottom:0;">
        <label>
          User Profile Type
          <select name="role" id="invite-role" class="select-box">
            <option value="member">Member (Student / Judoka)</option>
            <option value="sensei"><?= e(term('instructor')) ?> (Coach / Trainer / Assessor)</option>
            <?php if (user_is_admin($user)): ?>
              <option value="admin">Admin (Full Administrator)</option>
            <?php endif; ?>
          </select>
        </label>

        <label>
          Date of Birth (Optional — Veterans / Masters Check)
          <input type="date" name="dob" class="input-text">
        </label>

        <label>
          Training Age Division
          <select name="age_group" class="select-box">
            <option value="Kids (Under 13)">Kids (Under 13)</option>
            <option value="Teens (U13–U18)">Teens (U13–U18)</option>
            <option value="Adults (Senior)" selected>Adults (Senior)</option>
            <option value="Performance / Shiai">Performance / Shiai</option>
          </select>
        </label>
      </div>

      <div class="cert-field-row" style="margin-bottom:0;">
        <label>
          Initial Belt Rank (or N/A for Non-Judo Trainer)
          <select name="belt_rank" class="select-box">
            <?php foreach (all_belt_ranks() as $bk => $bl): ?>
              <option value="<?= e($bk) ?>"><?= e($bl) ?></option>
            <?php endforeach; ?>
          </select>
        </label>

        <?php
          $credList = [];
          require __DIR__ . '/_credentials_editor.php';
        ?>
      </div>

      <div class="callout" style="margin-top:4px;">
        <strong style="display:block; margin-bottom:8px;">Sensei / Coach / Trainer Options (if inviting an Instructor)</strong>
        <div class="stack">
          <div class="cert-field-row" style="margin-bottom:0;">
            <label>
              Instructor Sub-Type
              <select name="sensei_type" class="select-box">
                <option value="coach">Coach (Technical / Competition)</option>
                <option value="trainer">Trainer (Strength / Conditioning / Fitness)</option>
                <option value="other">Other (Assessor / Visiting Sensei)</option>
              </select>
            </label>
            <label>
              Working With Children (WWCC) No.
              <input type="text" name="wwcc_number" placeholder="Optional / Required for Kids" class="input-text">
            </label>
          </div>

          <div>
            <span style="font-size:13px; font-weight:600; color:var(--text-2); display:block; margin-bottom:4px;">Squads Assigned:</span>
            <div style="display:flex; gap:12px; flex-wrap:wrap; font-size:13.5px;">
              <?php foreach (['Kids', 'Teens', 'Adults', 'Performance', 'All'] as $grp): ?>
                <label style="flex-direction:row; align-items:center; gap:5px; font-weight:500;">
                  <input type="checkbox" name="teaching_groups[]" value="<?= e($grp) ?>" <?= ($grp === 'All') ? 'checked' : '' ?>>
                  <?= e($grp) ?>
                </label>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
      </div>

      <button type="submit" class="btn primary">Generate Invitation Link</button>
    </form>
  <?php endif; ?>
</div>
