// =====================================================================
// [MODUL 6 - FETCH] Satu fungsi untuk SEMUA request ke API FlipPlay (fetch + async/await dari Modul 2)
// =====================================================================
// - alamat selalu dari API_BASE_URL (config.js)
// - token otomatis ditempel ke header Authorization kalau user sedang login
// - FormData (upload file) dikirim apa adanya: Content-Type TIDAK ditulis manual
// - hasil selalu { ok, status, data } supaya halaman bisa menangani 201/401/403/422 dengan mudah

import { API_BASE_URL } from './config.js';
import { clearSession, getToken } from './session.js';

export class NetworkError extends Error {}

/// [MODUL 6 - JWT] request + lampirkan token ke route yang diproteksi
export async function apiRequest(path, { method = 'GET', body, auth = true } = {}) {
  const headers = { Accept: 'application/json' };
  const token = getToken();

  /// [MODUL 6 - JWT] lampirkan token: Authorization: Bearer <token>
  if (auth && token) {
    headers.Authorization = `Bearer ${token}`;
  }

  let payload = body;
  if (body && !(body instanceof FormData)) {
    headers['Content-Type'] = 'application/json';
    payload = JSON.stringify(body);
  }

  let response;
  try {
    response = await fetch(`${API_BASE_URL}${path}`, { method, headers, body: payload });
  } catch {
    /// [MODUL 6 - ERROR] fetch gagal total: server mati, alamat salah, atau diblokir CORS
    throw new NetworkError(
      `Tidak bisa terhubung ke API (${API_BASE_URL}). Pastikan "php artisan serve" berjalan dan CORS mengizinkan alamat frontend ini.`
    );
  }

  let data = null;
  try {
    data = await response.json();
  } catch {
    data = null;
  }

  // Token kita ditolak server (kedaluwarsa / sudah logout) -> bersihkan sesi lokal
  if (response.status === 401 && auth && token) {
    clearSession();
  }

  return { ok: response.ok, status: response.status, data };
}

// Ubah hasil gagal menjadi satu kalimat yang bisa ditampilkan
export function errorMessage(result) {
  if (result.data?.message) return `${result.data.message} (${result.status})`;
  return `Permintaan gagal dengan status ${result.status}`;
}
