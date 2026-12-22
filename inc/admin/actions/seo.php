<?php

/** Action for meta titles and descriptions. */

declare(strict_types=1);

function save_seo(array $user): array
{
    $page = page_or_leave();
    $original = original_seo($page);
    $new = [
        'title' => clean_line($_POST['title'] ?? '', 200),
        'description' => clean_line($_POST['description'] ?? '', 500),
        'hide' => isset($_POST['show']) ? '' : '1',
        'image' => seo($page)['image'],
    ];

    $errors = [];
    $picture = try_upload('image', PHOTO_TYPES, $errors, 'Picture for sharing');
    if ($errors) {
        return show_again('seo', $errors, $new);
    }
    if ($picture !== '') {
        $new['image'] = shrink_photo($picture, 1600);
    }
    if (isset($_POST['image_original'])) {
        $new['image'] = $original['image'];
    }

    $changed = false;
    foreach ($new as $field => $value) {
        // An empty title or description means: go back to the original.
        $same = $value === $original[$field] || ($value === '' && $field !== 'hide');
        $value = $same ? null : $value;
        if ($value !== (content()["seo.$page.$field"] ?? null)) {
            save_content("seo.$page.$field", $value, $user['username']);
            $changed = true;
        }
    }

    if ($changed) {
        log_activity($user['username'], 'Changed the Google title or description of ' . PAGES[$page]);
    }
    go("seo&p=$page", $changed
        ? 'Saved. Google shows the new text after its next visit, usually in a few days.'
        : 'Nothing was changed.');
}
