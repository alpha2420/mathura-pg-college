/** The form on the contact page. It sends to api/contact.php without leaving the page. */
import { $, $$, el } from './dom.js';
import { state } from './site-data.js';

let form;

function showResult(kind, text) {
  const result = $('[data-result]', form);
  result.className = 'msg msg-' + kind;
  result.textContent = text;
  result.hidden = false;
}

function clearErrors() {
  $('[data-result]', form).hidden = true;
  $$('.field-err', form).forEach((message) => message.remove());
  $$('[aria-invalid]', form).forEach((field) => {
    field.removeAttribute('aria-invalid');
    field.removeAttribute('aria-describedby');
  });
}

function showErrors(errors) {
  for (const [name, text] of Object.entries(errors)) {
    const field = form.elements[name];
    const id = 'err-' + name;
    field.setAttribute('aria-invalid', 'true');
    field.setAttribute('aria-describedby', id);
    field.after(el('span', { class: 'field-err', id }, text));
  }
  $('[aria-invalid]', form).focus();
}

async function send() {
  const response = await fetch('api/contact.php', { method: 'POST', body: new FormData(form) });
  const answer = JSON.parse(await response.text());

  if (answer.ok === true) {
    form.reset();
    showResult('ok', 'Your message has reached the college office.');
  } else if (answer.errors) {
    showErrors(answer.errors);
  } else if (response.status === 429) {
    showResult('bad', answer.error);
  } else {
    throw new Error(answer.error);
  }
}

async function submit(event) {
  event.preventDefault();
  const button = $('button[type=submit]', form);
  clearErrors();
  button.disabled = true;
  button.textContent = 'Sending';

  try {
    await send();
  } catch {
    const email = state.site?.settings.email || 'principal@mathurapgcollege.com';
    showResult(
      'bad',
      `Your message was not sent. Call the office or write to ${email}. What you typed is still here.`
    );
  }
  button.disabled = false;
  button.textContent = 'Send message';
}

/** contact.html?feedback=parent chooses "Feedback from a parent". */
function chooseSubject() {
  const from = new URLSearchParams(location.search).get('feedback');
  const option = $$('option[data-from]', form).find((item) => item.dataset.from === from);
  if (option) option.selected = true;
}

/** "Ask a question" in the menu puts the cursor in the form. */
function focusForm() {
  if (location.hash === '#ask') form.elements.name.focus({ preventScroll: true });
}

export function setUpContactForm() {
  form = $('[data-contact]');
  if (!form) return;

  chooseSubject();
  focusForm();
  addEventListener('hashchange', focusForm);
  form.addEventListener('submit', submit);
}
