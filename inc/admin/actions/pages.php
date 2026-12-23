<?php

/** Actions for page text and photos. */

declare(strict_types=1);

function save_page(array $user): array
{
    $page = page_or_leave();
    $typed = is_array($_POST['r'] ?? null) ? $_POST['r'] : [];
    $changed = [];
    $errors = [];

    foreach (page_parts($page) as $key => $part) {
        $field = part_field($key);
        if (!array_key_exists($field, $typed)) {
            continue;
        }
        $now = content()[$key] ?? null;
        try {
            $new = typed_part($part, $typed[$field], $now);
        } catch (RuntimeException $e) {
            $errors[] = $part['label'] . ': ' . $e->getMessage();
            continue;
        }
        if ($new !== $now) {
            save_content($key, $new, $user['username']);
            $changed[] = $part['label'];
        }
    }

    if ($changed) {
        $names = implode(', ', array_slice($changed, 0, 6)) . (count($changed) > 6 ? ' and more' : '');
        log_activity($user['username'], 'Changed ' . PAGES[$page] . ': ' . $names);
    }
    if ($errors) {
        if ($changed) {
            $errors[] = 'Everything else was saved.';
        }
        return show_again('pages', $errors);
    }
    go(back_to("pages&p=$page"), $changed ? 'Saved. The website shows it now.' : 'Nothing was changed.');
}

function undo_part(array $user): never
{
    [$page, $part] = part_or_leave();
    $back = back_to('', place_of($page, 'part', $part['key']));
    if (!undo_content($part['key'], $user['username'])) {
        go($back, 'There is nothing to undo.', 'bad');
    }
    log_activity($user['username'], 'Undid the last change of ' . $part['label'] . ' (' . PAGES[$page] . ')');
    go($back, $part['label'] . ': the last change was undone.');
}

function restore_part(array $user): never
{
    [$page, $part] = part_or_leave();
    $back = back_to('', place_of($page, 'part', $part['key']));
    save_content($part['key'], null, $user['username']);
    log_activity($user['username'], 'Put back the original of ' . $part['label'] . ' (' . PAGES[$page] . ')');
    go($back, $part['label'] . ': the original is back.');
}

function page_or_leave(): string
{
    $page = chosen_page();
    if ($page === '') {
        go('', 'Choose a page first.', 'bad');
    }
    return $page;
}

function part_or_leave(): array
{
    $page = page_or_leave();
    $part = page_parts($page)[post('k', 80)] ?? null;
    if (!$part) {
        go("pages&p=$page", 'That part no longer exists.', 'bad');
    }
    return [$page, $part];
}

/** Name of a part inside the form. PHP does not accept a dot in a field name. */
function part_field(string $key): string
{
    return str_replace('.', '~', $key);
}

/**
 * What the office typed for one part => the value to save.
 * null means "the same as the original". Throws a message when something has to be corrected.
 */
function typed_part(array $part, mixed $typed, ?string $now): ?string
{
    switch ($part['kind']) {
        case 'text':
            $text = clean_line($typed, 1000);
            return $text === '' || $text === read_part($part) ? null : $text;

        case 'rich':
            $html = clean_html(is_string($typed) ? mb_substr(mb_scrub($typed), 0, 60000) : '');
            return $html === clean_html($part['html']) ? null : $html;

        case 'image':
            $image = $now !== null ? json_decode($now, true) : read_part($part);
            $image['alt'] = clean_line(is_array($typed) ? $typed['alt'] ?? '' : '', 200);
            $new_file = store_upload('img_' . md5($part['key']), PHOTO_TYPES);
            if ($new_file !== '') {
                $image['src'] = shrink_photo($new_file, 2200);
            }
            return $image == read_part($part) ? null : to_json($image);

        default:
            $rows = typed_rows($part['kind'], is_array($typed) ? $typed : []);
            return $rows === read_part($part) ? null : to_json($rows);
    }
}

/** Rows of a table. Empty rows are left out. */
function typed_rows(string $kind, array $typed): array
{
    $rows = [];
    foreach ($typed as $row) {
        if (!is_array($row)) {
            continue;
        }
        $cells = array_map(fn($cell) => clean_line($cell, 600), array_values($row));
        if (implode('', $cells) === '') {
            continue;
        }
        if ($kind === 'cards' && !valid_href($cells[2] ?? '')) {
            throw new RuntimeException("check the link of “{$cells[0]}”. It should start with https://");
        }
        $rows[] = $cells;
    }
    return $rows;
}
