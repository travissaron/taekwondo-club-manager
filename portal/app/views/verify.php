<?php
/**
 * Public Certificate & Grading Slip Verification View
 * Accessible without login so external governing bodies (e.g. Judo Australia,
 * affiliated clubs, or tournament directors) can verify a certificate code or QR scan.
 * @var ?string $code
 * @var ?array $record
 */
$searched = ($code !== null && $code !== '');
?>

<div class="crumbs">
  <a href="<?= e(url('/')) ?>">Portal</a> &nbsp;/&nbsp; Official Certificate &amp; Rank Verification
</div>

<div class="mod-head">
  <div class="eyebrow">Public Governing Body Registry</div>
  <h1>Verify a Grading Certificate or Rank Slip</h1>
  <p class="lede">
    Enter or scan an official <?= e(club_setting('club_name')) ?> certificate reference code (e.g. <code><?= e(club_cert_prefix()) ?>-5TH-...</code> or <code><?= e(club_cert_prefix()) ?>-ADV-...</code>)
    or a member Passport ID (<code><?= e(club_cert_prefix()) ?>-...</code>) to verify its authenticity, conferring examiner, and national equivalency.
  </p>
</div>

<div class="panel" style="max-width: 680px; margin: 0 auto 28px;">
  <form method="get" action="<?= e(url('/verify')) ?>" style="display:flex; gap:12px; flex-wrap:wrap; align-items:flex-end;">
    <label style="flex:1; min-width:240px;">
      Certificate Code or Member Passport ID
      <input type="text" name="code" value="<?= e($code ?? '') ?>" required placeholder="e.g. <?= e(club_cert_prefix()) ?>-5TH-A8F3C1" class="input-text" style="font-family:ui-monospace, monospace; text-transform:uppercase;">
    </label>
    <button type="submit" class="btn primary" style="height:44px;">🔍 Verify Record</button>
  </form>
</div>

<?php if ($searched): ?>
  <?php if (!$record): ?>
    <div class="panel" style="max-width: 680px; margin: 0 auto; border-left: 4px solid var(--err); background: var(--err-bg);">
      <h2 style="color:var(--err); margin-top:0;">No Matching Certificate Found</h2>
      <p style="margin-bottom:0;">
        No official grading certification or passport record matched the code <code><?= e($code) ?></code>.
        Please check the characters carefully or contact the <?= e(club_setting('club_name')) ?> examining panel.
      </p>
    </div>
  <?php else:
    $isPass = (($record['outcome'] ?? 'passed') !== 'failed');
    $isAdv = !empty($record['is_advanced']);
    $gradeObj = grade_get($record['grade_slug'] ?? '');
    $hanko = !empty($record['sensei_hanko']) ? asset($record['sensei_hanko']) : club_image('sensei_hanko');
  ?>
    <div class="cert-card" style="max-width: 740px;">
      <div class="cert-border" style="border-color: <?= $isPass ? '#1E7A3D' : '#A3382A' ?>;">
        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:20px; padding-bottom:14px; border-bottom:1px solid var(--border);">
          <div>
            <?php if ($isPass): ?>
              <span class="status done" style="font-size:14px; padding:5px 14px;">✓ VERIFIED OFFICIAL CERTIFICATION</span>
            <?php else: ?>
              <span class="badge" style="background:var(--err); color:#fff; font-size:14px; padding:5px 14px;">ASSESSMENT RECORD (RESIT REQUIRED)</span>
            <?php endif; ?>
          </div>
          <div class="mono bold" style="font-size:15px;">Ref: <code><?= e($record['certificate_code']) ?></code></div>
        </div>

        <div class="cert-field-row">
          <div class="cert-field">
            <label>Judoka Name</label>
            <div class="val highlight"><?= e($record['student_name']) ?></div>
          </div>
          <div class="cert-field">
            <label>Passport ID &amp; Division</label>
            <div class="val"><code><?= e($record['student_external_id'] ?? 'N/A') ?></code> · <?= e($record['student_age_group'] ?? 'Adults') ?></div>
          </div>
        </div>

        <div class="cert-field-row">
          <div class="cert-field">
            <label>Grade / Rank Conferred</label>
            <div class="val bold">
              <?= e($record['belt_name']) ?>
              <?php if (!empty($record['mon_rank'])): ?>
                <div class="small muted">Junior Mon: <?= e($record['mon_rank']) ?></div>
              <?php endif; ?>
              <?php if ($isAdv): ?>
                <span class="badge" style="background:var(--gold-bg); color:#92400E;">★ Advanced Grade Distinction</span>
              <?php endif; ?>
            </div>
          </div>
          <div class="cert-field">
            <label>Date Recorded</label>
            <div class="val"><?= e(fmt_dt($record['certified_at'], 'j F Y')) ?></div>
          </div>
          <div class="cert-field">
            <label>Certifying Examiner</label>
            <div class="val bold"><?= e($record['examiner_name'] ?? $record['sensei_name'] ?? 'Head ' . term('instructor')) ?></div>
            <?php if (!empty($record['sensei_credentials'])): ?>
              <div class="small muted"><?= e($record['sensei_credentials']) ?></div>
            <?php endif; ?>
          </div>
        </div>

        <?php if (!empty($gradeObj['equivalency'])): ?>
        <div class="cert-summary-box">
          <h3>National &amp; Club Technical Equivalency</h3>
          <p style="margin:0;">
            <strong><?= e($gradeObj['equivalency']) ?>.</strong>
            All required Nage-waza, sequential Japanese recitation, Katame-waza, and Kata standards for this rank have been verified under the <?= e(club_setting('club_name')) ?> curriculum.
          </p>
        </div>
        <?php endif; ?>

        <div style="display:flex; justify-content:space-between; align-items:center; margin-top:20px;">
          <div style="display:flex; align-items:center; gap:12px;">
            <img src="<?= e($hanko) ?>?v=<?= APP_VERSION ?>" alt="Examiner Mitome-in Seal" width="52" height="52" class="hanko-seal-stamp">
            <div class="small muted">
              <strong>Authenticated Digital Record</strong><br>
              Verified directly from the <?= e(club_setting('club_name')) ?> registry at <code><?= e($_SERVER['HTTP_HOST'] ?? 'localhost') ?></code>
            </div>
          </div>
          <img src="<?= e(club_image('kakuin')) ?>?v=<?= APP_VERSION ?>" alt="Dojo Kaku-in Seal" width="64" height="64" class="hanko-seal-stamp">
        </div>
      </div>
    </div>
  <?php endif; ?>
<?php endif; ?>
