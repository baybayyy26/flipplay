// =====================================================================
// [MODUL 6 - JWT] Penyimpanan sesi login di localStorage
// =====================================================================
// token -> dipakai di header Authorization: Bearer <token>
// user  -> data profil (id, username, role) untuk menyesuaikan tampilan
// Catatan keamanan: localStorage bisa dibaca JavaScript mana pun di halaman,
// jadi SEMUA data dari API ditampilkan dengan textContent (bukan innerHTML) supaya aman dari XSS.

const TOKEN_KEY = 'flipplay_token';
const USER_KEY = 'flipplay_user';

/// [MODUL 6 - JWT] simpan token + user setelah login berhasil
export function saveSession(token, user) {
  localStorage.setItem(TOKEN_KEY, token);
  localStorage.setItem(USER_KEY, JSON.stringify(user));
}

export function saveUser(user) {
  localStorage.setItem(USER_KEY, JSON.stringify(user));
}

export function getToken() {
  return localStorage.getItem(TOKEN_KEY);
}

export function getUser() {
  try {
    return JSON.parse(localStorage.getItem(USER_KEY));
  } catch {
    return null;
  }
}

/// [MODUL 6 - JWT] hapus token dari browser (dipanggil saat logout / token ditolak server)
export function clearSession() {
  localStorage.removeItem(TOKEN_KEY);
  localStorage.removeItem(USER_KEY);
}

export function isLoggedIn() {
  return Boolean(getToken());
}

/// [MODUL 6 - ROLE] cek role dari data user yang login
export function isCreator() {
  return getUser()?.role === 'creator';
}

// Pesan singkat yang dibawa ke halaman berikutnya (misalnya "Berhasil logout")
export function setFlash(type, message) {
  sessionStorage.setItem('flipplay_flash', JSON.stringify({ type, message }));
}

export function takeFlash() {
  const raw = sessionStorage.getItem('flipplay_flash');
  sessionStorage.removeItem('flipplay_flash');
  try {
    return raw ? JSON.parse(raw) : null;
  } catch {
    return null;
  }
}
