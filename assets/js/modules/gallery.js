/** Photo gallery: small photos on the page, one large photo in a dialog. */
import { $, $$, closeOnBackdrop, el, fileUrl } from './dom.js';
import { state } from './site-data.js';

const viewer = el('dialog', { class: 'viewer', 'aria-label': 'Photo' });
let current = 0;

function showPhoto(index) {
  const { photos } = state.site;
  current = (index + photos.length) % photos.length;
  const { file, caption } = photos[current];

  const button = (text, onclick) => el('button', { type: 'button', onclick }, text);
  viewer.replaceChildren(
    el('img', { src: fileUrl(file), alt: caption }),
    el(
      'div',
      { class: 'viewer-bar' },
      el('p', { 'aria-live': 'polite' }, caption),
      button('Previous', () => step(-1, 0)),
      button('Next', () => step(1, 1)),
      button('Close', () => viewer.close())
    )
  );
  if (!viewer.open) viewer.showModal();
}

/** The buttons are made again for each photo, so the one that was pressed gets the focus back. */
function step(by, buttonIndex) {
  showPhoto(current + by);
  $$('button', viewer)[buttonIndex].focus();
}

function setUpViewer() {
  document.body.append(viewer);
  closeOnBackdrop(viewer);
  viewer.addEventListener('keydown', (event) => {
    if (event.key === 'ArrowLeft') showPhoto(current - 1);
    if (event.key === 'ArrowRight') showPhoto(current + 1);
  });
}

export function drawGallery() {
  const gallery = $('[data-gallery]');
  if (!gallery) return;
  if (!viewer.isConnected) setUpViewer();

  const { photos } = state.site;
  $('#gallery').hidden = photos.length === 0;
  gallery.replaceChildren(
    ...photos.map((photo, i) =>
      el(
        'li',
        null,
        el(
          'button',
          { type: 'button', onclick: () => showPhoto(i) },
          el('img', { src: fileUrl(photo.file), alt: '', loading: 'lazy' }),
          el('span', null, photo.caption)
        )
      )
    )
  );
}
