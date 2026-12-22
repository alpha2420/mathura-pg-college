/**
 * Puts the settings of the office into the page.
 *
 * data-state="ug_open | pg_open | office"   Open or Closed
 * data-when="ug_open"                       shown while B.A. admission is open
 * data-text="session"                       the text of a setting
 * data-tel, data-hours, data-today          phone number, office hours, today's date
 * data-urgent                               the red line at the top
 */
import { $, $$, el, fileUrl, langOf } from './dom.js';
import { clock, nowInIndia, timeNow, today } from './dates.js';
import { state } from './site-data.js';

const SUNDAY = 0;
const SATURDAY = 6;

/** Is the college office open now? Returns [open, words]. */
function officeState(settings) {
  const now = timeNow();
  const weekday = nowInIndia().getDay();
  const opens = clock(settings.office_open);

  // A sudden holiday is saved as "date|reason".
  const [date, reason] = (settings.office_today || '').split('|');
  if (date === today() && reason) return [false, 'Closed today: ' + reason];

  if (weekday === SUNDAY) return [false, 'Closed on Sunday, opens Monday ' + opens];
  if (now < settings.office_open) return [false, 'Opens today at ' + opens];
  if (now < settings.office_close) return [true, 'Open until ' + clock(settings.office_close)];
  const nextDay = weekday === SATURDAY ? 'Monday' : 'tomorrow';
  return [false, `Closed now, opens ${nextDay} ${opens}`];
}

function showState(name, isOpen, text) {
  $$(`[data-state="${name}"]`).forEach((element) => {
    element.className = isOpen ? 'is-open' : 'is-shut';
    element.textContent = text;
  });
}

function showUrgentLine(text, link) {
  const line = $('[data-urgent]');
  if (!line) return;

  line.hidden = !text;
  const lang = langOf(text);
  const newTab = /^https?:/i.test(link) ? { target: '_blank', rel: 'noopener' } : {};
  $('.wrap', line).replaceChildren(
    link ? el('a', { href: fileUrl(link), lang, ...newTab }, text) : el('span', { lang }, text)
  );
}

export function drawSettings() {
  const { settings } = state.site;
  const fill = (selector, text) =>
    $$(selector).forEach((element) => {
      element.textContent = text;
    });

  for (const admission of ['ug_open', 'pg_open']) {
    const isOpen = settings[admission] === '1';
    showState(admission, isOpen, isOpen ? 'Open' : 'Closed');
    $$(`[data-when="${admission}"]`).forEach((element) => {
      element.hidden = !isOpen;
    });
  }
  showState('office', ...officeState(settings));

  $$('[data-text]').forEach((element) => {
    const text = settings[element.dataset.text];
    if (text) element.textContent = text;
  });
  $$('[data-tel]').forEach((link) => {
    link.textContent = settings.phone;
    link.href = 'tel:' + settings.phone.replace(/[^\d+]/g, '');
  });

  const hours = `${clock(settings.office_open)} to ${clock(settings.office_close)}`;
  fill('[data-hours]', 'Monday to Saturday, ' + hours);
  fill(
    '[data-today]',
    nowInIndia().toLocaleDateString('en-IN', { weekday: 'long', day: 'numeric', month: 'long' })
  );

  showUrgentLine(settings.urgent_text, settings.urgent_link);
}
