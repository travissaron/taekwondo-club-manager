<?php
/** @var array $user @var array $students */
?>

<div class="crumbs">
  <a href="<?= e(url('/')) ?>"><?= e(term('nav_curriculum')) ?></a> &nbsp;/&nbsp; Sensei &amp; Admin Portal
</div>

<div class="mod-head">
  <div class="eyebrow"><?= e(term('venue')) ?> <?= e(term('instructor')) ?> &amp; Admin Administration</div>
  <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:12px; flex-wrap:wrap;">
    <div>
      <h1>Sensei Portal — Dojo Roster, Roll-Call &amp; Assessments</h1>
      <p class="lede">
        Manage members, senseis, coaches, and trainers; inspect current-grade vs. Shodan progression and time-in-grade readiness;
        take 1-click class roll-call; monitor WWCC alerts; and view or print official certificates for any judoka.
      </p>
    </div>
    <?php if (user_is_admin($user)): ?>
      <a href="<?= e(url('/admin/settings')) ?>" class="btn primary">⚙️ Club Settings &amp; Updates</a>
    <?php endif; ?>
  </div>
</div>

<!-- 1-Click Class Roll-Call & Entrance Kiosk Launcher -->
<div class="panel highlight-panel">
  <details>
    <summary style="cursor:pointer; font-weight:700; font-size:17px; color:var(--accent); display:flex; justify-content:space-between; align-items:center;">
      <span>📋 Take Class Roll-Call (1-Click Bulk Attendance) &amp; Entrance Tablet Kiosk</span>
      <span class="btn-sm">Expand / Launch &darr;</span>
    </summary>
    <div style="margin-top:16px; padding-top:14px; border-top:1px solid var(--border);">
      <p class="small muted">
        Tick the students present on the mat below to credit verified attendance directly to their Training Logs, or open the
        <a href="<?= e(url('/kiosk')) ?>" class="bold">📱 <?= e(term('venue')) ?> Entrance Tablet Kiosk</a> so arriving students can sign themselves in on a tablet at the door.
      </p>
      <form method="post" action="<?= e(url('/admin')) ?>" class="stack">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="bulk_rollcall">
        <div class="cert-field-row" style="margin-bottom:0;">
          <label>
            Session Date
            <input type="date" name="log_date" value="<?= date('Y-m-d') ?>" required class="input-text">
          </label>
          <label>
            Category
            <select name="activity_type" class="select-box">
              <option value="Dojo Mat Session">Dojo Mat Session</option>
              <option value="Randori / Shiai">Randori / Shiai</option>
              <option value="Kata Practice">Kata Practice</option>
              <option value="Weights / Strength & Conditioning">Weights / Strength &amp; Conditioning</option>
              <option value="Grading Seminar / Coaching Clinic">Grading Seminar / Coaching Clinic</option>
            </select>
          </label>
          <label>
            Class / Session Title
            <input type="text" name="title" value="Evening Dojo Mat Session" required class="input-text">
          </label>
          <label>
            Location (Dojo / Venue)
            <input type="text" name="location" value="<?= e(club_setting('club_location', club_setting('club_name'))) ?>" class="input-text">
          </label>
          <label>
            Duration (Mins)
            <input type="number" name="duration_mins" value="90" min="15" max="360" class="input-text">
          </label>
        </div>

        <div>
          <span class="small bold" style="display:block; margin-bottom:6px;">Select Members Present on the Mat:</span>
          <div style="display:grid; grid-template-columns: repeat(auto-fill, minmax(210px, 1fr)); gap:8px; background:var(--surface); padding:12px; border-radius:8px; border:1px solid var(--border);">
            <?php foreach ($students as $row):
              $st = $row['user'];
            ?>
            <label style="flex-direction:row; align-items:center; gap:8px; font-weight:500; cursor:pointer;">
              <input type="checkbox" name="member_ids[]" value="<?= (int)$st['id'] ?>">
              <span><?= e($st['name']) ?> <small class="muted">(<?= e(ucfirst(str_replace('-', ' ', $st['belt_rank']))) ?>)</small></span>
            </label>
            <?php endforeach; ?>
          </div>
        </div>

        <div style="display:flex; gap:12px; align-items:center;">
          <button type="submit" class="btn primary">✓ Log Attendance for Selected Judoka</button>
          <a href="<?= e(url('/kiosk')) ?>" class="btn">📱 Open Self Sign-In Kiosk Mode</a>
        </div>
      </form>
    </div>
  </details>
</div>

<!-- Global Dojo Kiosk PIN & Recent Session Feedback -->
<div id="sec-exposure-warn" class="flash error" style="display:none; margin-bottom:16px;">
  <strong>⚠️ Security Warning:</strong> Your web server appears to allow direct HTTP access to <code>portal/data/judo.sqlite</code> or <code>portal/.env</code>. Please enable <code>.htaccess</code> (Apache) or configure Nginx/Caddy deny rules immediately.
</div>
<script>
(function() {
  var checks = [<?= json_encode(url('data/judo.sqlite')) ?>, <?= json_encode(url('.env')) ?>];
  checks.forEach(function(u) {
    fetch(u, { method: 'HEAD', credentials: 'same-origin' }).then(function(r) {
      if (r.ok) {
        var el = document.getElementById('sec-exposure-warn');
        if (el) el.style.display = 'block';
      }
    }).catch(function(){});
  });
})();
</script>

<?php if (user_is_admin($user) && !empty($pendingRoleRequests)): ?>
<div class="panel highlight-panel" style="margin-bottom:20px; border:2px solid var(--accent);">
  <h3 style="margin-top:0;">🔔 Pending Sensei / Instructor Approvals (<?= count($pendingRoleRequests) ?>)</h3>
  <div class="stack" style="gap:8px;">
    <?php foreach ($pendingRoleRequests as $req): ?>
      <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; padding:10px; background:var(--surface); border:1px solid var(--border); border-radius:8px;">
        <div>
          <strong><?= e($req['target_name']) ?></strong> <span class="muted small">(<?= e($req['target_email']) ?>)</span>
          <div class="small muted">Requested by <?= e($req['requester_name']) ?> · <?= e(fmt_dt($req['created_at'])) ?></div>
        </div>
        <form method="post" action="<?= e(url('/admin/sensei-approval')) ?>" style="display:flex; gap:6px;">
          <?= csrf_field() ?>
          <input type="hidden" name="request_id" value="<?= (int)$req['id'] ?>">
          <button type="submit" name="decision" value="approve" class="btn-sm primary">✓ Approve</button>
          <button type="submit" name="decision" value="decline" class="btn-sm" style="color:var(--err);">✕ Decline</button>
        </form>
      </div>
    <?php endforeach; ?>
  </div>
</div>
<?php endif; ?>
<div class="two-col" style="margin-bottom:20px;">
  <div class="panel" style="margin-bottom:0;">
    <h3 style="margin-top:0;">🔒 Global Dojo Kiosk PIN</h3>
    <p class="small muted" style="margin-top:0;">
      Used to lock the tablet into Kiosk mode, or to exit Kiosk mode and log out to the Login screen. (Senseis/Admins with a unique personal PIN enabled can also unlock Kiosk directly into their own account.)
    </p>
    <form method="post" action="<?= e(url('/admin')) ?>" style="display:flex; gap:8px; align-items:end; flex-wrap:wrap;">
      <?= csrf_field() ?>
      <input type="hidden" name="action" value="update_global_kiosk_pin">
      <label style="margin:0; flex:1; min-width:160px;">
        Global Kiosk PIN
        <input type="text" name="global_kiosk_pin" value="<?= e($globalKioskPin ?? '1882') ?>" minlength="4" maxlength="12" required class="input-text">
      </label>
      <button type="submit" class="btn-sm primary">Update Global PIN</button>
    </form>
  </div>

  <div class="panel" style="margin-bottom:0;">
    <h3 style="margin-top:0;">💬 Recent Kiosk Session Feedback (<?= count($kioskFeedback ?? []) ?>)</h3>
    <?php if (empty($kioskFeedback)): ?>
      <p class="small muted" style="margin-bottom:0;">No post-sign-in feedback submitted on the kiosk yet.</p>
    <?php else: ?>
      <div style="max-height:220px; overflow-y:auto; display:flex; flex-direction:column; gap:8px;">
        <?php foreach ($kioskFeedback as $fb):
          $isHandled = !empty($fb['handled_at']);
        ?>
        <div style="padding:8px 10px; border-radius:8px; border:1px solid var(--border); background:<?= !empty($fb['want_contact']) && !$isHandled ? '#fef3c7' : 'var(--surface)' ?>; font-size:13px;">
          <div style="display:flex; justify-content:space-between; align-items:center; gap:6px; flex-wrap:wrap;">
            <strong><?= e($fb['user_name']) ?></strong>
            <span>
              <span class="badge" style="font-size:11px;"><?= e($fb['rating']) ?></span>
              <?php if (!empty($fb['want_contact'])): ?>
                <span class="badge" style="font-size:11px; background:var(--err); color:#fff;">Contact Requested</span>
              <?php endif; ?>
            </span>
          </div>
          <?php if (!empty($fb['comment'])): ?>
            <div class="small muted" style="margin-top:4px;"><?= e($fb['comment']) ?></div>
          <?php endif; ?>
          <div style="display:flex; justify-content:space-between; align-items:center; margin-top:4px;">
            <small class="muted"><?= e(fmt_dt($fb['created_at'], 'j M, g:i a')) ?></small>
            <?php if (!$isHandled): ?>
              <form method="post" action="<?= e(url('/admin')) ?>" class="inline">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="mark_kiosk_fb_handled">
                <input type="hidden" name="feedback_id" value="<?= (int)$fb['id'] ?>">
                <button type="submit" class="link small">✓ Mark Reviewed</button>
              </form>
            <?php else: ?>
              <small class="muted">✓ Reviewed</small>
            <?php endif; ?>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</div>

<div class="panel">
  <div class="admin-actions-bar" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:14px;">
    <div>
      <h2 style="margin:0;">Registered Profiles (<?= count($students) ?>)</h2>
      <small class="muted">Includes Admins, Senseis (Coaches / Trainers / Assessors), and Members</small>
    </div>
    <div style="display:flex; gap:10px; flex-wrap:wrap;">
      <a href="<?= e(url('/kiosk')) ?>" class="btn">📱 Dojo Kiosk</a>
      <a href="<?= e(url('/profile')) ?>" class="btn">My Sensei Seal &amp; Profile</a>
      <a href="<?= e(url('/admin/invite')) ?>" class="btn primary">+ Invite Member / Sensei</a>
    </div>
  </div>

  <?php if (user_is_admin($user)): ?>
  <details style="margin-bottom:14px; padding:10px 14px; background:var(--surface); border:1px solid var(--border); border-radius:8px;">
    <summary class="small bold" style="cursor:pointer; color:var(--accent);">🔁 Admin Utility: Copy All Non-Profile Records Between Accounts</summary>
    <p class="small muted" style="margin:6px 0 8px;">
      Copies training logs, fight records, performance metrics, syllabus progress, focus techniques, reflective journal, and injuries from one account to another (leaving profile details untouched).
    </p>
    <form method="post" action="<?= e(url('/admin')) ?>" style="display:flex; gap:8px; flex-wrap:wrap; align-items:end;">
      <?= csrf_field() ?>
      <input type="hidden" name="action" value="copy_user_records">
      <label class="small">Source Account
        <select name="source_user_id" class="select-box" required>
          <?php foreach ($students as $r): $uOpt = $r['user']; ?>
            <option value="<?= (int)$uOpt['id'] ?>">#<?= (int)$uOpt['id'] ?> <?= e($uOpt['name']) ?> (<?= e($uOpt['role']) ?>)</option>
          <?php endforeach; ?>
        </select>
      </label>
      <label class="small">Target Account
        <select name="target_user_id" class="select-box" required>
          <?php foreach ($students as $r): $uOpt = $r['user']; ?>
            <option value="<?= (int)$uOpt['id'] ?>">#<?= (int)$uOpt['id'] ?> <?= e($uOpt['name']) ?> (<?= e($uOpt['role']) ?>)</option>
          <?php endforeach; ?>
        </select>
      </label>
      <button type="submit" class="btn-sm primary" onclick="return confirm('Copy all non-profile records from Source to Target?');">Copy Records</button>
    </form>
  </details>
  <?php endif; ?>

  <div class="throw-table-wrap">
    <table class="throw-table">
      <thead>
        <tr>
          <th>Name, Division &amp; Safety</th>
          <th>User Type / WWCC</th>
          <th>Current Grade &amp; Mon</th>
          <th>Current Grade (v of w)</th>
          <th>Shodan Total (x of y)</th>
          <th>Readiness &amp; Time in Grade</th>
          <th>Fights / Training</th>
          <th>Weight &amp; S&amp;C Load</th>
          <th>Actions &amp; Slip</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($students as $row):
          $st = $row['user'];
          $stStats = $row['stats'];
          $curStats = $row['curStats'];
          $nextStats = $row['nextStats'];
          $gCtx = $row['gradeCtx'];
          $stFields = $row['fields'];
          $fStats = $row['fightStats'];
          $tStats = $row['trainStats'];
          $pSum = $row['perfSummary'] ?? [];
          $rdy = $row['readiness'];
          $wwcc = $row['wwcc'];
          $stAge = user_age_and_division($st['dob'] ?? null);
          $stWeight = $pSum['latest_weight']['weight_kg'] ?? ($st['current_weight_kg'] ?? null);
          $stTargetClass = $pSum['target_weight_class'] ?? ($st['target_weight_class'] ?? '');
          $stClassDelta = $pSum['class_delta_kg'] ?? null;
          $stPeakRel = $pSum['peak_relative_strength'] ?? null;
        ?>
        <tr>
          <td>
            <div style="display:flex; align-items:center; gap:10px;">
              <?= user_avatar_html($st, 36) ?>
              <div>
                <a href="<?= e(url('/admin/student/' . $st['id'])) ?>" class="bold">
                  <?= e($st['name']) ?>
                </a>
                <?php if (($st['status'] ?? 'active') === 'invited'): ?>
                  <span class="badge" style="font-size:11px; background:#fef3c7; color:#92400e; margin-left:4px;">⏳ Invite Pending</span>
                <?php endif; ?>
                <?php if ($stAge['has_dob']): ?>
                  <span class="badge <?= $stAge['is_veteran'] ? 'veteran-badge' : '' ?>" style="font-size:11px; margin-left:4px;">
                    <?= $stAge['is_veteran'] ? 'Veterans · ' . e($stAge['veteran_code']) : 'Age ' . $stAge['age'] ?>
                  </span>
                <?php endif; ?>
                <?php $stBday = user_birthday_status($st); ?>
                <?php if ($stBday['is_birthday_window']): ?>
                  <span class="badge" style="font-size:11px; background:#fef3c7; color:#92400e; margin-left:4px;">
                    🎂 <?= $stBday['fulfilled'] ? 'Throws Fulfilled' : (int)$stBday['age'] . ' Throws Due!' ?>
                  </span>
                <?php elseif ($stBday['fulfilled']): ?>
                  <span class="badge" style="font-size:11px; background:#fef3c7; color:#92400e; margin-left:4px;" title="Birthday throws fulfilled this year">🎂🥋</span>
                <?php endif; ?>
                <div class="muted small">
                  <?= e($st['email']) ?> · <?= e($st['age_group'] ?? 'Adults') ?>
                  <?php if (($st['status'] ?? 'active') !== 'invited'): ?>
                    · <span style="color:var(--ok);">✓ Active</span><?= !empty($st['last_login_at']) ? ' (Last login: ' . e(fmt_dt($st['last_login_at'], 'j M Y')) . ')' : '' ?>
                  <?php endif; ?>
                </div>
              </div>
            </div>
            <?php if (!empty($st['rank_credentials'])): ?>
              <div class="small" style="color:var(--accent-mid); font-size:12px;"><?= e($st['rank_credentials']) ?></div>
            <?php endif; ?>
            <?php
              $stCreds = user_credentials($st);
              $hasJaIjf = false;
              $credExpired = false;
              $credSoon = false;
              $todayStr = date('Y-m-d');
              $soonStr = date('Y-m-d', strtotime('+60 days'));
              foreach ($stCreds as $cItem) {
                  if (!empty($cItem['ja_ijf_required'])) $hasJaIjf = true;
                  $rd = trim((string)($cItem['refresh_date'] ?? ''));
                  if ($rd !== '') {
                      if ($rd < $todayStr) $credExpired = true;
                      elseif ($rd <= $soonStr) $credSoon = true;
                  }
              }
            ?>
            <?php if ($hasJaIjf || $credExpired || $credSoon): ?>
              <div style="display:flex; gap:4px; flex-wrap:wrap; margin-top:2px;">
                <?php if ($hasJaIjf): ?><span class="badge" style="font-size:10.5px;">JA/IJF Req</span><?php endif; ?>
                <?php if ($credExpired): ?><span class="badge" style="font-size:10.5px; background:var(--err); color:#fff;">Credential Expired</span><?php elseif ($credSoon): ?><span class="badge" style="font-size:10.5px; background:#fef3c7; color:#92400e;">Credential Refresh Due</span><?php endif; ?>
              </div>
            <?php endif; ?>
            <?php if (!empty($st['medical_notes'])): ?>
              <div class="small" style="color:var(--err); font-size:11.5px;">⚕️ <?= e($st['medical_notes']) ?></div>
            <?php endif; ?>
          </td>
          <td>
            <span class="badge"><?= e(format_user_role_badge($st)) ?></span>
            <?php if (!empty($st['teaching_groups'])): ?>
              <div class="muted small" style="font-size:11.5px; margin-top:2px;">Squads: <?= e($st['teaching_groups']) ?></div>
            <?php endif; ?>
            <?php if ($wwcc['state'] !== 'na'): ?>
              <div class="small" style="font-size:11px; margin-top:2px; font-weight:600; color:<?= in_array($wwcc['state'], ['missing', 'expired'], true) ? 'var(--err)' : ($wwcc['state'] === 'expiring' ? 'var(--warn)' : 'var(--ok)') ?>;">
                <?= e($wwcc['label']) ?>
              </div>
            <?php endif; ?>
          </td>
          <td>
            <span class="badge"><?= e(ucfirst(str_replace('-', ' ', $st['belt_rank']))) ?><?= !empty($st['advanced_track']) ? ' ★ Adv' : '' ?></span>
            <?php if (!empty($st['mon_rank'])): ?>
              <div class="small" style="font-size:11.5px; color:var(--accent-mid); margin-top:2px;"><?= e($st['mon_rank']) ?></div>
            <?php endif; ?>
            <div class="muted small" style="font-size:11.5px;"><?= e(format_pathway_label($stFields['pathway'] ?? 'competition')) ?></div>
          </td>
          <td>
            <div class="table-progress">
              <div class="progress" style="height:6px; width:90px;">
                <div class="bar" style="width:<?= $curStats['pct'] ?>%"></div>
              </div>
              <small><b><?= $curStats['done'] ?> of <?= $curStats['total'] ?></b> (<?= $curStats['pct'] ?>%)</small>
              <?php if ($gCtx['next_slug'] !== $gCtx['current_slug']): ?>
                <div class="muted" style="font-size:11px;">Next (<?= e($gCtx['next_grade']['belt']) ?>): <?= $nextStats['done'] ?>/<?= $nextStats['total'] ?></div>
              <?php endif; ?>
            </div>
          </td>
          <td>
            <div class="table-progress">
              <div class="progress" style="height:6px; width:90px;">
                <div class="bar" style="width:<?= $stStats['pct'] ?>%"></div>
              </div>
              <small><b><?= $stStats['done'] ?> of <?= $stStats['total'] ?></b> (<?= $stStats['pct'] ?>%)</small>
            </div>
          </td>
          <td class="small">
            <?php if ($rdy['ready']): ?>
              <span class="status done">✓ Grading Ready</span>
            <?php else: ?>
              <span class="status active"><?= $rdy['months_in_grade'] ?> / <?= $rdy['req_months'] ?> mo</span>
            <?php endif; ?>
            <div class="muted" style="font-size:11px; margin-top:2px;">
              <?= $rdy['sessions_since_grade'] ?> sess (<?= $rdy['hours_since_grade'] ?>h) since grade
            </div>
          </td>
          <td class="small">
            <div>Pathway: <b><?= e($stFields['points'] ?? '0') ?></b> pts</div>
            <div class="muted" style="font-size:11.5px;">
              <a href="<?= e(url('/fights?user_id=' . $st['id'])) ?>">Shiai: <?= $fStats['wins'] ?>W-<?= $fStats['losses'] ?>L</a> ·
              <a href="<?= e(url('/training?user_id=' . $st['id'])) ?>">Mat: <?= $tStats['total_hours'] ?>h</a>
            </div>
          </td>
          <td class="small">
            <?php if ($stWeight !== null || $stTargetClass !== ''): ?>
              <div>
                <strong><?= $stWeight !== null ? e(number_format((float)$stWeight, 1)) . ' kg' : '— kg' ?></strong>
                <?php if ($stTargetClass !== ''): ?>
                  <span class="muted" style="font-size:11px;">(<?= e($stTargetClass) ?>)</span>
                <?php endif; ?>
              </div>
              <?php if ($stClassDelta !== null): ?>
                <div style="font-size:11px; font-weight:600; color:<?= $stClassDelta <= 0 ? 'var(--ok)' : 'var(--warn)' ?>;">
                  <?= $stClassDelta > 0 ? '+' . number_format($stClassDelta, 1) . ' kg over' : number_format(abs($stClassDelta), 1) . ' kg under' ?>
                </div>
              <?php endif; ?>
            <?php else: ?>
              <div class="muted">No weight logged</div>
            <?php endif; ?>
            <div class="muted" style="font-size:11px; margin-top:2px;">
              7d: <strong><?= (int)($tStats['load_au_7d'] ?? 0) ?> AU</strong>
              <?php if (($tStats['volume_load_7d_kg'] ?? 0) > 0): ?>
                · <?= e(number_format((float)$tStats['volume_load_7d_kg'], 0)) ?> kg vol
              <?php endif; ?>
              <?php if ($stPeakRel): ?>
                · <span style="color:var(--ok); font-weight:600;"><?= e(number_format((float)$stPeakRel['relative_to_bw'], 2)) ?>&times; BW</span>
              <?php endif; ?>
            </div>
          </td>
          <td>
            <div style="display:flex; gap:6px; flex-wrap:wrap;">
              <a href="<?= e(url('/admin/student/' . $st['id'])) ?>" class="btn-sm">Evaluate</a>
              <a href="<?= e(url('/admin/student/' . $st['id'] . '/certificate')) ?>" class="btn-sm" title="View or Print Official Certificate / Slip">🪪 Slip</a>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
