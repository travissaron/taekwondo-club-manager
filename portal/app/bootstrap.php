<?php
/**
 * Judo Grading Syllabus Portal — Bootstrap
 * Lightweight, zero-dependency PHP 8.1+ setup with PDO SQLite.
 */
declare(strict_types=1);

define('APP_ROOT', dirname(__DIR__));
$versionFile = dirname(APP_ROOT) . '/VERSION';
define('APP_VERSION', is_readable($versionFile) ? trim((string)file_get_contents($versionFile)) : 'WL1.0');

// ---- .env parsing (optional) -----------------------------------------------
$envFile = APP_ROOT . '/.env';
if (is_readable($envFile)) {
    foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $line = trim($line);
        if ($line === '' || $line[0] === '#' || !str_contains($line, '=')) continue;
        [$k, $v] = array_map('trim', explode('=', $line, 2));
        $v = trim($v, "\"'");
        if (getenv($k) === false) putenv("$k=$v");
    }
}

function env(string $key, ?string $default = null): ?string {
    $v = getenv($key);
    return ($v === false || $v === '') ? $default : $v;
}

$APP_ENV = env('APP_ENV', 'production');
if ($APP_ENV === 'development') {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
}

date_default_timezone_set(env('APP_TZ', 'Australia/Perth'));

// ---- Base path calculation (supports arbitrary folder nesting) --------------
$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php'));
$basePath = rtrim($scriptDir, '/');
if (defined('ROOT_LANDING')) {
    $basePath .= '/portal';
}
define('BASE_PATH', $basePath);

function url(string $path = ''): string {
    $path = '/' . ltrim($path, '/');
    return (BASE_PATH === '' && $path === '/') ? '/' : BASE_PATH . ($path === '/' ? '/' : $path);
}

function asset(string $path): string {
    $clean = ltrim($path, '/');
    if (str_starts_with($clean, 'private/uploads/')) {
        return url('/uploads/' . substr($clean, strlen('private/uploads/')));
    }
    return url('assets/' . $clean);
}

function csp_nonce(): string {
    if (!defined('CSP_NONCE')) {
        define('CSP_NONCE', bin2hex(random_bytes(16)));
    }
    return CSP_NONCE;
}

function e(?string $s): string {
    return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function redirect(string $path, int $code = 303): never {
    header('Location: ' . url($path), true, $code);
    exit;
}

function is_https(): bool {
    return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https')
        || (($_SERVER['SERVER_PORT'] ?? '') === '443');
}

function now(): string {
    return (new DateTimeImmutable('now', new DateTimeZone('UTC')))->format('Y-m-d H:i:s');
}

function fmt_dt(?string $utc, string $fmt = 'j M Y, g:i a'): string {
    if (!$utc) return '';
    try {
        return (new DateTimeImmutable($utc, new DateTimeZone('UTC')))
            ->setTimezone(new DateTimeZone(date_default_timezone_get()))
            ->format($fmt);
    } catch (Exception $e) {
        return $utc;
    }
}

// ---- Session & CSRF --------------------------------------------------------
session_name('tkd_syllabus_sess');
session_set_cookie_params([
    'lifetime' => 0,
    'path' => (BASE_PATH === '' ? '/' : BASE_PATH . '/'),
    'secure' => is_https(),
    'httponly' => true,
    'samesite' => 'Lax',
]);
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(24));
}

function csrf_token(): string {
    return $_SESSION['csrf'] ?? '';
}

function csrf_field(): string {
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

function csrf_check(): void {
    $token = $_POST['_csrf'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (!hash_equals($_SESSION['csrf'] ?? '', $token)) {
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) || (isset($_SERVER['CONTENT_TYPE']) && str_contains($_SERVER['CONTENT_TYPE'], 'json'))) {
            http_response_code(400);
            header('Content-Type: application/json');
            echo json_encode(['error' => 'Session refreshed (stale CSRF token). Please reload the page and try again.']);
            exit;
        }
        // Gracefully recover stale browser tabs (e.g. left open across logout/login or session expiry)
        $_SESSION['csrf'] = bin2hex(random_bytes(24));
        flash('info', 'Your browser tab had a stale session token (for example, from another tab or after signing in/out). The page has been refreshed — please submit again.');
        $back = $_SERVER['REQUEST_URI'] ?? '/';
        if (BASE_PATH !== '' && str_starts_with($back, BASE_PATH)) {
            $back = substr($back, strlen(BASE_PATH)) ?: '/';
        }
        if (!str_starts_with($back, '/') || str_starts_with($back, '//') || str_starts_with($back, '/logout')) {
            $back = !empty($_SESSION['user_id']) ? '/' : '/login';
        }
        redirect($back);
    }
}

function flash(string $type, string $msg): void {
    $_SESSION['flash'][] = [$type, $msg];
}

function take_flashes(): array {
    $f = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $f;
}

// ---- Security Headers ------------------------------------------------------
$nonce = csp_nonce();
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('Referrer-Policy: strict-origin-when-cross-origin');
header("Content-Security-Policy: default-src 'self'; img-src 'self' data: https://*.ytimg.com https://api.qrserver.com; media-src 'self' blob:; style-src 'self' https://fonts.googleapis.com 'unsafe-inline'; font-src 'self' https://fonts.gstatic.com; script-src 'self' 'unsafe-inline' https://www.youtube.com https://s.ytimg.com; frame-src 'self' https://www.youtube.com https://www.youtube-nocookie.com; form-action 'self'; frame-ancestors 'self'; base-uri 'self'");

// ---- Include Core Components -----------------------------------------------
require APP_ROOT . '/app/db.php';
require APP_ROOT . '/app/i18n.php';
require APP_ROOT . '/app/dolibarr.php';
require APP_ROOT . '/app/syllabus.php';
require APP_ROOT . '/app/curriculum_extra.php';
require APP_ROOT . '/app/auth.php';
require APP_ROOT . '/app/markdown.php';
require APP_ROOT . '/app/views/layout.php';

// Run database migrations on startup
db_migrate();
