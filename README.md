# WargaLab — Asisten Dosen

Aplikasi rekrutmen asisten dosen: pendaftaran, verifikasi administrasi, seleksi, konfirmasi kesediaan, hingga plotting kelas mengajar.

## Peran Pengguna

| Peran | Akses |
| --- | --- |
| `calon_asisten` | Mendaftar, melihat hasil seleksi, konfirmasi kesediaan, memilih kelas |
| `koordinator` | Semua modul staf (periode, verifikasi, penilaian, kelas) |
| `panitia` | Sama seperti koordinator |

Peran lain tidak memiliki akses ke modul aplikasi (HTTP 403).

## Modul

1. **Periode & Kuota** — `/periods` (staf)
2. **Pendaftaran & Seleksi Administrasi** — `/applications`
3. **Jadwal Tes, Penilaian & Hasil Akhir** — `/selection`
4. **Plotting & Pemilihan Kelas** — `/classes`

## Prasyarat

- PHP 8.3 atau lebih baru
- Composer
- Node.js dan npm
- MySQL (bawaan Laragon/XAMPP)
- Ekstensi PHP: `openssl`, `pdo_mysql`, `mbstring`, `fileinfo`, `gd`, `zip`, `curl`

## Menjalankan dengan Laragon

1. Clone repositori ke folder `C:\laragon\www`:

   ```bash
   git clone <url-repositori> wargalab-app
   cd wargalab-app
   ```

2. Install dependency:

   ```bash
   composer install
   npm install
   npm run build
   ```

3. Salin konfigurasi environment:

   ```bash
   copy .env.example .env
   php artisan key:generate
   ```

   Default `.env.example` sudah memakai MySQL Laragon (`127.0.0.1`, user `root`, password kosong). Sesuaikan bila konfigurasi MySQL Anda berbeda.

4. Buat database `wargalab_db` melalui phpMyAdmin atau terminal:

   ```bash
   mysql -u root -e "CREATE DATABASE wargalab_db;"
   ```

5. Jalankan migrasi dan data demo:

   ```bash
   php artisan migrate --seed
   ```

6. Buka `http://wargalab-app.test` (virtual host otomatis Laragon) atau jalankan:

   ```bash
   php artisan serve
   ```

   lalu akses `http://localhost:8000`.

## Menjalankan dengan XAMPP

1. Clone repositori ke `C:\xampp\htdocs\wargalab-app`.
2. Aktifkan **Apache** dan **MySQL** dari XAMPP Control Panel.
3. Buat database `wargalab_db` melalui `http://localhost/phpmyadmin`.
4. Jalankan langkah `composer install`, `npm install`, `npm run build`, penyalinan `.env`, `php artisan key:generate`, dan `php artisan migrate --seed` seperti di atas.
5. Akses `http://localhost/wargalab-app/public`, atau gunakan `php artisan serve`.

## Menjalankan dengan SQLite (opsional)

Jika tidak ingin menyiapkan MySQL, ubah `.env`:

```env
DB_CONNECTION=sqlite
```

lalu buat file database dan jalankan migrasi:

```bash
touch database/database.sqlite
php artisan migrate --seed
```

## Pengujian

Tes memakai SQLite in-memory (lihat `phpunit.xml`), jadi tidak menyentuh database pengembangan dan tidak memerlukan MySQL.

```bash
php artisan test
vendor/bin/pint --test
```

## Akun Demo

Setelah `migrate --seed`, akun berikut tersedia (password: `password`):

| Email | Peran |
| --- | --- |
| `koordinator@wargalab.test` | koordinator |
| `panitia@wargalab.test` | panitia |
| `calon@wargalab.test` | calon_asisten |

## Struktur Penting

```
app/Actions/            Aksi domain (verifikasi, penilaian, konfirmasi, pemilihan kelas)
app/Enums/              Enum status domain
app/Http/Requests/      Validasi per modul
app/Policies/           Otorisasi berbasis peran dan kepemilikan
resources/views/        Layout Blade + partial per modul
```

## Lisensi

Aplikasi ini dibangun di atas Laravel dan dilisensikan under [MIT license](https://opensource.org/licenses/MIT).
