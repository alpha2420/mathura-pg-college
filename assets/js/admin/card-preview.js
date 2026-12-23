/** Notice card of the homepage: shows the card while its form is being changed. */
import { $ } from '../modules/dom.js';

export function setUpCardPreview() {
  const box = $('[data-card]');
  if (!box) return;

  const form = $('form', box);
  const preview = $('[data-card-preview]', box);
  const editLink = $('[data-card-edit]', box);
  const savedChoice = form.elements.card_notice.value;

  form.addEventListener('input', () => {
    const { card_notice: choice, card_label: label, card_button: button } = form.elements;
    const { title = '', date = '' } = choice.selectedOptions[0].dataset;
    const text = {
      title,
      date,
      label: label.value.trim() || label.defaultValue,
      button: button.value.trim() || button.defaultValue,
    };
    for (const [name, value] of Object.entries(text)) {
      $(`[data-show="${name}"]`, preview).textContent = value;
    }
    preview.hidden = choice.value === 'none';
    $('[data-card-hidden]', box).hidden = !preview.hidden;
    // The link opens the notice that is saved, so it is hidden while another one is chosen.
    if (editLink) editLink.hidden = choice.value !== savedChoice;
  });
}
