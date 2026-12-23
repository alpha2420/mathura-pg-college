<?php

/**
 * The card with a notice, on the large photo of the homepage.
 * Uses: $place
 */

$settings = settings();
$card = card_notice();
$notices = published_notices();
$is_chosen = in_array($settings['card_notice'], array_map('strval', array_column($notices, 'id')), true);
$chosen = $settings['card_notice'] === 'none' || $is_chosen ? $settings['card_notice'] : '';
$long_date = fn($notice) => date('j F Y', strtotime($notice['notice_date']));

usort($notices, fn($a, $b) => [$b['notice_date'], $b['id']] <=> [$a['notice_date'], $a['id']]);
$choices = array_map(fn($notice) => [(string) $notice['id'], $notice['title'], $notice], $notices);
if ($notices) {
    array_unshift($choices, ['', 'The newest notice (changes by itself)', $notices[0]]);
}
?>
<div class="edit-grid" data-card>
  <form method="post" class="stack" data-warn>
    <?= csrf_field() ?>
    <?= from_field($place) ?>
    <label>Which notice is on the card
      <select name="card_notice">
<?php foreach ($choices as [$id, $name, $notice]): ?>
        <option value="<?= $id ?>" data-title="<?= h($notice['title']) ?>" data-date="<?= $long_date($notice) ?>"<?= $id === $chosen ? ' selected' : '' ?>><?= h($name) ?></option>
<?php endforeach ?>
        <option value="none"<?= $chosen === 'none' ? ' selected' : '' ?>>No card</option>
      </select>
    </label>
    <div class="row2">
      <label>Small line above
        <input name="card_label" maxlength="40" value="<?= h($settings['card_label']) ?>">
      </label>
      <label>Words of the link
        <input name="card_button" maxlength="40" value="<?= h($settings['card_button']) ?>">
      </label>
    </div>
    <div class="actions">
      <button class="btn btn-main" name="do" value="card_save">Save card</button>
    </div>
  </form>

  <div>
    <h3>How it looks</h3>
    <div class="card-preview" data-card-preview<?= $card ? '' : ' hidden' ?>>
      <small><span data-show="label"><?= h($settings['card_label']) ?></span>, <span data-show="date"><?= $card ? $long_date($card) : '' ?></span></small>
      <b data-show="title"><?= h($card['title'] ?? '') ?></b>
      <span class="card-link" data-show="button"><?= h($settings['card_button']) ?></span>
    </div>
    <p class="hint" data-card-hidden<?= $card ? ' hidden' : '' ?>>The homepage shows no card.</p>
    <div class="mini">
<?php if ($card): ?>
      <a href="?view=edit&amp;id=<?= $card['id'] ?>&amp;from=<?= $place ?>" data-card-edit>Change the text of this notice</a>
<?php endif ?>
      <a href="?view=edit&amp;from=<?= $place ?>">Write a new notice</a>
    </div>
  </div>
</div>
