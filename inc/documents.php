<?php

/**
 * Documents: files and links that the office lists under a menu item.
 * In a page, <!--docs section|list--> or <!--docs section|rows--> marks the place.
 */

declare(strict_types=1);

/** Published documents of one section. */
function documents_in(string $section): array
{
    static $by_section = null;

    if ($by_section === null) {
        $by_section = [];
        foreach (db()->query('SELECT * FROM documents WHERE published = 1 ORDER BY sort, id') as $document) {
            $by_section[$document['section']][] = $document;
        }
    }
    return $by_section[$section] ?? [];
}

function document_list(string $section): string
{
    $items = '';
    foreach (documents_in($section) as $document) {
        $title = h($document['title']) . (is_pdf($document['url']) ? ' (PDF)' : '');
        $items .= '<li>' . document_link($document, $title) . '</li>';
    }
    return $items === '' ? '' : '<ul class="docs">' . $items . '</ul>';
}

/** The same documents as rows of a table: name, then a link. */
function document_rows(string $section): string
{
    $rows = '';
    foreach (documents_in($section) as $document) {
        $name = h($document['title']);
        $text = (is_pdf($document['url']) ? 'Open PDF' : 'Open') . "<span class=\"sr-only\"> for $name</span>";
        $rows .= "<tr><th scope=\"row\">$name</th><td>" . document_link($document, $text) . '</td></tr>';
    }
    return $rows ?: '<tr><td colspan="2">Nothing has been published here yet. Watch the notice board.</td></tr>';
}

function document_link(array $document, string $html): string
{
    return '<a href="' . h($document['url']) . '" target="_blank" rel="noopener">' . $html . '</a>';
}

function is_pdf(string $url): bool
{
    return (bool) preg_match('/\.pdf$/i', $url);
}
