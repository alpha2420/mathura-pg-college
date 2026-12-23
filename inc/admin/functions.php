<?php

/**
 * Helpers for the actions and screens of the office area.
 */

declare(strict_types=1);

/** Checks a sent form and runs its action from routes.php. */
function handle_post(?array $user, bool $has_user, string $view): array
{
    // When a file is larger than the server allows, PHP drops the whole form.
    if (!$_POST && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
        $page = $view === 'pages' ? '&p=' . chosen_page() : '';
        go($view . $page, 'That file is too big for this server. Choose a smaller one.', 'bad');
    }
    if (!hash_equals($_SESSION['csrf'], post('csrf'))) {
        go('', 'This page was open for too long. Try again.', 'bad');
    }

    $action = post('do');
    if (!$has_user) {
        return $action === 'setup' ? create_first_account() : [];
    }
    if (!$user) {
        return $action === 'login' ? log_in() : [];
    }
    if (!isset(ACTIONS[$action])) {
        return [];
    }

    [$function, $role] = ACTIONS[$action];
    if (!has_role($user, $role)) {
        go('', 'Your account cannot change this. Ask the main account holder.', 'bad');
    }
    return $function($user);
}

/** One field of the sent form, as trimmed text. */
function post(string $field, int $max = 200): string
{
    $value = $_POST[$field] ?? '';
    if (!is_string($value)) {
        return '';
    }
    return mb_substr(trim(str_replace("\r\n", "\n", mb_scrub($value))), 0, $max);
}

/** A password exactly as it was typed. */
function post_password(string $field): string
{
    return is_string($_POST[$field] ?? null) ? $_POST[$field] : '';
}

/** Opens a screen, with a message at the top, and stops. */
function go(string $view, string $message = '', string $kind = 'ok'): never
{
    if ($message !== '') {
        $_SESSION['flash'] = [$kind, $message];
    }
    header('Location: ./' . ($view === '' ? '' : '?view=' . $view), true, 303);
    exit;
}

/** Shows a form again with what was typed and what is wrong. */
function show_again(string $view, array $errors, ?array $form = null): array
{
    return ['view' => $view, 'errors' => $errors, 'form' => $form];
}

/** The public page that is being edited, or ''. */
function chosen_page(): string
{
    $page = $_POST['p'] ?? $_GET['p'] ?? '';
    return is_string($page) && isset(PAGES[$page]) ? $page : '';
}

/** Where someone came from, as "page:section", or ''. Notices and files can be changed from a page. */
function chosen_place(): string
{
    $place = $_POST['from'] ?? $_GET['from'] ?? '';
    $found = is_string($place) && preg_match('/^([a-z0-9-]+):\d{1,2}$/', $place, $match);
    return $found && isset(PAGES[$match[1]]) ? $place : '';
}

/** Address of the screen to go back to: the section of a page, or else $view. */
function back_to(string $view, ?string $place = null): string
{
    $place ??= chosen_place();
    if ($place === '') {
        return $view;
    }
    [$page, $section] = explode(':', $place);
    return "pages&p=$page&s=$section#s-$section";
}

/** Text of the link to that screen. */
function back_name(string $otherwise): string
{
    $place = chosen_place();
    return 'Back to ' . ($place === '' ? $otherwise : PAGES[strtok($place, ':')]);
}

/** Hidden field that remembers the place. */
function from_field(string $place): string
{
    return $place === '' ? '' : '<input type="hidden" name="from" value="' . h($place) . '">';
}

function office_hours(array $settings): string
{
    $time = fn($key) => date('g:i a', strtotime($settings[$key]));
    return $time('office_open') . ' to ' . $time('office_close');
}

/** Why the office is closed today, or ''. "office_today" is saved as date|reason and only counts on that date. */
function closed_today(array $settings): string
{
    [$date, $reason] = array_pad(explode('|', $settings['office_today'], 2), 2, '');
    return $date === date('Y-m-d') ? $reason : '';
}

function nice_date(string $date): string
{
    return $date === '' ? '' : date('j M Y', strtotime($date));
}

/** From a file field to a path, or a message for $errors. */
function try_upload(string $field, array $types, array &$errors, string $label = ''): string
{
    try {
        return store_upload($field, $types);
    } catch (RuntimeException $e) {
        $errors[] = ($label === '' ? '' : "$label: ") . $e->getMessage();
        return '';
    }
}

/** What Google may not like about the title and description of a page. */
function seo_problems(string $page): array
{
    $seo = seo($page);
    $problems = [];

    foreach (PAGES as $other => $name) {
        if ($other !== $page && seo($other)['title'] === $seo['title']) {
            $problems[] = "Same title as $name";
        }
    }

    // \X counts a Hindi letter together with its vowel signs, as readers do.
    $title = preg_match_all('/\X/u', $seo['title']);
    $description = preg_match_all('/\X/u', $seo['description']);
    if ($title < 25) {
        $problems[] = 'Title is short';
    } elseif ($title > 65) {
        $problems[] = 'Title may be cut';
    }
    if ($description < 70) {
        $problems[] = 'Description is short';
    } elseif ($description > 165) {
        $problems[] = 'Description may be cut';
    }
    if ($seo['hide'] === '1') {
        $problems[] = 'Hidden from Google';
    }
    return $problems;
}
