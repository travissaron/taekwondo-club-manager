<?php
/**
 * Dojo / Gym Entrance Self Sign-In Tablet Kiosk
 * Designed to run on an iPad, tablet, or front-desk laptop at the dojo entrance.
 * Students tap their name (or filter by name/division), select the session they are attending,
 * optionally enter their 4-digit PIN if set, and tap "Sign In to Mat" — immediately logging
 * attendance into their Training Log.
 *
 * @var ?array $user
 * @var array $roster
 * @var array $todayCheckins
 * @var bool $kioskUnlocked
 * @var string $todayDate
 */
$checkedIds = [];
foreach ($todayCheckins as $c) {
    $checkedIds[(int)$c['user_id']] = $c;
}
$sessionOptions = [
    'Dojang Class|Junior / Kids Taekwondo Class|60' => '🥋 Junior / Kids Taekwondo Class (60 mins)',
    'Dojang Class|Teens & Adults Technical Class|90' => '🥋 Teens &amp; Adults Technical Class (90 mins)',
    'Kyorugi / Sparring|Kyorugi / Sparring Squad|90' => '🦵 Kyorugi / Sparring Squad (90 mins)',
    'Poomsae Practice|Poomsae & Forms Session|60' => '📜 Poomsae &amp; Forms Session (60 mins)',
    'Grading Seminar / Coaching Clinic|Sabumnim / Coach Teaching Session|90' => '🎓 Sabumnim / Coach Teaching Session (90 mins)',
    'Weights / Strength & Conditioning|Gym Weights / Strength & Conditioning|60' => '🏋️ Gym Weights / Strength &amp; Conditioning (60 mins)',
    'Running / Cardio / Roadwork|Cardio / Conditioning Circuit|45' => '🏃 Cardio / Conditioning Circuit (45 mins)',
];
?>

<div class="mod-head" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:16px;">
  <div>
    <div class="eyebrow"><?= e(term('venue')) ?> Entrance Tablet Kiosk · 道場受付 (<?= e(date('l, j F Y')) ?>)</div>
    <h1 style="margin-bottom:6px;"><?= e(term('member')) ?> Self Sign-In</h1>
    <p class="lede" style="margin-bottom:0;">
      Welcome to the <?= e(strtolower(term('venue'))) ?>! Select your class below and tap your name to sign onto the mat. Your attendance is automatically credited to your Training Log.
    </p>
  </div>
  <div style="text-align:right;">
    <div class="status done" style="font-size:15px; padding:6px 14px;">
      🟢 <?= count($todayCheckins) ?> Signed In Today
    </div>
  </div>
</div>

<?php if (!$kioskUnlocked): ?>
  <div class="auth-card" style="margin: 24px auto;">
    <h2>Activate <?= e(term('venue')) ?> Entrance Kiosk</h2>
    <p class="small muted">
      Enter the Global <?= e(term('venue')) ?> Kiosk PIN to lock this tablet into Student Self Sign-In mode (all other portal navigation will be locked until unlocked by a PIN).
    </p>
    <form method="post" action="<?= e(url('/kiosk')) ?>" class="stack">
      <?= csrf_field() ?>
      <input type="hidden" name="action" value="unlock_kiosk">
      <label>
        Global <?= e(term('venue')) ?> Kiosk PIN
        <input type="password" name="kiosk_passcode" required autofocus placeholder="Enter <?= e(strtolower(term('venue'))) ?> kiosk PIN" class="input-text">
      </label>
      <button type="submit" class="btn primary">Activate &amp; Lock Kiosk on This Device &rarr;</button>
    </form>
    <?php if ($user && user_is_sensei($user)): ?>
      <form method="post" action="<?= e(url('/kiosk')) ?>" style="margin-top:12px;">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="activate_kiosk_sensei">
        <button type="submit" class="btn" style="width:100%;">🔒 Lock Device into Kiosk Mode Now (<?= e(term('instructor')) ?>)</button>
      </form>
    <?php endif; ?>
  </div>
<?php else: ?>

  <?php if (!empty($pendingSensei)): ?>
    <div class="auth-card" style="margin: 24px auto; border:2px solid var(--accent);">
      <h2><?= e(term('instructor')) ?> / Admin Password Confirmation</h2>
      <p class="small muted">
        PIN recognised for <strong><?= e($pendingSensei['name']) ?></strong>. Enter your account password to unlock the kiosk and sign in to the <?= e(term('nav_instructor_portal')) ?>.
      </p>
      <form method="post" action="<?= e(url('/kiosk')) ?>" class="stack">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="confirm_sensei_exit">
        <label>
          Account Password
          <input type="password" name="sensei_password" required autofocus autocomplete="current-password" class="input-text">
        </label>
        <div style="display:flex; gap:8px; flex-wrap:wrap;">
          <button type="submit" class="btn primary">Confirm &amp; Sign In &rarr;</button>
          <button type="submit" formaction="<?= e(url('/kiosk')) ?>" name="action" value="cancel_sensei_exit" formnovalidate class="btn">Cancel</button>
        </div>
      </form>
    </div>
  <?php endif; ?>

  <?php if (!empty($pendingFeedback)): ?>
    <div class="panel highlight-panel" style="border:2px solid var(--accent); margin-bottom:24px;">
      <div class="eyebrow" style="margin-bottom:4px;">Quick Check-In Question</div>
      <h2 style="margin-top:0;">Welcome, <?= e($pendingFeedback['name']) ?>! How was your last session?</h2>
      <form method="post" action="<?= e(url('/kiosk')) ?>" class="stack">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="session_feedback">
        <input type="hidden" name="user_id" value="<?= (int)$pendingFeedback['user_id'] ?>">
        <div style="display:flex; gap:10px; flex-wrap:wrap;">
          <button type="submit" name="rating" value="Good" class="btn primary" style="font-size:16px; padding:12px 20px;">👍 Good</button>
          <button type="submit" name="rating" value="Bad" class="btn" style="font-size:16px; padding:12px 20px; border-color:var(--err); color:var(--err);">👎 Bad</button>
          <button type="button" id="kiosk-fb-more-btn" class="btn" style="font-size:16px; padding:12px 20px;">💬 I've got something to say</button>
        </div>
        <div id="kiosk-fb-more-box" style="display:none; margin-top:8px; padding:12px; background:var(--surface); border:1px solid var(--border); border-radius:8px;">
          <label>
            What would you like to share with your <?= e(term('instructor')) ?>?
            <textarea name="comment" rows="3" placeholder="Share how your body feels, something you loved, or something to discuss..."></textarea>
          </label>
          <label style="flex-direction:row; align-items:center; gap:8px; font-weight:600; margin-top:8px; cursor:pointer;">
            <input type="checkbox" name="want_contact" value="1">
            Do you want to be contacted by a <?= e(term('instructor')) ?>?
          </label>
          <div style="margin-top:10px; display:flex; gap:8px;">
            <button type="submit" name="rating" value="Something to say" class="btn primary">Send Feedback &amp; Continue</button>
          </div>
        </div>
      </form>
      <form method="post" action="<?= e(url('/kiosk')) ?>" style="margin-top:8px;">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="skip_feedback">
        <button type="submit" class="link small muted">Skip for now &rarr;</button>
      </form>
    </div>
    <script>
      document.getElementById('kiosk-fb-more-btn')?.addEventListener('click', function () {
        document.getElementById('kiosk-fb-more-box').style.display = 'block';
      });
    </script>
  <?php endif; ?>

  <!-- Active Kiosk Interface -->
  <div class="panel highlight-panel" style="margin-bottom:24px;">
    <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap:16px; align-items:end;">
      <label>
        1. Select Today's Class / Gym Session:
        <select id="kiosk-session-select" class="select-box" style="font-size:16px; font-weight:600; padding:12px;">
          <?php foreach ($sessionOptions as $val => $label): ?>
            <option value="<?= e($val) ?>" <?= str_contains($val, 'Teens & Senior') ? 'selected' : '' ?>><?= e($label) ?></option>
          <?php endforeach; ?>
        </select>
      </label>

      <label>
        2. Filter Your Name or Division:
        <input type="text" id="kiosk-search" placeholder="Type your name (e.g. Alex)..." class="input-text" style="font-size:16px; padding:12px;">
      </label>
    </div>
  </div>

  <div class="two-col">
    <!-- Left: Tap-to-Sign-In Member Grid -->
    <div>
      <h2>3. Tap Your Name to Sign In</h2>
      <div id="kiosk-roster-grid" style="display:grid; grid-template-columns: repeat(auto-fill, minmax(230px, 1fr)); gap:14px; margin-top:12px;">
        <?php foreach ($roster as $m):
          $mid = (int)$m['id'];
          $alreadyIn = isset($checkedIds[$mid]);
          $hasPin = !empty($m['kiosk_pin']);
        ?>
        <div class="kiosk-member-card panel"
             data-name="<?= e(strtolower($m['name'] . ' ' . ($m['age_group'] ?? '') . ' ' . $m['belt_rank'])) ?>"
             style="margin-bottom:0; padding:16px; border: 2px solid <?= $alreadyIn ? 'var(--ok)' : 'var(--border)' ?>; background: <?= $alreadyIn ? 'var(--ok-bg)' : 'var(--surface-2)' ?>;">
          <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:8px; margin-bottom:8px;">
            <div>
              <strong style="font-size:17px; display:block;"><?= e($m['name']) ?></strong>
              <span class="muted small">
                <?= e($m['age_group'] ?? 'Adults') ?>
                <?php if (user_is_sensei($m)): ?>
                  · <strong style="color:var(--accent);"><?= e(format_user_role_badge($m)) ?></strong>
                <?php endif; ?>
              </span>
            </div>
            <span class="badge"><?= e(ucfirst(str_replace('-', ' ', $m['belt_rank']))) ?></span>
          </div>

          <?php if (!empty($m['mon_rank'])): ?>
            <div class="small muted" style="font-size:12px; margin-bottom:8px;"><?= e($m['mon_rank']) ?></div>
          <?php endif; ?>
          <?php $mbday = user_birthday_status($m); ?>
          <?php if ($mbday['is_birthday_window'] && !$mbday['fulfilled']): ?>
            <div class="badge" style="background:#fef3c7; color:#92400e; font-size:11.5px; margin-bottom:8px; display:inline-block;">🎂 Birthday: <?= (int)$mbday['age'] ?> Throws!</div>
          <?php elseif ($mbday['fulfilled']): ?>
            <div class="badge" style="background:#fef3c7; color:#92400e; font-size:11.5px; margin-bottom:8px; display:inline-block;">🎂🥋 Birthday Throws Done</div>
          <?php endif; ?>

          <form method="post" action="<?= e(url('/kiosk')) ?>" class="kiosk-checkin-form" style="margin-top:10px;">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="checkin">
            <input type="hidden" name="user_id" value="<?= $mid ?>">
            <input type="hidden" name="session_spec" class="kiosk-session-input" value="Dojang Class|Teens & Adults Technical Class|90">

            <?php if ($hasPin): ?>
              <input type="password" name="member_pin" placeholder="4-digit PIN" maxlength="8" required
                     style="width:100%; padding:8px; margin-bottom:8px; font-size:14px; text-align:center;">
            <?php endif; ?>

            <button type="submit" class="btn <?= $alreadyIn ? '' : 'primary' ?>" style="width:100%; padding:10px; font-size:15px;">
              <?= $alreadyIn ? '✓ Signed In (+ Log Another)' : '🥋 Sign In to Mat' ?>
            </button>
          </form>
        </div>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- Right: Today's Live Mat Roll -->
    <aside>
      <div class="panel">
        <h2>Today's Mat Attendance (<?= count($todayCheckins) ?>)</h2>
        <?php if (empty($todayCheckins)): ?>
          <p class="muted small">No one has signed in on the kiosk yet today.</p>
        <?php else: ?>
          <ul class="ticklist">
            <?php foreach ($todayCheckins as $c): ?>
            <li class="tick-row ok" style="padding:8px 12px;">
              <div class="tick-text">
                <strong><?= e($c['user_name']) ?></strong>
                <small class="sub-text"><?= e($c['title']) ?> (<?= (int)$c['duration_mins'] ?>m)</small>
                <small class="muted" style="font-size:11.5px;">Signed in <?= e(fmt_dt($c['created_at'], 'g:i a')) ?></small>
              </div>
            </li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
      </div>

      <div class="panel">
        <h3>Unlock / Exit Kiosk Mode</h3>
        <p class="small muted">
          Enter the <strong>Global Kiosk PIN</strong> to log out and return to the Login screen, or enter an <strong>Admin/<?= e(term('instructor')) ?> personal PIN</strong> to unlock and sign straight into your account.
        </p>
        <form method="post" action="<?= e(url('/kiosk')) ?>" class="stack" style="gap:8px;">
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="exit_kiosk">
          <input type="password" name="exit_pin" required placeholder="Global or <?= e(term('instructor')) ?> PIN" class="input-text">
          <button type="submit" class="btn-sm primary">🔓 Unlock / Exit Kiosk</button>
        </form>
      </div>
    </aside>
  </div>

  <script>
  document.addEventListener('DOMContentLoaded', function () {
    var selectEl = document.getElementById('kiosk-session-select');
    var hiddenInputs = document.querySelectorAll('.kiosk-session-input');
    if (selectEl) {
      function syncSession() {
        hiddenInputs.forEach(function (inp) { inp.value = selectEl.value; });
      }
      selectEl.addEventListener('change', syncSession);
      syncSession();
    }

    var searchEl = document.getElementById('kiosk-search');
    var cards = document.querySelectorAll('.kiosk-member-card');
    if (searchEl) {
      searchEl.addEventListener('input', function () {
        var q = searchEl.value.toLowerCase().trim();
        cards.forEach(function (c) {
          var name = c.getAttribute('data-name') || '';
          c.style.display = name.includes(q) ? '' : 'none';
        });
      });
    }
  });
  </script>
<?php endif; ?>
