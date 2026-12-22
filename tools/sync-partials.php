<?php

/**
 * Copies the shared head, header and footer from /partials into every page.
 *
 * The pages are complete .html files, so that they also work without PHP. After a change in
 * /partials, run this on your own computer:
 *
 *     php tools/sync-partials.php
 */

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

const PROJECT = __DIR__ . '/..';

/** Marks the open page in the main menu: the link itself, or the button of its drop-down. */
function mark_current_page(string $header, string $page): string
{
    return str_replace(
        ["<a href=\"$page.html\">", "aria-controls=\"sub-$page\">"],
        ["<a href=\"$page.html\" aria-current=\"page\">", "aria-controls=\"sub-$page\" aria-current=\"true\">"],
        $header
    );
}

$changed = 0;
foreach (glob(PROJECT . '/*.html') as $file) {
    $page = basename($file, '.html');
    $old = file_get_contents($file);
    $new = $old;

    foreach (['head', 'header', 'footer'] as $name) {
        $partial = file_get_contents(PROJECT . "/partials/$name.html");
        if ($name === 'header') {
            $partial = mark_current_page($partial, $page);
        }
        $new = preg_replace_callback(
            "~(<!-- partials/$name\\.html -->\n).*?( *<!-- /partials/$name\\.html -->)~s",
            fn($match) => $match[1] . $partial . $match[2],
            $new,
            -1,
            $count
        );
        if ($count !== 1) {
            exit("$page.html: the marks for partials/$name.html are missing. Nothing was written to it.\n");
        }
    }

    if ($new !== $old) {
        file_put_contents($file, $new);
        echo "$page.html updated\n";
        $changed++;
    }
}
echo $changed === 0 ? "All pages are up to date.\n" : '';
