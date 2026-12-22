/** Small helpers for finding and building elements. */

export const $ = (selector, root = document) => root.querySelector(selector);
export const $$ = (selector, root = document) => [...root.querySelectorAll(selector)];

/**
 * Builds an element: el('a', { href: '/', onclick: open }, 'Text').
 * Text always goes in as text, never as HTML. Empty attributes and children are left out.
 */
export function el(tag, attributes, ...children) {
  const element = document.createElement(tag);
  for (const [name, value] of Object.entries(attributes || {})) {
    if (value === false || value == null) continue;
    if (name.startsWith('on')) element.addEventListener(name.slice(2), value);
    else element.setAttribute(name, value === true ? '' : value);
  }
  element.append(...children.filter((child) => child));
  return element;
}

/** Value for the lang attribute: "hi" when the text has Hindi letters in it. */
export const langOf = (text) => (/[\u0900-\u097F]/.test(text) ? 'hi' : null);

/** Files are written relative to the homepage. The office area is one folder deeper. */
const root = document.body.classList.contains('admin') ? '../' : '';
export const fileUrl = (path) => (/^https?:/i.test(path) ? path : root + path);

export const isImage = (path) => /\.(jpe?g|png|webp)$/i.test(path);

/** Closes a dialog when someone presses the dark area around it. */
export function closeOnBackdrop(dialog) {
  dialog.addEventListener('click', (event) => {
    if (event.target === dialog) dialog.close();
  });
}
