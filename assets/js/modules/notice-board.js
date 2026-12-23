/**
 * The notice board.
 *
 * <div data-board>                   the board
 *   data-limit="7"                   show at most 7 notices
 *   data-category="exam"             show one category only
 * <div data-chips>                   buttons for choosing a category
 * <input data-search>                search field
 */
import { $, $$, el, langOf } from './dom.js';
import { longDate } from './dates.js';
import { CATEGORIES, fillPaper } from './notice-paper.js';
import { openNotice } from './notice-dialog.js';
import { state } from './site-data.js';

let chosenCategory = 'all';
let searchText = '';
let knownIds = null; // notices that were on the board before, to notice new ones

function drawChips(board, categories) {
  const chips = $('[data-chips]', board);
  if (!chips) return;

  const focused = chips.contains(document.activeElement) && document.activeElement.dataset.cat;
  const chip = (category) =>
    el(
      'button',
      {
        class: 'chip',
        type: 'button',
        'data-cat': category,
        'aria-pressed': String(chosenCategory === category),
        onclick: () => {
          chosenCategory = category;
          drawBoard(board);
        },
      },
      category === 'all' ? 'All notices' : CATEGORIES[category]
    );

  chips.replaceChildren(...['all', ...categories].map(chip));
  if (focused) $(`[data-cat="${focused}"]`, chips)?.focus();
}

function drawPapers(board, notices, firstIsLarge) {
  const papers = $('[data-papers]', board);
  const focusedId = papers.contains(document.activeElement)
    ? document.activeElement.closest('li').dataset.id
    : null;

  papers.className = 'papers' + (firstIsLarge ? ' has-lead' : '');
  papers.replaceChildren(
    ...notices.map((notice, i) => {
      const large = firstIsLarge && i === 0;
      const paper = el('article', { class: 'paper' + (large ? ' paper-lead' : '') });
      fillPaper(paper, notice, { large, onOpen: () => openNotice(notice) });
      const isNew = knownIds && !knownIds.has(notice.id);
      return el('li', { 'data-id': notice.id, class: isNew ? 'pin-in' : null }, paper);
    })
  );
  if (focusedId) $(`[data-id="${focusedId}"] button`, papers)?.focus();
}

function drawBoard(board) {
  const onlyCategory = board.dataset.category;
  const limit = Number(board.dataset.limit) || Infinity;
  const all = state.site.notices.filter(
    (notice) => !onlyCategory || notice.category === onlyCategory
  );

  const categories = Object.keys(CATEGORIES).filter((category) =>
    all.some((notice) => notice.category === category)
  );
  if (!categories.includes(chosenCategory)) chosenCategory = 'all';
  drawChips(board, categories);

  const search = searchText.trim().toLowerCase();
  const matches = all.filter((notice) => {
    const inCategory =
      onlyCategory || chosenCategory === 'all' || notice.category === chosenCategory;
    return inCategory && (notice.title + ' ' + notice.body).toLowerCase().includes(search);
  });
  const visible = matches.slice(0, limit);
  drawPapers(board, visible, !onlyCategory && !search && visible.length > 1);

  const empty = $('[data-empty]', board);
  empty.hidden = visible.length > 0;
  empty.textContent = search
    ? `No notice matches “${searchText.trim()}”. Try another word, or choose All notices.`
    : 'There is no notice here at the moment.';

  const more = $('[data-more]', board);
  if (more) {
    more.textContent =
      matches.length > visible.length
        ? `See all ${matches.length} notices`
        : 'Open the full notice board';
  }
}

/** Draws every board on the page, and tells screen readers about a new notice. */
export function drawBoards() {
  const { notices } = state.site;
  const added = knownIds ? notices.filter((notice) => !knownIds.has(notice.id)) : [];

  $$('[data-board]').forEach(drawBoard);
  knownIds = new Set(notices.map((notice) => notice.id));

  if (added.length) {
    $$('[data-announce]').forEach((message) => {
      message.textContent = 'New notice: ' + added[0].title;
    });
  }
}

/**
 * The card on the large photo of the homepage: the newest notice, or the one that the office chose.
 * card_notice() in inc/notices.php follows the same rules.
 */
export function drawLatestNotice() {
  const { card_notice: chosen, card_label: label, card_button: button } = state.site.settings;
  const newestFirst = (a, b) => b.date.localeCompare(a.date) || b.id - a.id;
  const [newest] = [...state.site.notices].sort(newestFirst);
  const notice =
    chosen === 'none' ? null : state.site.notices.find(({ id }) => String(id) === chosen) || newest;

  $$('[data-latest]').forEach((card) => {
    card.hidden = !notice;
    if (!notice) return;
    card.replaceChildren(
      el('small', { lang: langOf(label) }, `${label}, ${longDate(notice.date)}`),
      el('b', { lang: langOf(notice.title) }, notice.title),
      el('span', { lang: langOf(button) }, button)
    );
    card.onclick = () => openNotice(notice);
  });
}

function statusText() {
  if (!state.site.live) return 'Saved copy of the board';
  if (!state.online) return 'Cannot reach the college server. Showing the last notices received.';
  const seconds = Math.round((Date.now() - state.checkedAt) / 1000);
  return 'Live. Checked ' + (seconds < 10 ? 'just now' : `${seconds} seconds ago`);
}

export function drawStatus() {
  const text = statusText();
  $$('[data-status]').forEach((line) => {
    if (line.textContent !== text) line.textContent = text;
  });
}

export function setUpSearch() {
  $$('[data-search]').forEach((field) => {
    field.addEventListener('input', () => {
      searchText = field.value;
      if (state.site) $$('[data-board]').forEach(drawBoard);
    });
  });
}
