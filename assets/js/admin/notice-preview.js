/** New notice: shows the paper while it is being written. */
import { $ } from '../modules/dom.js';
import { fillPaper } from '../modules/notice-paper.js';

export function setUpNoticePreview() {
  const form = $('#noticeForm');
  if (!form) return;

  const value = (name) => form.elements[name].value.trim();
  const show = () => {
    const notice = {
      title: value('title') || 'Title of the notice',
      body: value('body'),
      category: value('category'),
      date: value('notice_date'),
      last_date: value('last_date'),
      file: '',
      posted_at: Date.now() / 1000,
    };
    fillPaper($('#preview'), notice, { large: true });
  };

  form.addEventListener('input', show);
  show();
}
