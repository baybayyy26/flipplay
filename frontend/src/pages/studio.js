// =====================================================================
// Creator Studio: CRUD konten + upload cover (khusus role creator)
// =====================================================================
// Dua lapis penjagaan:
//   1) Frontend  : halaman ini tidak menampilkan studio untuk tamu / role user
//   2) Backend   : API tetap menolak (401 tanpa token, 403 role user) walau frontend diakali
import '../style.css';
import { apiRequest, errorMessage, NetworkError } from '../api.js';
import { CONFIG_ERROR } from '../config.js';
import { refreshUser, renderNav, showPageMessages } from '../nav.js';
import { getUser, isCreator } from '../session.js';
import {
  clearFieldErrors, el, hideStatus, setButtonLoading, showAlert, showFieldErrors, showStatus, TYPE_LABELS,
} from '../ui.js';

const guard = document.getElementById('guard');
const guardTitle = document.getElementById('guard-title');
const guardText = document.getElementById('guard-text');
const guardServer = document.getElementById('guard-server');
const studio = document.getElementById('studio');

const form = document.getElementById('media-form');
const formTitle = document.getElementById('form-title');
const submitBtn = document.getElementById('submit-btn');
const cancelBtn = document.getElementById('cancel-edit');
const formAlert = document.getElementById('form-alert');
const coverInput = document.getElementById('cover');
const coverPreview = document.getElementById('cover-preview');
const listStatus = document.getElementById('list-status');
const list = document.getElementById('studio-list');

let editingId = null;

/// [MODUL 6 - ROLE] tamu & role user TIDAK diberi tampilan Creator Studio line 35 - 63
async function checkAccess() {
  const user = getUser();
  if (user && isCreator()) {
    guard.hidden = true;
    studio.hidden = false;
    document.getElementById('studio-owner').textContent = `@${user.username}`;
    return true;
  }

  studio.hidden = true;
  guard.hidden = false;
  if (!user) {
    guardTitle.textContent = 'Kamu belum login';
    guardText.textContent = 'Creator Studio hanya untuk akun creator. Silakan login terlebih dahulu.';
  } else {
    guardTitle.textContent = 'Akses ditolak';
    guardText.textContent = `Akun @${user.username} ber-role "${user.role}". Creator Studio hanya untuk role creator.`;
  }

  // Bukti lapis kedua: tanyakan langsung ke server (tanpa token -> 401, role user -> 403)
  showStatus(guardServer, 'loading', 'Memeriksa ke server...');
  try {
    const result = await apiRequest('/studio/media');
    showStatus(guardServer, 'error', `Jawaban server untuk GET /api/studio/media: ${errorMessage(result)}`);
  } catch (error) {
    showStatus(guardServer, 'error', error.message);
  }
  return false;
}

/// [MODUL 6 - LOADING] daftar konten milik creator: GET /api/studio/media (dengan token) line 66 - 89
async function loadMyContent() {
  showStatus(listStatus, 'loading', 'Memuat konten milikmu...');
  list.replaceChildren();
  try {
    const result = await apiRequest('/studio/media');
    if (!result.ok) {
      if (result.status === 401 || result.status === 403) return checkAccess();
      showStatus(listStatus, 'error', `Gagal memuat: ${errorMessage(result)}`, loadMyContent);
      return;
    }
    if (result.data.data.length === 0) {
      showStatus(listStatus, 'empty', 'Belum ada konten. Tambahkan lewat form di samping.');
      return;
    }
    hideStatus(listStatus);
    result.data.data.forEach((media) => list.append(studioItem(media)));
  } catch (error) {
    showStatus(
      listStatus, 'error',
      error instanceof NetworkError ? error.message : `Terjadi kesalahan: ${error.message}`,
      loadMyContent
    );
  }
}

function studioItem(media) {
  const item = el('article', 'studio-item');

  const cover = el('div', 'studio-cover');
  if (media.cover_url) {
    const img = document.createElement('img');
    img.src = media.cover_url;
    img.alt = `Cover ${media.title}`;
    cover.append(img);
  } else {
    cover.append(el('span', 'cover-initial', media.title.charAt(0).toUpperCase()));
  }
  item.append(cover);

  const body = el('div', 'studio-body');
  body.append(el('h3', 'media-title', media.title));
  body.append(el('p', 'media-meta', `${TYPE_LABELS[media.type] ?? media.type} · ${media.release_year} · ${(media.genres || []).join(', ')}`));
  body.append(el('p', 'media-meta', `Disimpan di ${media.collected_by_count ?? 0} Vibe List`));

  if (media.cover_url) {
    const link = el('a', 'file-link', 'Buka file cover ↗');
    link.href = media.cover_url; // URL publik dari API (storage)
    link.target = '_blank';
    link.rel = 'noopener';
    body.append(link);
  }

  const actions = el('div', 'studio-actions');
  const editBtn = el('button', 'btn btn-small', 'Edit');
  editBtn.type = 'button';
  editBtn.addEventListener('click', () => startEdit(media));

  const deleteBtn = el('button', 'btn btn-small btn-danger', 'Hapus');
  deleteBtn.type = 'button';
  deleteBtn.addEventListener('click', () => deleteMedia(media, deleteBtn));

  actions.append(editBtn, deleteBtn);
  body.append(actions);
  item.append(body);
  return item;
}

/// [MODUL 6 - FILE UPLOAD] data form + file cover dikirim dengan FormData (multipart/form-data) line 134 - 156
function buildFormData() {
  const data = new FormData();
  const text = (name) => form.elements[name].value.trim();

  ['title', 'type', 'release_year', 'rating', 'creator', 'total_units'].forEach((name) => {
    if (text(name) !== '') data.append(name, text(name)); // kolom kosong tidak dikirim
  });

  // "Action, Fantasy" -> genres[]=Action & genres[]=Fantasy (Laravel membacanya sebagai array)
  text('genres')
    .split(',')
    .map((g) => g.trim())
    .filter(Boolean)
    .forEach((genre) => data.append('genres[]', genre));

  const file = coverInput.files[0];
  if (file) data.append('cover', file); // file asli dari komputer user

  // Edit: PHP tidak membaca file dari request PATCH, jadi kirim POST + _method=PATCH (modul 3.2)
  if (editingId) data.append('_method', 'PATCH');

  return data;
}

/// [MODUL 6 - FILE UPLOAD] kirim form: 201 (baru) / 200 (edit) / 422 error per field line 159 - 202
form.addEventListener('submit', async (event) => {
  event.preventDefault();
  clearFieldErrors(form);
  formAlert.hidden = true;
  setButtonLoading(submitBtn, true, editingId ? 'Menyimpan perubahan...' : 'Mengunggah...');

  const path = editingId ? `/studio/media/${editingId}` : '/studio/media';
  try {
    const result = await apiRequest(path, { method: 'POST', body: buildFormData() });

    if (result.status === 422) {
      showFieldErrors(form, result.data.errors);
      showAlert(formAlert, 'error', 'Periksa lagi isian yang ditandai merah.');
      return;
    }
    if (result.status === 401 || result.status === 403) {
      showAlert(formAlert, 'error', `Server menolak: ${errorMessage(result)}`);
      renderNav('studio');
      checkAccess();
      return;
    }
    if (!result.ok) {
      showAlert(formAlert, 'error', errorMessage(result));
      return;
    }

    const media = result.data.data;
    const verb = result.status === 201 ? 'ditambahkan (201 Created)' : 'diperbarui (200 OK)';
    showAlert(formAlert, 'success', `"${media.title}" berhasil ${verb}. Konten ini sudah tampil di Beranda.`);
    if (media.cover_url) {
      const link = el('a', 'file-link', ' Buka file cover ↗');
      link.href = media.cover_url;
      link.target = '_blank';
      link.rel = 'noopener';
      formAlert.append(link);
    }
    resetForm(false);
    loadMyContent();
  } catch (error) {
    showAlert(formAlert, 'error', error.message);
  } finally {
    setButtonLoading(submitBtn, false);
  }
});

function startEdit(media) {
  editingId = media.id;
  clearFieldErrors(form);
  formAlert.hidden = true;
  form.title.value = media.title;
  form.type.value = media.type;
  form.genres.value = (media.genres || []).join(', ');
  form.release_year.value = media.release_year ?? '';
  form.rating.value = media.rating ?? '';
  form.creator.value = media.creator ?? '';
  form.total_units.value = media.total_units ?? '';
  coverInput.value = '';
  showPreview(media.cover_url);
  formTitle.textContent = `Edit: ${media.title}`;
  submitBtn.textContent = 'Simpan Perubahan';
  cancelBtn.hidden = false;
  form.scrollIntoView({ behavior: 'smooth', block: 'start' });
}

function resetForm(clearAlert = true) {
  editingId = null;
  form.reset();
  clearFieldErrors(form);
  showPreview(null);
  formTitle.textContent = 'Tambah Konten Baru';
  submitBtn.textContent = 'Unggah Konten';
  cancelBtn.hidden = true;
  if (clearAlert) formAlert.hidden = true;
}

/// [MODUL 6 - LOADING] hapus konten: klik pertama minta konfirmasi, klik kedua baru DELETE line 235 - 260
async function deleteMedia(media, button) {
  if (button.dataset.confirm !== 'yes') {
    button.dataset.confirm = 'yes';
    button.textContent = 'Yakin hapus?';
    setTimeout(() => {
      button.dataset.confirm = '';
      if (!button.disabled) button.textContent = 'Hapus';
    }, 4000);
    return;
  }
  setButtonLoading(button, true, 'Menghapus...');
  try {
    const result = await apiRequest(`/studio/media/${media.id}`, { method: 'DELETE' });
    if (result.ok) {
      showAlert(formAlert, 'success', result.data.message);
      if (editingId === media.id) resetForm(false);
      loadMyContent();
    } else {
      showAlert(formAlert, 'error', errorMessage(result));
      setButtonLoading(button, false);
    }
  } catch (error) {
    showAlert(formAlert, 'error', error.message);
    setButtonLoading(button, false);
  }
}

// Pratinjau gambar sebelum diunggah (file lokal) atau cover lama saat edit
function showPreview(src) {
  coverPreview.replaceChildren();
  if (!src) {
    coverPreview.append(el('span', 'preview-empty', 'Belum ada cover'));
    return;
  }
  const img = document.createElement('img');
  img.src = src;
  img.alt = 'Pratinjau cover';
  coverPreview.append(img);
}

coverInput.addEventListener('change', () => {
  const file = coverInput.files[0];
  showPreview(file ? URL.createObjectURL(file) : null);
});
cancelBtn.addEventListener('click', () => resetForm());

async function init() {
  renderNav('studio');
  if (CONFIG_ERROR) return showPageMessages();
  await refreshUser();
  showPageMessages();
  renderNav('studio');
  if (await checkAccess()) {
    resetForm();
    loadMyContent();
  }
}

init();
