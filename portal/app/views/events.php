<?php
/**
 * @var array $user
 * @var array $events
 * @var array $myRegs
 */
$isSensei = user_is_sensei($user);
?>

<div class="crumbs">
  <a href="<?= e(url('/')) ?>"><?= e(term('nav_curriculum')) ?></a> &nbsp;/&nbsp; Events Manager
</div>

<div class="mod-head">
  <div class="eyebrow">Tournaments, Gradings, Seminars &amp; Club Events</div>
  <h1>Dojo Events Manager</h1>
  <p class="lede">
    Browse upcoming tournaments, gradings, seminars, and club events, and register with one click.
  </p>
</div>

<div class="two-col">
  <div>
    <div class="panel">
      <h2>Upcoming &amp; Past Events (<?= count($events) ?>)</h2>
      <?php if (empty($events)): ?>
        <p class="muted">No events scheduled yet.</p>
      <?php else: ?>
        <div style="display:flex; flex-direction:column; gap:12px;">
          <?php foreach ($events as $ev):
            $eid = (int)$ev['id'];
            $isReg = isset($myRegs[$eid]) && $myRegs[$eid] !== 'Cancelled';
          ?>
          <article class="panel" style="margin-bottom:0; background:var(--surface);">
            <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:10px; flex-wrap:wrap;">
              <div>
                <h3 style="margin:0;"><?= e($ev['title']) ?></h3>
                <div class="small muted" style="margin-top:2px;">
                  <strong><?= e($ev['event_date']) ?></strong>
                  <?= !empty($ev['start_time']) ? ' · ' . e($ev['start_time']) . (!empty($ev['end_time']) ? '–' . e($ev['end_time']) : '') : '' ?>
                  <?= !empty($ev['location']) ? ' · ' . e($ev['location']) : '' ?>
                </div>
              </div>
              <div style="display:flex; gap:6px; align-items:center;">
                <span class="badge"><?= e($ev['event_type']) ?></span>
                <span class="badge" style="font-size:11px;"><?= (int)$ev['reg_count'] ?> registered</span>
                <?php if ($isSensei): ?>
                <form method="post" action="<?= e(url('/events')) ?>" class="inline">
                  <?= csrf_field() ?>
                  <input type="hidden" name="action" value="delete_event">
                  <input type="hidden" name="event_id" value="<?= $eid ?>">
                  <button type="submit" class="link small" title="Delete event">&times;</button>
                </form>
                <?php endif; ?>
              </div>
            </div>
            <?php if (!empty($ev['description'])): ?>
              <p class="small muted" style="margin:8px 0 0;"><?= e($ev['description']) ?></p>
            <?php endif; ?>
            <?php if (!empty($ev['registration_open'])): ?>
              <div style="margin-top:10px;">
                <?php if ($isReg): ?>
                  <span class="status done">✓ Registered</span>
                <?php else: ?>
                  <form method="post" action="<?= e(url('/events')) ?>" style="display:flex; gap:8px; flex-wrap:wrap; align-items:center;">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="register">
                    <input type="hidden" name="event_id" value="<?= $eid ?>">
                    <input type="text" name="division_notes" placeholder="Division / weight / notes (optional)" class="input-text" style="flex:1; min-width:180px; padding:6px 10px; font-size:13px;">
                    <button type="submit" class="btn-sm primary">Register</button>
                  </form>
                <?php endif; ?>
              </div>
            <?php endif; ?>
            <?php if ($isSensei && (int)$ev['reg_count'] > 0):
              $regsStmt = db()->prepare("SELECT r.*, u.name, u.email, u.belt_rank FROM event_registrations r JOIN users u ON r.user_id = u.id WHERE r.event_id = ? AND r.status != 'Cancelled' ORDER BY r.registered_at DESC");
              $regsStmt->execute([$eid]);
              $regRows = $regsStmt->fetchAll();
            ?>
              <details style="margin-top:8px; font-size:13px;">
                <summary class="muted" style="cursor:pointer;">View Registrants (<?= count($regRows) ?>)</summary>
                <ul style="margin:6px 0 0; padding-left:18px;">
                  <?php foreach ($regRows as $rr): ?>
                    <li><strong><?= e($rr['name']) ?></strong> (<?= e($rr['email']) ?> · <?= e($rr['belt_rank']) ?>)<?= !empty($rr['division_notes']) ? ' — ' . e($rr['division_notes']) : '' ?></li>
                  <?php endforeach; ?>
                </ul>
              </details>
            <?php endif; ?>
          </article>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>

  <?php if ($isSensei): ?>
  <aside>
    <div class="panel highlight-panel">
      <h2>Create Event</h2>
      <form method="post" action="<?= e(url('/events')) ?>" class="stack">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="add_event">
        <label>Event Title <input type="text" name="title" required placeholder="e.g. WA State Open, Term 2 Grading" class="input-text"></label>
        <div class="cert-field-row" style="margin-bottom:0;">
          <label>Type
            <select name="event_type" class="select-box">
              <option value="Club Event">Club Event</option>
              <option value="Tournament">Tournament</option>
              <option value="Grading">Grading</option>
              <option value="Seminar">Seminar</option>
              <option value="Social">Social</option>
            </select>
          </label>
          <label>Date <input type="date" name="event_date" value="<?= date('Y-m-d') ?>" required class="input-text"></label>
        </div>
        <div class="cert-field-row" style="margin-bottom:0;">
          <label>Start Time <input type="time" name="start_time" class="input-text"></label>
          <label>End Time <input type="time" name="end_time" class="input-text"></label>
        </div>
        <label>Location <input type="text" name="location" placeholder="e.g. <?= e(club_setting('club_location', 'Main Dojo')) ?>" class="input-text"></label>
        <label>Description <textarea name="description" rows="3"></textarea></label>
        <label style="flex-direction:row; align-items:center; gap:6px; font-weight:500; cursor:pointer;">
          <input type="checkbox" name="registration_open" value="1" checked>
          Open for Member &amp; Event Guest Registration
        </label>
        <button type="submit" class="btn primary">+ Create Event</button>
      </form>
    </div>
  </aside>
  <?php endif; ?>
</div>
