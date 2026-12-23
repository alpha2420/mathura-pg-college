<?php

/**
 * GET api/site.php: the notices, photos and settings that the public pages show.
 */

require __DIR__ . '/../inc/bootstrap.php';

/** What visitors may see of a notice. */
function public_notice(array $notice): array
{
    return [
        'id' => (int) $notice['id'],
        'title' => $notice['title'],
        'body' => $notice['body'],
        'category' => $notice['category'],
        'date' => $notice['notice_date'],
        'last_date' => $notice['last_date'],
        'file' => $notice['file'],
        'link' => $notice['link'],
        'pinned' => (bool) $notice['pinned'],
        'posted_at' => (int) $notice['posted_at'],
    ];
}

try {
    $site = [
        'live' => true,
        'settings' => settings(),
        'notices' => array_map(public_notice(...), published_notices()),
        'photos' => db()->query('SELECT file, caption FROM photos ORDER BY sort, id')->fetchAll(),
    ];

    // Browsers ask every 30 seconds. When nothing has changed, the answer is empty.
    $etag = '"' . md5(json_encode($site)) . '"';
    header('ETag: ' . $etag);
    header('Cache-Control: no-cache');
    if (($_SERVER['HTTP_IF_NONE_MATCH'] ?? '') === $etag) {
        http_response_code(304);
        exit;
    }
    json_out($site);
} catch (Throwable $e) {
    error_log('site api: ' . $e->getMessage());
    json_out(['error' => 'unavailable'], 500);
}
