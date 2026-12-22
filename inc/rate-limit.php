<?php

/**
 * Stops password guessing and floods of messages from one address.
 */

declare(strict_types=1);

/** True when this visitor already made $max attempts of one kind in the last $seconds. */
function too_many(string $kind, int $max, int $seconds): bool
{
    run('DELETE FROM attempts WHERE at < ?', [time() - 86400]);
    $found = one(
        'SELECT COUNT(*) AS n FROM attempts WHERE ip = ? AND kind = ? AND at > ?',
        [$_SERVER['REMOTE_ADDR'] ?? '', $kind, time() - $seconds]
    );
    return (int) $found['n'] >= $max;
}

function record_attempt(string $kind): void
{
    run('INSERT INTO attempts (ip, kind, at) VALUES (?, ?, ?)', [$_SERVER['REMOTE_ADDR'] ?? '', $kind, time()]);
}
