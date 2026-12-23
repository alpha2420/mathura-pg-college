/** Page editor: the page on a phone beside the form. It moves to the section that is opened. */
import { $, $$ } from '../modules/dom.js';

const HEADER_SPACE = 90; // the header of the website stays at the top
const LATER = 900; // notices and photos have arrived by then

/** A section starts below a comment with its name, such as <!-- Admit cards -->. */
function findSection(page, name) {
  const comments = page.createTreeWalker(page.body, NodeFilter.SHOW_COMMENT);
  while (comments.nextNode()) {
    if (comments.currentNode.data.trim() === name) return comments.currentNode.nextElementSibling;
  }
  return null;
}

export function setUpPagePreview() {
  const frame = $('[data-page-preview]');
  if (!frame) return;
  let chosen = $('[data-section][open]');

  const show = (behavior) => {
    const page = frame.contentDocument;
    const section = chosen && page?.body && findSection(page, chosen.dataset.section);
    if (!section) return;
    const top = section.getBoundingClientRect().top + frame.contentWindow.scrollY - HEADER_SPACE;
    frame.contentWindow.scrollTo({ top, behavior });
    section.animate(
      [
        { outline: '4px solid #f6cb61', outlineOffset: '-4px' },
        { outline: '4px solid transparent', outlineOffset: '-4px' },
      ],
      { duration: 2200, easing: 'ease-in' }
    );
  };

  const prepare = () => {
    const page = frame.contentDocument;
    if (!page?.body || page.URL === 'about:blank') return;
    // The preview is for looking: links and forms stay where they are.
    page.addEventListener('click', (event) => {
      if (event.target.closest('a')) event.preventDefault();
    });
    page.addEventListener('submit', (event) => event.preventDefault(), true);
    show('instant');
    setTimeout(() => show('instant'), LATER);
  };

  frame.addEventListener('load', prepare);
  if (frame.contentDocument?.readyState === 'complete') prepare();

  $$('[data-section]').forEach((section) => {
    section.addEventListener('toggle', () => {
      if (!section.open || section === chosen) return;
      chosen = section;
      show('smooth');
    });
  });
}
