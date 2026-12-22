/**
 * Text editor for <textarea class="rich">.
 * The text area is hidden but stays in the form. It only changes when something is typed,
 * so text that nobody touched is sent back exactly as it was.
 */
import { $$, el } from '../modules/dom.js';

function runCommand(command, value) {
  document.execCommand('styleWithCSS', false, false);
  document.execCommand('defaultParagraphSeparator', false, 'p');
  document.execCommand(command, false, value);
}

/** name@example.com => mailto:…, 98765 43210 => tel:…, www.example.com => https://… */
function toHref(typed) {
  if (/^[^\s@/:]+@[^\s@/]+\.[^\s@/]+$/.test(typed)) return 'mailto:' + typed;
  if (/^[+\d][\d\s()-]{5,}$/.test(typed)) return 'tel:' + typed.replace(/[^\d+]/g, '');
  if (/^www\./i.test(typed)) return 'https://' + typed;
  return typed;
}

/** The link that the cursor is in, if any. */
function linkAtCursor(text) {
  const node = getSelection().anchorNode;
  if (!node || !text.contains(node)) return null;
  const element = node.nodeType === Node.ELEMENT_NODE ? node : node.parentElement;
  return element.closest('a');
}

/** Makes a link, changes it, or removes it when the address is left empty. */
function editLink(text, save) {
  const selection = getSelection();
  const oldLink = linkAtCursor(text);
  const inText = selection.rangeCount > 0 && text.contains(selection.anchorNode);
  const range = inText ? selection.getRangeAt(0).cloneRange() : null;
  if (!oldLink && (!range || range.collapsed)) {
    alert('First select the words that should become a link.');
    return;
  }

  const typed = prompt(
    'Web address, email or phone number',
    oldLink ? oldLink.getAttribute('href') : 'https://'
  );
  if (typed === null) return;
  const href = toHref(typed.trim());
  const isEmpty = href === '' || href === 'https://';

  if (oldLink) {
    if (isEmpty) oldLink.replaceWith(...oldLink.childNodes);
    else oldLink.setAttribute('href', href);
    save();
  } else if (!isEmpty) {
    selection.removeAllRanges();
    selection.addRange(range);
    text.focus();
    runCommand('createLink', href);
    save();
  }
}

function buildEditor(area) {
  const text = el('div', {
    class: 'editor-text prose',
    contenteditable: 'true',
    role: 'textbox',
    'aria-multiline': 'true',
    'aria-labelledby': area.getAttribute('aria-labelledby'),
  });
  text.innerHTML = area.value;

  const save = () => {
    area.value = text.innerHTML;
    area.dispatchEvent(new Event('input', { bubbles: true }));
  };
  const command = (name, value) => () => {
    text.focus();
    runCommand(name, value);
    save();
  };
  const button = (name, action) =>
    el(
      'button',
      {
        type: 'button',
        onmousedown: (event) => event.preventDefault(), // keeps the selected words selected
        onclick: action,
      },
      name
    );

  const bar = el(
    'div',
    { class: 'editor-bar', role: 'toolbar', 'aria-label': 'Text style' },
    button('Heading', command('formatBlock', 'h2')),
    button('Small heading', command('formatBlock', 'h3')),
    button('Normal text', command('formatBlock', 'p')),
    button('Bold', command('bold')),
    button('List', command('insertUnorderedList')),
    button('Numbers', command('insertOrderedList')),
    button('Link', () => editLink(text, save)),
    button('Undo', command('undo'))
  );

  text.addEventListener('focus', () => {
    document.execCommand('defaultParagraphSeparator', false, 'p');
  });
  text.addEventListener('input', save);
  text.addEventListener('drop', (event) => event.preventDefault());
  text.addEventListener('paste', (event) => {
    // Text from Word or a website comes in without its colours and fonts.
    event.preventDefault();
    document.execCommand('insertText', false, event.clipboardData.getData('text/plain'));
  });

  area.hidden = true;
  area.after(el('div', { class: 'editor' }, bar, text));
}

export function setUpTextEditors() {
  $$('textarea.rich').forEach(buildEditor);
}
