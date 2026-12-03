# Perpustakaan Mini API

REST API perpustakaan (Laravel) dengan autentikasi Laravel Sanctum.

Laporan UAS: [laporan/LAPORAN.md](laporan/LAPORAN.md)

## Cara menjalankan

```
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

Atur koneksi database di file `.env` sebelum `php artisan migrate`.

## Autentikasi

Semua request ke `/api/*` memakai header `Accept: application/json`.

| Method | Endpoint | Akses | Keterangan |
|---|---|---|---|
| POST | /api/register | Publik | Daftar user baru |
| POST | /api/login | Publik | Login, mengembalikan token |
| GET | /api/me | Token | Profil user yang login |
| POST | /api/logout | Token | Hapus token yang sedang dipakai |
| POST | /api/logout-all | Token | Hapus semua token milik user |

Endpoint buku (`/api/bukus`) dan kategori (`/api/categories`) hanya bisa
diakses dengan header `Authorization: Bearer <token>`.

## Contoh alur

1. `POST /api/register` dengan `name`, `email`, `password`, `password_confirmation`
2. `POST /api/login` dengan `email` dan `password`, lalu salin `token`
3. `GET /api/bukus` dengan header `Authorization: Bearer <token>`
4. `POST /api/logout` untuk mencabut token