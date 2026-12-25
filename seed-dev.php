<?php
/**
 * Local Development & Demo Sample Data Seeder (CLI Only)
 * Usage: php seed-dev.php
 */
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("Forbidden: CLI only.\n");
}

require __DIR__ . '/portal/app/bootstrap.php';

$adminEmail = 'sabumnim@tkd.local';
$admin = user_find_by_email($adminEmail);
if (!$admin) {
    $admin = user_create('Head Instructor', $adminEmail, 'admin', '1st-dan', 1);
    db()->prepare("UPDATE users SET password_hash = ?, status = 'active' WHERE id = ?")
        ->execute([password_hash('DoGymAdmin2026!', PASSWORD_DEFAULT), $admin['id']]);
}

$memberEmail = 'member@tkd.local';
$member = user_find_by_email($memberEmail);
if (!$member) {
    $member = user_create('Alex Taylor', $memberEmail, 'member', '6th-kup', 0);
    db()->prepare("UPDATE users SET password_hash = ?, status = 'active' WHERE id = ?")
        ->execute([password_hash('DoGymMember2026!', PASSWORD_DEFAULT), $member['id']]);
}

$uid = (int)$member['id'];
$aid = (int)$admin['id'];

foreach (['t01', 't02', 't03', 't04', 't05', 't06', 't9_01', 't9_02'] as $itemKey) {
    progress_toggle($uid, $itemKey, true, 'sensei', $aid, 'Verified in sample seed');
}

if (count(user_training_list($uid, 5)) === 0) {
    foreach ([['Dojang Class', 'Taegeuk 1–4 Poomsae & Dollyo Chagi Pad Drills', 75, 'Moderate', 'Worked on 180-degree pivot on standing foot.'], ['Kyorugi Sparring', 'Electronic Hogu Footwork & Counter Kicks', 60, 'High', '3x2 min rounds.']] as $idx => $log) {
        training_log_add($uid, [
            'discipline' => 'taekwondo',
            'log_date' => date('Y-m-d', strtotime('-' . (($idx + 1) * 2) . ' days')),
            'activity_type' => $log[0],
            'title' => $log[1],
            'duration_mins' => $log[2],
            'intensity' => $log[3],
            'notes' => $log[4],
        ]);
    }
}

if ((int)db()->query("SELECT COUNT(*) FROM fight_records WHERE user_id = $uid")->fetchColumn() === 0) {
    $f = ['State Open Taekwondo', 'State', 'Senior (17+/18+) — Men', 'WT', 'J. Park', 'win', 'Points (14–10)', 'Clean turning kick to trunk.'];
    fight_record_add($uid, [
        'bout_date' => date('Y-m-d', strtotime('-14 days')),
        'competition' => $f[0],
        'event_level' => $f[1],
        'division' => $f[2],
        'ruleset' => $f[3],
        'opponent_name' => $f[4],
        'outcome' => $f[5],
        'method' => $f[6],
        'notes' => $f[7],
    ], $aid);
}

if (count(journal_entries_list($uid, true)) === 0) {
    $j = ['Taegeuk Sam Jang Focus', 'Keep Dwit Kubi 70/30 rear weight consistent on Hansonnal Makgi.'];
    journal_entry_add($uid, [
        'entry_date' => date('Y-m-d', strtotime('-1 days')),
        'title' => $j[0],
        'body' => $j[1],
        'visibility' => 'sensei',
    ]);
}

echo "Seeded taekwondo dev data OK (admin=$adminEmail, member=$memberEmail)\n";
