/** Tables of a page, such as fees and teachers: buttons to add, move and remove rows. */
import { $, $$, el } from '../modules/dom.js';

const FIELDS = 'input, textarea';

function setUpTable(grid) {
  const body = $('tbody', grid);
  const emptyRow = body.lastElementChild; // the server always adds one
  emptyRow.remove();

  /** Field names hold the row number: r[key][row][column]. */
  const renumber = () => {
    [...body.rows].forEach((row, i) => {
      $$(FIELDS, row).forEach((field) => {
        field.name = field.name.replace(/\[\d+\](\[\d+\])$/, `[${i}]$1`);
      });
    });
    // The hidden field above the table belongs to the form, also when no row is left.
    grid.previousElementSibling.dispatchEvent(new Event('input', { bubbles: true }));
  };

  const addButtons = (row) => {
    const button = (sign, name, action) => {
      const onclick = () => {
        action();
        renumber();
      };
      return el('button', { type: 'button', title: name, 'aria-label': name, onclick }, sign);
    };
    $('.row-tools', row).replaceChildren(
      button('↑', 'Move up', () => row.previousElementSibling?.before(row)),
      button('↓', 'Move down', () => row.nextElementSibling?.after(row)),
      button('×', 'Remove this row', () => row.remove())
    );
  };

  const addRow = () => {
    const row = emptyRow.cloneNode(true);
    body.append(row);
    addButtons(row);
    renumber();
    $(FIELDS, row).focus();
  };

  [...body.rows].forEach(addButtons);

  // The hint under the table is for people without these buttons.
  grid.nextElementSibling?.remove();
  grid.after(
    el('button', { type: 'button', class: 'btn btn-line add-row', onclick: addRow }, 'Add a row')
  );
}

export function setUpRowEditors() {
  $$('[data-grid]').forEach(setUpTable);
}
