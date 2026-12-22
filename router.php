<?php

/**
 * Only for your own computer: php -S 127.0.0.1:8080 router.php
 * On the hosting server, .htaccess does the same work. Change both together.
 */

if (PHP_SAPI !== 'cli-server') {
    http_response_code(404);
    exit;
}

$path = rawurldecode((string) parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));

// Private files and folders
if (preg_match('~^/(data|inc|partials|tools)(/|$)|/\.|^/(router\.php|README\.md)$~i', $path)) {
    http_response_code(403);
    exit('Not allowed');
}

// Addresses of the previous website
$moved = [
    '/index.php' => '/',
    '/about.php' => '/about.html',
    '/admit26.php' => '/admit26.html',
    '/contact.php' => '/contact.html',
    '/tandc.php' => '/tandc.html',
    '/courseDetails.php' => '/academics.html',
    '/criteria.php' => '/academics.html',
    '/fees.php' => '/academics.html',
    '/elearning.php' => '/student-corner.html',
    '/gallery_new.php' => '/others.html',
];
if (isset($moved[$path])) {
    header('Location: ' . $moved[$path], true, 301);
    exit;
}

// Pages
if ($path === '/' || preg_match('~^/([a-z0-9-]+)\.html$~', $path, $match)) {
    $_GET['p'] = $match[1] ?? 'index';
    require __DIR__ . '/page.php';
    return true;
}

return false;
