/** Dates and times. "Now" is always the time in India, wherever the visitor is. */

export const DAY = 24 * 60 * 60 * 1000;

const twoDigits = (number) => String(number).padStart(2, '0');

export const nowInIndia = () =>
  new Date(new Date().toLocaleString('en-US', { timeZone: 'Asia/Kolkata' }));

/** Today as 2026-07-31 */
export function today() {
  const now = nowInIndia();
  return [now.getFullYear(), twoDigits(now.getMonth() + 1), twoDigits(now.getDate())].join('-');
}

/** The time now as 14:05 */
export function timeNow() {
  const now = nowInIndia();
  return twoDigits(now.getHours()) + ':' + twoDigits(now.getMinutes());
}

/** 2026-07-31 => 31 July 2026 */
export function longDate(date) {
  const [year, month, day] = date.split('-').map(Number);
  return new Date(year, month - 1, day).toLocaleDateString('en-IN', {
    day: 'numeric',
    month: 'long',
    year: 'numeric',
  });
}

/** 13:30 => 1:30 pm */
export function clock(time) {
  const [hours, minutes] = time.split(':').map(Number);
  return (
    (hours % 12 || 12) + (minutes ? ':' + twoDigits(minutes) : '') + (hours < 12 ? ' am' : ' pm')
  );
}
