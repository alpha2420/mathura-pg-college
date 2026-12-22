/**
 * Full messages of the Manager and the Principal, opened over the homepage.
 * <a data-letter="manager"> opens the <template id="letter-manager">.
 * Without JavaScript the link goes to the page Administration.
 */
import { $, $$, closeOnBackdrop, el } from './dom.js';
import { letterhead } from './notice-paper.js';

const dialog = el('dialog', { class: 'sheet', id: 'letter-dialog' });

function openLetter(link) {
  const isHindi = link.closest('[lang]').lang === 'hi';
  const letter = $('#letter-' + link.dataset.letter).content.cloneNode(true);
  const close = el(
    'button',
    {
      class: 'btn btn-line close',
      type: 'button',
      lang: isHindi ? 'hi' : null,
      onclick: () => dialog.close(),
    },
    isHindi ? 'बंद करें' : 'Close'
  );

  dialog.setAttribute('aria-label', $('h3', link.closest('article')).textContent);
  dialog.replaceChildren(
    el('div', { class: 'sheet-in' }, letterhead(), letter),
    el('div', { class: 'sheet-bar' }, close)
  );
  dialog.showModal();
  dialog.scrollTop = 0;
}

export function setUpLetters() {
  const links = $$('[data-letter]');
  if (!links.length) return;

  document.body.append(dialog);
  closeOnBackdrop(dialog);
  links.forEach((link) => {
    link.addEventListener('click', (event) => {
      if (event.ctrlKey || event.metaKey || event.shiftKey) return; // opens a new tab or window
      event.preventDefault();
      openLetter(link);
    });
  });
}
