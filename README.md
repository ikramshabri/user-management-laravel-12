# User Management — Laravel 12

Aplikasi User Management tanpa Laravel Breeze, Jetstream, atau package autentikasi. Autentikasi web, validasi, dan API token dibuat langsung di kode aplikasi.

## Fitur

- Register dan login berbasis session.
- CRUD user (tampil, tambah, ubah, hapus) yang dilindungi login.
- Validasi: email unik; nama hanya huruf/spasi dan diawali huruf; password minimal 6 karakter serta mengandung huruf, angka, huruf kapital, dan karakter spesial.
- REST API dengan Bearer token buatan sendiri.
- Migration, factory, dan seeder.

## Prasyarat

Gunakan **PHP 8.2 atau lebih baru**, Composer, dan SQLite (paling mudah) atau MySQL. Laravel Herd sudah terpasang pada komputer ini, tetapi PHP perlu dipilih/diinstal dari aplikasi Herd terlebih dahulu.

## Setup pertama kali memakai Laravel Herd (direkomendasikan)

1. Buka **Laravel Herd** dari Start Menu. Pada menu PHP, instal atau pilih PHP 8.3 (8.2+ juga boleh). Pastikan status Herd aktif.
2. Tutup lalu buka kembali PowerShell/terminal. Verifikasi dengan `php -v` dan `composer --version`.
3. Masuk ke folder proyek:

   ```powershell
   cd C:\Users\ikram\Documents\Codex\2026-08-28\bua\outputs\user-management-laravel
   ```

4. Jalankan perintah berikut:

   ```powershell
   Copy-Item .env.example .env
   composer install
   php artisan key:generate
   php artisan migrate --seed
   ```

5. Di Herd, pilih **Parked Sites** lalu park folder `C:\Users\ikram\Documents\Codex\2026-08-28\bua\outputs`, atau gunakan **Link** untuk folder proyek ini. Buka alamat yang ditampilkan Herd (umumnya `http://user-management-laravel.test`).

   Alternatif tanpa site Herd: jalankan `php artisan serve`, lalu buka `http://127.0.0.1:8000`.

## Alternatif setup memakai Laragon

1. Instal Laragon Full, buka aplikasinya, lalu klik **Start All**.
2. Salin folder proyek ke `C:\laragon\www\user-management-laravel`.
3. Buka Terminal Laragon di folder tersebut dan jalankan empat perintah pada langkah 4 di atas.
4. Buka `http://user-management-laravel.test` (atau gunakan `php artisan serve`).

## Konfigurasi database

Secara bawaan proyek memakai SQLite sehingga tidak perlu membuat database. File `database/database.sqlite` sudah disediakan.

Untuk MySQL, ubah bagian ini pada `.env`, buat database `user_management`, lalu jalankan kembali `php artisan migrate:fresh --seed`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=user_management
DB_USERNAME=root
DB_PASSWORD=
```

Seeder membuat akun demo:

```text
Email: admin@example.com
Password: Admin@123
```

## Endpoint REST API

| Method | Endpoint | Keterangan |
| --- | --- | --- |
| POST | `/api/register` | Register dan mendapat token |
| POST | `/api/login` | Login dan mendapat token baru |
| GET | `/api/users` | Daftar user (perlu token) |
| POST | `/api/users` | Tambah user (perlu token) |
| GET | `/api/users/{id}` | Detail user (perlu token) |
| PUT/PATCH | `/api/users/{id}` | Ubah user (perlu token) |
| DELETE | `/api/users/{id}` | Hapus user (perlu token) |

Untuk endpoint terlindungi, sertakan header berikut:

```text
Authorization: Bearer TOKEN_DARI_LOGIN
Accept: application/json
```

Contoh body register/login memakai JSON: `{"name":"Budi Santoso","email":"budi@example.com","password":"Budi@123","password_confirmation":"Budi@123"}`.

## Pengujian singkat

Setelah aplikasi berjalan, register akun baru, login, lalu uji tombol tambah, ubah, dan hapus pada halaman Users. Untuk melihat daftar route jalankan `php artisan route:list`.
