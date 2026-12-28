// =====================================================================
// [MODUL 6 - BASE URL] Konfigurasi terpusat dari environment variable
// =====================================================================
// Nilainya diisi di frontend/.env  ->  VITE_API_BASE_URL=http://127.0.0.1:8000/api
// Vite membaca .env saat "npm run dev" dan menaruhnya di import.meta.env.
// Semua file lain hanya meng-import API_BASE_URL dari sini, tidak menulis alamat sendiri.
// Kalau API di-deploy, cukup ganti nilai di .env (tanpa menyentuh kode JavaScript).

/// [MODUL 6 - BASE URL] satu-satunya sumber alamat API line 10
export const API_BASE_URL = (import.meta.env.VITE_API_BASE_URL || '').replace(/\/+$/, '');

// Dipakai halaman untuk menampilkan pesan jelas kalau .env lupa dibuat
export const CONFIG_ERROR = API_BASE_URL
  ? null
  : 'VITE_API_BASE_URL belum diatur. Salin frontend/.env.example menjadi frontend/.env, lalu jalankan ulang "npm run dev".';
