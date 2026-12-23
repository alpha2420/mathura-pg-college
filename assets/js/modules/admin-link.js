/**
 * "Admin login" in the footer.
 * The admin panel needs PHP. On GitHub Pages there is none, so the link explains that
 * instead of opening a page that does not exist.
 */
import { $, closeOnBackdrop, el } from './dom.js';

const isPreview = location.hostname.endsWith('.github.io');

function buildMessage() {
  const close = () => dialog.close();
  const dialog = el(
    'dialog',
    { class: 'sheet', 'aria-label': 'Admin login' },
    el(
      'div',
      { class: 'sheet-in' },
      el('h2', null, 'The admin panel does not open on this link'),
      el(
        'p',
        null,
        'This is a preview of the website. The admin panel works on the college’s own server, at mathurapgcollege.com/admin/ once the new website is there.'
      )
    ),
    el(
      'div',
      { class: 'sheet-bar' },
      el('button', { class: 'btn btn-main close', type: 'button', onclick: close }, 'Close')
    )
  );
  closeOnBackdrop(dialog);
  return dialog;
}

export function setUpAdminLink() {
  const link = $('[data-admin]');
  if (!link || !isPreview) return;

  const message = buildMessage();
  document.body.append(message);
  link.addEventListener('click', (event) => {
    event.preventDefault();
    message.showModal();
  });
}
