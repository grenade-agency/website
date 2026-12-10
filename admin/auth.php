<?php
require dirname(__DIR__) . '/lib.php';

session_name('GRENADEADMIN');
session_set_cookie_params(['lifetime' => 0, 'path' => '/', 'httponly' => true, 'samesite' => 'Strict', 'secure' => is_https()]);
session_start();

header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: same-origin');
header('Cache-Control: no-store');

const SESSION_TTL = 60 * 60 * 8; // 8 ώρες

function is_setup(): bool { return !empty(load_config()['passwordHash']); }

function is_logged_in(): bool {
    if (empty($_SESSION['admin']) || empty($_SESSION['t'])) return false;
    if (time() - $_SESSION['t'] > SESSION_TTL) { session_destroy(); return false; }
    $_SESSION['t'] = time();
    return true;
}

function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function check_csrf(?string $t): bool {
    return !empty($_SESSION['csrf']) && is_string($t) && hash_equals($_SESSION['csrf'], $t);
}

/** Κλείδωμα μετά από 5 λάθος προσπάθειες για 15 λεπτά (ανά IP). */
function login_locked(): int {
    $cfg = load_config();
    $k = hash('sha256', client_ip());
    $f = $cfg['fails'][$k] ?? null;
    if ($f && $f['n'] >= 5 && time() - $f['t'] < 900) return 900 - (time() - $f['t']);
    return 0;
}
function login_fail(): void {
    $cfg = load_config();
    $k = hash('sha256', client_ip());
    $f = $cfg['fails'][$k] ?? ['n' => 0, 't' => time()];
    if (time() - $f['t'] > 900) $f = ['n' => 0, 't' => time()];
    $f['n']++; $f['t'] = time();
    $cfg['fails'][$k] = $f;
    save_config($cfg);
}
function login_ok(): void {
    $cfg = load_config();
    unset($cfg['fails'][hash('sha256', client_ip())]);
    save_config($cfg);
    session_regenerate_id(true);
    $_SESSION['admin'] = true;
    $_SESSION['t'] = time();
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}
