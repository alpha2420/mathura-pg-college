<?php

/**
 * Notices as visitors see them.
 */

declare(strict_types=1);

/** Notices on the board today. */
function published_notices(): array
{
    $query = db()->prepare("
        SELECT * FROM notices
        WHERE published = 1 AND (hide_after = '' OR hide_after >= ?)
        ORDER BY pinned DESC, notice_date DESC, id DESC
    ");
    $query->execute([date('Y-m-d')]);
    return $query->fetchAll();
}

/**
 * The notice on the card of the homepage, or null when the card is hidden.
 * The setting "card_notice" is empty for the newest notice, "none" for no card, or the number of a notice.
 * drawLatestNotice() in assets/js/modules/notice-board.js follows the same rules.
 */
function card_notice(): ?array
{
    $chosen = settings()['card_notice'];
    if ($chosen === 'none') {
        return null;
    }

    $notices = published_notices();
    foreach ($notices as $notice) {
        if ((string) $notice['id'] === $chosen) {
            return $notice;
        }
    }
    usort($notices, fn($a, $b) => [$b['notice_date'], $b['id']] <=> [$a['notice_date'], $a['id']]);
    return $notices[0] ?? null;
}
