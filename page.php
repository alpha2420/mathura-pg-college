<?php

/**
 * Sends a public page. .htaccess (or router.php) brings every page address here.
 * If anything goes wrong, visitors still get the original .html file.
 */

$page = isset($_GET['p']) && is_string($_GET['p']) ? $_GET['p'] : 'index';
if (!preg_match('/^[a-z0-9-]+$/', $page) || !is_file(__DIR__ . "/$page.html")) {
    $page = '404';
}

$html = null;
if (PHP_VERSION_ID >= 80100) {
    try {
        require_once __DIR__ . '/inc/bootstrap.php';
        $html = render_page($page);
        header('X-Page: live');
    } catch (Throwable $e) {
        error_log('page: ' . $e->getMessage());
    }
}
if ($html === null) {
    $html = file_get_contents(__DIR__ . "/$page.html");
}

header('Content-Type: text/html; charset=utf-8');
header('Cache-Control: no-cache');

if ($page === '404') {
    http_response_code(404);
} else {
    $etag = '"' . md5($html) . '"';
    header('ETag: ' . $etag);
    if (isset($_SERVER['HTTP_IF_NONE_MATCH']) && $_SERVER['HTTP_IF_NONE_MATCH'] === $etag) {
        http_response_code(304);
        exit;
    }
}
echo $html;
