/** The data that the public pages show, and where it comes from. */

export const state = {
  site: null, // { live, settings, notices, photos }
  online: true, // false when the last request to the server failed
  checkedAt: 0,
};

async function getJson(path) {
  const response = await fetch(path, { cache: 'no-cache' });
  if (!response.ok) throw new Error(`${path}: ${response.status}`);
  // Without PHP the server sends the program text, which is not JSON. That counts as an error too.
  const data = JSON.parse(await response.text());
  if (!Array.isArray(data.notices)) throw new Error(`${path}: unexpected answer`);
  return data;
}

export async function loadSite() {
  const site = await getJson('api/site.php');
  state.online = true;
  state.checkedAt = Date.now();
  return site;
}

export const loadSavedSite = () => getJson('assets/data/site.json');
