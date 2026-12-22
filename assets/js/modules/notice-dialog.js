/** One notice, opened over the page. Its address ends in #notice-12, so it can be shared. */
import { $, $$, closeOnBackdrop, el, fileUrl, isImage, langOf } from './dom.js';
import { longDate } from './dates.js';
import { categoryName, lastDate, letterhead } from './notice-paper.js';
import { state } from './site-data.js';

const dialog = el('dialog', { class: 'sheet', 'aria-label': 'Notice' });

function noticeText(notice) {
  const due = lastDate(notice);
  return el(
    'div',
    { class: 'sheet-in' },
    letterhead(),
    el(
      'div',
      { class: 'paper-meta' },
      el('span', null, categoryName(notice)),
      el('time', { datetime: notice.date }, longDate(notice.date))
    ),
    el('h2', { lang: langOf(notice.title), tabindex: '-1' }, notice.title),
    due && el('p', null, due),
    notice.body && el('p', { class: 'paper-body', lang: langOf(notice.body) }, notice.body),
    notice.file &&
      isImage(notice.file) &&
      el(
        'figure',
        null,
        el('img', { src: fileUrl(notice.file), alt: 'Signed copy of the notice: ' + notice.title })
      )
  );
}

function linkButton(href, style, text) {
  return el('a', { class: 'btn ' + style, href, target: '_blank', rel: 'noopener' }, text);
}

function noticeButtons(notice) {
  const address = new URL('notices.html#notice-' + notice.id, location.href).href;
  const share = 'https://wa.me/?text=' + encodeURIComponent(notice.title + '\n' + address);
  return el(
    'div',
    { class: 'sheet-bar' },
    notice.link && linkButton(fileUrl(notice.link), 'btn-main', 'Open link'),
    notice.file &&
      linkButton(
        fileUrl(notice.file),
        notice.link ? 'btn-line' : 'btn-main',
        isImage(notice.file) ? 'Open signed copy' : 'Open PDF'
      ),
    linkButton(share, 'btn-line', 'Share on WhatsApp'),
    el('button', { class: 'btn btn-line', type: 'button', onclick: printNotice }, 'Print'),
    el(
      'button',
      { class: 'btn btn-line close', type: 'button', onclick: () => dialog.close() },
      'Close'
    )
  );
}

/** Prints only the notice, not the page behind it. See @media print in responsive.css. */
function printNotice() {
  document.body.classList.add('print-sheet');
  window.print();
  document.body.classList.remove('print-sheet');
}

export function openNotice(notice) {
  dialog.replaceChildren(noticeText(notice), noticeButtons(notice));
  if (!dialog.open) dialog.showModal();
  dialog.scrollTop = 0;
  $('h2', dialog).focus({ preventScroll: true });
  history.replaceState(null, '', '#notice-' + notice.id);
}

/** Opens the notice that the address asks for. */
export function openNoticeFromAddress() {
  const match = /^#notice-(\d+)$/.exec(location.hash);
  if (!match || !state.site) return;

  const notice = state.site.notices.find((item) => item.id === Number(match[1]));
  if (notice) {
    openNotice(notice);
    return;
  }
  $$('[data-announce]').forEach((message) => {
    message.classList.remove('sr-only');
    message.textContent = 'That notice has been taken off the board.';
  });
}

export function setUpNoticeLinks() {
  document.body.append(dialog);
  closeOnBackdrop(dialog);
  dialog.addEventListener('close', () => {
    history.replaceState(null, '', location.pathname + location.search);
  });
  window.addEventListener('hashchange', openNoticeFromAddress);
}
