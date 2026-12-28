# FlipPlay — Modul 1 (Landing Page)

> *Watch. Read. Find your vibe.*

Landing page FlipPlay yang dibangun dengan **HTML semantik** dan **Tailwind CSS v4**, responsif untuk desktop, tablet, dan mobile. Struktur halaman: navbar, hero section, content section, contact form, dan footer.

## Menjalankan

```bash
npm install
npx @tailwindcss/cli -i ./src/input.css -o ./src/output.css --watch
```

Buka `src/index.html` di browser (misalnya dengan ekstensi Live Server).

## Struktur

| File | Fungsi |
| --- | --- |
| `src/index.html` | Landing page dengan elemen semantik (`header`, `nav`, `main`, `section`, `footer`) |
| `src/input.css` → `src/output.css` | Sumber dan hasil build Tailwind CSS |
| `src/scrip.js` | Toggle menu navigasi pada layar kecil |
