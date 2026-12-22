/** Meta title and description: shows the Google and WhatsApp previews, and counts the letters. */
import { $, $$ } from '../modules/dom.js';

/** Counts a Hindi letter together with its vowel signs, as readers do. */
function countLetters(text) {
  if (!('Segmenter' in Intl)) return [...text].length;
  return [...new Intl.Segmenter('hi').segment(text)].length;
}

function showLength(line, length) {
  const tooShort = length < Number(line.dataset.low);
  const tooLong = length > Number(line.dataset.high);
  let advice = 'Good length.';
  if (tooShort) advice = 'Too short, say a little more.';
  if (tooLong) advice = 'Too long, Google may cut the end.';
  line.textContent = `${length} letters. ${advice}`;
  line.classList.toggle('off', tooShort || tooLong);
}

export function setUpSeoPreview() {
  const form = $('[data-seo]');
  if (!form) return;

  const show = () => {
    for (const name of ['title', 'description']) {
      const field = form.elements[name];
      const text = field.value.trim() || field.placeholder;
      $$(`[data-show="${name}"]`).forEach((element) => {
        element.textContent = text;
      });
      showLength($(`[data-count="${name}"]`), countLetters(text));
    }
  };

  const picture = form.elements.image;
  picture.addEventListener('change', () => {
    if (picture.files[0]) $('[data-show=image]').src = URL.createObjectURL(picture.files[0]);
  });
  form.addEventListener('input', show);
  show();
}
