# Laporan UAS Praktikum Interoperabilitas

**Project:** Perpustakaan Mini API (Laravel + Sanctum)
**Nama:** Nurin Albait
**Nim:** 362558302005
**Kelas:** 2RPLE

## 1. Ringkasan

REST API untuk mengelola buku dan kategori perpustakaan. API diamankan dengan Laravel Sanctum
dan diuji dengan test otomatis (PHPUnit) serta pengujian manual (HTTPie).

| No | Aspek | Penerapan |
|---|---|---|
| 1 | Autentikasi | Laravel Sanctum (Personal Access Token) |
| 2 | Otorisasi | Token abilities `buku:read` dan `buku:write` |
| 3 | CRUD | Endpoint `/api/bukus` dan `/api/categories` |
| 4 | Validation | Aturan validasi pada register, login, dan buku |
| 5 | Integration Testing | 40 test di `tests/Feature` |
| 6 | Unit Testing | 9 test di `tests/Unit` |

## 2. Endpoint

| Method | Endpoint | Akses |
|---|---|---|
| POST | `/api/register` | Publik |
| POST | `/api/login` | Publik |
| GET | `/api/me` | Token |
| POST | `/api/logout` | Token |
| POST | `/api/logout-all` | Token |
| GET | `/api/bukus`, `/api/bukus/{kode_buku}` | Token dengan ability `buku:read` |
| POST, PUT, DELETE | `/api/bukus`, `/api/bukus/{kode_buku}` | Token dengan ability `buku:write` |
| GET, POST, PUT, PATCH, DELETE | `/api/categories` | Token |

## 3. Autentikasi

Client login lewat `POST /api/login`. Jika email dan password benar, server mengembalikan token.
Token dikirim pada request berikutnya lewat header `Authorization: Bearer <token>`.
Request tanpa token yang valid ditolak dengan status `401`. Password disimpan dalam bentuk hash.
Logout menghapus token yang dipakai, sedangkan `logout-all` menghapus semua token milik user tersebut.

## 4. Otorisasi

Saat login, client memilih jenis token lewat field `type`.

| `type` | Abilities | Hak akses |
|---|---|---|
| kosong atau `full` | `buku:read`, `buku:write` | Membaca dan mengubah buku |
| `read` | `buku:read` | Hanya membaca buku |

Token `read` yang mencoba menambah, mengubah, atau menghapus buku ditolak dengan status `403`.
Perbedaannya: `401` berarti belum login, `403` berarti sudah login tetapi tidak punya izin.

## 5. Validasi

| Endpoint | Aturan utama | Status jika gagal |
|---|---|---|
| Register | name, email (unik), password minimal 8 karakter dan sama dengan konfirmasi | 422 |
| Login | email dan password wajib, `type` hanya `read` atau `full` | 422 |
| Tambah dan ubah buku | judul dan penulis wajib, kode buku wajib dan unik, tahun terbit dan stok harus angka, kategori harus ada | 400 |

## 6. Testing

Test otomatis memakai SQLite di memori (lihat `phpunit.xml`), sehingga database aplikasi tidak tersentuh.
Jalankan dengan `php artisan test`. Hasil: **49 test lulus, 118 assertion**.

| Jenis | File | Jumlah | Yang diuji |
|---|---|---|---|
| Integration | `AuthTest.php` | 17 | Register, login, token, `me`, logout, `logout-all` |
| Integration | `BukuTest.php` | 20 | Otorisasi token, CRUD buku, validasi |
| Integration | `CategoryTest.php` | 3 | Proteksi token dan CRUD kategori |
| Unit | `UserModelTest.php` | 4 | Hash password, trait token, atribut model |
| Unit | `BukuModelTest.php` | 3 | Atribut model dan relasi buku ke kategori |
| Unit | `BukuControllerTest.php` | 2 | Format respons controller |

## 7. Cara Menjalankan

Jalankan `composer install`, salin `.env.example` menjadi `.env`, lalu `php artisan key:generate`,
`php artisan migrate`, dan `php artisan serve`. Semua request ke `/api/*` memakai header
`Accept: application/json`.

## 8. Bukti Pengujian Manual (HTTPie)

**Register (201)**
![Register](./intro%20register.png)

**Login (200)**
![Login](./intro%204.png)

**Akses tanpa token (401)**
![Tanpa token](./intro%20tanpa%20masukkan%20token.png)

**Lihat buku dengan token (200)**
![Lihat buku](./intro%202.png)

**Tambah buku (201)**
![Tambah buku](./intro%205.png)

**Ubah buku (200)**
![Ubah buku](./intro%20update.png)

**Hapus buku (200)**
![Hapus buku](./intro%20delete.png)

**Validasi gagal (400)**
![Validasi](./intro%20validasi.png)

**Login token read-only**
![Login read](./intro%201.png)

**Token read-only menambah buku ditolak (403)**
![Otorisasi](./intro%203.png)

**Logout (200)**
![Logout](./intro%20logout.png)

**Token yang sudah logout ditolak (401)**
![Token setelah logout](./intro%20stlh%20logout.png)

**Hasil `php artisan test`**
![Hasil test](./intro%206.png)

## 9. Kesimpulan

Project memenuhi enam aspek UAS: autentikasi dan otorisasi dengan Sanctum, CRUD buku dan kategori,
validasi input, serta integration test dan unit test yang seluruhnya lulus.