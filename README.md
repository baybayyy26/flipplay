# FlipPlay

> *Watch. Read. Find your vibe.*

FlipPlay adalah platform katalog **anime, drama, manga, dan light novel**. Pengunjung bisa menjelajahi katalog, pengguna yang login bisa menyimpan konten favorit ke **My Vibe List** dan bermain **Kuis Tebak Judul**, dan akun **creator** bisa mengunggah konten baru beserta cover lewat **Creator Studio**.

Proyek ini dikembangkan bertahap selama Praktikum Pemrograman Web Universitas Muhammadiyah Malang, dari halaman statis hingga aplikasi web yang menghubungkan frontend JavaScript dengan REST API Laravel.

**Pengembang:** Aditiya Al Bayhaqy (202410370110502)

## Daftar fitur

| Fitur | Keterangan |
| --- | --- |
| Katalog konten | Daftar anime, drama, manga, dan light novel dari database, terbaru di atas, dengan filter tipe |
| Register & login | Akun baru otomatis ber-role `user`. Login menghasilkan token JWT |
| Token JWT | Disimpan di `localStorage`, dikirim sebagai `Authorization: Bearer <token>` ke route yang diproteksi, dan di-blacklist saat logout |
| My Vibe List | Pengguna yang login dapat menambah dan menghapus konten dari daftar pribadinya |
| UI berbasis role | Menu **Creator Studio** hanya muncul untuk role `creator`. Tamu ditolak 401, role `user` ditolak 403 oleh server |
| Creator Studio | Creator dapat menambah, mengubah, dan menghapus konten miliknya sendiri |
| Upload cover | Cover dikirim dengan `FormData`, divalidasi (jpg/jpeg/png/webp, maks 2 MB), dan ditampilkan dari `cover_url` |
| Loading & error | Setiap request menampilkan status loading. Error jaringan, 401, 403, 409, dan 422 (per field) ditampilkan di halaman |
| Base URL terpusat | Alamat API diatur lewat `VITE_API_BASE_URL` di `frontend/.env` |
| Kuis Tebak Judul (UAP) | Pengguna yang login menebak judul media dari sinopsisnya (4 pilihan acak). Benar/salah dinilai backend, satu soal hanya bisa dijawab sekali, dan skor dihitung per akun |

## Riwayat pengembangan

Setiap tahap modul tersimpan sebagai commit dan tag Git (`modul-1` sampai `modul-6`), sehingga progres dapat dilihat lewat tab **Commits** atau **Tags** di GitHub.

| Tag | Tahap | Isi |
| --- | --- | --- |
| `modul-1` | Landing page | Landing page FlipPlay dengan HTML semantik dan Tailwind CSS v4 yang responsif |
| `modul-2` | JavaScript & API publik | Interaksi DOM, event handler, dan halaman The Vibe Grid yang mengambil data dari API publik dengan `fetch` |
| `modul-3` | PHP OOP | Prototipe backend di terminal: class `Media` dan turunannya, `User`, dan `VibeGrid` |
| `modul-4` | REST API Laravel | Migrasi ke Laravel 12 + MySQL: CRUD media, relasi `belongsToMany` (Vibe List), validasi Form Request, API Resource |
| `modul-5` | Autentikasi & otorisasi | JWT (`tymon/jwt-auth`), middleware role, Creator Studio, upload cover, CORS |
| `modul-6` | Integrasi frontend | Frontend JavaScript (Vite) yang terhubung ke API: login, role UI, upload, loading/error, base URL dari `.env` |

Komentar di kode diberi penanda `/// [MODUL X - TOPIK]` untuk menunjukkan konsep modul yang diterapkan pada baris tersebut.

## Teknologi

- **Backend:** Laravel 12, PHP 8.2+, MySQL, `tymon/jwt-auth` (JWT), Laravel Storage (disk `public`)
- **Frontend:** HTML, CSS, JavaScript murni (ES Modules) dengan **Vite** sebagai dev server dan pembaca `.env`
- **Testing:** Postman (`postman/FlipPlay-Modul6.postman_collection.json` dan `postman/FlipPlay-Kuis-Tebak-Judul.postman_collection.json`)

## Instalasi

Prasyarat: PHP 8.2+ (extension `zip`, `openssl`, `sodium`, `fileinfo`), Composer, MySQL (misalnya Laragon), dan Node.js 18+.

### 1. Backend (folder root)

```bash
composer install
cp .env.example .env            # Windows CMD: copy .env.example .env
php artisan key:generate
php artisan jwt:secret
php artisan migrate:fresh --seed   # buat database flipplay_modul6 -> jawab "yes"
php artisan storage:link
```

### 2. Frontend (folder `frontend/`)

```bash
cd frontend
npm install
cp .env.example .env            # Windows CMD: copy .env.example .env
```

## Menjalankan

Gunakan dua terminal:

| Terminal | Perintah | Alamat |
| --- | --- | --- |
| 1 — backend | `php artisan serve` | http://127.0.0.1:8000 |
| 2 — frontend | `cd frontend` lalu `npm run dev` | http://localhost:5173 |

Buka **http://localhost:5173** di browser.

Akun seeder (password semua: `password`):

| username | email | role |
| --- | --- | --- |
| baybay | baybay@flipplay.test | creator (pemilik media 1–7) |
| vibetester | tester@flipplay.test | user |
| studiolain | studio@flipplay.test | creator (untuk uji "konten milik creator lain" → 403) |

## Struktur folder

```
flipplay-modul6/
├── app/
│   ├── Http/Controllers/     AuthController, MediaController, StudioMediaController, UserController, QuizController
│   ├── Http/Middleware/      RoleMiddleware (role:creator -> 403)
│   ├── Http/Requests/        validasi (Register, Login, Media, StudioMedia, AddToVibeList, AnswerQuiz)
│   ├── Http/Resources/       format JSON (MediaResource berisi cover_url, QuizQuestion/QuizResult untuk kuis)
│   └── Models/               User (JWTSubject, role), Media, QuizQuestion
├── config/cors.php           izin origin frontend (FRONTEND_URL)
├── database/                 migration + seeder (3 user, 7 media bersinopsis)
├── routes/api.php            daftar endpoint: public / auth:api / role:creator
├── postman/                  koleksi Postman + file contoh upload
└── frontend/
    ├── index.html            Beranda: katalog + My Vibe List
    ├── login.html            halaman login
    ├── register.html         halaman register
    ├── studio.html           Creator Studio (khusus creator)
    ├── quiz.html             Kuis Tebak Judul (wajib login)
    ├── .env.example          VITE_API_BASE_URL
    └── src/
        ├── config.js         membaca VITE_API_BASE_URL (satu-satunya sumber alamat API)
        ├── api.js            apiRequest(): fetch + token Bearer + FormData
        ├── session.js        simpan/hapus token & user di localStorage
        ├── nav.js            menu sesuai role, cek token ke /api/me, logout
        ├── ui.js             loading, pesan, error 422 per field
        └── pages/            script per halaman (home, login, register, studio, quiz)
```

## Cara menggunakan fitur

Jalankan aplikasi terlebih dahulu (lihat bagian **Menjalankan**), lalu buka **http://localhost:5173**.

### Sebagai pengunjung (tanpa login)
1. Buka **Beranda** untuk melihat katalog. Konten terbaru tampil paling atas.
2. Klik tombol tipe (**Semua**, **Anime**, **Drama**, **Manga**, **Light Novel**) untuk memfilter katalog.

### Daftar dan masuk
1. Klik **Daftar**, isi nama, username, email, dan password, lalu kirim. Akun baru ber-role `user` dan langsung login.
2. Untuk akun yang sudah ada, klik **Masuk** lalu isi email dan password, atau pilih salah satu akun contoh di halaman login.
3. Setelah login, navbar menampilkan `@username` beserta badge role.

### My Vibe List (role `user` atau `creator`)
1. Di Beranda, klik **+ Vibe List** pada kartu konten. Konten masuk ke bagian **My Vibe List**.
2. Menambahkan konten yang sama dua kali akan ditolak dengan pesan 409.
3. Klik **Hapus** pada item My Vibe List untuk mengeluarkannya.

### Creator Studio (khusus role `creator`)
1. Login sebagai creator (misalnya `baybay@flipplay.test`), lalu klik **Creator Studio** di navbar.
2. **Tambah konten:** isi judul, tipe, dan data lainnya, pilih file cover (opsional), lalu klik **Unggah Konten**. Konten baru langsung tampil di Beranda.
3. **Ubah konten:** klik **Edit** pada daftar konten, ubah data atau ganti cover, lalu klik **Simpan Perubahan**. Klik **Batal edit** untuk membatalkan.
4. **Hapus konten:** klik **Hapus**, lalu klik sekali lagi pada **Yakin hapus?**. File cover ikut terhapus.
5. Creator hanya dapat mengelola konten miliknya sendiri.

### Kuis Tebak Judul (role `user` atau `creator`)
1. Login, lalu klik **Kuis** di navbar. Satu soal langsung diambil: sinopsis + 4 pilihan judul, tanpa cover.
2. Klik salah satu judul. Backend menilai jawabanmu: jawaban benar ditandai hijau, jawabanmu merah jika salah, lalu judul yang benar beserta cover ditampilkan.
3. Skor di kanan atas = jumlah soal yang dijawab benar oleh akunmu.
4. Klik **Ambil Soal Baru** untuk soal berikutnya. Soal baru boleh diambil walau soal sebelumnya belum dijawab.
5. Satu soal hanya bisa dijawab sekali. Jawaban kedua ditolak dengan pesan 409.

### Logout
Klik **Logout** di navbar. Token di-blacklist oleh server dan dihapus dari browser.

## Alur autentikasi (JWT)

1. **Login**: `login.html` mengirim `email` + `password` ke `POST /api/auth/login`. Jika benar, API membalas `token` (JWT, berlaku 60 menit sesuai `JWT_TTL`) beserta data `user` (termasuk `role`).
2. **Simpan**: token dan user disimpan di `localStorage` (`flipplay_token`, `flipplay_user`) oleh `frontend/src/session.js`.
3. **Kirim**: setiap request ke route yang diproteksi otomatis membawa header `Authorization: Bearer <token>` (`frontend/src/api.js`). Saat halaman dibuka, frontend mengecek token ke `GET /api/me`.
4. **Logout**: frontend memanggil `POST /api/auth/logout` (token dimasukkan ke blacklist server), lalu menghapus token dari `localStorage`.

Jika token kedaluwarsa atau sudah di-logout, server membalas 401 dan frontend menghapus sesi lalu meminta login ulang.

## Dokumentasi endpoint API

Base URL: `http://127.0.0.1:8000/api`. Kolom **Auth** = perlu header `Authorization: Bearer <token>`. Kolom **Role** = role yang diizinkan.

| Method | Endpoint | Auth | Role | Deskripsi |
| --- | --- | --- | --- | --- |
| POST | `/auth/register` | Tidak | – | Daftar akun baru (`name`, `username`, `email`, `password`). Role default `user`. 201 / 422 |
| POST | `/auth/login` | Tidak | – | Login dengan `email` + `password`, mengembalikan token JWT. 200 / 401 / 422 |
| POST | `/auth/logout` | Ya (Bearer) | user, creator | Memasukkan token ke blacklist. 200 / 401 |
| GET | `/me` | Ya (Bearer) | user, creator | Profil pemilik token (id, username, email, role). 200 / 401 |
| GET | `/media` | Tidak | – | Katalog (paginate 10). Query: `search`, `type` (`anime`/`drama`/`manga`/`light_novel`), `sort=latest` (terbaru dulu) |
| GET | `/media/{id}` | Tidak | – | Detail media, termasuk `cover_url` dan `owner`. 200 / 404 |
| GET | `/users` | Tidak | – | Daftar user beserta jumlah Vibe List |
| GET | `/users/{id}` | Tidak | – | Profil user + Vibe List-nya. 200 / 404 |
| GET | `/users/{id}/vibe-list` | Tidak | – | Isi Vibe List seorang user |
| POST | `/users/{id}/vibe-list` | Ya (Bearer) | user, creator (hanya milik sendiri) | Tambah media ke Vibe List, body `{ "media_id": 1 }`. 201 / 401 / 403 / 409 / 422 |
| DELETE | `/users/{id}/vibe-list/{mediaId}` | Ya (Bearer) | user, creator (hanya milik sendiri) | Hapus media dari Vibe List. 200 / 401 / 403 / 404 |
| GET | `/studio/media` | Ya (Bearer) | creator | Daftar konten milik creator yang login. 200 / 401 / 403 |
| POST | `/studio/media` | Ya (Bearer) | creator | Tambah konten + upload `cover` (form-data, jpg/jpeg/png/webp, maks 2 MB). 201 / 401 / 403 / 422 |
| GET | `/studio/media/{id}` | Ya (Bearer) | creator (pemilik) | Detail konten milik sendiri. 200 / 401 / 403 / 404 |
| PATCH | `/studio/media/{id}` | Ya (Bearer) | creator (pemilik) | Ubah konten. Untuk ganti cover kirim **POST** + field `_method=PATCH` (form-data). 200 / 401 / 403 / 404 / 422 |
| DELETE | `/studio/media/{id}` | Ya (Bearer) | creator (pemilik) | Hapus konten beserta file cover. 200 / 401 / 403 / 404 |
| POST | `/quiz/questions` | Ya (Bearer) | user, creator | Ambil soal baru: `synopsis` + 4 `options` (`id`, `title`) dengan urutan acak, tanpa jawaban benar dan tanpa cover. 201 / 401 / 422 (katalog kurang dari 4 media) |
| POST | `/quiz/questions/{id}/answer` | Ya (Bearer) | user, creator (hanya soal milik sendiri) | Jawab soal, body `{ "media_id": 3 }`. Respons berisi `is_correct`, `your_answer`, dan `correct_answer`. ID di luar 4 pilihan dihitung salah. 200 / 401 / 403 / 404 / 409 (sudah dijawab) / 422 (ID tidak ada di katalog) |
| GET | `/quiz/score` | Ya (Bearer) | user, creator | Skor milik user yang login: `score` (jumlah jawaban benar), `answered`, `total`. 200 / 401 |

File cover yang diunggah bisa dibuka langsung lewat `cover_url`, misalnya `http://127.0.0.1:8000/storage/covers/<nama-file>.png`. Alamat ini memerlukan `php artisan storage:link`.

### Arti kode status

| Kode | Arti | Contoh |
| --- | --- | --- |
| 200 OK | Permintaan berhasil | Login, ambil katalog, ubah konten |
| 201 Created | Data baru berhasil dibuat | Register, tambah Vibe List, upload konten |
| 401 Unauthorized | Belum login: token tidak dikirim, salah, kedaluwarsa, atau sudah di-logout | `GET /me` tanpa token, password salah saat login |
| 403 Forbidden | Sudah login tetapi tidak berhak | Role `user` membuka Creator Studio, mengubah konten milik creator lain |
| 404 Not Found | Data tidak ditemukan | `GET /media/999` |
| 409 Conflict | Data sudah ada | Menambahkan media yang sama ke Vibe List dua kali, menjawab soal kuis yang sudah dijawab |
| 422 Unprocessable Content | Input tidak lolos validasi; pesan per field ada di `errors` | Field wajib kosong, cover bukan gambar atau lebih dari 2 MB |

## Testing dengan Postman

1. Impor `postman/FlipPlay-Modul6.postman_collection.json` (37 request, 6 folder).
2. Jalankan `php artisan migrate:fresh --seed` dan `php artisan serve`.
3. Arahkan **Settings → General → Working directory** ke folder `postman/` proyek ini, supaya file contoh upload ditemukan.
4. Klik **Run collection**. Token login otomatis tersimpan ke variable collection.

Pengujian fitur UAP (Kuis Tebak Judul):

1. Impor `postman/FlipPlay-Kuis-Tebak-Judul.postman_collection.json` (16 request, 3 folder).
2. Jalankan folder **A. Login dulu** lalu folder **B. Endpoint & aturan bisnis** (14 request, 26 tes otomatis).
3. Folder **C** membuktikan jawaban benar: jalankan 13a, lihat kolom `media_id` baris terakhir tabel `quiz_questions`, isi variable `correct_id`, lalu jalankan 13b.

## Troubleshooting

| Masalah | Penyebab dan solusi |
| --- | --- |
| Halaman menampilkan "Tidak bisa terhubung ke API" | `php artisan serve` belum berjalan, atau `VITE_API_BASE_URL` di `frontend/.env` salah. Jalankan backend lalu klik **Coba lagi** |
| Muncul pesan "VITE_API_BASE_URL belum diatur" | File `frontend/.env` belum dibuat. Salin dari `frontend/.env.example`, lalu jalankan ulang `npm run dev` |
| Perubahan `frontend/.env` tidak berpengaruh | Vite hanya membaca `.env` saat dijalankan. Hentikan (Ctrl+C) lalu jalankan ulang `npm run dev` |
| Error CORS di Console browser | Alamat frontend belum diizinkan. Pastikan `FRONTEND_URL` di `.env` backend berisi alamat frontend (misalnya `http://localhost:5173`), lalu jalankan `php artisan config:clear` dan restart `php artisan serve` |
| Port 8000 sudah dipakai aplikasi lain | Matikan aplikasi tersebut, atau jalankan `php artisan serve --port=8001` dan ubah `VITE_API_BASE_URL` menjadi `http://127.0.0.1:8001/api` |
| Tiba-tiba diminta login ulang / logout membalas 401 | Token JWT berlaku 60 menit (`JWT_TTL=60`). Login ulang untuk mendapatkan token baru |
| Gambar cover tidak tampil (404) | Jalankan `php artisan storage:link` |

## Pengembangan UAP

### Development Challenge: Kuis Tebak Judul (Quiz: Media Title Guessing)

Fitur **Kuis Tebak Judul** membantu pengguna mengenal isi katalog FlipPlay dengan menebak judul media dari sinopsisnya.

| Kebutuhan | Implementasi |
| --- | --- |
| Ambil soal | `POST /api/quiz/questions`: backend memilih acak satu media bersinopsis sebagai jawaban benar, menambah 3 judul lain yang berbeda, lalu mengacak urutan 4 pilihan. Respons hanya berisi sinopsis dan pilihan judul (tanpa jawaban benar dan tanpa cover). Soal baru boleh diambil walau soal sebelumnya belum dijawab |
| Jawab soal | `POST /api/quiz/questions/{id}/answer` dengan `media_id`. Benar/salah ditentukan backend dengan membandingkan ke jawaban yang tersimpan. Judul yang benar baru dikirim setelah dijawab |
| Lihat skor | `GET /api/quiz/score`: jumlah soal yang dijawab benar oleh user yang login |
| Aturan akses | Semua endpoint wajib login (user id diambil dari token). Menjawab soal milik user lain ditolak 403, menjawab soal yang sama dua kali ditolak 409, `media_id` yang tidak ada di katalog ditolak 422, dan `media_id` di luar 4 pilihan dihitung salah |

**Perubahan database**

- Kolom baru `media.synopsis` (migration `2026_12_29_160000_add_synopsis_to_media_table`). Seeder mengisi sinopsis 7 media tanpa menyebut judulnya.
- Tabel baru `quiz_questions` (migration `2026_12_29_160100_create_quiz_questions_table`): `id`, `user_id` (relasi ke `users`), `media_id` (jawaban benar, relasi ke `media`), `option_ids` (4 pilihan dalam urutan acak), `answer_media_id` (jawaban user), `is_correct` (hasil), `created_at`, `updated_at`.

**File yang ditambahkan / diubah**

- Backend: `QuizController`, `AnswerQuizRequest`, `QuizQuestionResource`, `QuizResultResource`, model `QuizQuestion`, relasi `User::quizQuestions()`, kolom `synopsis` di `Media`, 3 route di grup `auth:api` pada `routes/api.php`.
- Frontend: halaman `quiz.html` + `src/pages/quiz.js`, menu **Kuis** di `src/nav.js`, entry `quiz` di `vite.config.js`, dan style kuis di `src/style.css`.
- Pengujian: `postman/FlipPlay-Kuis-Tebak-Judul.postman_collection.json`.

Setelah menarik perubahan ini, jalankan `php artisan migrate:fresh --seed` supaya kolom sinopsis terisi.

**Bagian yang belum selesai / kendala**

- Seluruh kebutuhan fitur, aturan bisnis, dan kebutuhan teknis challenge sudah berjalan, tidak ada kendala yang tersisa.
- Batas waktu, leaderboard, tingkat kesulitan, dan riwayat soal tidak dibuat karena memang tidak diwajibkan oleh challenge.
- Form Creator Studio belum memiliki input sinopsis, sehingga konten baru buatan creator belum bisa menjadi jawaban kuis (tetap bisa muncul sebagai pilihan pengecoh). Sinopsis saat ini diisi lewat seeder.
