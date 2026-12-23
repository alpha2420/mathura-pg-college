<?php

/**
 * Office area. Every screen and every form of /admin/ comes through this file:
 *
 *   1. find out who is signed in
 *   2. do the action of a form, if one was sent        inc/admin/actions/
 *   3. show a screen                                   inc/admin/views/
 *
 * inc/admin/routes.php lists the actions and screens, and who may use them.
 */

if (PHP_VERSION_ID < 80100) {
    http_response_code(500);
    exit('The office area needs PHP 8.1 or newer. This server has PHP ' . PHP_VERSION . '.');
}

require __DIR__ . '/../inc/bootstrap.php';
require __DIR__ . '/../inc/admin/routes.php';
require __DIR__ . '/../inc/admin/session.php';
require __DIR__ . '/../inc/admin/functions.php';
require __DIR__ . '/../inc/admin/page-sections.php';
foreach (glob(__DIR__ . '/../inc/admin/actions/*.php') as $file) {
    require $file;
}

start_session();
send_security_headers();

try {
    db();
} catch (Throwable $e) {
    error_log('admin: ' . $e->getMessage());
    http_response_code(500);
    require __DIR__ . '/../inc/admin/views/no-database.php';
    exit;
}

$has_user = (bool) one('SELECT id FROM users LIMIT 1');
$user = signed_in_user();

if (!$has_user) {
    $view = 'setup';
    setup_code(); // writes the code to a file that only the site owner can open
} elseif (!$user) {
    $view = 'login';
} else {
    $view = is_string($_GET['view'] ?? null) ? $_GET['view'] : 'home';
    if (!may_open($user, $view)) {
        $view = 'home';
    }
}

$errors = [];
$form = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // An action either sends the browser to another screen, or returns what has to be corrected.
    $result = handle_post($user, $has_user, $view);
    $view = $result['view'] ?? $view;
    $errors = $result['errors'] ?? [];
    $form = $result['form'] ?? null;
}

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

require __DIR__ . '/../inc/admin/views/layout.php';
