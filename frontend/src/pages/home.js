// =====================================================================
// Halaman utama: katalog FlipPlay (public) + My Vibe List (protected)
// =====================================================================
import '../style.css';
import { apiRequest, errorMessage, NetworkError } from '../api.js';
import { CONFIG_ERROR } from '../config.js';
import { refreshUser, renderNav, showPageMessages } from '../nav.js';
import { getUser } from '../session.js';
import { el, hideStatus, showAlert, showStatus, TYPE_LABELS } from '../ui.js';

const grid = document.getElementById('media-grid');
const catalogStatus = document.getElementById('catalog-status');
const filterBar = document.getElementById('filters');
const actionAlert = document.getElementById('action-alert');
const vibeSection = document.getElementById('vibe-section');
const vibeList = document.getElementById('vibe-list');
const vibeStatus = document.getElementById('vibe-status');

let activeType = '';

/// [MODUL 6 - LOADING] GET /api/media?sort=latest dengan loading, error, dan kosong line 22 - 49
async function loadCatalog() {
  showStatus(catalogStatus, 'loading', 'Memuat katalog FlipPlay...');
  grid.replaceChildren();

  const query = new URLSearchParams({ sort: 'latest' });
  if (activeType) query.set('type', activeType);

  try {
    const result = await apiRequest(`/media?${query}`, { auth: false }); // route public
    if (!result.ok) {
      showStatus(catalogStatus, 'error', `Gagal memuat katalog: ${errorMessage(result)}`, loadCatalog);
      return;
    }
    if (result.data.data.length === 0) {
      showStatus(catalogStatus, 'empty', 'Belum ada konten untuk kategori ini.');
      return;
    }
    hideStatus(catalogStatus);
    result.data.data.forEach((media) => grid.append(mediaCard(media)));
  } catch (error) {
    showStatus(
      catalogStatus,
      'error',
      error instanceof NetworkError ? error.message : `Terjadi kesalahan: ${error.message}`,
      loadCatalog
    );
  }
}

/// [MODUL 6 - FILE UPLOAD] cover ditampilkan dari cover_url yang dikirim API (bukan path buatan sendiri) line 52 - 85
function mediaCard(media) {
  const card = el('article', 'media-card');

  const cover = el('div', 'media-cover');
  if (media.cover_url) {
    const img = document.createElement('img');
    img.src = media.cover_url;
    img.alt = `Cover ${media.title}`;
    img.loading = 'lazy';
    cover.append(img);
  } else {
    cover.append(el('span', 'cover-initial', media.title.charAt(0).toUpperCase()));
  }
  cover.append(el('span', `type-badge type-${media.type}`, TYPE_LABELS[media.type] ?? media.type));
  card.append(cover);

  const body = el('div', 'media-body');
  body.append(el('h3', 'media-title', media.title)); // textContent -> aman dari XSS
  const meta = [media.release_year, media.creator].filter(Boolean).join(' · ');
  body.append(el('p', 'media-meta', meta));

  const footer = el('div', 'media-footer');
  footer.append(el('span', 'rating', media.rating !== null ? `★ ${media.rating}` : '★ –'));
  if (media.owner) footer.append(el('span', 'owner', `oleh @${media.owner.username}`));
  body.append(footer);

  const vibeBtn = el('button', 'btn btn-small btn-vibe', '+ Vibe List');
  vibeBtn.type = 'button';
  vibeBtn.addEventListener('click', () => addToVibeList(media, vibeBtn));
  body.append(vibeBtn);

  card.append(body);
  return card;
}

/// [MODUL 6 - JWT] aksi protected: POST /api/users/{id}/vibe-list (token otomatis ditempel di api.js) line 88 - 119
async function addToVibeList(media, button) {
  const user = getUser();
  if (!user) {
    showAlert(actionAlert, 'error', 'Login dulu untuk menyimpan ke Vibe List.');
    actionAlert.scrollIntoView({ behavior: 'smooth', block: 'center' });
    return;
  }

  const original = button.textContent;
  button.disabled = true;
  button.textContent = 'Menyimpan...';
  try {
    const result = await apiRequest(`/users/${user.id}/vibe-list`, {
      method: 'POST',
      body: { media_id: media.id },
    });
    if (result.status === 201) {
      showAlert(actionAlert, 'success', `"${media.title}" masuk ke Vibe List-mu.`);
      loadVibeList();
    } else if (result.status === 401) {
      renderNav('home');
      showAlert(actionAlert, 'error', `Server menolak: ${errorMessage(result)}. Silakan login lagi.`);
    } else {
      showAlert(actionAlert, 'error', errorMessage(result)); // contoh 409: sudah ada di vibe list
    }
  } catch (error) {
    showAlert(actionAlert, 'error', error.message);
  } finally {
    button.disabled = false;
    button.textContent = original;
  }
}

// My Vibe List: hanya tampil kalau sudah login
async function loadVibeList() {
  const user = getUser();
  if (!user) {
    vibeSection.hidden = true;
    return;
  }
  vibeSection.hidden = false;
  showStatus(vibeStatus, 'loading', 'Memuat Vibe List...');
  vibeList.replaceChildren();
  try {
    const result = await apiRequest(`/users/${user.id}/vibe-list`);
    if (!result.ok) {
      showStatus(vibeStatus, 'error', errorMessage(result), loadVibeList);
      return;
    }
    if (result.data.data.length === 0) {
      showStatus(vibeStatus, 'empty', 'Vibe List-mu masih kosong. Klik "+ Vibe List" pada konten di bawah.');
      return;
    }
    hideStatus(vibeStatus);
    result.data.data.forEach((media) => vibeList.append(vibeItem(media, user)));
  } catch (error) {
    showStatus(vibeStatus, 'error', error.message, loadVibeList);
  }
}

function vibeItem(media, user) {
  const item = el('li', 'vibe-item');
  item.append(el('span', 'vibe-title', media.title), el('span', 'vibe-type', TYPE_LABELS[media.type] ?? media.type));
  const remove = el('button', 'btn btn-small btn-ghost', 'Hapus');
  remove.type = 'button';
  remove.addEventListener('click', async () => {
    remove.disabled = true;
    remove.textContent = 'Menghapus...';
    try {
      const result = await apiRequest(`/users/${user.id}/vibe-list/${media.id}`, { method: 'DELETE' });
      if (result.ok) {
        showAlert(actionAlert, 'success', `"${media.title}" dihapus dari Vibe List.`);
        loadVibeList();
      } else {
        showAlert(actionAlert, 'error', errorMessage(result));
        remove.disabled = false;
        remove.textContent = 'Hapus';
      }
    } catch (error) {
      showAlert(actionAlert, 'error', error.message);
      remove.disabled = false;
      remove.textContent = 'Hapus';
    }
  });
  item.append(remove);
  return item;
}

filterBar.addEventListener('click', (event) => {
  const button = event.target.closest('button[data-type]');
  if (!button) return;
  activeType = button.dataset.type;
  filterBar.querySelectorAll('button').forEach((b) => b.classList.toggle('is-active', b === button));
  loadCatalog();
});

async function init() {
  renderNav('home');
  if (CONFIG_ERROR) return showPageMessages();
  await refreshUser(); // token masih berlaku? role terbaru?
  showPageMessages();
  renderNav('home');
  loadCatalog();
  loadVibeList();
}

init();
