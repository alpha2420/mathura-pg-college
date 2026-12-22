<?php

/** Actions for accounts: first setup, signing in and out, passwords, adding and deleting. */

declare(strict_types=1);

/** Checked when the username does not exist, so that both cases take the same time. */
const DUMMY_HASH = '$2y$12$uKEs1IQKynxC/bUqvMsy4umQt4SL59h5eZeryff4PkRW7NXxbmaaW';

function create_first_account(): array
{
    if (too_many('setup', 10, 900)) {
        return show_again('setup', ['Too many attempts. Wait 15 minutes and try again.']);
    }

    $username = post('username', 40);
    $password = post_password('password');
    $errors = [];
    if (!hash_equals(setup_code(), strtoupper(post('code', 20)))) {
        record_attempt('setup');
        $errors[] = 'The setup code is not correct. Copy it from the file data/setup-code.php.';
    }
    array_push($errors, ...check_username($username), ...check_password($password));
    if ($password !== post_password('password2')) {
        $errors[] = 'The two passwords are not the same.';
    }
    if ($errors) {
        return show_again('setup', $errors);
    }

    create_account($username, $password, 'admin');
    @unlink(DATA_DIR . '/setup-code.php');
    sign_in(one('SELECT * FROM users WHERE username = ?', [$username]));
    go('', 'Your account is ready. Add your first notice.');
}

function log_in(): array
{
    if (too_many('login', 8, 900)) {
        return show_again('login', ['Too many wrong attempts. Wait 15 minutes and try again.']);
    }

    $user = one('SELECT * FROM users WHERE username = ?', [post('username', 40)]);
    $correct = password_verify(post_password('password'), $user['pass'] ?? DUMMY_HASH);
    if ($user && $correct) {
        sign_in($user);
        go('');
    }
    record_attempt('login');
    return show_again('login', ['The username or password is not correct.']);
}

function sign_out(): never
{
    $_SESSION = [];
    session_destroy();
    header('Location: ./', true, 303);
    exit;
}

function change_password(array $user): array
{
    if (too_many('login', 8, 900)) {
        return show_again('account', ['Too many wrong attempts. Wait 15 minutes and try again.']);
    }

    $password = post_password('password');
    $errors = [];
    if (!password_verify(post_password('current'), $user['pass'])) {
        record_attempt('login');
        $errors[] = 'Your current password is not correct.';
    }
    array_push($errors, ...check_password($password));
    if ($password !== post_password('password2')) {
        $errors[] = 'The two new passwords are not the same.';
    }
    if ($errors) {
        return show_again('account', $errors);
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);
    run('UPDATE users SET pass = ? WHERE id = ?', [$hash, $user['id']]);
    $_SESSION['stamp'] = password_stamp($hash);
    go('account', 'Password changed.');
}

function add_account(array $user): array
{
    $username = post('username', 40);
    $password = post_password('password');

    $errors = check_username($username);
    if (!$errors && one('SELECT id FROM users WHERE username = ? COLLATE NOCASE', [$username])) {
        $errors[] = 'This username is already taken.';
    }
    array_push($errors, ...check_password($password));
    if ($errors) {
        return show_again('accounts', $errors);
    }

    create_account($username, $password, post('role') === 'admin' ? 'admin' : 'editor');
    log_activity($user['username'], "Added the account $username");
    go('accounts', "Account “{$username}” is ready. Give the person the username and password.");
}

function delete_account(array $user): never
{
    $account = one('SELECT * FROM users WHERE id = ?', [(int) post('id')]);
    if (!$account || $account['id'] === $user['id']) {
        go('accounts', 'You cannot delete your own account.', 'bad');
    }
    run('DELETE FROM users WHERE id = ?', [$account['id']]);
    log_activity($user['username'], 'Deleted the account ' . $account['username']);
    go('accounts', 'Account deleted. That person is signed out.');
}

function create_account(string $username, string $password, string $role): void
{
    run(
        'INSERT INTO users (username, pass, role) VALUES (?, ?, ?)',
        [$username, password_hash($password, PASSWORD_DEFAULT), $role]
    );
}

function check_username(string $username): array
{
    return preg_match('/^[A-Za-z0-9._-]{3,40}$/', $username)
        ? []
        : ['Choose a username of at least 3 letters or numbers, without spaces.'];
}

function check_password(string $password): array
{
    return strlen($password) >= 10 ? [] : ['Choose a password of at least 10 characters.'];
}
