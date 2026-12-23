<?php

/** Actions for notices. */

declare(strict_types=1);

function save_notice(array $user): array
{
    $id = (int) post('id');
    $old = $id ? one('SELECT * FROM notices WHERE id = ?', [$id]) : false;
    if ($id && !$old) {
        go(back_to('notices'), 'That notice was already deleted.', 'bad');
    }

    $notice = [
        'id' => $id,
        'title' => post('title'),
        'body' => post('body', 8000),
        'category' => post('category'),
        'notice_date' => post('notice_date'),
        'last_date' => post('last_date'),
        'hide_after' => post('hide_after'),
        'file' => $old['file'] ?? '',
        'link' => post('link', 500),
        'pinned' => (int) isset($_POST['pinned']),
        'published' => (int) (post('publish') === '1'),
    ];

    $errors = check_notice($notice);
    $new_file = $errors ? '' : try_upload('file', FILE_TYPES, $errors);
    if ($errors) {
        return show_again('edit', $errors, $notice);
    }

    if ($new_file !== '') {
        $notice['file'] = $new_file;
    } elseif (isset($_POST['remove_file'])) {
        $notice['file'] = '';
    }

    $was_published = $old && $old['published'];
    $values = [
        $notice['title'], $notice['body'], $notice['category'],
        $notice['notice_date'], $notice['last_date'], $notice['hide_after'],
        $notice['file'], $notice['link'], $notice['pinned'], $notice['published'],
        $was_published ? $old['posted_at'] : time(),
        time(),
    ];
    if ($id) {
        run('
            UPDATE notices
            SET title = ?, body = ?, category = ?, notice_date = ?, last_date = ?, hide_after = ?,
                file = ?, link = ?, pinned = ?, published = ?, posted_at = ?, updated_at = ?
            WHERE id = ?
        ', [...$values, $id]);
    } else {
        run('
            INSERT INTO notices (title, body, category, notice_date, last_date, hide_after,
                file, link, pinned, published, posted_at, updated_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ', $values);
    }
    if ($old && $old['file'] !== $notice['file']) {
        remove_upload($old['file']);
    }

    log_activity($user['username'], ($id ? 'Changed' : 'Added') . ' notice: ' . $notice['title']);
    go(back_to('notices'), $notice['published']
        ? 'Published. The notice is on the website now.'
        : 'Saved as a draft. Visitors cannot see it yet.');
}

function check_notice(array $notice): array
{
    $errors = [];
    if ($notice['title'] === '') {
        $errors[] = 'Write a title for the notice.';
    }
    if (!isset(CATEGORIES[$notice['category']])) {
        $errors[] = 'Choose a category.';
    }
    if (!valid_date($notice['notice_date'])) {
        $errors[] = 'Choose the date of the notice.';
    }
    if ($notice['last_date'] !== '' && !valid_date($notice['last_date'])) {
        $errors[] = 'Check the last date.';
    }
    if ($notice['hide_after'] !== '' && !valid_date($notice['hide_after'])) {
        $errors[] = 'Check the "remove from board after" date.';
    }
    if ($notice['link'] !== '' && !valid_link($notice['link'])) {
        $errors[] = 'Check the web link. It should start with https://';
    }
    return $errors;
}

function pin_notice(): never
{
    run('UPDATE notices SET pinned = 1 - pinned WHERE id = ?', [(int) post('id')]);
    go(back_to('notices'), 'Saved. The website shows it now.');
}

function show_or_hide_notice(array $user): never
{
    $id = (int) post('id');
    run('
        UPDATE notices
        SET posted_at = CASE published WHEN 0 THEN ? ELSE posted_at END,
            published = 1 - published
        WHERE id = ?
    ', [time(), $id]);
    $notice = one('SELECT title FROM notices WHERE id = ?', [$id]);
    if ($notice) {
        log_activity($user['username'], 'Published or hid notice: ' . $notice['title']);
    }
    go(back_to('notices'), 'Saved. The website shows it now.');
}

function delete_notice(array $user): never
{
    $id = (int) post('id');
    $notice = one('SELECT * FROM notices WHERE id = ?', [$id]);
    if ($notice) {
        run('DELETE FROM notices WHERE id = ?', [$id]);
        remove_upload($notice['file']);
        log_activity($user['username'], 'Deleted notice: ' . $notice['title']);
    }
    go(back_to('notices'), 'Notice deleted.');
}
