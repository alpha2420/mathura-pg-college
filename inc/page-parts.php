<?php

/**
 * Parts of a page that the office can change.
 *
 * The .html files hold the original text. A part sits between two marks:
 *
 *     <!--e key|kind|label|columns--> original HTML <!--/e-->
 *
 * A changed part is kept in the "content" table under its key, and render_page() puts it
 * in place of the original. Do not rename a key: the saved text belongs to it.
 *
 * Kinds: text   one line of text
 *        rich   headings, paragraphs, lists and links
 *        image  a photo and its description
 *        table, list, values, facts, cards   rows, one cell for each column
 */

declare(strict_types=1);

const PART_PATTERN = '~<!--e ([a-z0-9.-]+)\|(\w+)\|([^|>]*)(?:\|([^>]*))?-->(.*?)<!--/e-->~s';

function page_file(string $page): string
{
    return ROOT . '/' . $page . '.html';
}

/** The parts of one page, in page order. A part that appears twice is listed once. */
function page_parts(string $page): array
{
    static $known = [];

    if (!isset($known[$page])) {
        $known[$page] = [];
        preg_match_all(PART_PATTERN, (string) file_get_contents(page_file($page)), $found, PREG_SET_ORDER);
        foreach ($found as $match) {
            $part = part_from_match($match);
            $known[$page][$part['key']] ??= $part;
        }
    }
    return $known[$page];
}

function part_from_match(array $match): array
{
    [, $key, $kind, $label, $columns, $html] = $match;
    return [
        'key' => $key,
        'kind' => $kind,
        'label' => html_entity_decode($label, ENT_QUOTES, 'UTF-8'),
        'columns' => $columns === '' ? [] : explode(';', $columns),
        'html' => $html,
    ];
}

/* ---------- Saved changes ---------- */

/** All saved changes: key => value. */
function content(bool $fresh = false): array
{
    static $all = null;

    if ($all === null || $fresh) {
        $all = db()->query('SELECT k, v FROM content')->fetchAll(PDO::FETCH_KEY_PAIR);
    }
    return $all;
}

/** Saves one part. null puts the original back. The last 20 values are kept for "Undo". */
function save_content(string $key, ?string $value, string $who): void
{
    $old = content()[$key] ?? null;
    if ($old === $value) {
        return;
    }
    run('INSERT INTO revisions (k, v, at, who) VALUES (?, ?, ?, ?)', [$key, $old, time(), $who]);
    run('
        DELETE FROM revisions
        WHERE k = ? AND id NOT IN (SELECT id FROM revisions WHERE k = ? ORDER BY id DESC LIMIT 20)
    ', [$key, $key]);
    write_content($key, $value, $who);
}

/** Goes back to the value before the last change. Returns false when there is none. */
function undo_content(string $key, string $who): bool
{
    $last = one('SELECT * FROM revisions WHERE k = ? ORDER BY id DESC LIMIT 1', [$key]);
    if (!$last) {
        return false;
    }
    write_content($key, $last['v'], $who);
    run('DELETE FROM revisions WHERE id = ?', [$last['id']]);
    return true;
}

function write_content(string $key, ?string $value, string $who): void
{
    if ($value === null) {
        run('DELETE FROM content WHERE k = ?', [$key]);
    } else {
        run('
            INSERT INTO content (k, v, at, who) VALUES (?, ?, ?, ?)
            ON CONFLICT (k) DO UPDATE SET v = excluded.v, at = excluded.at, who = excluded.who
        ', [$key, $value, time(), $who]);
    }
    content(true);
}

/* ---------- HTML of a part => value for the form ---------- */

function read_part(array $part): string|array
{
    $html = $part['html'];
    return match ($part['kind']) {
        'text' => trim(html_entity_decode(strip_tags($html), ENT_QUOTES, 'UTF-8')),
        'rich' => trim($html),
        'image' => read_image($html),
        default => read_rows($part['kind'], $html),
    };
}

function read_image(string $html): array
{
    $image = parse_html($html)->getElementsByTagName('img')->item(0);
    return [
        'src' => $image->getAttribute('src') ?: $image->getAttribute('data-src'),
        'alt' => $image->getAttribute('alt'),
    ];
}

function read_rows(string $kind, string $html): array
{
    [$before, $after, $row_query] = match ($kind) {
        'table' => ['<table><tbody>', '</tbody></table>', '//tr'],
        'list', 'values' => ['<ul>', '</ul>', '//li'],
        'facts' => ['<dl>', '</dl>', '//dt'],
        'cards' => ['', '', '//a'],
    };
    $xpath = new DOMXPath(parse_html($before . $html . $after)->ownerDocument);
    $first = fn(string $query, DOMNode $in) => $xpath->query($query, $in)->item(0);

    $rows = [];
    foreach ($xpath->query($row_query) as $row) {
        $rows[] = match ($kind) {
            'table' => array_map(node_text(...), iterator_to_array($xpath->query('./th|./td', $row), false)),
            'list' => [node_text($row)],
            'values' => read_value_row($row, $first('./b', $row)),
            'facts' => [node_text($row), node_text($first('following-sibling::dd[1]', $row))],
            'cards' => [
                node_text($first('./b', $row)),
                node_text($first('./span', $row)),
                $row->getAttribute('href'),
            ],
        };
    }
    return $rows;
}

/** <li><b>Title</b>Text</li> => [Title, Text] */
function read_value_row(DOMNode $row, ?DOMNode $bold): array
{
    $title = node_text($bold);
    return [$title, trim(mb_substr(node_text($row), mb_strlen($title)))];
}

function node_text(?DOMNode $node): string
{
    return trim((string) preg_replace('/\s+/u', ' ', $node?->textContent ?? ''));
}

/* ---------- Saved value => HTML for the page ---------- */

function write_part(array $part, string $saved): string
{
    if ($part['kind'] === 'text') {
        return h($saved);
    }
    if ($part['kind'] === 'rich') {
        return $saved; // clean_html() made it safe before it was saved
    }

    $value = json_decode($saved, true);
    if (!is_array($value)) {
        return $part['html'];
    }
    if ($part['kind'] === 'image') {
        return write_image($part['html'], $value);
    }
    $rows = array_map(fn($row) => write_row($part, (array) $row), $value);
    return implode('', $rows);
}

/** Puts another photo and description into the original <img>. Everything else in the tag stays. */
function write_image(string $html, array $value): string
{
    $path = $value['src'] ?? '';
    if (!valid_link($path) || !is_file(ROOT . '/' . $path)) {
        return $html;
    }
    [$width, $height] = @getimagesize(ROOT . '/' . $path) ?: [1200, 800];
    $attributes = [
        '(?:data-)?src' => $path,
        'alt' => $value['alt'] ?? '',
        'width' => (string) $width,
        'height' => (string) $height,
    ];
    foreach ($attributes as $name => $new) {
        $html = (string) preg_replace_callback(
            '~ (' . $name . ')="[^"]*"~',
            fn($match) => ' ' . $match[1] . '="' . h($new) . '"',
            $html,
            1
        );
    }
    return $html;
}

function write_row(array $part, array $cells): string
{
    $cells = array_map(fn($cell) => h((string) $cell), array_pad(array_values($cells), 3, ''));

    switch ($part['kind']) {
        case 'list':
            return "<li>$cells[0]</li>";
        case 'values':
            return "<li><b>$cells[0]</b>$cells[1]</li>";
        case 'facts':
            return "<div><dt>$cells[0]</dt><dd>$cells[1]</dd></div>";
        case 'cards':
            $new_tab = opens_new_tab($cells[2]) ? ' target="_blank" rel="noopener"' : '';
            return "<a href=\"$cells[2]\"$new_tab><b>$cells[0]</b><span>$cells[1]</span></a>";
        case 'table':
            return write_table_row($cells, $part['columns']);
    }
    return '';
}

/** A column whose name ends in # holds numbers, which are aligned to the right. */
function write_table_row(array $cells, array $columns): string
{
    $html = '<th scope="row">' . $cells[0] . '</th>';
    foreach (array_slice($columns, 1, null, true) as $i => $column) {
        $class = str_ends_with($column, '#') ? ' class="num"' : '';
        $html .= "<td$class>" . ($cells[$i] ?? '') . '</td>';
    }
    return "<tr>$html</tr>";
}
