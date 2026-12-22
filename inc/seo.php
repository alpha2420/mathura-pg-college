<?php

/**
 * Meta title, meta description and sharing picture of each page.
 * The original is in the <head> of the .html file. A change is saved as content "seo.page.field".
 */

declare(strict_types=1);

/** What is written in the .html file. */
function original_seo(string $page): array
{
    static $known = [];

    if (!isset($known[$page])) {
        $html = (string) file_get_contents(page_file($page));
        $find = fn(string $pattern) => preg_match($pattern, $html, $match)
            ? html_entity_decode($match[1], ENT_QUOTES, 'UTF-8')
            : '';
        $known[$page] = [
            'title' => $find('~<title>(.*?)</title>~s'),
            'description' => $find('~<meta name="description" content="([^"]*)"~'),
            'image' => str_replace(SITE_URL, '', $find('~<meta property="og:image" content="([^"]*)"~')),
            'hide' => '',
        ];
    }
    return $known[$page];
}

/** What visitors and Google get now. */
function seo(string $page): array
{
    $saved = content();
    $seo = original_seo($page);
    foreach ($seo as $field => $original) {
        $seo[$field] = $saved["seo.$page.$field"] ?? $original;
    }
    return $seo;
}

/** Puts the title, description and picture into the <head> of a page. */
function apply_seo(string $html, array $seo): string
{
    $title = h($seo['title']);
    $description = h($seo['description']);
    $image = h(SITE_URL . $seo['image']);

    $changes = [
        '~(<title>).*?(</title>)~s' => $title,
        '~(<meta property="og:title" content=")[^"]*(")~' => $title,
        '~(<meta name="description" content=")[^"]*(")~' => $description,
        '~(<meta property="og:description" content=")[^"]*(")~' => $description,
        '~(<meta property="og:image" content=")[^"]*(")~' => $image,
    ];
    foreach ($changes as $pattern => $new) {
        $html = (string) preg_replace_callback($pattern, fn($match) => $match[1] . $new . $match[2], $html, 1);
    }

    if ($seo['hide'] === '1') {
        $html = str_replace('</title>', "</title>\n  <meta name=\"robots\" content=\"noindex\">", $html);
    }
    return $html;
}
