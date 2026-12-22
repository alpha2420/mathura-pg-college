<?php

/**
 * Signing in, and the protection of every admin page.
 */

declare(strict_types=1);

function start_session(): void
{
    $https = ($_SERVER['HTTPS'] ?? '') === 'on' || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';
    session_name('mpgc_admin');
    ini_set('session.use_strict_mode', '1');
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'secure' => $https, 'path' => '/']);
    session_start();
    $_SESSION['csrf'] ??= bin2hex(random_bytes(20));
}

function send_security_headers(): void
{
    $policy = [
        "default-src 'self'",
        "img-src 'self' blob:",
        "style-src 'self' https://fonts.googleapis.com",
        'font-src https://fonts.gstatic.com',
        "frame-ancestors 'none'",
        "form-action 'self'",
        "base-uri 'none'",
    ];
    header('Content-Security-Policy: ' . implode('; ', $policy));
    header('X-Frame-Options: DENY');
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: same-origin');
    header('Cache-Control: no-store');
}

/** Hidden field that proves a form was opened on this website. */
function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . h($_SESSION['csrf']) . '">';
}

/** The account that is signed in, or null. */
function signed_in_user(): ?array
{
    $user = isset($_SESSION['uid']) ? one('SELECT * FROM users WHERE id = ?', [$_SESSION['uid']]) : false;
    // A new password signs out every other browser.
    if (!$user || !hash_equals($_SESSION['stamp'] ?? '', password_stamp($user['pass']))) {
        return null;
    }
    return $user;
}

function sign_in(array $user): void
{
    session_regenerate_id(true);
    $_SESSION['uid'] = $user['id'];
    $_SESSION['stamp'] = password_stamp($user['pass']);
}

function password_stamp(string $password_hash): string
{
    return hash('sha256', $password_hash);
}

function may_open(array $user, string $view): bool
{
    return isset(VIEWS[$view]) && has_role($user, VIEWS[$view][1]);
}

function has_role(array $user, string $role): bool
{
    return $user['role'] === 'admin' || $role === 'editor';
}

/** The code for creating the first account. Only someone who can open the server's files can read it. */
function setup_code(): string
{
    $file = DATA_DIR . '/setup-code.php';
    if (!is_file($file)) {
        $code = strtoupper(bin2hex(random_bytes(4)));
        file_put_contents($file, "<?php exit; ?>\nSetup code: $code\n", LOCK_EX);
    }
    $found = preg_match('/Setup code: ([0-9A-F]{8})/', (string) file_get_contents($file), $match);
    return $found ? $match[1] : bin2hex(random_bytes(8));
}
