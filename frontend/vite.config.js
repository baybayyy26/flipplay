/// UAP: Tambahan pendaftaran halaman quiz.html ke Vite (cari komentar [UAP])
/// Pendukung Teknis 4 (halaman kuis ikut dibangun frontend)
import { resolve } from 'node:path';
import { defineConfig } from 'vite';

// [MODUL 6 - BASE URL] Vite dipakai sebagai dev server + pembaca .env (VITE_API_BASE_URL).
// Ada 4 halaman HTML, jadi semuanya didaftarkan sebagai "input" untuk build.
export default defineConfig({
  server: {
    port: 5173,
    strictPort: true, // kalau 5173 dipakai program lain -> error jelas, bukan pindah port diam-diam (CORS hanya izinkan 5173)
  },
  build: {
    rollupOptions: {
      input: {
        main: resolve(__dirname, 'index.html'),
        login: resolve(__dirname, 'login.html'),
        register: resolve(__dirname, 'register.html'),
        studio: resolve(__dirname, 'studio.html'),
        quiz: resolve(__dirname, 'quiz.html'), /// [UAP] halaman kuis tebak judul
      },
    },
  },
});
