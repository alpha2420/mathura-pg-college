<?php

/**
 * The sections of a public page, for the screen where the office changes that page.
 *
 * They are read from the .html file. A comment such as <!-- Admit cards --> starts a section, and
 * everything that can be changed below it belongs to it. Each item has a file in views/blocks/:
 *
 *   part       text, photo or table                <!--e key|…-->
 *   documents  files                               <!--docs section|…-->
 *   card       the notice on the homepage photo    data-latest
 *   notices    a notice board                      data-board
 *   photos     the photo gallery                   data-gallery
 *   settings   admissions, office hours, phone     data-state
 *   contact    email, address and social media     <!--social-->
 */

declare(strict_types=1);

const SECTION_PATTERN = '~<!-- (?<name>[^>]+?) -->'
    . '|<!--e (?<part>[a-z0-9.-]+)\|'
    . '|<!--docs (?<documents>[a-z-]+)\|'
    . '|(?<card>data-latest)'
    . '|(?<notices>data-board(?: data-category="\w+")?)'
    . '|(?<photos>data-gallery)'
    . '|(?<settings>data-state)'
    . '|(?<contact><!--social-->)~';

/** Sections in page order: number => [name, items]. An item is [block, value]. */
function page_sections(string $page): array
{
    $html = (string) file_get_contents(page_file($page));
    $main = substr($html, (int) strpos($html, '<main'));
    preg_match_all(SECTION_PATTERN, $main, $found, PREG_SET_ORDER | PREG_UNMATCHED_AS_NULL);

    $sections = [];
    $listed = [];
    $number = 0;
    foreach ($found as $match) {
        if ($match['name'] !== null) {
            $sections[++$number] = [$match['name'], []];
            continue;
        }
        $item = section_item($match);
        // A part may be written twice on a page. It is changed in one place.
        if ($number && !in_array($item, $listed, true)) {
            $sections[$number][1][] = $listed[] = $item;
        }
    }

    // Numbered again, without the sections that have nothing to change.
    $sections = array_values(array_filter($sections, fn($section) => $section[1] !== []));
    return $sections ? array_combine(range(1, count($sections)), $sections) : [];
}

function section_item(array $match): array
{
    foreach (['part', 'documents', 'card', 'notices', 'photos', 'settings', 'contact'] as $block) {
        if ($match[$block] !== null) {
            $category = preg_match('/data-category="(\w+)"/', $match[$block], $found) ? $found[1] : '';
            return [$block, $block === 'notices' ? $category : $match[$block]];
        }
    }
    return ['', ''];
}

/** What is inside a section, in a few words. */
function section_summary(string $page, array $items): string
{
    $names = array_map(fn($item) => match ($item[0]) {
        'part' => page_parts($page)[$item[1]]['label'],
        'documents' => 'Files: ' . DOC_SECTIONS[$item[1]][0],
        'card' => 'Which notice is shown, and its words',
        'notices' => 'Notices',
        'photos' => 'Gallery photos',
        'settings' => 'Admissions, office hours, phone',
        'contact' => 'Email, address, social media',
    }, $items);

    $rest = count($names) - 4;
    return implode(', ', array_slice($names, 0, 4)) . ($rest > 0 ? " and $rest more" : '');
}

/** True when the office has changed the text or a photo of this section. */
function section_changed(array $items): bool
{
    foreach ($items as [$block, $value]) {
        if ($block === 'part' && isset(content()[$value])) {
            return true;
        }
    }
    return false;
}

/** The place of an item, as "page:section". */
function place_of(string $page, string $block, string $value = ''): string
{
    foreach (page_sections($page) as $number => [, $items]) {
        foreach ($items as $item) {
            if ($item[0] === $block && ($value === '' || $item[1] === $value)) {
                return "$page:$number";
            }
        }
    }
    return "$page:0";
}
