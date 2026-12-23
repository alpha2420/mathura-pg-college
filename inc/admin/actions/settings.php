<?php

/** Actions for the settings, the contact details and links, and the notice card of the homepage. */

declare(strict_types=1);

function save_office_settings(array $user): array
{
    $settings = [
        'session' => post('session', 20),
        'ug_open' => isset($_POST['ug_open']) ? '1' : '0',
        'pg_open' => isset($_POST['pg_open']) ? '1' : '0',
        'urgent_text' => post('urgent_text', 300),
        'urgent_link' => post('urgent_link', 500),
        'phone' => post('phone', 30),
        'office_open' => post('office_open'),
        'office_close' => post('office_close'),
        'office_today' => post('office_today', 120),
    ];

    $errors = check_office_settings($settings);

    // A note about today is saved with its date, so it disappears by itself tomorrow.
    if ($settings['office_today'] !== '') {
        $settings['office_today'] = date('Y-m-d') . '|' . $settings['office_today'];
    }
    if ($errors) {
        return show_again('settings', $errors, $settings);
    }

    save_settings($settings);
    log_activity($user['username'], 'Changed settings');
    go(back_to('settings'), 'Settings saved. The website shows them now.');
}

function check_office_settings(array $settings): array
{
    $errors = [];
    if ($settings['session'] === '') {
        $errors[] = 'Enter the session, such as 2026–27.';
    }
    if ($settings['urgent_link'] !== '' && !valid_link($settings['urgent_link'])) {
        $errors[] = 'Check the link for the urgent line. It should start with https://';
    }
    if (!preg_match('/^[\d\s()+-]{6,}$/', $settings['phone'])) {
        $errors[] = 'Check the office phone number.';
    }

    $time = '/^([01]\d|2[0-3]):[0-5]\d$/';
    if (!preg_match($time, $settings['office_open']) || !preg_match($time, $settings['office_close'])) {
        $errors[] = 'Choose the office opening and closing times.';
    } elseif ($settings['office_open'] >= $settings['office_close']) {
        $errors[] = 'The closing time must be later than the opening time.';
    }
    return $errors;
}

function save_links(array $user): array
{
    $names = SOCIAL + [
        'login_url' => 'Student login',
        'ug_url' => 'Apply for B.A.',
        'pg_url' => 'Apply for M.A.',
    ];

    $links = [
        'email' => clean_line($_POST['email'] ?? '', 150),
        'address' => clean_line($_POST['address'] ?? '', 200),
    ];
    foreach ($names as $key => $name) {
        $links[$key] = clean_line($_POST[$key] ?? '', 300);
    }

    $errors = [];
    if (!filter_var($links['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Check the email address.';
    }
    if ($links['address'] === '') {
        $errors[] = 'Enter the address.';
    }
    foreach ($names as $key => $name) {
        $left_out = $links[$key] === '' && isset(SOCIAL[$key]);
        if (!$left_out && !preg_match('~^https?://[^\s<>"\']+$~i', $links[$key])) {
            $errors[] = "$name: the link should start with https://";
        }
    }
    if ($errors) {
        return show_again('links', $errors, $links);
    }

    save_settings($links);
    log_activity($user['username'], 'Changed contact details and links');
    go(back_to('links'), 'Saved. Every page shows the new details now.');
}

/** The card with a notice, on the large photo of the homepage. */
function save_notice_card(array $user): never
{
    $chosen = post('card_notice', 10);
    $card = [
        'card_notice' => $chosen === 'none' || ctype_digit($chosen) ? $chosen : '',
        'card_label' => clean_line($_POST['card_label'] ?? '', 40) ?: SETTING_DEFAULTS['card_label'],
        'card_button' => clean_line($_POST['card_button'] ?? '', 40) ?: SETTING_DEFAULTS['card_button'],
    ];
    save_settings($card);
    log_activity($user['username'], 'Changed the notice card of the homepage');
    go(back_to(''), 'Saved. The homepage shows it now.');
}
