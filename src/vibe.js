
const searchInput = document.querySelector('#search');
const auraButtons = document.querySelectorAll('[data-aura]');
const grid = document.querySelector('#anime-grid');
const statusText = document.querySelector('#status');
const errorText = document.querySelector('#error');
const retryButton = document.querySelector('#retry');

let allAnime = [];
let activeAura = 'all';
let isLoading = false;
const API_URL = 'https://kitsu.io/api/edge/anime?page%5Blimit%5D=20&include=categories&sort=-averageRating'; 

function normalizeAnime(result) {
  if (!Array.isArray(result.data)) throw new Error('Format respons API tidak sesuai');
  const categories = new Map( 
    (Array.isArray(result.included) ? result.included : [])
      .filter((item) => item?.type === 'categories' && typeof item.attributes?.title === 'string')
      .map((item) => [String(item.id), item.attributes.title])
  );
  return result.data
    .filter((item) => item?.type === 'anime' && typeof item.attributes?.canonicalTitle === 'string' && !item.attributes.nsfw)
    .map((item) => {
      const data = item.attributes;
      const links = item.relationships?.categories?.data;
      const names = (Array.isArray(links) ? links : [])
        .map((link) => categories.get(String(link.id))).filter(Boolean);
      const rating = Number.parseFloat(data.averageRating);
      return {
        id: item.id,
        title: data.canonicalTitle,
        genres: names.map((name) => ({ name })),
        images: { jpg: { image_url: data.posterImage?.medium || data.posterImage?.small } },
        score: Number.isFinite(rating) ? Math.round(rating) / 10 : null,
        episodes: data.episodeCount ?? null,
        status: ({ finished: 'Finished Airing', current: 'Currently Airing', upcoming: 'Not Yet Aired', unreleased: 'Not Yet Aired', tba: 'To Be Announced' })[data.status] || data.status || '',
      };
    });
}


const auraRules = {
  all: () => true,
  energy: (anime) => anime.genres.some((genre) => ['Action', 'Sports'].includes(genre.name)),
  melancholy: (anime) => anime.genres.some((genre) => genre.name === 'Drama'),
  binge: (anime) => anime.status === 'Finished Airing' && anime.episodes >= 1 && anime.episodes <= 24,
};


function escapeHTML(value) {
  const replacements = { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' };
  return String(value ?? '').replace(/[&<>"']/g, (character) => replacements[character]);
}

function safeImageURL(value) {
  try {
    const url = new URL(value);
    return url.protocol === 'https:' ? url.href : '';
  } catch {
    return '';
  }
}


function renderCards(animeList) {
  statusText.textContent = animeList.length
    ? `${animeList.length} dari ${allAnime.length} anime ditampilkan.`
    : allAnime.length
      ? 'Tidak ada anime yang cocok. Coba judul atau Aura lain.'
      : 'API berhasil diakses, tetapi belum ada data anime.';

  grid.innerHTML = animeList.map((anime) => { ///7
    const title = anime.title || 'Tanpa judul';
    const imageURL = safeImageURL(anime.images?.jpg?.image_url);
    const genres = anime.genres.map((genre) => genre.name).join(', ');
    return `
      <article class="overflow-hidden rounded-2xl border border-slate-800 bg-slate-900">
        <div class="relative flex h-64 items-center justify-center bg-slate-800">
          <span class="px-4 text-sm text-slate-400">Poster tidak tersedia</span>
          ${imageURL ? `<img src="${escapeHTML(imageURL)}" alt="${escapeHTML(title)}" loading="lazy" class="absolute inset-0 h-full w-full object-cover">` : ''}
        </div>
        <div class="p-5">
          <h2 class="wrap-anywhere text-lg font-bold leading-snug">${escapeHTML(title)}</h2>
          <p class="mt-2 text-xs leading-relaxed text-brand-400">${escapeHTML(genres || 'Genre belum tersedia')}</p>
          <p class="mt-4 text-sm text-slate-300">Skor: ${escapeHTML(anime.score ?? '—')}/10 · Episode: ${escapeHTML(anime.episodes ?? '—')}</p>
          <p class="mt-2 text-xs text-slate-400">${escapeHTML(anime.status || 'Status belum tersedia')}</p>
        </div>
      </article>`;
  }).join('');
  
  grid.querySelectorAll('img').forEach((image) => {
    image.addEventListener('error', () => image.remove(), { once: true });
  });
}


function applyFilters() {
  const keyword = searchInput.value.trim().toLowerCase();
  const filteredAnime = allAnime.filter((anime) => { 
    const matchesTitle = anime.title.toLowerCase().includes(keyword);
    const matchesAura = auraRules[activeAura](anime);
    return matchesTitle && matchesAura; 
  });
  renderCards(filteredAnime); 
}

async function loadAnime() {
  if (isLoading) return;
  isLoading = true;
  allAnime = [];
  const waitSeconds = 15;
  const deadline = Date.now() + waitSeconds * 1000;
  function updateCountdown() {
    const remaining = Math.max(0, Math.ceil((deadline - Date.now()) / 1000));
    statusText.textContent = `Sedang mengambil data anime… Batas waktu: ${remaining} detik.`; 
  }
  updateCountdown();
  const countdown = setInterval(updateCountdown, 250);
  errorText.textContent = '';
  retryButton.hidden = true;
  grid.innerHTML = '';
  grid.setAttribute('aria-busy', 'true');
  searchInput.disabled = true;
  auraButtons.forEach((button) => { button.disabled = true; });
  
  const controller = new AbortController();
  const timeout = setTimeout(() => controller.abort(), waitSeconds * 1000);
  try {
    const response = await fetch(API_URL, { 
      method: 'GET',
      headers: { Accept: 'application/vnd.api+json' },
      signal: controller.signal,
    });
    if (!response.ok) throw new Error(`HTTP ${response.status}`); 
    const result = await response.json();
    allAnime = normalizeAnime(result);
    applyFilters();
  } catch (error) { 
    statusText.textContent = '';
    const detail = error.name === 'AbortError' ? 'Server belum merespons dalam 15 detik' : error.message;
    errorText.textContent = `Gagal memuat anime. ${detail}. Periksa koneksi lalu coba lagi.`;
    retryButton.hidden = false;
  } finally { 
    clearTimeout(timeout);
    clearInterval(countdown);
    isLoading = false;
    grid.setAttribute('aria-busy', 'false');
    const unavailable = !allAnime.length;
    searchInput.disabled = unavailable;
    auraButtons.forEach((button) => { button.disabled = unavailable; });
  }
}


searchInput.addEventListener('input', applyFilters); 
auraButtons.forEach((button) => {
  button.addEventListener('click', () => { 
    activeAura = button.dataset.aura;
    auraButtons.forEach((item) => item.setAttribute('aria-pressed', String(item === button)));
    applyFilters();
  });
});
retryButton.addEventListener('click', loadAnime); 
loadAnime();
