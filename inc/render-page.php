<?php

/**
 * Builds a public page: the .html file with everything that the office has changed.
 */

declare(strict_types=1);

function render_page(string $page): string
{
    $html = (string) file_get_contents(page_file($page));

    $html = fill_parts($html);
    $html = fill_documents($html);
    $html = fill_social_links($html);
    $html = fill_contact_details($html);
    if (isset(PAGES[$page])) {
        $html = apply_seo($html, seo($page));
    }

    if (!str_contains($html, '</html>')) {
        throw new RuntimeException("page $page could not be prepared");
    }
    return $html;
}

function fill_parts(string $html): string
{
    $saved = content();
    return (string) preg_replace_callback(PART_PATTERN, function ($match) use ($saved) {
        $part = part_from_match($match);
        return isset($saved[$part['key']]) ? write_part($part, $saved[$part['key']]) : $part['html'];
    }, $html);
}

function fill_documents(string $html): string
{
    return (string) preg_replace_callback(
        '~<!--docs ([a-z-]+)\|(\w+)-->.*?<!--/docs-->~s',
        fn($match) => $match[2] === 'rows' ? document_rows($match[1]) : document_list($match[1]),
        $html
    );
}

function fill_social_links(string $html): string
{
    return (string) preg_replace_callback('~<!--social-->.*?<!--/social-->~s', function () {
        $settings = settings();
        $items = '';
        foreach (SOCIAL as $key => $name) {
            if ($settings[$key] !== '') {
                $link = h($settings[$key]);
                $items .= "<li><a href=\"$link\" target=\"_blank\" rel=\"noopener\">$name</a></li>";
            }
        }
        return $items === '' ? 'No links yet' : '<ul class="plain">' . $items . '</ul>';
    }, $html);
}

/** Phone, email, address and portal links are the same words on every page, so they can be replaced. */
function fill_contact_details(string $html): string
{
    $settings = settings();
    $replace = [];
    foreach (['email', 'address', 'phone', 'login_url', 'ug_url', 'pg_url', 'youtube'] as $key) {
        $default = SETTING_DEFAULTS[$key];
        if ($settings[$key] !== '' && $settings[$key] !== $default) {
            $replace[h($default)] = h($settings[$key]);
        }
    }

    if (isset($replace[h(SETTING_DEFAULTS['phone'])])) {
        $digits = (string) preg_replace('/[^\d+]/', '', $settings['phone']);
        $replace['tel:05491226141'] = 'tel:' . $digits;
        $replace['+91-5491-226141'] = str_starts_with($digits, '+') ? $digits : '+91' . ltrim($digits, '0');
    }
    return strtr($html, $replace);
}
