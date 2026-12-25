<?php
/**
 * @var array $user
 * @var array $student
 * @var array $progress
 * @var array $fields
 * @var array $grades
 * @var array $certs
 * @var array $overallStats
 * @var array $gradeCtx
 * @var array $currentGradeStats
 * @var array $nextGradeStats
 * @var array $fightStats
 * @var array $trainStats
 * @var array $perfSummary
 * @var array $readiness
 * @var array $wwcc
 */
$sid = (int)$student['id'];
$points = $fields['points'] ?? '0';
$pathway = $fields['pathway'] ?? 'competition';
$dojo = $fields['dojo'] ?? club_setting('club_name', 'Your Judo Club');
$curGrade = $gradeCtx['current_grade'];
$nextGrade = $gradeCtx['next_grade'];
$studentGroups = array_filter(array_map('trim', explode(',', (string)($student['teaching_groups'] ?? ''))));
$discRanks = user_discipline_ranks($student);
$studentAge = user_age_and_division($student['dob'] ?? null);
$studentBday = user_birthday_status($student);
$studentWeight = $perfSummary['latest_weight']['weight_kg'] ?? ($student['current_weight_kg'] ?? null);
$studentTargetClass = $perfSummary['target_weight_class'] ?? ($student['target_weight_class'] ?? '');
$studentPeakRel = $perfSummary['peak_relative_strength'] ?? null;
?>

<div class="crumbs">
  <a href="<?= e(url('/admin')) ?>"><?= e(term('nav_instructor_portal')) ?></a> &nbsp;/&nbsp; Evaluate: <?= e($student['name']) ?>
</div>

<div class="mod-head">
  <div class="eyebrow">Member Assessment &amp; Grading Record</div>
  <div style="display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:16px;">
    <div style="display:flex; align-items:flex-start; gap:16px; flex-wrap:wrap;">
      <?= user_avatar_html($student, 74) ?>
      <div>
      <h1><?= e($student['name']) ?></h1>
      <p class="lede" style="margin-bottom:8px;">
        Email: <?= e($student['email']) ?> ·
        Role: <strong><?= e(format_user_role_badge($student)) ?></strong> ·
        Division: <strong><?= e($student['age_group'] ?? 'Adults') ?></strong> ·
        <?php if ($studentAge['has_dob']): ?>
          <span class="badge <?= $studentAge['is_veteran'] ? 'veteran-badge' : '' ?>"><?= e($studentAge['badge_text']) ?></span> ·
        <?php endif; ?>
        <?php if ($studentBday['fulfilled']): ?>
          <span class="badge" style="background:#fef3c7; color:#92400e;">🎂🥋 <?= (int)$studentBday['age'] ?> Birthday Throws Fulfilled</span> ·
        <?php endif; ?>
        Current Rank: <strong><?= e(ucfirst(str_replace('-', ' ', $student['belt_rank']))) ?> Belt<?= !empty($student['mon_rank']) ? ' (' . e($student['mon_rank']) . ')' : '' ?><?= !empty($student['advanced_track']) ? ' ★ (Advanced)' : '' ?></strong>
      </p>
      <?php if (!empty($student['emergency_contact_name']) || !empty($student['emergency_contact_phone']) || !empty($student['medical_notes'])): ?>
        <div style="background:var(--surface-2); border:1px solid var(--border); border-left:4px solid var(--warn); padding:8px 14px; border-radius:8px; font-size:13.5px; margin-bottom:8px;">
          <?php if (!empty($student['emergency_contact_name']) || !empty($student['emergency_contact_phone'])): ?>
            <span>📞 <strong>Emergency / Guardian:</strong> <?= e($student['emergency_contact_name'] ?? '') ?> (<?= e($student['emergency_contact_phone'] ?? 'No phone') ?>)</span>
          <?php endif; ?>
          <?php if (!empty($student['medical_notes'])): ?>
            <span style="margin-left:12px; color:var(--err);">⚕️ <strong>Medical / Injury Note:</strong> <?= e($student['medical_notes']) ?></span>
          <?php endif; ?>
        </div>
      <?php endif; ?>
      <?php if (($student['status'] ?? 'active') === 'invited'): ?>
        <div class="small" style="margin-top:6px; padding:6px 10px; background:#fef3c7; color:#92400e; border-radius:6px; border:1px solid #fde68a;">
          ⏳ <strong>Invite Pending</strong> — Has not accepted their invitation yet.
          <?php if (!empty($student['invite_token'])): ?>
            <?php $invHost = (is_https() ? 'https://' : 'http://') . ($_SERVER['HTTP_HOST'] ?? 'localhost'); ?>
            <span style="margin-left:6px;">Link: <code><?= e($invHost . url('/invite/' . $student['invite_token'])) ?></code></span>
          <?php endif; ?>
        </div>
      <?php else: ?>
        <div class="small muted" style="margin-top:4px;">
          <span style="color:var(--ok); font-weight:600;">✓ Account Active</span><?= !empty($student['last_login_at']) ? ' · Last sign-in: ' . e(fmt_dt($student['last_login_at'], 'j M Y, g:i a')) : ' · Not signed in yet' ?>
        </div>
      <?php endif; ?>
      </div>
    </div>
    <div style="display:flex; gap:8px; flex-wrap:wrap;">
      <a href="<?= e(url("/admin/student/$sid/certificate")) ?>" class="btn primary">🪪 View / Print Official Grading Slip</a>
      <a href="<?= e(url("/fights?user_id=$sid")) ?>" class="btn">🏆 Fight Record (<?= $fightStats['total'] ?>)</a>
      <a href="<?= e(url("/training?user_id=$sid")) ?>" class="btn">📓 Training Log (<?= $trainStats['total_hours'] ?>h)</a>
      <a href="<?= e(url("/working-on?user_id=$sid")) ?>" class="btn">🎯 Focus Techniques</a>
      <a href="<?= e(url("/journal?user_id=$sid")) ?>" class="btn">📝 Reflective Journal</a>
      <a href="<?= e(url("/gallery?user_id=$sid")) ?>" class="btn">📸 Gallery</a>
      <a href="<?= e(url("/injuries?user_id=$sid")) ?>" class="btn">🩹 Injuries</a>
    </div>
  </div>
  <?php if ($studentBday['is_birthday_window'] && !$studentBday['fulfilled']): ?>
    <div class="callout" style="margin-top:12px; background:#fef3c7; border-left:4px solid #f59e0b; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
      <div>
        <strong>🎂 Birthday Throws Tradition!</strong>
        <?= e($student['name']) ?> turns <strong><?= (int)$studentBday['age'] ?></strong> — tradition calls for <strong><?= (int)$studentBday['age'] ?> throws</strong> by the class!
      </div>
      <form method="post" action="<?= e(url('/birthday-fulfill')) ?>">
        <?= csrf_field() ?>
        <input type="hidden" name="target_user_id" value="<?= $sid ?>">
        <input type="hidden" name="return_to" value="/admin/student/<?= $sid ?>">
        <button type="submit" class="btn-sm primary">🎂🥋 Mark <?= (int)$studentBday['age'] ?> Throws Fulfilled</button>
      </form>
    </div>
  <?php endif; ?>

  <!-- Clear Dual Progress Strip: v of w for Current/Next Grade, x of y for Shodan, and Time-in-Grade Readiness -->
  <div class="user-status-strip" style="margin-top:12px;">
    <div class="status-item">
      <span class="muted small">Current Grade (<?= e($curGrade['name']) ?>)</span>
      <strong><?= $currentGradeStats['done'] ?> of <?= $currentGradeStats['total'] ?> requirements (<?= $currentGradeStats['pct'] ?>%)</strong>
    </div>
    <?php if ($gradeCtx['next_slug'] !== $gradeCtx['current_slug']): ?>
    <div class="status-item">
      <span class="muted small">Target Next Grade (<?= e($nextGrade['name']) ?>)</span>
      <strong><?= $nextGradeStats['done'] ?> of <?= $nextGradeStats['total'] ?> requirements (<?= $nextGradeStats['pct'] ?>%)</strong>
    </div>
    <?php endif; ?>
    <div class="status-item">
      <span class="muted small">Overall to Shodan (1st Dan)</span>
      <strong><?= $overallStats['done'] ?> of <?= $overallStats['total'] ?> requirements (<?= $overallStats['pct'] ?>%)</strong>
    </div>
    <div class="status-item">
      <span class="muted small">Time-in-Grade &amp; Mat Readiness</span>
      <strong>
        <?= $readiness['months_in_grade'] ?>/<?= $readiness['req_months'] ?> mo · <?= $readiness['sessions_since_grade'] ?> sess (<?= $readiness['hours_since_grade'] ?>h)
        <?= $readiness['ready'] ? '✓ Ready' : '' ?>
      </strong>
    </div>
    <div class="status-item">
      <span class="muted small">Shiai Table vs Contest Pathway</span>
      <strong>Shiai: <?= $fightStats['combined_shiai_points'] ?> pts · Pathway: <?= e($points) ?>/<?= $readiness['req_points'] ?> pts</strong>
    </div>
    <div class="status-item">
      <span class="muted small">Weight &amp; Strength Profile</span>
      <strong>
        <?= $studentWeight !== null ? e(number_format((float)$studentWeight, 1)) . ' kg' : 'Weight —' ?>
        <?= $studentTargetClass !== '' ? ' · ' . e($studentTargetClass) : '' ?>
        <?= $studentPeakRel ? ' · ' . e(number_format((float)$studentPeakRel['relative_to_bw'], 2)) . '× BW' : '' ?>
      </strong>
    </div>
  </div>
</div>

<div class="two-col">
  <!-- Left column: Grading Assessment & Checklist Evaluation -->
  <div>
    <!-- Promotion & Grading Assessment Panel (Pass Standard, Pass Advanced, Mon Rank, or Fail with Date & Reasons) -->
    <div class="panel highlight-panel">
      <h2>Record Official Grading Assessment (Pass, Advanced, Mon, or Fail / Resit)</h2>
      <p class="intro small">
        Record the outcome of a formal grading examination. You can confer a <strong>Standard Grade</strong>, an <strong>Advanced Grade</strong> (e.g. with Kodomo-no-Kata or extra Kata sets), a <strong>Junior Mon / Stripe</strong> rank, or record a <strong>Failed / Resit Required</strong> date with detailed explanations so the student knows what to work on.
      </p>
      <form method="post" action="<?= e(url("/admin/student/$sid/promote")) ?>" class="stack">
        <?= csrf_field() ?>

        <div class="cert-field-row" style="margin-bottom:0;">
          <label>
            Grade Assessed:
            <select name="grade_slug" required class="select-box">
              <option value="" selected>-- Blank --</option>
              <?php foreach ($grades as $slug => $g): ?>
                <option value="<?= e($slug) ?>">
                  <?= e($g['name']) ?> (<?= e($g['belt']) ?>)
                </option>
              <?php endforeach; ?>
            </select>
          </label>

          <label>
            Junior Mon / Stripe Conferred (Optional for Kids/Youth):
            <select name="mon_rank" class="select-box">
              <?php foreach (junior_mon_ranks() as $mk => $ml): ?>
                <option value="<?= e($mk) ?>" <?= (($student['mon_rank'] ?? '') === $mk) ? 'selected' : '' ?>><?= e($ml) ?></option>
              <?php endforeach; ?>
            </select>
          </label>

          <label>
            Assessment Date:
            <input type="date" name="assessment_date" value="<?= date('Y-m-d') ?>" class="input-text">
          </label>
        </div>

        <div class="cert-field-row" style="margin-bottom:0;">
          <label>
            Assessment Outcome:
            <select name="outcome" id="assess-outcome" class="select-box">
              <option value="passed">Passed — Promote &amp; Issue Certificate</option>
              <option value="standard_pass">Passed Standard Grade (Did not pass Advanced Kata component)</option>
              <option value="failed">Not Yet Competent (Failed — Record Date &amp; Reasons for Resit)</option>
            </select>
          </label>

          <label style="justify-content:center;">
            <span>Advanced Grade Distinction:</span>
            <span style="display:flex; align-items:center; gap:8px; font-weight:500; margin-top:6px;">
              <input type="checkbox" name="is_advanced" value="1" id="assess-adv">
              Award as <strong>Advanced Grade</strong> (Kata Distinction)
            </span>
          </label>
        </div>

        <label>
          Kata / Recitation Demonstrated (Optional):
          <input type="text" name="kata_performed" placeholder="e.g. Kodomo-no-Kata Sets 1–2, or Unprompted Go-Kyu Recitation + Nage-no-Kata Set 1" class="input-text">
        </label>

        <label>
          Examiner Commendation / General Notes:
          <input type="text" name="notes" placeholder="e.g. Strong sequential recitation in Japanese and crisp kuzushi on De-ashi-harai." class="input-text">
        </label>

        <label>
          Detailed Explanation if Requirement / Kata Failed (What to work on for resit or next grading):
          <textarea name="failure_details" rows="3" placeholder="Required if outcome is Failed (or if Advanced Kata was not passed): Explain specific technical issues (e.g. forgot order of 4th & 5th throws in Dai-Nikyo; Kodomo-no-Kata posture on Kesa-gatame needs tightening)."></textarea>
        </label>

        <button type="submit" class="btn primary">Seal &amp; Record Grading Assessment</button>
      </form>
    </div>

    <!-- Assessment & Certification History (Shows both Passed Certificates & Failed / Resit Dates) -->
    <?php if (!empty($certs)): ?>
    <div class="panel">
      <div class="panel-head-flex" style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
        <h2 style="margin:0;">Assessment &amp; Certification History (<?= count($certs) ?>)</h2>
        <a href="<?= e(url("/admin/student/$sid/certificate")) ?>" class="btn-sm">🪪 Open Printable Certificate Slip &rarr;</a>
      </div>
      <div class="throw-table-wrap">
        <table class="throw-table">
          <thead>
            <tr>
              <th>Date</th>
              <th>Grade Assessed</th>
              <th>Outcome</th>
              <th>Code</th>
              <th>Examiner &amp; Detailed Feedback</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($certs as $c):
              $out = $c['outcome'] ?? 'passed';
              $isFail = ($out === 'failed');
              $isAdv = !empty($c['is_advanced']);
            ?>
            <tr style="<?= $isFail ? 'background:var(--err-bg);' : '' ?>">
              <td class="small"><?= e(fmt_dt($c['certified_at'], 'j M Y')) ?></td>
              <td class="bold">
                <?= e($c['belt_name']) ?>
                <?php if (!empty($c['kata_performed'])): ?>
                  <div class="muted small">Kata: <?= e($c['kata_performed']) ?></div>
                <?php endif; ?>
              </td>
              <td>
                <?php if ($isFail): ?>
                  <span class="badge" style="background:var(--err); color:#fff;">Failed / Resit</span>
                <?php elseif ($out === 'standard_pass'): ?>
                  <span class="status done">Standard Pass</span>
                <?php elseif ($isAdv): ?>
                  <span class="status done" style="background:var(--gold-bg); color:#92400E;">★ Advanced Pass</span>
                <?php else: ?>
                  <span class="status done">Passed</span>
                <?php endif; ?>
              </td>
              <td><a href="<?= e(url('/verify/' . $c['certificate_code'])) ?>" target="_blank"><code><?= e($c['certificate_code']) ?></code></a></td>
              <td class="small">
                <div><strong><?= e($c['examiner_name']) ?></strong></div>
                <?php if (!empty($c['notes'])): ?>
                  <div class="muted"><?= e($c['notes']) ?></div>
                <?php endif; ?>
                <?php if (!empty($c['failure_details'])): ?>
                  <div style="color:var(--err); font-weight:600; margin-top:3px;">
                    Work On / Resit Notes: <?= e($c['failure_details']) ?>
                  </div>
                <?php endif; ?>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
    <?php endif; ?>

    <!-- Syllabus Review by Grade (Pass / Fail / Notes per requirement) -->
    <?php foreach ($grades as $slug => $g):
      $gStats = grade_progress_stats($sid, $slug);
      $isCur = ($gradeCtx['current_slug'] === $slug);
      $isNxt = ($gradeCtx['next_slug'] === $slug && !$isCur);
    ?>
    <div class="panel" id="grade-<?= e($slug) ?>">
      <div class="panel-head-flex" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:12px;">
        <div>
          <h3 style="margin:0;">
            <?= e($g['name']) ?> (<?= e($g['belt']) ?>)
            <?php if ($isCur): ?>
              <span class="badge">Current Grade</span>
            <?php elseif ($isNxt): ?>
              <span class="badge sensei-badge">Target Next Grade</span>
            <?php endif; ?>
          </h3>
          <span class="muted small"><?= $gStats['done'] ?> of <?= $gStats['total'] ?> requirements passed<?= $gStats['failed'] > 0 ? ' · ' . $gStats['failed'] . ' marked for review/fail' : '' ?></span>
        </div>
        <div style="display:flex; align-items:center; gap:12px; flex-wrap:wrap;">
          <div style="width: 160px;">
            <?= progress_bar($gStats['done'], $gStats['total']) ?>
          </div>
          <form method="post" action="<?= e(url("/admin/student/$sid/verify-grade")) ?>" style="display:flex; gap:6px; align-items:center; flex-wrap:wrap;">
            <?= csrf_field() ?>
            <input type="hidden" name="grade_slug" value="<?= e($slug) ?>">
            <input type="text" name="notes" placeholder="Optional grade-wide note..." style="padding:5px 8px; font-size:12.5px; width:175px;">
            <button type="submit" class="btn-sm primary" title="Mark every requirement in <?= e($g['name']) ?> as <?= e(term('instructor')) ?> Verified">✓ <?= e(term('instructor')) ?> Verify All (<?= (int)$gStats['total'] ?>)</button>
          </form>
        </div>
      </div>

      <ul class="ticklist admin-ticklist">
        <?php foreach ($g['sections'] as $sec): ?>
          <?php foreach ($sec['items'] as $itemKey => $item):
            $prog = $progress[$itemKey] ?? null;
            $status = $prog['status'] ?? null;
            $isFailed = ($status === 'failed');
            $isDone = ($prog !== null && !$isFailed);
            $isSensei = ($prog && $prog['source'] === 'sensei');
          ?>
          <li class="tick-row <?= $isDone ? 'ok' : '' ?> <?= $isSensei ? 'sensei-verified' : '' ?>"
              style="<?= $isFailed ? 'background:var(--err-bg); border-left:4px solid var(--err);' : '' ?>">
            <form method="post" action="<?= e(url("/admin/student/$sid/toggle")) ?>" class="inline-tick-form">
              <?= csrf_field() ?>
              <input type="hidden" name="item_key" value="<?= e($itemKey) ?>">
              <input type="hidden" name="done" value="<?= $isDone ? '0' : '1' ?>">
              <input type="hidden" name="status" value="<?= $isDone ? 'clear' : 'passed' ?>">
              <button class="tick <?= $isDone ? 'ticked' : '' ?>" type="submit" title="Toggle Pass / Verify">
                <?= $isDone ? tick_svg() : ($isFailed ? '✕' : '') ?>
              </button>
            </form>
            <div class="tick-text">
              <strong><?= e($item['label']) ?></strong>
              <?php if (!empty($item['sub'])): ?>
                <small class="sub-text"><?= e($item['sub']) ?></small>
              <?php endif; ?>

              <?php if ($prog): ?>
                <div class="tick-meta">
                  <?php if ($isFailed): ?>
                    <span class="badge" style="background:var(--err); color:#fff;">Failed / Needs Work</span>
                  <?php elseif ($isSensei): ?>
                    <span class="badge sensei-badge"><?= e(term('instructor')) ?> Verified</span>
                  <?php else: ?>
                    <span class="badge self-badge">Member Self-Checked</span>
                  <?php endif; ?>
                  <small class="muted"><?= e(fmt_dt($prog['completed_at'], 'j M Y')) ?></small>
                  <?php if (!empty($prog['notes'])): ?>
                    <div class="prog-notes" style="<?= $isFailed ? 'color:var(--err); font-weight:600; font-style:normal;' : '' ?>">
                      "<?= e($prog['notes']) ?>"
                    </div>
                  <?php endif; ?>
                </div>
              <?php endif; ?>

              <!-- Expandable Assessor Note / Fail Feedback Form -->
              <details style="margin-top:6px; font-size:12.5px;">
                <summary class="muted" style="cursor:pointer;">+ Record Pass Note or Fail Explanation</summary>
                <form method="post" action="<?= e(url("/admin/student/$sid/toggle")) ?>" style="display:flex; gap:6px; margin-top:6px; flex-wrap:wrap;">
                  <?= csrf_field() ?>
                  <input type="hidden" name="item_key" value="<?= e($itemKey) ?>">
                  <select name="status" style="padding:4px 8px; font-size:12.5px;">
                    <option value="passed" <?= $isDone ? 'selected' : '' ?>>Pass (<?= e(term('instructor')) ?> Verified)</option>
                    <option value="failed" <?= $isFailed ? 'selected' : '' ?>>Fail / Needs Work</option>
                    <option value="clear">Clear Status</option>
                  </select>
                  <input type="text" name="notes" value="<?= e($prog['notes'] ?? '') ?>" placeholder="Detailed assessor explanation..." style="flex:1; min-width:180px; padding:4px 8px; font-size:12.5px;">
                  <button type="submit" class="btn-sm">Save</button>
                </form>
              </details>
            </div>
          </li>
          <?php endforeach; ?>
        <?php endforeach; ?>
      </ul>
    </div>
    <?php endforeach; ?>
  </div>

  <!-- Right column: Profile Role, Sensei Classification, Safety/Medical & Contest Pathway Points -->
  <aside>
    <div class="panel">
      <h2>Profile Classification, Safety &amp; Contest Pathway</h2>
      <form method="post" action="<?= e(url("/admin/student/$sid/fields")) ?>" enctype="multipart/form-data" class="stack">
        <?= csrf_field() ?>

        <label>
          Member Profile Photo (Belt-Coloured Border):
          <input type="file" name="photo_file" accept="image/png,image/jpeg,image/webp" class="input-text" style="font-size:13px;">
          <?php if (!empty($student['photo_path'])): ?>
            <span style="display:inline-flex; align-items:center; gap:6px; font-weight:500; font-size:12.5px; margin-top:4px;">
              <input type="checkbox" name="remove_photo" value="1"> Remove existing photo
            </span>
          <?php endif; ?>
        </label>

        <label>
          Primary Account Type:
          <select name="role" class="select-box" <?= !user_is_admin($user) ? 'disabled' : '' ?>>
            <option value="member" <?= ($student['role'] === 'member') ? 'selected' : '' ?>>Member (Judoka / Student)</option>
            <option value="sensei" <?= ($student['role'] === 'sensei') ? 'selected' : '' ?>><?= e(term('instructor')) ?> (Coach / Trainer / Assessor)</option>
            <option value="admin" <?= ($student['role'] === 'admin') ? 'selected' : '' ?>>Admin (Full System Access)</option>
          </select>
        </label>

        <label style="flex-direction:row; align-items:center; gap:8px; font-weight:500;">
          <input type="checkbox" name="is_sensei" value="1" <?= !empty($student['is_sensei']) || $student['role'] === 'sensei' ? 'checked' : '' ?>>
          <span>Enable <strong><?= e(term('instructor')) ?> / Instructor Profile</strong></span>
        </label>

        <label>
          <?= e(term('instructor')) ?> / Instructor Sub-Type:
          <select name="sensei_type" class="select-box">
            <option value="">— N/A (Standard Member) —</option>
            <option value="coach" <?= (($student['sensei_type'] ?? '') === 'coach') ? 'selected' : '' ?>>Coach (Technical / Shiai Coach)</option>
            <option value="trainer" <?= (($student['sensei_type'] ?? '') === 'trainer') ? 'selected' : '' ?>>Trainer (Fitness / Strength &amp; Conditioning)</option>
            <option value="other" <?= (($student['sensei_type'] ?? '') === 'other') ? 'selected' : '' ?>>Other (Assessor / Kata Specialist)</option>
          </select>
        </label>

        <div>
          <span style="font-size:13.5px; font-weight:600; color:var(--text-2); display:block; margin-bottom:4px;">Squads Instructed (if Sensei/Trainer):</span>
          <div style="display:flex; gap:10px; flex-wrap:wrap; font-size:13px;">
            <?php foreach (['Kids', 'Teens', 'Adults', 'Performance', 'All'] as $grp): ?>
              <label style="flex-direction:row; align-items:center; gap:4px; font-weight:500;">
                <input type="checkbox" name="teaching_groups[]" value="<?= e($grp) ?>" <?= in_array($grp, $studentGroups, true) ? 'checked' : '' ?>>
                <?= e($grp) ?>
              </label>
            <?php endforeach; ?>
          </div>
        </div>

        <div class="cert-field-row" style="margin-bottom:0;">
          <label>
            WWCC Number:
            <input type="text" name="wwcc_number" value="<?= e($student['wwcc_number'] ?? '') ?>" placeholder="If coaching Kids/Teens" class="input-text">
          </label>
          <label>
            WWCC Expiry:
            <input type="date" name="wwcc_expiry" value="<?= e($student['wwcc_expiry'] ?? '') ?>" class="input-text">
          </label>
        </div>

        <?php
          $credList = user_credentials($student);
          require __DIR__ . '/_credentials_editor.php';
        ?>

        <label>
          Date of Birth (DOB — Veterans / Masters Check):
          <input type="date" name="dob" value="<?= e($student['dob'] ?? '') ?>" class="input-text">
          <?php if ($studentAge['has_dob']): ?>
            <small class="muted"><strong><?= e($studentAge['badge_text']) ?></strong></small>
          <?php endif; ?>
        </label>

        <label>
          Training Age Division:
          <select name="age_group" class="select-box">
            <?php foreach (['Kids (Under 13)', 'Teens (U13–U18)', 'Adults (Senior)', 'Performance / Shiai'] as $ag): ?>
              <option value="<?= e($ag) ?>" <?= (($student['age_group'] ?? 'Adults (Senior)') === $ag) ? 'selected' : '' ?>><?= e($ag) ?></option>
            <?php endforeach; ?>
          </select>
        </label>

        <label>
          Current Belt / Dan Rank:
          <select name="belt_rank" class="select-box">
            <?php foreach (all_belt_ranks() as $bk => $bl): ?>
              <option value="<?= e($bk) ?>" <?= (($student['belt_rank'] ?? 'white') === $bk) ? 'selected' : '' ?>><?= e($bl) ?></option>
            <?php endforeach; ?>
          </select>
        </label>

        <label>
          Junior Mon Grade / Stripe (Kids / Youth):
          <select name="mon_rank" class="select-box">
            <?php foreach (junior_mon_ranks() as $mk => $ml): ?>
              <option value="<?= e($mk) ?>" <?= (($student['mon_rank'] ?? '') === $mk) ? 'selected' : '' ?>><?= e($ml) ?></option>
            <?php endforeach; ?>
          </select>
        </label>

        <hr style="border:0; border-top:1px solid var(--border); margin:4px 0;">

        <div class="cert-field-row" style="margin-bottom:0;">
          <label>
            Emergency / Parent Contact:
            <input type="text" name="emergency_contact_name" value="<?= e($student['emergency_contact_name'] ?? '') ?>" placeholder="Name &amp; Relation" class="input-text">
          </label>
          <label>
            Emergency Phone:
            <input type="text" name="emergency_contact_phone" value="<?= e($student['emergency_contact_phone'] ?? '') ?>" placeholder="0400..." class="input-text">
          </label>
        </div>

        <label>
          Medical / Injury / Strapping Notes:
          <input type="text" name="medical_notes" value="<?= e($student['medical_notes'] ?? '') ?>" placeholder="e.g. Asthma, shoulder history" class="input-text">
        </label>

        <div class="cert-field-row" style="margin-bottom:0;">
          <label>
            Current Body Weight (kg):
            <input type="number" name="current_weight_kg" step="0.1" min="15" max="300" value="<?= $studentWeight !== null ? e((string)$studentWeight) : '' ?>" placeholder="e.g. 72.4" class="input-text">
          </label>
          <label>
            Target Weight Class:
            <select name="target_weight_class" class="select-box">
              <?php foreach (judo_weight_classes() as $wk => $wl): ?>
                <option value="<?= e($wk) ?>" <?= ($studentTargetClass === $wk) ? 'selected' : '' ?>><?= e($wl) ?></option>
              <?php endforeach; ?>
            </select>
          </label>
        </div>

        <label>
          Dojo Kiosk Self Sign-In PIN (Optional):
          <input type="password" name="kiosk_pin" value="" maxlength="8" autocomplete="new-password" placeholder="<?= !empty($student['kiosk_pin']) ? 'PIN is set (enter new PIN to change)' : 'Leave empty for 1-tap sign-in' ?>" class="input-text">
          <?php if (!empty($student['kiosk_pin'])): ?>
            <label style="flex-direction:row; align-items:center; gap:6px; font-weight:500; font-size:12px; margin-top:4px; color:var(--err); cursor:pointer;">
              <input type="checkbox" name="clear_kiosk_pin" value="1">
              Clear existing Kiosk PIN
            </label>
          <?php endif; ?>
          <?php if (!empty($student['is_sensei']) || in_array($student['role'], ['sensei', 'admin'], true)): ?>
            <label style="flex-direction:row; align-items:center; gap:6px; font-weight:500; font-size:12.5px; margin-top:6px; cursor:pointer;">
              <input type="checkbox" name="kiosk_login_enabled" value="1" <?= !empty($student['kiosk_login_enabled']) ? 'checked' : '' ?>>
              Allow PIN to unlock Dojo Kiosk (with password confirmation)
            </label>
          <?php endif; ?>
        </label>

        <div class="cert-field-row" style="margin-bottom:0;">
          <label>
            Start Date at Club:
            <input type="date" name="tora_ryu_start_date" value="<?= e($student['tora_ryu_start_date'] ?? '') ?>" class="input-text">
          </label>
          <label>
            Beginning Date in Judo:
            <input type="date" name="judo_start_date" value="<?= e($student['judo_start_date'] ?? '') ?>" class="input-text">
          </label>
        </div>

        <label>
          Previous <?= e(term('instructor')) ?>(s):
          <input type="text" name="previous_senseis" value="<?= e($student['previous_senseis'] ?? '') ?>" placeholder="e.g. Coach John Smith (Previous Gym)" class="input-text">
        </label>

        <label>
          General Form &amp; Profile Notes:
          <textarea name="profile_notes" rows="3" placeholder="General notes associated with this profile..."><?= e($student['profile_notes'] ?? '') ?></textarea>
        </label>

        <hr style="border:0; border-top:1px solid var(--border); margin:4px 0;">

        <label>
          Grading Pathway:
          <select name="pathway" class="select-box">
            <?php foreach (grading_pathways() as $pk => $pInfo): ?>
              <option value="<?= e($pk) ?>" <?= ($pathway === $pk) ? 'selected' : '' ?>><?= e($pInfo['label']) ?></option>
            <?php endforeach; ?>
          </select>
        </label>

        <label>
          Official Contest Pathway Points (Unconnected Figure):
          <input type="number" name="points" value="<?= e($points) ?>" class="input-text">
          <small class="muted">
            Current Fight Record table total is <strong><?= $fightStats['combined_shiai_points'] ?> pts</strong> (<?= $fightStats['bout_points'] ?> bout + <?= $fightStats['participation_points'] ?> event).
            Enter the unconnected Contest Pathway points figure above.
          </small>
        </label>

        <label>
          Affiliated Dojo / Club Identification:
          <input type="text" name="dojo" value="<?= e($dojo) ?>" class="input-text">
        </label>

        <label>
          Assessor Internal Notes:
          <textarea name="notes" rows="2"><?= e($fields['notes'] ?? '') ?></textarea>
        </label>

        <details style="font-size:13px;">
          <summary class="bold" style="cursor:pointer;">+ Multi-Discipline / MMA Gym Cross-Ranks</summary>
          <div class="stack" style="margin-top:8px;">
            <?php foreach (supported_disciplines() as $dk => $dl): ?>
              <label class="small">
                <?= e($dl) ?>
                <input type="text" name="disc_rank_<?= e($dk) ?>" value="<?= e($discRanks[$dk] ?? '') ?>" placeholder="e.g. Blue Belt / Level 2" class="input-text">
              </label>
            <?php endforeach; ?>
          </div>
        </details>

        <button type="submit" class="btn primary">Save Profile &amp; Pathway Settings</button>
      </form>
    </div>

    <div class="panel">
      <h2>Interoperability, Sharing &amp; Passport Import</h2>
      <p class="small muted">
        Produce an official grading certificate slip or exchange a portable JSON Passport with other governing bodies or MMA gym portals:
      </p>
      <div class="stack" style="gap:8px;">
        <a href="<?= e(url("/admin/student/$sid/certificate")) ?>" class="btn-sm">🖨️ Open Printable Certificate Slip &rarr;</a>
        <a href="<?= e(url("/admin/student/$sid/export.json")) ?>" target="_blank" class="btn-sm">📥 Export Member Passport (JSON) &rarr;</a>
      </div>
      <hr style="border:0; border-top:1px solid var(--border); margin:12px 0;">
      <form method="post" action="<?= e(url("/admin/student/$sid")) ?>" enctype="multipart/form-data" class="stack" style="gap:8px;">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="import_passport">
        <label class="small">
          Import &amp; Merge External Passport JSON
          <input type="file" name="passport_file" accept="application/json,.json" required class="input-text" style="font-size:12.5px;">
        </label>
        <button type="submit" class="btn-sm">📤 Import Passport into <?= e($student['name']) ?></button>
      </form>
    </div>
  </aside>
</div>
