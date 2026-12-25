<?php
/** @var array $user @var array $fields */
$isSensei = user_is_sensei($user);
$dojo = $fields['dojo'] ?? club_setting('club_name', 'Your Judo Club');
$currentGroups = array_filter(array_map('trim', explode(',', (string)($user['teaching_groups'] ?? ''))));
$allTeachingGroups = ['Kids', 'Teens', 'Adults', 'Performance', 'All'];
$hankoUrl = !empty($user['hanko_path']) ? asset($user['hanko_path']) : club_image('sensei_hanko');
$sigUrl = !empty($user['signature_path']) ? asset($user['signature_path']) : null;
$discRanks = user_discipline_ranks($user);
$wwcc = wwcc_status($user);
$ageInfo = user_age_and_division($user['dob'] ?? null);
$bdayStatus = user_birthday_status($user);
$latestWeight = user_latest_weight_kg((int)$user['id']);
$weightClasses = judo_weight_classes();
?>

<div class="crumbs">
  <a href="<?= e(url('/')) ?>"><?= e(term('nav_curriculum')) ?></a> &nbsp;/&nbsp; My Profile &amp; Credentials
</div>

<div class="mod-head">
  <div style="display:flex; align-items:center; gap:18px; flex-wrap:wrap;">
    <?= user_avatar_html($user, 82) ?>
    <div>
      <div class="eyebrow">Judoka &amp; Instructor Profile</div>
      <h1 style="margin-bottom:6px;"><?= e($user['name']) ?></h1>
      <p class="lede" style="margin-bottom:0;">
        Account Role: <strong><?= e(format_user_role_badge($user)) ?></strong> ·
        Current Belt: <strong><?= e(ucfirst(str_replace('-', ' ', $user['belt_rank']))) ?> Belt<?= !empty($user['mon_rank']) ? ' (' . e($user['mon_rank']) . ')' : '' ?><?= !empty($user['advanced_track']) ? ' ★ (Advanced)' : '' ?></strong> ·
        Passport ID: <code><?= e($user['external_id'] ?? (club_cert_prefix() . '-' . $user['id'])) ?></code>
        <?php if ($ageInfo['has_dob']): ?>
          · <span class="badge <?= $ageInfo['is_veteran'] ? 'veteran-badge' : '' ?>"><?= e($ageInfo['badge_text']) ?></span>
        <?php endif; ?>
        <?php if ($bdayStatus['fulfilled']): ?>
          · <span class="badge" style="background:#fef3c7; color:#92400e;" title="<?= e($bdayStatus['fulfilled_info']) ?>">🎂🥋 <?= (int)$bdayStatus['age'] ?> Birthday Throws Fulfilled (<?= (int)$bdayStatus['year'] ?>)</span>
        <?php endif; ?>
        <?php if ($latestWeight !== null || !empty($user['target_weight_class'])): ?>
          · <span class="badge"><?= $latestWeight !== null ? e(number_format($latestWeight, 1)) . ' kg' : '' ?><?= ($latestWeight !== null && !empty($user['target_weight_class'])) ? ' · ' : '' ?><?= !empty($user['target_weight_class']) ? e($user['target_weight_class']) : '' ?></span>
        <?php endif; ?>
      </p>
    </div>
  </div>
</div>

<div class="two-col">
  <div>
    <div class="panel">
      <h2>Personal, Club, Safety &amp; Instructor Details</h2>
      <p class="intro small">
        Configure your training age division, Junior Mon grade, emergency contacts, medical notes, dojo kiosk PIN, multi-discipline ranks, and Sensei seal.
      </p>

      <form method="post" action="<?= e(url('/profile')) ?>" enctype="multipart/form-data" class="stack">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="update_profile">

        <div style="display:flex; align-items:center; gap:16px; flex-wrap:wrap; padding:12px 14px; background:var(--surface); border:1px solid var(--border); border-radius:10px;">
          <?= user_avatar_html($user, 68) ?>
          <div style="flex:1; min-width:200px;">
            <label style="margin:0;">
              Profile Photo (Framed in your current belt colour border · PNG/JPG/WEBP, max 2 MB)
              <input type="file" name="photo_file" accept="image/png,image/jpeg,image/webp" class="input-text" style="font-size:13.5px;">
            </label>
            <?php if (!empty($user['photo_path'])): ?>
              <label style="flex-direction:row; align-items:center; gap:6px; font-weight:500; font-size:13px; margin-top:6px; cursor:pointer;">
                <input type="checkbox" name="remove_photo" value="1">
                Remove photo (revert to default user icon)
              </label>
            <?php else: ?>
              <small class="muted">No photo uploaded yet — displaying default user icon framed in your belt rank colour.</small>
            <?php endif; ?>
          </div>
        </div>

        <div class="cert-field-row" style="margin-bottom:0;">
          <label>
            Full Name
            <input type="text" name="name" value="<?= e($user['name']) ?>" required class="input-text">
          </label>
          <label>
            Date of Birth (DOB — Veterans / Masters Eligibility)
            <input type="date" name="dob" value="<?= e($user['dob'] ?? '') ?>" class="input-text">
            <small class="muted">
              <?php if ($ageInfo['has_dob']): ?>
                <strong><?= e($ageInfo['badge_text']) ?></strong>
                <?= $ageInfo['is_veteran'] ? ' — Eligible for IJF / JA Veterans (Masters) competition.' : '' ?>
              <?php else: ?>
                Used to identify Veterans / Masters (30+ M1/F1–M11/F11) and Cadet/Junior divisions.
              <?php endif; ?>
            </small>
          </label>
          <label>
            Affiliated Club / Dojo Identification
            <input type="text" name="dojo" value="<?= e($dojo) ?>" placeholder="e.g. <?= e(club_setting('club_name')) ?>" class="input-text">
          </label>
        </div>

        <div class="cert-field-row" style="margin-bottom:0;">
          <label>
            Start Date at <?= e(club_setting('club_name')) ?>
            <input type="date" name="tora_ryu_start_date" value="<?= e($user['tora_ryu_start_date'] ?? '') ?>" class="input-text">
          </label>
          <label>
            Beginning Date in Judo (Overall)
            <input type="date" name="judo_start_date" value="<?= e($user['judo_start_date'] ?? '') ?>" class="input-text">
          </label>
          <label>
            Previous Sensei(s) &amp; Dojo Lineage
            <input type="text" name="previous_senseis" value="<?= e($user['previous_senseis'] ?? '') ?>" placeholder="e.g. Sensei John Smith (UWA Judo Club)" class="input-text">
          </label>
        </div>

        <div class="cert-field-row" style="margin-bottom:0;">
          <label>
            Training Division / Age Group
            <select name="age_group" class="select-box">
              <?php foreach (['Kids (Under 13)', 'Teens (U13–U18)', 'Adults (Senior)', 'Performance / Shiai'] as $ag): ?>
                <option value="<?= e($ag) ?>" <?= (($user['age_group'] ?? 'Adults (Senior)') === $ag) ? 'selected' : '' ?>><?= e($ag) ?></option>
              <?php endforeach; ?>
            </select>
            <small class="muted">From U13 upwards, grading throws are recited in Japanese and performed in order without prompting.</small>
          </label>

          <label>
            Junior Mon Grade / Stripe (Optional for Kids/Youth)
            <select name="mon_rank" class="select-box">
              <?php foreach (junior_mon_ranks() as $mk => $ml): ?>
                <option value="<?= e($mk) ?>" <?= (($user['mon_rank'] ?? '') === $mk) ? 'selected' : '' ?>><?= e($ml) ?></option>
              <?php endforeach; ?>
            </select>
          </label>
        </div>

        <div class="cert-field-row" style="margin-bottom:0;">
          <label>
            Primary Discipline
            <select name="discipline" class="select-box">
              <?php foreach (supported_disciplines() as $dk => $dl): ?>
                <option value="<?= e($dk) ?>" <?= (($user['discipline'] ?? 'judo') === $dk) ? 'selected' : '' ?>><?= e($dl) ?></option>
              <?php endforeach; ?>
            </select>
          </label>

          <label>
            Dojo Entrance Kiosk Self Sign-In PIN (Optional 4–8 digits)
            <input type="password" name="kiosk_pin" value="" maxlength="8" autocomplete="new-password" placeholder="<?= !empty($user['kiosk_pin']) ? 'PIN is set (enter new PIN to change)' : 'Leave blank for 1-tap kiosk sign-in' ?>" class="input-text">
            <?php if (!empty($user['kiosk_pin'])): ?>
              <label style="flex-direction:row; align-items:center; gap:6px; font-weight:500; font-size:12px; margin-top:4px; color:var(--err); cursor:pointer;">
                <input type="checkbox" name="clear_kiosk_pin" value="1">
                Clear existing Kiosk PIN
              </label>
            <?php endif; ?>
            <?php if ($isSensei): ?>
              <label style="flex-direction:row; align-items:center; gap:6px; font-weight:500; font-size:12.5px; margin-top:6px; cursor:pointer;">
                <input type="checkbox" name="kiosk_login_enabled" value="1" <?= !empty($user['kiosk_login_enabled']) ? 'checked' : '' ?>>
                Allow this PIN to unlock Dojo Kiosk (with password confirmation)
              </label>
            <?php endif; ?>
          </label>
        </div>

        <div class="cert-field-row" style="margin-bottom:0;">
          <label>
            Current Body Weight (kg)
            <input type="number" name="current_weight_kg" step="0.1" min="15" max="300" value="<?= $latestWeight !== null ? e((string)$latestWeight) : '' ?>" placeholder="e.g. 72.4" class="input-text">
            <small class="muted">Used for relative strength (<code>&times; BW</code>) and competition weight-class tracking.</small>
          </label>
          <label>
            Target Competition Weight Class
            <select name="target_weight_class" class="select-box">
              <?php foreach ($weightClasses as $wk => $wl): ?>
                <option value="<?= e($wk) ?>" <?= (($user['target_weight_class'] ?? '') === $wk) ? 'selected' : '' ?>><?= e($wl) ?></option>
              <?php endforeach; ?>
            </select>
          </label>
        </div>

        <?php
          $credList = user_credentials($user);
          $credHelpText = 'Record ranks, coaching accreditations, or professional credentials. A specialist trainer (e.g. strength & fitness coach) does not require a Judo belt rank to hold a Sensei/Trainer profile.';
          require __DIR__ . '/_credentials_editor.php';
        ?>

        <!-- Emergency Contact & Medical Notes -->
        <div class="callout" style="margin-top:4px;">
          <h3 style="margin-top:0;">Emergency Contact, Parent/Guardian &amp; Medical Notes</h3>
          <p class="small muted" style="margin-bottom:10px;">
            Visible only to yourself and dojo Senseis/Trainers for mat safety (especially important for Kids/Teens or pre-existing injuries).
          </p>
          <div class="cert-field-row" style="margin-bottom:10px;">
            <label>
              Emergency Contact / Parent Name &amp; Relationship
              <input type="text" name="emergency_contact_name" value="<?= e($user['emergency_contact_name'] ?? '') ?>" placeholder="e.g. Sarah Chen (Mother / Partner)" class="input-text">
            </label>
            <label>
              Emergency Contact Phone
              <input type="text" name="emergency_contact_phone" value="<?= e($user['emergency_contact_phone'] ?? '') ?>" placeholder="e.g. 0400 123 456" class="input-text">
            </label>
          </div>
          <label>
            Medical, Allergy or Injury Notes (Asthma, Tape/Strapping, Joint History)
            <input type="text" name="medical_notes" value="<?= e($user['medical_notes'] ?? '') ?>" placeholder="e.g. Left AC joint history (prefer right ukemi), or carries Ventolin in gear bag" class="input-text">
          </label>
          <label style="margin-top:8px;">
            General Form &amp; Profile Notes
            <textarea name="profile_notes" rows="3" placeholder="General notes associated with your profile (goals, preferences, uniform sizes, administrative notes)..."><?= e($user['profile_notes'] ?? '') ?></textarea>
          </label>
        </div>

        <!-- Multi-Discipline / MMA Gym Cross-Ranks -->
        <div class="callout" style="margin-top:4px;">
          <h3 style="margin-top:0;">Multi-Discipline / MMA Gym Cross-Art Ranks</h3>
          <p class="small muted" style="margin-bottom:10px;">
            Record ranks or levels held across other martial arts or gym programs (included in your portable Martial Arts Passport):
          </p>
          <div class="cert-field-row" style="margin-bottom:0;">
            <?php foreach (supported_disciplines() as $dk => $dl): ?>
              <label>
                <?= e($dl) ?>
                <input type="text" name="disc_rank_<?= e($dk) ?>" value="<?= e($discRanks[$dk] ?? '') ?>" placeholder="e.g. 3rd Kyu / Blue Belt / Level 2" class="input-text">
              </label>
            <?php endforeach; ?>
          </div>
        </div>

        <?php if ($isSensei): ?>
        <div class="callout" style="margin-top: 8px;">
          <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px;">
            <h3 style="margin:0;">Sensei / Coach / Trainer Classification</h3>
            <span class="badge" style="<?= in_array($wwcc['state'], ['missing', 'expired'], true) ? 'background:var(--err); color:#fff;' : '' ?>">
              <?= e($wwcc['label']) ?>
            </span>
          </div>
          <p class="small muted" style="margin: 6px 0 12px;">
            Your account is enabled with Sensei/Instructor privileges<?= user_is_admin($user) ? ' in addition to full Administrator access across all profiles' : '' ?>.
          </p>

          <div class="stack">
            <label>
              Instructor Classification (Sensei Type)
              <select name="sensei_type" class="select-box">
                <option value="coach" <?= (($user['sensei_type'] ?? 'coach') === 'coach') ? 'selected' : '' ?>>Coach (Technical &amp; Competition Coaching)</option>
                <option value="trainer" <?= (($user['sensei_type'] ?? '') === 'trainer') ? 'selected' : '' ?>>Trainer (Strength, Conditioning &amp; Skills Trainer)</option>
                <option value="other" <?= (($user['sensei_type'] ?? '') === 'other') ? 'selected' : '' ?>>Other (Assessor, Kata Specialist, Visiting Sensei)</option>
              </select>
            </label>

            <div>
              <span style="font-size:14px; font-weight:600; color:var(--text-2); display:block; margin-bottom:6px;">Squads / Cohorts Instructed</span>
              <div style="display:flex; gap:14px; flex-wrap:wrap;">
                <?php foreach ($allTeachingGroups as $grp):
                  $checked = in_array($grp, $currentGroups, true) || (empty($currentGroups) && $grp === 'All');
                ?>
                <label style="flex-direction:row; align-items:center; gap:6px; font-weight:500; cursor:pointer;">
                  <input type="checkbox" name="teaching_groups[]" value="<?= e($grp) ?>" <?= $checked ? 'checked' : '' ?>>
                  <?= e($grp) ?>
                </label>
                <?php endforeach; ?>
              </div>
            </div>

            <div class="cert-field-row" style="margin-bottom:0;">
              <label>
                Working With Children Check (WWCC) Number
                <input type="text" name="wwcc_number" value="<?= e($user['wwcc_number'] ?? '') ?>" placeholder="Required if coaching Kids / Teens" class="input-text">
              </label>
              <label>
                WWCC Expiry Date
                <input type="date" name="wwcc_expiry" value="<?= e($user['wwcc_expiry'] ?? '') ?>" class="input-text">
              </label>
            </div>

            <div class="cert-field-row" style="margin-bottom:0; padding-top:8px; border-top:1px solid var(--border);">
              <label>
                Upload Personal Hanko Seal (PNG/JPG/WEBP)
                <input type="file" name="hanko_file" accept="image/png,image/jpeg,image/webp" class="input-text">
                <small class="muted">Stamped onto student techniques and grading certificates you issue.</small>
              </label>
              <label>
                Upload Digital Signature (Transparent PNG recommended)
                <input type="file" name="signature_file" accept="image/png,image/jpeg,image/webp" class="input-text">
                <small class="muted">Appears above the examiner signature line on official slips.</small>
              </label>
            </div>
          </div>
        </div>
        <?php endif; ?>

        <div>
          <button type="submit" class="btn primary">Save Profile &amp; Credentials</button>
        </div>
      </form>
    </div>

    <div class="panel">
      <h2>Change Password</h2>
      <form method="post" action="<?= e(url('/profile')) ?>" class="stack">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="change_password">
        <div class="cert-field-row" style="margin-bottom:0;">
          <label>
            New Password (min 8 chars)
            <input type="password" name="new_password" required autocomplete="new-password" class="input-text">
          </label>
          <label>
            Confirm New Password
            <input type="password" name="new_password2" required autocomplete="new-password" class="input-text">
          </label>
        </div>
        <div>
          <button type="submit" class="btn">Update Password</button>
        </div>
      </form>
    </div>
  </div>

  <aside>
    <?php if ($isSensei): ?>
    <div class="panel">
      <h2>Your Examiner Seal &amp; Signature Preview</h2>
      <p class="small muted">This seal and signature will appear on certificates and grading slips you endorse:</p>
      <div style="display:flex; align-items:center; gap:24px; padding:16px; background:var(--surface); border:1px solid var(--border); border-radius:10px; flex-wrap:wrap;">
        <div style="text-align:center;">
          <img src="<?= e($hankoUrl) ?>?v=<?= APP_VERSION ?>" alt="Sensei Mitome-in Seal" width="68" height="68" class="hanko-seal-stamp">
          <div class="hanko-label">Personal Mitome-in (認印)</div>
        </div>
        <div style="flex:1; min-width:160px;">
          <?php if ($sigUrl): ?>
            <img src="<?= e($sigUrl) ?>" alt="Digital Signature" style="max-height:56px; max-width:180px; display:block; margin-bottom:4px;">
          <?php else: ?>
            <div style="height:40px; border-bottom:1px dashed var(--text-3); display:flex; align-items:flex-end; color:var(--text-3); font-size:12px; padding-bottom:4px;">
              (No signature image uploaded yet)
            </div>
          <?php endif; ?>
          <div class="sig-label"><?= e($user['name']) ?></div>
          <div class="sig-title"><?= e($user['rank_credentials'] ?: format_user_role_badge($user)) ?></div>
        </div>
      </div>
    </div>
    <?php endif; ?>

    <div class="panel">
      <h2>Multi-Portal Passport Export &amp; Import</h2>
      <p class="small muted">
        Export or import your portable Martial Arts Passport (<code>xten.martial-arts.passport.v1</code>) containing cross-art ranks, syllabus progress, shiai fight records, and training logs across affiliated martial arts or MMA gym portals.
      </p>
      <p>
        <a href="<?= e(url('/export/profile.json')) ?>" target="_blank" class="btn-sm">📥 Export Portable Passport (JSON) &rarr;</a>
      </p>
      <hr style="border:0; border-top:1px solid var(--border); margin:14px 0;">
      <form method="post" action="<?= e(url('/profile')) ?>" enctype="multipart/form-data" class="stack" style="gap:10px;">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="import_passport">
        <label class="small">
          Import Passport JSON File
          <input type="file" name="passport_file" accept="application/json,.json" required class="input-text" style="font-size:13px;">
        </label>
        <button type="submit" class="btn-sm">📤 Import &amp; Merge Passport JSON</button>
      </form>
    </div>
  </aside>
</div>
