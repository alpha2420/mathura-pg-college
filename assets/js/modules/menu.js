/**
 * Main menu. The drop-downs open with the mouse, a press, a tap or the keyboard.
 * On phones the whole menu opens with the Menu button, and the drop-downs unfold inside it.
 */
import { $, $$ } from './dom.js';

const HOVER_DELAY = 70;
const LEAVE_DELAY = 220;

/** The same width is in responsive.css. */
const isWide = matchMedia('(min-width: 1240px)');

let nav;
let menuButton;
let items; // the menu entries that have a drop-down
let timer;

function toggleMenu() {
  const isOpen = nav.classList.toggle('open');
  menuButton.setAttribute('aria-expanded', String(isOpen));
  menuButton.textContent = isOpen ? 'Close' : 'Menu';
}

function setOpen(item, isOpen) {
  item.classList.toggle('open', isOpen);
  $('button', item).setAttribute('aria-expanded', String(isOpen));
  if (!isOpen) delete item.dataset.hover;
}

function closeAll(except = null) {
  items.filter((item) => item !== except).forEach((item) => setOpen(item, false));
}

function openOnly(item) {
  closeAll(item);
  setOpen(item, true);
}

/** Mouse over opens after a moment, so that crossing the menu does not make it flicker. */
function setUpMouse(item) {
  const isMouse = (event) => event.pointerType === 'mouse' && isWide.matches;

  item.addEventListener('pointerenter', (event) => {
    if (!isMouse(event)) return;
    clearTimeout(timer);
    if (item.classList.contains('open')) return;
    timer = setTimeout(() => {
      openOnly(item);
      item.dataset.hover = '';
    }, HOVER_DELAY);
  });

  item.addEventListener('pointerleave', (event) => {
    if (!isMouse(event)) return;
    clearTimeout(timer);
    timer = setTimeout(() => setOpen(item, false), LEAVE_DELAY);
  });

  $('button', item).addEventListener('click', () => {
    // The mouse has already opened it, so the first press must not close it again.
    const openedByMouse = 'hover' in item.dataset;
    const willOpen = openedByMouse || !item.classList.contains('open');
    delete item.dataset.hover;
    closeAll(item);
    setOpen(item, willOpen);
  });
}

function setUpKeyboard(item) {
  const button = $('button', item);
  const links = $$('a', item);

  item.addEventListener('keydown', (event) => {
    const step = { ArrowDown: 1, ArrowUp: -1 }[event.key];
    if (!step) return;
    event.preventDefault();

    const position = links.indexOf(document.activeElement);
    if (position < 0) {
      if (step > 0) {
        openOnly(item);
        links[0].focus();
      }
    } else if (position + step < 0) {
      button.focus();
    } else {
      links[Math.min(position + step, links.length - 1)].focus();
    }
  });

  item.addEventListener('focusout', (event) => {
    const leaves = event.relatedTarget && !item.contains(event.relatedTarget);
    if (isWide.matches && leaves) setOpen(item, false);
  });
}

function closeWithEscape(event) {
  if (event.key !== 'Escape') return;
  const item = items.find((entry) => entry.classList.contains('open'));
  if (!item) return;
  if (item.contains(document.activeElement)) $('button', item).focus();
  clearTimeout(timer);
  setOpen(item, false);
}

export function setUpMenu() {
  nav = $('.nav');
  menuButton = $('.menu-btn');
  if (!nav || !menuButton) return;

  // Without JavaScript the drop-downs open with CSS only. See html:not(.js) in layout.css.
  document.documentElement.classList.add('js');
  items = $$('.nav-item', nav);
  menuButton.addEventListener('click', toggleMenu);

  items.forEach((item) => {
    setUpMouse(item);
    setUpKeyboard(item);
    $$('a', item).forEach((link) => {
      link.addEventListener('click', () => {
        clearTimeout(timer);
        setOpen(item, false);
        if (nav.classList.contains('open')) toggleMenu();
      });
    });
  });

  document.addEventListener('keydown', closeWithEscape);
  document.addEventListener('pointerdown', (event) => {
    if (isWide.matches && !event.target.closest('.nav-item')) closeAll();
  });
  isWide.addEventListener('change', () => closeAll());
}
