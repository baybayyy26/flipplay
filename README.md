# FlipPlay — Modul 2 (JavaScript & API Publik)

> *Watch. Read. Find your vibe.*

Lanjutan landing page Modul 1 dengan JavaScript: manipulasi DOM, event handler, dan halaman **The Vibe Grid** yang mengambil katalog anime dari API publik menggunakan `fetch` lengkap dengan loading dan error state.

## Menjalankan

```bash
npm install
npm run build   # membuat src/output.css dari Tailwind
npm start       # http://127.0.0.1:5173
```

## Struktur

| File | Fungsi |
| --- | --- |
| `src/index.html`, `src/landing.js` | Landing page dan menu responsif |
| `src/vibe.html`, `src/vibe.js` | The Vibe Grid: mengambil dan menampilkan data anime |
| `src/main.css` → `src/output.css` | Sumber dan hasil build Tailwind CSS |
| `server.cjs` | Server statis sederhana untuk menjalankan halaman |
