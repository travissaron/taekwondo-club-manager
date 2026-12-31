<?php
/**
 * CLI-only emergency password reset utility.
 * Usage: php reset-password.php <email> [new-password]
 */
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("CLI only.\n");
}

require __DIR__ . '/portal/app/bootstrap.php';

$email = trim(strtolower($argv[1] ?? ''));
if ($email === '') {
    fwrite(STDERR, "Usage: php reset-password.php <email> [new-password]\n");
    exit(1);
}

$u = user_find_by_email($email);
if (!$u) {
    fwrite(STDERR, "Error: No user found with email $email\n");
    exit(1);
}

$pw = $argv[2] ?? bin2hex(random_bytes(8));
$hash = password_hash($pw, PASSWORD_DEFAULT);
db()->prepare("UPDATE users SET password_hash = ?, status = 'active' WHERE id = ?")->execute([$hash, $u['id']]);
rate_limit_clear('login', $email);
log_event('password_reset_cli', (int)$u['id'], "Password reset via CLI");

echo "Password reset for {$u['email']} (role: {$u['role']}).\n";
echo "New password: $pw\n";
