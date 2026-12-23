<?php

/**
 * Loads the shared code. Every PHP page starts by requiring this file.
 */

declare(strict_types=1);

date_default_timezone_set('Asia/Kolkata');
ini_set('display_errors', '0');

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/database.php';
require_once __DIR__ . '/settings.php';
require_once __DIR__ . '/rate-limit.php';
require_once __DIR__ . '/uploads.php';
require_once __DIR__ . '/html-cleaner.php';
require_once __DIR__ . '/page-parts.php';
require_once __DIR__ . '/documents.php';
require_once __DIR__ . '/notices.php';
require_once __DIR__ . '/seo.php';
require_once __DIR__ . '/render-page.php';
