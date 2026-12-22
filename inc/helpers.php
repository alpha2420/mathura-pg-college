<?php

/**
 * Small functions used everywhere: escaping, checking input, JSON.
 */

declare(strict_types=1);

/** Makes text safe to print inside HTML. */
function h(?string $text): string
{
    return htmlspecialchars((string) $text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** One line of typed text: no line breaks, no double spaces, not longer than $max. */
function clean_line(mixed $value, int $max): string
{
    if (!is_string($value)) {
        return '';
    }
    return mb_substr(trim((string) preg_replace('/\s+/u', ' ', mb_scrub($value))), 0, $max);
}

function valid_date(string $date): bool
{
    $parsed = DateTime::createFromFormat('!Y-m-d', $date);
    return $parsed && $parsed->format('Y-m-d') === $date;
}

/** A web address, or a file that belongs to this website. */
function valid_link(string $link): bool
{
    if (preg_match('~^https?://[^\s<>"]+$~i', $link)) {
        return true;
    }
    return preg_match('~^(?!/)[A-Za-z0-9_./#?=&%-]+$~', $link) && !str_contains($link, '..');
}

/** Like valid_link(), but phone and email links are allowed too. */
function valid_href(string $link): bool
{
    return valid_link($link)
        || preg_match('~^tel:[+\d]{5,16}$~', $link)
        || preg_match('~^mailto:[^\s<>"?&]+@[^\s<>"?&]+$~', $link);
}

/** Links to other websites and to files open in a new tab. */
function opens_new_tab(string $link): bool
{
    return (bool) preg_match('~^(https?:|assets/|uploads/)~i', $link);
}

function to_json(array $value): string
{
    return json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
}

/** Sends a JSON answer and stops. */
function json_out(array $data, int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    header('X-Content-Type-Options: nosniff');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}
