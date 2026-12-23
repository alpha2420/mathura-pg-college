/**
 * Public pages: starts every part.
 *
 * Notices, photos and settings come from api/site.php and are asked for again every 30 seconds.
 * Where PHP is not available (GitHub Pages), the saved copy in assets/data/site.json is shown.
 */
import { $$ } from './modules/dom.js';
import { state, loadSite, loadSavedSite } from './modules/site-data.js';
import { drawBoards, drawLatestNotice, drawStatus, setUpSearch } from './modules/notice-board.js';
import { setUpNoticeLinks, openNoticeFromAddress } from './modules/notice-dialog.js';
import { drawGallery } from './modules/gallery.js';
import { drawSettings } from './modules/settings.js';
import { setUpMenu } from './modules/menu.js';
import { setUpEffects } from './modules/effects.js';
import { setUpLetters } from './modules/letters.js';
import { setUpContactForm } from './modules/contact-form.js';
import { setUpAdminLink } from './modules/admin-link.js';

const REFRESH_EVERY = 30 * 1000;
const STATUS_EVERY = 10 * 1000;

let shown = { notices: '', photos: '', card: '' };

/** Shows new data. The board, the card and the gallery are only drawn again when they have changed. */
function show(site) {
  state.site = site;
  const { card_notice, card_label, card_button } = site.settings;
  const next = { notices: JSON.stringify(site.notices), photos: JSON.stringify(site.photos) };
  next.card = JSON.stringify([next.notices, card_notice, card_label, card_button]);

  if (next.notices !== shown.notices) {
    drawBoards();
  }
  if (next.card !== shown.card) {
    drawLatestNotice();
  }
  if (next.photos !== shown.photos) {
    drawGallery();
  }
  shown = next;

  drawSettings();
  drawStatus();
}

async function refresh() {
  try {
    show(await loadSite());
    return;
  } catch {
    if (state.site) {
      state.online = false;
      drawStatus();
      return;
    }
  }

  try {
    show(await loadSavedSite());
  } catch {
    $$('[data-empty]').forEach((message) => {
      message.hidden = false;
      message.textContent =
        'The notices did not load. Check your internet connection and open this page again.';
    });
  }
}

function keepFresh() {
  setInterval(() => {
    if (!document.hidden) refresh();
  }, REFRESH_EVERY);
  setInterval(drawStatus, STATUS_EVERY);
  document.addEventListener('visibilitychange', () => {
    if (!document.hidden && Date.now() - state.checkedAt > REFRESH_EVERY / 2) refresh();
  });
}

setUpMenu();
setUpEffects();
setUpSearch();
setUpNoticeLinks();
setUpLetters();
setUpContactForm();
setUpAdminLink();

refresh().then(() => {
  openNoticeFromAddress();
  if (state.site?.live) keepFresh();
});
