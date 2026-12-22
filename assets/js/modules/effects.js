/** Movement on the page. Visitors who ask their device for less movement do not get it. */
import { $, $$ } from './dom.js';

const PHOTO_EVERY = 8000;

/** The header gets a stronger shadow after scrolling down. */
function setUpHeaderShadow() {
  const update = () => document.body.classList.toggle('scrolled', scrollY > 30);
  addEventListener('scroll', update, { passive: true });
  update();
}

/** Sections below the screen settle into place once, when they come into view. */
function setUpReveal() {
  const observer = new IntersectionObserver(
    (entries) => {
      entries
        .filter((entry) => entry.isIntersecting)
        .forEach((entry) => {
          entry.target.classList.add('in');
          observer.unobserve(entry.target);
        });
    },
    { rootMargin: '0px 0px -8% 0px' }
  );

  $$('.sec > .wrap, .board')
    .filter((element) => element.getBoundingClientRect().top > innerHeight)
    .forEach((element) => {
      element.classList.add('reveal');
      observer.observe(element);
    });
}

/** The large photos of the homepage take turns. The Pause button stops them. */
function setUpHeroPhotos() {
  const hero = $('[data-hero]');
  if (!hero) return;

  const photos = $$('.hero-bg img', hero);
  const pause = $('[data-pause]', hero);
  let current = 0;
  let playing = true;

  // Only the first photo is in the page from the start. The others load now.
  photos
    .filter((photo) => photo.dataset.src)
    .forEach((photo) => {
      photo.src = photo.dataset.src;
    });

  pause.hidden = false;
  pause.addEventListener('click', () => {
    playing = !playing;
    pause.textContent = playing ? 'Pause photos' : 'Play photos';
  });

  setInterval(() => {
    const next = (current + 1) % photos.length;
    const loaded = photos[next].naturalWidth > 0;
    if (!playing || document.hidden || !loaded) return;
    photos[current].classList.remove('on');
    photos[next].classList.add('on');
    current = next;
  }, PHOTO_EVERY);
}

export function setUpEffects() {
  setUpHeaderShadow();
  if (matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  setUpReveal();
  setUpHeroPhotos();
}
