<?php
/**
 * @var array $user
 * @var array $certUser
 * @var ?array $examiner
 * @var array $fields
 * @var array $stats
 * @var array $gradeCtx
 * @var array $currentGradeStats
 * @var array $certs
 * @var array $fightStats
 * @var array $trainStats
 */
$target = $certUser ?? $user;
$isSenseiViewingOther = ((int)$target['id'] !== (int)$user['id']);
$pathway = $fields['pathway'] ?? 'Competition Pathway';
$points = $fields['points'] ?? '0';
$dojo = $fields['dojo'] ?? club_setting('club_name', 'Your Club');
$curGrade = $gradeCtx['current_grade'];

$examinerName = $examiner['name'] ?? 'Head ' . term('instructor');
$examinerCreds = !empty($examiner['rank_credentials']) ? $examiner['rank_credentials'] : 'Senior Grading Examiner';
$examinerHanko = !empty($examiner['hanko_path']) ? asset($examiner['hanko_path']) : club_image('sensei_hanko');
$examinerSig = !empty($examiner['signature_path']) ? asset($examiner['signature_path']) : null;

$primaryCode = !empty($certs[0]['certificate_code'])
    ? $certs[0]['certificate_code']
    : (!empty($target['certificate_code']) ? $target['certificate_code'] : ($target['external_id'] ?? (club_cert_prefix() . '-' . $target['id'])));
$host = (is_https() ? 'https://' : 'http://') . ($_SERVER['HTTP_HOST'] ?? 'localhost');
$verifyUrl = $host . url('/verify/' . $primaryCode);
$qrImgUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=96x96&data=' . rawurlencode($verifyUrl);
?>

<div class="crumbs no-print">
  <?php if ($isSenseiViewingOther): ?>
    <a href="<?= e(url('/admin')) ?>"><?= e(term('nav_instructor_portal')) ?></a> &nbsp;/&nbsp;
    <a href="<?= e(url('/admin/student/' . $target['id'])) ?>"><?= e($target['name']) ?></a> &nbsp;/&nbsp; Official Grading Slip
  <?php else: ?>
    <a href="<?= e(url('/')) ?>"><?= e(term('nav_curriculum')) ?></a> &nbsp;/&nbsp; Grading Assessment Slip
  <?php endif; ?>
</div>

<div class="print-actions no-print">
  <?php if ($isSenseiViewingOther): ?>
    <a href="<?= e(url('/admin/student/' . $target['id'])) ?>" class="btn">&larr; Back to Member Assessment</a>
  <?php endif; ?>
  <a href="<?= e(url('/verify/' . $primaryCode)) ?>" target="_blank" class="btn">🔍 Public Verification Link</a>
  <button class="btn primary print" type="button">🖨️ Print / Save PDF Certificate Slip</button>
  <a href="<?= e(url('/')) ?>" class="btn">Return to Syllabus</a>
</div>

<div class="cert-card">
  <div class="cert-border">
    <div class="cert-head">
      <div class="cert-kanji-banner">
        <span>Courtesy</span>
        <span class="cert-logo-circle"><?= e(club_setting('club_kanji', '柔道場')) ?></span>
        <span>Indomitable Spirit</span>
      </div>
      <h2><?= e($dojo) ?></h2>
      <div class="cert-subhead">Kup &amp; Dan Grading Assessment &amp; Equivalency Record</div>
      <div class="small muted" style="margin-top:4px;">
        <?= e(club_setting('club_affiliation')) ?>
      </div>
    </div>

    <div class="cert-body">
      <div class="cert-field-row">
        <div class="cert-field">
          <label><?= e(term('member')) ?> Name</label>
          <div class="val highlight"><?= e($target['name']) ?></div>
        </div>
        <div class="cert-field">
          <label>Division &amp; Passport ID</label>
          <div class="val"><?= e($target['age_group'] ?? 'Adults') ?> · <code><?= e($target['external_id'] ?? (club_cert_prefix() . '-' . $target['id'])) ?></code></div>
        </div>
        <div class="cert-field">
          <label>Affiliated Club</label>
          <div class="val"><?= e($dojo) ?></div>
        </div>
      </div>

      <div class="cert-field-row">
        <div class="cert-field">
          <label>Current Belt Rank Conferred</label>
          <div class="val bold">
            <?= e(ucfirst(str_replace('-', ' ', $target['belt_rank']))) ?> Belt
            <?php if (!empty($target['mon_rank'])): ?>
              <div class="small muted">Junior / Poom: <?= e($target['mon_rank']) ?></div>
            <?php endif; ?>
            <?php if (!empty($target['advanced_track'])): ?>
              <span class="badge" style="background:var(--gold-bg); color:#92400E;">★ Advanced Grade</span>
            <?php endif; ?>
          </div>
        </div>
        <div class="cert-field">
          <label>Progression Pathway</label>
          <div class="val"><?= e(format_pathway_label($pathway)) ?></div>
        </div>
        <div class="cert-field">
          <label>Contest Pathway / <?= e(term('bout')) ?> Points</label>
          <div class="val bold"><?= e($points) ?> Pathway pts <span class="muted small">(<?= e(term('bout')) ?> Log: <?= $fightStats['combined_shiai_points'] ?> pts)</span></div>
        </div>
      </div>

      <div class="cert-summary-box">
        <h3>Technical Syllabus &amp; Training Completion</h3>
        <p style="margin-bottom:6px;">
          • <strong>Current Grade (<?= e($curGrade['name']) ?>):</strong> Completed <strong><?= $currentGradeStats['done'] ?> of <?= $currentGradeStats['total'] ?> (<?= $currentGradeStats['pct'] ?>%)</strong> prescribed requirements.
          <em>(<?= e($curGrade['equivalency'] ?? 'Club &amp; federation standard') ?>)</em>
        </p>
        <p style="margin-bottom:6px;">
          • <strong>Overall Black Belt (1st Dan) Curriculum:</strong> Completed <strong><?= $stats['done'] ?> of <?= $stats['total'] ?> (<?= $stats['pct'] ?>%)</strong> cumulative curriculum items across stances, kicks, poomsae, and kyorugi.
        </p>
        <p style="margin-bottom:0;">
          • <strong>Recorded Activity:</strong> <strong><?= $trainStats['total_hours'] ?> hrs</strong> across <?= (int)$trainStats['total_sessions'] ?> logged training sessions · <strong><?= $fightStats['total'] ?> <?= e(strtolower(term('bout'))) ?> bouts</strong> (<?= $fightStats['wins'] ?>W – <?= $fightStats['losses'] ?>L).
        </p>
      </div>

      <?php if (!empty($certs)): ?>
      <div class="cert-history">
        <h3>Official Grading Assessments &amp; Certifications on File</h3>
        <table class="cert-table" style="width:100%; border-collapse:collapse; font-size:13.5px; margin-top:8px;">
          <thead>
            <tr style="border-bottom:1px solid var(--border); text-align:left;">
              <th style="padding:8px;">Grade Assessed</th>
              <th style="padding:8px;">Outcome</th>
              <th style="padding:8px;">Date</th>
              <th style="padding:8px;">Certificate / Ref Code</th>
              <th style="padding:8px;">Examiner &amp; Notes</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($certs as $c):
              $out = $c['outcome'] ?? 'passed';
              $isFail = ($out === 'failed');
            ?>
            <tr style="border-bottom:1px solid var(--border);">
              <td style="padding:8px;" class="bold">
                <?= e($c['belt_name']) ?>
                <?php if (!empty($c['kata_performed'])): ?>
                  <div class="muted small">Poomsae: <?= e($c['kata_performed']) ?></div>
                <?php endif; ?>
              </td>
              <td style="padding:8px;">
                <?php if ($isFail): ?>
                  <strong style="color:var(--err);">Resit Required (Failed)</strong>
                <?php elseif (!empty($c['is_advanced'])): ?>
                  <strong style="color:#92400E;">★ Advanced Pass</strong>
                <?php else: ?>
                  <strong style="color:var(--ok);">Passed</strong>
                <?php endif; ?>
              </td>
              <td style="padding:8px;"><?= e(fmt_dt($c['certified_at'], 'j M Y')) ?></td>
              <td style="padding:8px;"><a href="<?= e(url('/verify/' . $c['certificate_code'])) ?>"><code><?= e($c['certificate_code']) ?></code></a></td>
              <td style="padding:8px;">
                <div><?= e($c['examiner_name']) ?></div>
                <?php if (!empty($c['notes'])): ?>
                  <div class="muted small"><?= e($c['notes']) ?></div>
                <?php endif; ?>
                <?php if (!empty($c['failure_details'])): ?>
                  <div class="small" style="color:var(--err);">Feedback: <?= e($c['failure_details']) ?></div>
                <?php endif; ?>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <?php endif; ?>

      <div class="cert-footer" style="flex-wrap:wrap; gap:20px;">
        <div class="cert-sig-block">
          <?php if ($examinerSig): ?>
            <div style="min-height:48px; display:flex; align-items:flex-end; border-bottom:1px solid #1E293B; margin-bottom:6px; padding-bottom:4px;">
              <img src="<?= e($examinerSig) ?>" alt="Examiner Signature" style="max-height:48px; max-width:200px;">
            </div>
          <?php else: ?>
            <div class="sig-line"></div>
          <?php endif; ?>
          <div class="sig-label"><?= e($examinerName) ?> — <?= e(term('instructor')) ?> / Examiner Signature</div>
          <div class="sig-title"><?= e($examinerCreds) ?></div>
          <div class="sensei-hanko-wrap" style="margin-top: 10px;">
            <img src="<?= e($examinerHanko) ?>?v=<?= APP_VERSION ?>" alt="<?= e(term('instructor')) ?> Seal" width="60" height="60" class="hanko-seal-stamp">
            <div class="hanko-label"><?= e(term('instructor')) ?> Seal</div>
          </div>
        </div>

        <!-- QR Code Verification Block for Governing Bodies -->
        <div style="text-align:center;">
          <img src="<?= e($qrImgUrl) ?>" alt="Verify QR Code" width="84" height="84" style="border:1px solid var(--border); padding:4px; background:#fff; border-radius:6px;">
          <div class="hanko-label">Scan or verify code:</div>
          <div class="mono" style="font-size:11px;"><a href="<?= e($verifyUrl) ?>"><?= e($primaryCode) ?></a></div>
        </div>

        <div class="cert-hanko-block">
          <img src="<?= e(club_image('kakuin')) ?>?v=<?= APP_VERSION ?>" alt="<?= e($dojo) ?> Kaku-in Seal" width="92" height="92" class="hanko-seal-stamp">
          <div class="hanko-label"><?= e(club_setting('kakuin_label', 'Official Club Seal')) ?></div>
        </div>
      </div>
    </div>
  </div>
</div>
