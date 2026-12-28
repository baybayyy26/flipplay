# FlipPlay — Modul 3 (PHP OOP)

> *Watch. Read. Find your vibe.*

Prototipe backend FlipPlay yang berjalan di terminal, menerapkan konsep OOP PHP: class, inheritance, encapsulation, dan namespace.

## Menjalankan

```bash
php index.php
```

## Struktur

| File | Fungsi |
| --- | --- |
| `src/Models/Media.php` | Class induk untuk semua konten |
| `src/Models/Anime.php`, `Drama.php`, `Manga.php`, `LightNovel.php` | Turunan `Media` per tipe konten |
| `src/Models/User.php` | Pengguna beserta Vibe List-nya |
| `src/Services/VibeGrid.php` | Kumpulan media: tambah, cari judul, dan tampilkan detail |
| `index.php` | Skenario simulasi yang dijalankan di terminal |
