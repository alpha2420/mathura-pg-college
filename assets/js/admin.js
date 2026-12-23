/** Office area: starts every part. */
import { $, $$, el } from './modules/dom.js';
import { setUpTextEditors } from './admin/text-editor.js';
import { setUpRowEditors } from './admin/row-editor.js';
import { setUpNoticePreview } from './admin/notice-preview.js';
import { setUpCardPreview } from './admin/card-preview.js';
import { setUpPagePreview } from './admin/page-preview.js';
import { setUpSeoPreview } from './admin/seo-preview.js';

/** Buttons with data-confirm ask first. */
function setUpConfirm() {
  document.addEventListener('click', (event) => {
    const button = event.target.closest('[data-confirm]');
    if (button && !confirm(button.dataset.confirm)) event.preventDefault();
  });
}

/**
 * Forms with data-warn: the browser asks before changes are lost.
 * A field may stand outside its form and name it, so the form is asked from the field.
 */
function setUpUnsavedWarning() {
  const changed = new Set();
  document.addEventListener('input', ({ target }) => {
    const form = target.form;
    if (!form || !('warn' in form.dataset)) return;
    changed.add(form);
    const bar = form.id && $(`[data-unsaved="${form.id}"]`);
    if (bar) {
      bar.classList.add('unsaved');
      $('.hint', bar).textContent = 'You have changes that are not saved yet.';
    }
  });
  document.addEventListener('submit', ({ target }) => changed.delete(target));
  window.addEventListener('beforeunload', (event) => {
    if (changed.size) event.preventDefault();
  });
}

/** A new photo is shown before it is saved. */
function setUpPhotoPreview() {
  $$('[data-photo]').forEach((field) => {
    field.addEventListener('change', () => {
      const image = $('img', field.closest('[data-photo-box]'));
      if (field.files[0]) image.src = URL.createObjectURL(field.files[0]);
    });
  });
}

/** The message after saving. Good news goes away by itself, problems stay until they are closed. */
function setUpToast() {
  const toast = $('[data-toast]');
  if (!toast) return;
  $('button', toast).addEventListener('click', () => toast.remove());
  if (toast.classList.contains('msg-ok')) setTimeout(() => toast.remove(), 7000);
}

/** The small "More" menus: one is open at a time, and a press outside or Escape closes it. */
function setUpMoreMenus() {
  const closeAll = (except) => {
    $$('.more[open]').forEach((menu) => {
      if (menu !== except) menu.open = false;
    });
  };
  document.addEventListener('click', (event) => closeAll(event.target.closest('.more')));
  document.addEventListener('keydown', (event) => {
    if (event.key !== 'Escape') return;
    const menu = document.activeElement.closest('.more[open]');
    closeAll();
    if (menu) $('summary', menu).focus();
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
setUpCardPreview();
setUpPagePreview();
setUpPhotoPreview();
setUpToast();
setUpMoreMenus();
setUpSeoPreview();
checkLivePages();
