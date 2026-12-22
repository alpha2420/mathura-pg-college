/** Office area: starts every part. */
import { $, $$, el } from './modules/dom.js';
import { setUpTextEditors } from './admin/text-editor.js';
import { setUpRowEditors } from './admin/row-editor.js';
import { setUpNoticePreview } from './admin/notice-preview.js';
import { setUpSeoPreview } from './admin/seo-preview.js';

/** Buttons with data-confirm ask first. */
function setUpConfirm() {
  document.addEventListener('click', (event) => {
    const button = event.target.closest('[data-confirm]');
    if (button && !confirm(button.dataset.confirm)) event.preventDefault();
  });
}

/** Forms with data-warn: the browser asks before changes are lost. */
function setUpUnsavedWarning() {
  $$('form[data-warn]').forEach((form) => {
    let changed = false;
    form.addEventListener('input', () => {
      changed = true;
    });
    form.addEventListener('submit', () => {
      changed = false;
    });
    window.addEventListener('beforeunload', (event) => {
      if (changed) event.preventDefault();
    });
  });
}

/** "Undo last change" and "Original" send the key of their own part. */
function setUpPartButtons() {
  $$('button[data-key]').forEach((button) => {
    button.addEventListener('click', (event) => {
      if (event.defaultPrevented) return;
      $$('[name=k]', button.form).forEach((field) => field.remove());
      button.form.append(el('input', { type: 'hidden', name: 'k', value: button.dataset.key }));
    });
  });
}

/** Warns when this server sends the public pages without the changes of the office. */
async function checkLivePages() {
  const warning = $('[data-livecheck]');
  if (!warning) return;
  try {
    const response = await fetch('../index.html', { cache: 'no-store' });
    warning.hidden = response.headers.get('X-Page') === 'live';
  } catch {
    // No connection: nothing can be said about the server.
  }
}

setUpConfirm();
setUpTextEditors();
setUpRowEditors();
setUpUnsavedWarning();
setUpPartButtons();
setUpNoticePreview();
setUpSeoPreview();
checkLivePages();
