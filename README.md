# FlipPlay API — Modul 5 (JWT, Middleware, Role & File Storage)

> *Watch. Read. Find your vibe.*

Lanjutan FlipPlay API Modul 4 (Laravel 12 REST API). Fitur baru di Modul 5:

| Fitur | Implementasi |
| --- | --- |
| Autentikasi JWT | `tymon/jwt-auth`, guard `api` driver `jwt`, endpoint register / login / logout / me |
| Middleware | `auth:api` (wajib token → 401) dan `role:creator` (`RoleMiddleware` → 403) |
| Public & protected route | Katalog & profil = public; `/me`, logout, vibe list, Creator Studio = protected |
| Role | `user` (penonton) dan `creator` (pengunggah konten) di kolom `users.role` |
| Creator Studio | CRUD konten khusus creator di `/api/studio/media`, creator hanya bisa mengubah kontennya sendiri |
| File upload | Cover gambar (`jpg/jpeg/png/webp`, maks 2 MB) disimpan di disk `public`, dibuka lewat `cover_url` |
| CORS | `config/cors.php`, origin frontend diatur lewat `FRONTEND_URL` di `.env` |

## Requirement

- PHP 8.2+ (extension `zip`, `openssl`, `sodium`, `fileinfo` aktif), Composer
- MySQL (Laragon / XAMPP)

## Setup

```bash
composer install
composer require tymon/jwt-auth
cp .env.example .env          # Windows CMD: copy .env.example .env
php artisan key:generate
php artisan jwt:secret         # mengisi JWT_SECRET di .env
php artisan migrate:fresh --seed   # buat database flipplay_modul5 -> jawab "yes"
php artisan storage:link       # public/storage -> storage/app/public
php artisan route:list --path=api
php artisan serve
```

Akun seeder (password semua: `password`):

| id | username | email | role |
| --- | --- | --- | --- |
| 1 | baybay | baybay@flipplay.test | creator (pemilik media 1–7) |
| 2 | vibetester | tester@flipplay.test | user |
| 3 | studiolain | studio@flipplay.test | creator (untuk tes konten milik creator lain → 403) |

## Endpoint

Base URL: `http://127.0.0.1:8000/api`. Route protected memakai header `Authorization: Bearer <token>`.

| Akses | Method | Endpoint | Keterangan | Status |
| --- | --- | --- | --- | --- |
| Public | POST | `/auth/register` | Daftar akun (`role` opsional: `user`/`creator`, default `user`) | 201 / 422 |
| Public | POST | `/auth/login` | Login, dapat token JWT | 200 / 401 / 422 |
| Token | POST | `/auth/logout` | Token masuk blacklist | 200 / 401 |
| Token | GET | `/me` | Profil pemilik token | 200 / 401 |
| Public | GET | `/media` | Katalog (paginate 10), `?search=`, `?type=` | 200 |
| Public | GET | `/media/{id}` | Detail media + `cover_url` + `owner` | 200 / 404 |
| Public | GET | `/users`, `/users/{id}`, `/users/{id}/vibe-list` | Profil & vibe list | 200 / 404 |
| Token | POST | `/users/{id}/vibe-list` | Tambah ke vibe list **sendiri**, body `{ "media_id": 1 }` | 201 / 401 / 403 / 409 / 422 |
| Token | DELETE | `/users/{id}/vibe-list/{mediaId}` | Hapus dari vibe list **sendiri** | 200 / 401 / 403 / 404 |
| Creator | GET | `/studio/media` | Konten milik creator yang login | 200 / 401 / 403 |
| Creator | POST | `/studio/media` | Tambah konten + upload `cover` (form-data) | 201 / 401 / 403 / 422 |
| Creator | GET | `/studio/media/{id}` | Detail konten sendiri | 200 / 403 / 404 |
| Creator | PATCH | `/studio/media/{id}` | Ubah konten. Ganti cover: kirim **POST** + `_method=PATCH` (form-data) | 200 / 403 / 404 / 422 |
| Creator | DELETE | `/studio/media/{id}` | Hapus konten + file cover | 200 / 403 / 404 |

Body form-data `POST /studio/media`:

| Key | Type | Contoh |
| --- | --- | --- |
| `title` | Text | Solo Leveling |
| `type` | Text | `anime` / `drama` / `manga` / `light_novel` |
| `genres[]` | Text | Action (ulangi key untuk genre lain) |
| `release_year` | Text | 2024 |
| `rating`, `creator`, `total_units` | Text | opsional |
| `cover` | File | gambar jpg/jpeg/png/webp, maks 2 MB |

## Testing Postman

Impor [`postman/FlipPlay-Modul5.postman_collection.json`](postman/FlipPlay-Modul5.postman_collection.json) (36 request, 6 folder). Sebelum **Run collection**:

1. `php artisan migrate:fresh --seed` dan `php artisan serve`.
2. Postman **Settings → General → Working directory** diarahkan ke folder `postman/` proyek ini (berisi file contoh upload).

Token login otomatis disimpan ke variable collection (`token_creator`, `token_user`, `token_creator2`).
