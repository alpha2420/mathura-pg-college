<?php

/** Actions for documents. */

declare(strict_types=1);

function save_document(array $user): array
{
    $id = (int) post('id');
    $old = $id ? one('SELECT * FROM documents WHERE id = ?', [$id]) : false;
    if ($id && !$old) {
        go('documents', 'That document was already deleted.', 'bad');
    }

    $document = [
        'id' => $id,
        'title' => clean_line($_POST['title'] ?? '', 200),
        'section' => post('section', 40),
        'link' => post('link', 500),
        'url' => $old['url'] ?? '',
        'published' => (int) isset($_POST['published']),
    ];

    $errors = [];
    if ($document['title'] === '') {
        $errors[] = 'Write the name of the document.';
    }
    if (!isset(DOC_SECTIONS[$document['section']])) {
        $errors[] = 'Choose where to show the document.';
    }
    if ($document['link'] !== '' && !valid_link($document['link'])) {
        $errors[] = 'Check the web link. It should start with https://';
    }

    // A new file comes first, then the web link, then what was there before.
    $url = '';
    if (!$errors) {
        $url = try_upload('file', FILE_TYPES, $errors) ?: $document['link'] ?: $document['url'];
        if (!$errors && $url === '') {
            $errors[] = 'Choose a file, or give a web link.';
        }
    }
    if ($errors) {
        return show_again('document', $errors, $document);
    }

    $values = [$document['title'], $document['section'], $url, $document['published'], time()];
    if ($id) {
        run('UPDATE documents SET title = ?, section = ?, url = ?, published = ?, at = ? WHERE id = ?', [...$values, $id]);
    } else {
        run('
            INSERT INTO documents (title, section, url, published, at, sort)
            VALUES (?, ?, ?, ?, ?, (SELECT COALESCE(MIN(sort), 0) - 1 FROM documents))
        ', $values);
    }
    if ($old && $old['url'] !== $url) {
        remove_upload($old['url']);
    }

    log_activity($user['username'], ($id ? 'Changed' : 'Added') . ' document: ' . $document['title']);
    go('documents', $document['published']
        ? 'Saved. It is on the website under ' . DOC_SECTIONS[$document['section']][0] . '.'
        : 'Saved, but hidden from visitors.');
}

function move_document_first(array $user): never
{
    $document = document_or_leave();
    run('UPDATE documents SET sort = (SELECT MIN(sort) - 1 FROM documents) WHERE id = ?', [$document['id']]);
    log_activity($user['username'], 'Moved to first: ' . $document['title']);
    go('documents', 'Saved.');
}

function show_or_hide_document(array $user): never
{
    $document = document_or_leave();
    run('UPDATE documents SET published = 1 - published WHERE id = ?', [$document['id']]);
    log_activity($user['username'], ($document['published'] ? 'Hid' : 'Showed') . ' document: ' . $document['title']);
    go('documents', 'Saved.');
}

function delete_document(array $user): never
{
    $document = document_or_leave();
    run('DELETE FROM documents WHERE id = ?', [$document['id']]);
    remove_upload($document['url']);
    log_activity($user['username'], 'Deleted document: ' . $document['title']);
    go('documents', 'Document deleted.');
}

function document_or_leave(): array
{
    $document = one('SELECT * FROM documents WHERE id = ?', [(int) post('id')]);
    if (!$document) {
        go('documents', 'That document was already deleted.', 'bad');
    }
    return $document;
}
