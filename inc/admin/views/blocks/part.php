<?php

/**
 * One text, photo or table of a page.
 * Uses: $page, $value (key of the part), $form_id,
 *       $typed (what was typed, when the page is shown again after a mistake)
 */

$key = $value;
$part = page_parts($page)[$key];
$kind = $part['kind'];
$saved = content()[$key] ?? null;

// What the form shows: typed text, or else the saved value, or else the original.
$value = read_part($part);
if ($saved !== null) {
    $is_plain = $kind === 'text' || $kind === 'rich';
    $value = $is_plain ? $saved : json_decode($saved, true) ?? $value;
}
$again = $typed[part_field($key)] ?? null;
if ($kind === 'text' && $again !== null) {
    $value = clean_line($again, 1000);
} elseif ($kind === 'rich' && is_string($again)) {
    $value = clean_html($again);
} elseif ($kind !== 'image' && is_array($again)) {
    $value = array_values(array_filter($again, 'is_array'));
}

$can_undo = (bool) one('SELECT id FROM revisions WHERE k = ? LIMIT 1', [$key]);
$also_on = [];
foreach (PAGES as $other => $name) {
    if ($other !== $page && isset(page_parts($other)[$key])) {
        $also_on[] = $name;
    }
}

$field = 'r[' . part_field($key) . ']';
$title_id = 'part-' . md5($key);
?>
<section class="part" aria-labelledby="<?= $title_id ?>">
  <div class="part-head">
    <h3 id="<?= $title_id ?>"><?= h($part['label']) ?></h3>
<?php if ($also_on): ?>
    <span class="tag">Also on <?= implode(', ', $also_on) ?></span>
<?php endif ?>
<?php if ($can_undo || $saved !== null): ?>
    <span class="part-tools">
<?php if ($can_undo): ?>
      <button form="part-form" name="do" value="part_undo" data-key="<?= h($key) ?>">Undo last change</button>
<?php endif ?>
<?php if ($saved !== null): ?>
      <button form="part-form" name="do" value="part_original" data-key="<?= h($key) ?>" data-confirm="Put the original back for this part?">Original</button>
<?php endif ?>
    </span>
<?php endif ?>
  </div>

<?php if ($kind === 'text' && mb_strlen($value) > 80): ?>
  <textarea form="<?= $form_id ?>" name="<?= $field ?>" rows="3" maxlength="1000" aria-labelledby="<?= $title_id ?>"><?= h($value) ?></textarea>

<?php elseif ($kind === 'text'): ?>
  <input form="<?= $form_id ?>" name="<?= $field ?>" maxlength="1000" value="<?= h($value) ?>" aria-labelledby="<?= $title_id ?>">

<?php elseif ($kind === 'rich'): ?>
  <textarea form="<?= $form_id ?>" class="rich" name="<?= $field ?>" rows="8" aria-labelledby="<?= $title_id ?>"><?= h($value) ?></textarea>

<?php elseif ($kind === 'image'): ?>
  <div class="img-edit" data-photo-box>
    <img src="../<?= h($value['src']) ?>" alt="" loading="lazy">
    <div class="stack">
      <label>New photo
        <small>JPG, PNG or WebP, up to 15 MB. Large photos are made smaller for you.</small>
        <input form="<?= $form_id ?>" type="file" name="img_<?= md5($key) ?>" accept=".jpg,.jpeg,.png,.webp" data-photo>
      </label>
      <label>What the photo shows
        <small>For people who cannot see it, and for Google.</small>
        <input form="<?= $form_id ?>" name="<?= $field ?>[alt]" maxlength="200" value="<?= h($value['alt']) ?>">
      </label>
    </div>
  </div>

<?php else: ?>
<?php require __DIR__ . '/part-rows.php' ?>
<?php endif ?>
</section>
