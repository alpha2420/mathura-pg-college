<?php

/**
 * Settings of the website: admissions, office hours, contact details and links.
 */

declare(strict_types=1);

function settings(): array
{
    $saved = db()->query('SELECT k, v FROM settings')->fetchAll(PDO::FETCH_KEY_PAIR);
    return array_merge(SETTING_DEFAULTS, $saved);
}

function save_settings(array $values): void
{
    foreach ($values as $key => $value) {
        run('INSERT INTO settings (k, v) VALUES (?, ?) ON CONFLICT (k) DO UPDATE SET v = excluded.v', [$key, $value]);
    }
}
