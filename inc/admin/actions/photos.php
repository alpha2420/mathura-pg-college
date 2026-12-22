<?php

/** Actions for the photo gallery. */

declare(strict_types=1);

function add_photo(array $user): never
{
    $caption = post('caption', 160);
    if ($caption === '') {
        go('photos', 'Write what the photo shows, then add it again.', 'bad');
    }

    $errors = [];
    $file = try_upload('photo', PHOTO_TYPES, $errors);
    if ($file === '') {
        go('photos', $errors[0] ?? 'Choose a photo first.', 'bad');
    }

    run(
        'INSERT INTO photos (file, caption, sort) VALUES (?, ?, (SELECT COALESCE(MIN(sort), 0) - 1 FROM photos))',
        [shrink_photo($file), $caption]
    );
    log_activity($user['username'], 'Added photo: ' . $caption);
    go('photos', 'Photo added. It is first in the gallery.');
}

function save_photo_caption(): never
{
    $caption = post('caption', 160);
    if ($caption === '') {
        go('photos', 'A photo needs a caption.', 'bad');
    }
    run('UPDATE photos SET caption = ? WHERE id = ?', [$caption, (int) post('id')]);
    go('photos', 'Caption saved.');
}

function move_photo_first(): never
{
    run('UPDATE photos SET sort = (SELECT MIN(sort) - 1 FROM photos) WHERE id = ?', [(int) post('id')]);
    go('photos', 'Photo moved to first place.');
}

function delete_photo(array $user): never
{
    $id = (int) post('id');
    $photo = one('SELECT * FROM photos WHERE id = ?', [$id]);
    if ($photo) {
        run('DELETE FROM photos WHERE id = ?', [$id]);
        remove_upload($photo['file']);
        log_activity($user['username'], 'Deleted photo: ' . $photo['caption']);
    }
    go('photos', 'Photo deleted.');
}
