<?php

/**
 * A part made of rows, such as the fee table or the list of teachers.
 * admin.js adds the buttons for moving, removing and adding rows.
 * Uses: $kind, $part, $value, $field, $form_id
 */

$columns = $part['columns'] ?: ($kind === 'values' ? ['Title', 'Text'] : ['Name']);
$long_columns = ['Explanation', 'Text'];
$rows = [...$value, []]; // an empty row at the end, for adding one without JavaScript
?>
  <input form="<?= $form_id ?>" type="hidden" name="<?= $field ?>[none]" value="">
  <div class="grid-edit" data-grid>
    <table>
      <thead>
        <tr>
<?php foreach ($columns as $column): ?>
          <th scope="col"><?= h(rtrim($column, '#')) ?></th>
<?php endforeach ?>
          <th><span class="sr-only">Row</span></th>
        </tr>
      </thead>
      <tbody>
<?php foreach ($rows as $i => $row): ?>
        <tr>
<?php foreach ($columns as $j => $column): ?>
<?php $cell = (string) ($row[$j] ?? '') ?>
<?php $label = h(rtrim($column, '#')) ?>
<?php if (mb_strlen($cell) > 60 || in_array($column, $long_columns, true)): ?>
          <td><textarea form="<?= $form_id ?>" rows="2" name="<?= "{$field}[$i][$j]" ?>" maxlength="600" aria-label="<?= $label ?>"><?= h($cell) ?></textarea></td>
<?php else: ?>
          <td><input form="<?= $form_id ?>" name="<?= "{$field}[$i][$j]" ?>" maxlength="600" value="<?= h($cell) ?>" aria-label="<?= $label ?>"></td>
<?php endif ?>
<?php endforeach ?>
          <td class="row-tools"></td>
        </tr>
<?php endforeach ?>
      </tbody>
    </table>
  </div>
  <p class="hint">To remove a row, empty it and save.</p>
