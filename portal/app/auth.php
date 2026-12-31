<?php
/**
 * Judo Tora Ryu Grading & Training Portal — Authentication & Authorization
 * Supports three primary user types ('admin', 'sensei', 'member') PLUS an
 * additive `is_sensei` capability flag so an Admin account can simultaneously
 * act as a practicing Sensei (with their own Hanko, signature, and credentials)
 * while retaining full administrative access across all profiles.
 */
declare(strict_types=1);

function current_user(): ?array {
    static $user = false;
    if ($user !== false) return $user;

    $id = $_SESSION['user_id'] ?? null;
    if (!$id) {
        $user = null;
        return null;
    }

    $u = user_find_by_id((int)$id);
    if (!$u || $u['status'] === 'disabled') {
        unset($_SESSION['user_id']);
        $user = null;
        return null;
    }

    $user = $u;
    return $user;
}

function is_logged_in(): bool {
    return current_user() !== null;
}

function user_is_admin(?array $u = null): bool {
    $u = $u ?? current_user();
    return $u !== null && ($u['role'] === 'admin');
}

function user_is_sensei(?array $u = null): bool {
    $u = $u ?? current_user();
    if (!$u) return false;
    return $u['role'] === 'admin' || $u['role'] === 'sensei' || !empty($u['is_sensei']);
}

function is_admin(): bool {
    return user_is_admin();
}

function is_sensei(): bool {
    return user_is_sensei();
}

function format_user_role_badge(array $u): string {
    $role = strtolower($u['role'] ?? 'member');
    $isSensei = !empty($u['is_sensei']) || $role === 'sensei';
    $sType = !empty($u['sensei_type']) ? ucfirst($u['sensei_type']) : null;

    if ($role === 'admin' && $isSensei) {
        return 'Admin & ' . term('instructor') . ($sType ? " ($sType)" : '');
    }
    if ($role === 'admin') {
        return 'Admin';
    }
    if ($isSensei) {
        return term('instructor') . ($sType ? " ($sType)" : '');
    }
    return 'Member';
}

function require_login(): array {
    $u = current_user();
    if (!$u) {
        $reqUri = $_SERVER['REQUEST_URI'] ?? '/';
        if (BASE_PATH !== '' && str_starts_with($reqUri, BASE_PATH)) {
            $reqUri = substr($reqUri, strlen(BASE_PATH)) ?: '/';
        }
        $_SESSION['after_login'] = str_starts_with($reqUri, '/') ? $reqUri : '/';
        redirect('/login');
    }
    return $u;
}

function require_sensei(): array {
    $u = require_login();
    if (!user_is_sensei($u)) {
        http_response_code(403);
        render('error', ['title' => 'Access Denied', 'message' => 'This section is reserved for ' . term('instructors') . ', Coaches, Trainers, and Administrators.']);
        exit;
    }
    return $u;
}

function require_admin(): array {
    $u = require_login();
    if (!user_is_admin($u)) {
        http_response_code(403);
        render('error', ['title' => 'Administrator Access Required', 'message' => 'This action requires full Administrator privileges.']);
        exit;
    }
    return $u;
}

function auth_login(string $email, string $password): ?string {
    $email = trim(strtolower($email));
    if ($email === '' || $password === '') {
        return 'Please provide both email and password.';
    }

    // DB-backed rate limiting (per email+IP and per IP)
    if (rate_limit_blocked('login', $email, 10, 900) || rate_limit_blocked('login_ip', '', 25, 900)) {
        return 'Too many failed login attempts. Please wait 15 minutes before trying again.';
    }

    $u = user_find_by_email($email);
    if (!$u || empty($u['password_hash']) || !password_verify($password, $u['password_hash'])) {
        rate_limit_record('login', $email);
        rate_limit_record('login_ip', '');
        log_event('login_failed', null, "Failed login attempt for $email");
        return 'Incorrect email or password.';
    }

    if ($u['status'] === 'disabled') {
        return 'This account is currently disabled. Please contact your ' . term('instructor') . ' or Administrator.';
    }

    // Success
    rate_limit_clear('login', $email);
    rate_limit_clear('login_ip', '');
    auth_login_user($u);

    log_event('login_success', (int)$u['id'], "User signed in");
    return null;
}

function auth_login_user(array $u): void {
    session_regenerate_id(true);
    $_SESSION['user_id'] = (int)$u['id'];
    $stmt = db()->prepare("UPDATE users SET last_login_at = ? WHERE id = ?");
    $stmt->execute([now(), $u['id']]);
}

function auth_logout(): void {
    if ($u = current_user()) {
        log_event('logout', (int)$u['id'], "User signed out");
    }
    unset($_SESSION['user_id'], $_SESSION['after_login']);
    session_regenerate_id(true);
}

function password_problem(string $p1, string $p2): ?string {
    if ($p1 !== $p2) return 'Passwords do not match.';
    if (strlen($p1) < 8) return 'Password must be at least 8 characters long.';
    return null;
}

function password_reset_create(int $userId): string {
    $token = bin2hex(random_bytes(32));
    $hash = hash('sha256', $token);
    $expires = (new DateTimeImmutable('+1 hour', new DateTimeZone('UTC')))->format('Y-m-d H:i:s');
    $stmt = db()->prepare("INSERT INTO password_resets (user_id, token_hash, expires_at, created_at) VALUES (?, ?, ?, ?)");
    $stmt->execute([$userId, $hash, $expires, now()]);
    return $token;
}

function password_reset_find(string $token): ?array {
    $token = trim($token);
    if (!preg_match('/^[a-f0-9]{64}$/', $token)) return null;
    $hash = hash('sha256', $token);
    $stmt = db()->prepare("SELECT pr.*, u.email, u.name, u.status FROM password_resets pr JOIN users u ON u.id = pr.user_id WHERE pr.token_hash = ? AND pr.used_at IS NULL AND pr.expires_at > ? LIMIT 1");
    $stmt->execute([$hash, now()]);
    $row = $stmt->fetch();
    return $row ?: null;
}

function password_reset_consume(int $resetId, int $userId, string $email, string $newPassword): void {
    $newHash = password_hash($newPassword, PASSWORD_DEFAULT);
    db()->prepare("UPDATE users SET password_hash = ? WHERE id = ?")->execute([$newHash, $userId]);
    db()->prepare("UPDATE password_resets SET used_at = ? WHERE id = ?")->execute([now(), $resetId]);
    rate_limit_clear('login', strtolower(trim($email)));
    log_event('password_reset', $userId, "Password reset completed");
}
