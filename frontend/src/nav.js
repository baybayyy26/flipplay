/// UAP: Tambahan menu Kuis untuk user yang sudah login (cari komentar [UAP])
/// Pendukung Teknis 4 (fitur kuis bisa dibuka dari frontend)
// =====================================================================
// [MODUL 6 - ROLE] Navigasi yang menyesuaikan status login & role
// =====================================================================
// - belum login      : Beranda, Masuk, Daftar
// - role "user"      : Beranda, nama user, Logout            (TANPA Creator Studio)
// - role "creator"   : Beranda, Creator Studio, nama user, Logout

import { apiRequest, NetworkError } from './api.js';
import { CONFIG_ERROR } from './config.js';
import { clearSession, getToken, getUser, isCreator, saveUser, setFlash, takeFlash } from './session.js';
import { el, setButtonLoading, showAlert } from './ui.js';

/// [MODUL 6 - JWT] cek token ke GET /api/me saat halaman dibuka (token masih berlaku? role terbaru?)
export async function refreshUser() {
  if (!getToken()) return null;
  try {
    const result = await apiRequest('/me');
    if (result.ok) {
      saveUser(result.data.user);
      return result.data.user;
    }
    if (result.status === 401) {
      setFlash('error', 'Sesi login berakhir. Silakan login lagi.');
    }
    return null; // 401 -> sesi sudah dibersihkan di api.js
  } catch (error) {
    if (error instanceof NetworkError) return getUser(); // server mati: pakai data lama, halaman tetap tampil
    throw error;
  }
}

/// [MODUL 6 - ROLE] menu Creator Studio HANYA dibuat untuk role creator
export function renderNav(activePage) {
  const nav = document.getElementById('nav');
  nav.replaceChildren();

  const link = (href, label, page) => {
    const a = el('a', `nav-link${activePage === page ? ' is-active' : ''}`, label);
    a.href = href;
    return a;
  };

  nav.append(link('/index.html', 'Beranda', 'home'));

  const user = getUser();
  if (!user) {
    nav.append(link('/login.html', 'Masuk', 'login'));
    const register = link('/register.html', 'Daftar', 'register');
    register.classList.add('nav-cta');
    nav.append(register);
    return;
  }

  if (isCreator()) {
    nav.append(link('/studio.html', 'Creator Studio', 'studio'));
  }

  /// [UAP - KUIS] menu Kuis untuk semua user yang sudah login
  nav.append(link('/quiz.html', 'Kuis', 'quiz'));

  const chip = el('span', 'user-chip');
  chip.append(el('span', 'user-name', `@${user.username}`), el('span', `role-badge role-${user.role}`, user.role));
  nav.append(chip);

  const logoutBtn = el('button', 'btn btn-small btn-ghost', 'Logout');
  logoutBtn.type = 'button';
  logoutBtn.id = 'logout-btn';
  logoutBtn.addEventListener('click', () => logout(logoutBtn));
  nav.append(logoutBtn);
}

/// [MODUL 6 - JWT] logout: panggil POST /api/auth/logout (token di-blacklist server) LALU hapus token lokal
export async function logout(button) {
  setButtonLoading(button, true, 'Keluar...');
  let message = 'Berhasil logout. Token lama sudah tidak berlaku.';
  try {
    const result = await apiRequest('/auth/logout', { method: 'POST' });
    if (!result.ok && result.status !== 401) {
      message = `Logout di server gagal (${result.status}), token lokal tetap dihapus.`;
    }
  } catch {
    message = 'Server tidak bisa dihubungi, token lokal tetap dihapus.';
  }
  clearSession(); // hapus token di sisi klien SETELAH memanggil endpoint logout
  setFlash('success', message);
  window.location.href = '/index.html';
}

// Pesan flash + error konfigurasi ditampilkan di bagian atas halaman
export function showPageMessages() {
  const box = document.getElementById('page-alert');
  if (!box) return;
  if (CONFIG_ERROR) {
    showAlert(box, 'error', CONFIG_ERROR);
    return;
  }
  const flash = takeFlash();
  if (flash) showAlert(box, flash.type, flash.message);
}
