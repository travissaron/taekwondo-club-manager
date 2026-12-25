<?php
/**
 * @var array $user
 * @var array $classes
 * @var array $events
 */
$isSensei = user_is_sensei($user);
$days = [1 => 'Monday', 2 => 'Tuesday', 3 => 'Wednesday', 4 => 'Thursday', 5 => 'Friday', 6 => 'Saturday', 7 => 'Sunday'];
$byDay = [];
foreach ($classes as $c) {
    $byDay[(int)$c['day_of_week']][] = $c;
}
?>

<div class="crumbs">
  <a href="<?= e(url('/')) ?>"><?= e(term('nav_curriculum')) ?></a> &nbsp;/&nbsp; Dojo Calendar
</div>

<div class="mod-head">
  <div class="eyebrow">Weekly Training Schedule &amp; Events</div>
  <h1>Training &amp; Events Calendar</h1>
  <p class="lede">
    Recurring weekly dojo class times alongside upcoming tournaments, gradings, and seminars.
  </p>
</div>

<div class="two-col">
  <div>
    <div class="panel">
      <h2>Weekly Training Timetable</h2>
      <?php if (empty($classes)): ?>
        <p class="muted">No recurring classes configured yet.</p>
      <?php else: ?>
        <div class="throw-table-wrap">
          <table class="throw-table">
            <thead>
              <tr>
                <th>Day</th>
                <th>Time</th>
                <th>Class &amp; Cohort</th>
                <th>Location / Instructor</th>
                <?php if ($isSensei): ?><th></th><?php endif; ?>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($byDay as $dNum => $list): ?>
                <?php foreach ($list as $cl): ?>
                <tr>
                  <td class="bold"><?= e($days[$dNum] ?? 'Day ' . $dNum) ?></td>
                  <td class="small"><?= e($cl['start_time']) ?>–<?= e($cl['end_time']) ?></td>
                  <td>
                    <strong><?= e($cl['title']) ?></strong>
                    <?php if (!empty($cl['cohort'])): ?>
                      <span class="badge" style="font-size:11px; margin-left:4px;"><?= e($cl['cohort']) ?></span>
                    <?php endif; ?>
                  </td>
                  <td class="small muted">
                    <?= e($cl['location'] ?? '') ?>
                    <?= !empty($cl['instructor']) ? ' · ' . e($cl['instructor']) : '' ?>
                  </td>
                  <?php if ($isSensei): ?>
                  <td>
                    <form method="post" action="<?= e(url('/calendar')) ?>" class="inline">
                      <?= csrf_field() ?>
                      <input type="hidden" name="action" value="delete_class">
                      <input type="hidden" name="class_id" value="<?= (int)$cl['id'] ?>">
                      <button type="submit" class="link small" title="Remove">&times;</button>
                    </form>
                  </td>
                  <?php endif; ?>
                </tr>
                <?php endforeach; ?>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </div>

    <div class="panel">
      <div style="display:flex; justify-content:space-between; align-items:center;">
        <h2 style="margin:0;">Upcoming Events</h2>
        <a href="<?= e(url('/events')) ?>" class="btn-sm">Open Events Manager &rarr;</a>
      </div>
      <?php if (empty($events)): ?>
        <p class="muted" style="margin-top:10px;">No upcoming events.</p>
      <?php else: ?>
        <ul class="ticklist" style="margin-top:10px;">
          <?php foreach ($events as $ev): ?>
            <li class="tick-row">
              <div class="tick-text">
                <strong><?= e($ev['event_date']) ?> — <?= e($ev['title']) ?></strong>
                <small class="sub-text"><?= e($ev['event_type']) ?><?= !empty($ev['location']) ? ' · ' . e($ev['location']) : '' ?></small>
              </div>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    </div>
  </div>

  <?php if ($isSensei): ?>
  <aside>
    <div class="panel highlight-panel">
      <h2>Add Recurring Class</h2>
      <form method="post" action="<?= e(url('/calendar')) ?>" class="stack">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="add_class">
        <label>Class Title <input type="text" name="title" required placeholder="e.g. Senior Technical Judo" class="input-text"></label>
        <label>Day of Week
          <select name="day_of_week" class="select-box">
            <?php foreach ($days as $dn => $dl): ?>
              <option value="<?= $dn ?>"><?= e($dl) ?></option>
            <?php endforeach; ?>
          </select>
        </label>
        <div class="cert-field-row" style="margin-bottom:0;">
          <label>Start <input type="time" name="start_time" value="18:30" required class="input-text"></label>
          <label>End <input type="time" name="end_time" value="20:00" required class="input-text"></label>
        </div>
        <label>Cohort <input type="text" name="cohort" value="All" placeholder="Kids / Teens / Adults / All" class="input-text"></label>
        <label>Location <input type="text" name="location" value="<?= e(club_setting('club_location', club_setting('club_name'))) ?>" class="input-text"></label>
        <label>Instructor <input type="text" name="instructor" placeholder="e.g. Head Sensei" class="input-text"></label>
        <button type="submit" class="btn primary">+ Add to Timetable</button>
      </form>
    </div>
  </aside>
  <?php endif; ?>
</div>
