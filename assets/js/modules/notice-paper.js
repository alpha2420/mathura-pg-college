/** One notice as a paper on the board. The office area uses it for the preview. */
import { el, fileUrl, isImage, langOf } from './dom.js';
import { DAY, longDate, today } from './dates.js';

/** The same list is in inc/config.php. */
export const CATEGORIES = {
  admission: 'Admission',
  exam: 'Exam',
  fees: 'Fees',
  academic: 'Academic',
  holiday: 'Holiday',
  event: 'Event',
  general: 'General',
};

export const categoryName = (notice) => CATEGORIES[notice.category] || 'General';

export function letterhead() {
  return el(
    'div',
    { class: 'letterhead' },
    el('img', { src: fileUrl('assets/logo.png'), alt: '', width: 54, height: 54 }),
    el(
      'div',
      null,
      el('strong', null, 'Mathura P.G. College'),
      el('span', null, 'Rasra, Ballia, Uttar Pradesh')
    )
  );
}

/** "3 days left, until 31 July 2026", or null when the notice has no last date. */
export function lastDate(notice) {
  if (!notice.last_date) return null;
  const date = longDate(notice.last_date);
  const daysLeft = Math.round((Date.parse(notice.last_date) - Date.parse(today())) / DAY);

  if (daysLeft < 0) return el('span', { class: 'due past' }, 'Last date was ' + date);
  let text = `${daysLeft} days left, until ${date}`;
  if (daysLeft === 0) text = 'Last date is today';
  if (daysLeft === 1) text = 'Last date is tomorrow';
  return el('span', { class: 'due' }, text);
}

const isNew = (notice) => notice.posted_at && Date.now() - notice.posted_at * 1000 < 7 * DAY;

function readMore(notice) {
  if (!notice.file) return 'Read notice';
  return isImage(notice.file) ? 'Read, with signed copy' : 'Read, with PDF';
}

/**
 * Fills one paper.
 * large: show the letterhead and the text. onOpen: what a press on the title does.
 */
export function fillPaper(paper, notice, { large = false, onOpen = null } = {}) {
  const title = onOpen
    ? el('button', { type: 'button', onclick: onOpen }, notice.title)
    : notice.title;

  const parts = [
    large && letterhead(),
    el(
      'div',
      { class: 'paper-meta' },
      el('span', null, categoryName(notice)),
      notice.date && el('time', { datetime: notice.date }, longDate(notice.date))
    ),
    el('h3', { lang: langOf(notice.title) }, title),
    large &&
      notice.body &&
      el('p', { class: 'paper-body', lang: langOf(notice.body) }, notice.body),
    el(
      'div',
      { class: 'paper-foot' },
      isNew(notice) && el('span', { class: 'new', lang: 'hi' }, 'नया'),
      lastDate(notice),
      onOpen && el('b', null, readMore(notice))
    ),
  ];
  paper.dataset.cat = notice.category;
  paper.replaceChildren(...parts.filter(Boolean));
}
