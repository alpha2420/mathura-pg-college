<?php

/**
 * Keeps only simple, safe HTML from the text editor in the office area.
 */

declare(strict_types=1);

/** These are removed together with everything inside them. */
const DROPPED_TAGS = [
    'script', 'style', 'template', 'iframe', 'object', 'svg', 'math',
    'form', 'textarea', 'select', 'button', 'title', 'noscript',
];

/** Of any other tag, only the text inside stays. */
const ALLOWED_TAGS = ['p', 'h2', 'h3', 'ul', 'ol', 'li', 'strong', 'em', 'a', 'span'];

const REPLACED_TAGS = [
    'b' => 'strong',
    'i' => 'em',
    'div' => 'p',
    'blockquote' => 'p',
    'h1' => 'h2',
    'h4' => 'h3',
    'h5' => 'h3',
    'h6' => 'h3',
];

const ALLOWED_CLASSES = ['btn', 'btn-main', 'btn-line', 'btn-row', 'warn', 'note'];

/** Marks that let the settings fill in phone, hours, session and so on. */
const ALLOWED_DATA = ['data-tel', 'data-hours', 'data-text', 'data-state'];

/** Reads a piece of HTML. Returns the <body> that holds it. */
function parse_html(string $html): DOMElement
{
    $document = new DOMDocument();
    $before = libxml_use_internal_errors(true);
    $document->loadHTML(
        '<!DOCTYPE html><html><head><meta http-equiv="Content-Type" content="text/html; charset=utf-8"></head>'
        . '<body>' . $html . '</body></html>',
        LIBXML_NONET
    );
    libxml_clear_errors();
    libxml_use_internal_errors($before);
    return $document->getElementsByTagName('body')->item(0) ?? $document->createElement('body');
}

function clean_html(string $html): string
{
    $out = '';
    foreach (parse_html($html)->childNodes as $node) {
        $out .= clean_top_node($node);
    }
    // Leaves out paragraphs, headings and list items with nothing in them.
    $out = (string) preg_replace('~<(p|h2|h3|li|strong|em)>(?:\s|<br>|\x{00A0})*</\1>~u', '', $out);
    return trim($out);
}

/** A node that is not inside another one. Loose text becomes a paragraph. */
function clean_top_node(DOMNode $node): string
{
    if ($node instanceof DOMText) {
        $text = trim(h($node->textContent));
        return $text === '' ? '' : "<p>$text</p>";
    }
    $html = clean_node($node);
    if ($html === '<br>') {
        return '';
    }
    return preg_match('~</(p|h2|h3|ul|ol|li|strong|em)>$~', $html) ? "$html\n" : $html;
}

function clean_node(DOMNode $node): string
{
    if ($node instanceof DOMText) {
        return clean_text($node);
    }
    if (!$node instanceof DOMElement) {
        return '';
    }

    $tag = strtolower($node->tagName);
    if (in_array($tag, DROPPED_TAGS, true)) {
        return '';
    }
    if ($tag === 'br') {
        return '<br>';
    }
    $tag = REPLACED_TAGS[$tag] ?? $tag;

    $inside = '';
    foreach ($node->childNodes as $child) {
        $inside .= clean_node($child);
    }

    if (!in_array($tag, ALLOWED_TAGS, true)) {
        return $inside;
    }
    if ($tag === 'p' && preg_match('~<(p|ul|ol|h2|h3)\b~', $inside)) {
        return $inside;
    }

    $attributes = clean_attributes($node, $tag);
    if ($tag === 'span' && $attributes === '') {
        return $inside;
    }
    if ($tag === 'a') {
        $href = trim($node->getAttribute('href'));
        if (!valid_href($href)) {
            return $inside;
        }
        $new_tab = opens_new_tab($href) ? ' target="_blank" rel="noopener"' : '';
        return '<a href="' . h($href) . '"' . $attributes . $new_tab . '>' . $inside . '</a>';
    }
    return "<$tag$attributes>$inside</$tag>";
}

/** Line breaks and indentation in the source count as one space, the way a browser shows them. */
function clean_text(DOMText $node): string
{
    $text = (string) preg_replace('/[ \t\r\n]+/', ' ', $node->textContent);
    $parent = $node->parentNode;
    if ($text === ' ' && $parent instanceof DOMElement && in_array($parent->tagName, ['ul', 'ol'], true)) {
        return '';
    }
    return str_replace(['&#039;', '&quot;'], ["'", '"'], h($text));
}

function clean_attributes(DOMElement $node, string $tag): string
{
    $out = '';

    if ($tag === 'a' || $tag === 'p') {
        $classes = preg_split('/\s+/', $node->getAttribute('class')) ?: [];
        $classes = implode(' ', array_intersect($classes, ALLOWED_CLASSES));
        $out .= $classes === '' ? '' : ' class="' . $classes . '"';
    }

    $lang = $node->getAttribute('lang');
    if ($lang === 'hi' || $lang === 'en') {
        $out .= ' lang="' . $lang . '"';
    }

    $id = $node->getAttribute('id');
    if (($tag === 'h2' || $tag === 'h3') && preg_match('/^[a-z][a-z0-9-]*$/', $id)) {
        $out .= ' id="' . $id . '"';
    }

    if ($tag === 'a' || $tag === 'span') {
        foreach (ALLOWED_DATA as $name) {
            $value = $node->getAttribute($name);
            if ($node->hasAttribute($name) && preg_match('/^\w*$/', $value)) {
                $out .= $value === '' ? " $name" : " $name=\"$value\"";
            }
        }
    }
    return $out;
}
