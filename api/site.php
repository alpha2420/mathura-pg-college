<?php

/**
 * GET api/site.php: the notices, photos and settings that the public pages show.
 */

require __DIR__ . '/../inc/bootstrap.php';

/** Notices on the board today. */
function published_notices(): array
{
    $query = db()->prepare("
        SELECT * FROM notices
        WHERE published = 1 AND (hide_after = '' OR hide_after >= ?)
        ORDER BY pinned DESC, notice_date DESC, id DESC
    ");
    $query->execute([date('Y-m-d')]);

    return array_map(fn($notice) => [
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
    ], $query->fetchAll());
}

try {
    $site = [
        'live' => true,
        'settings' => settings(),
        'notices' => published_notices(),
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
