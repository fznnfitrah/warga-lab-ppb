# WargaLab — Asisten Dosen

Aplikasi rekrutmen asisten dosen: pendaftaran, verifikasi administrasi, seleksi, konfirmasi kesediaan, hingga plotting kelas mengajar.

> **Peringatan data demo**
>
> Seeder demo membuat banyak akun dengan password `password`. Data ini **hanya untuk lokal/demo**, jangan dipakai di server publik.
> Perintah `php artisan migrate:fresh --seed` akan **menghapus seluruh tabel** sebelum membuat ulang data demo. Backup database terlebih dahulu jika sudah ada data penting.
> Sebelum deploy, hapus akun demo, ganti password, dan set `APP_ENV=production` serta `APP_DEBUG=false`.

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
- Composer 2
- Node.js 20.19+ atau 22.12+ (syarat Vite 8) dan npm
- MySQL/MariaDB (bawaan Laragon/XAMPP)
- Ekstensi PHP: `openssl`, `pdo_mysql`, `pdo_sqlite` (untuk test), `mbstring`, `fileinfo`, `gd`, `zip`, `curl`

## Menjalankan dengan Laragon

1. Clone repositori ke folder `C:\laragon\www`:

   ```bash
   git clone <url-repositori> wargalab-app
   cd wargalab-app
   ```

2. Install dependency backend dan frontend:

   ```bash
   composer install
   npm install
   ```

3. Salin konfigurasi environment dan buat application key:

   **Windows (CMD):**

   ```bat
   copy .env.example .env
   php artisan key:generate
   ```

   **macOS/Linux:**

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. Buat database `wargalab_db` melalui phpMyAdmin, atau lewat terminal:

   ```bash
   mysql -u root -e "CREATE DATABASE wargalab_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
   ```

   Jika MySQL memakai password:

   ```bash
   mysql -u root -p -e "CREATE DATABASE wargalab_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
   ```

   Jika perintah `mysql` tidak dikenali di Windows, gunakan phpMyAdmin.

5. Sesuaikan `.env`. Default `.env.example` sudah memakai MySQL lokal:

   ```env
   APP_URL=http://localhost:8000

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=wargalab_db
   DB_USERNAME=root
   DB_PASSWORD=
   ```

   - Jika memakai virtual host Laragon, ubah `APP_URL` menjadi `http://wargalab-app.test`.
   - Jika MySQL Laragon/XAMPP memakai password, isi `DB_PASSWORD`.
   - Jangan memakai `.env` lama yang masih berisi `DB_HOST=db`; itu konfigurasi Docker.

6. Jalankan migrasi dan seeder demo:

   ```bash
   php artisan migrate --seed
   ```

7. Build frontend:

   ```bash
   npm run build
   ```

   Untuk development, gunakan `npm run dev` dan biarkan terminal tetap terbuka.

8. Jalankan aplikasi:

   - Buka `http://wargalab-app.test` jika virtual host Laragon aktif, atau
   - Jalankan `php artisan serve`, lalu buka `http://localhost:8000`.

   Jika `http://wargalab-app.test` tidak terbuka, aktifkan **Pretty URLs** di Laragon atau gunakan `http://localhost/wargalab-app/public`.

### Alternatif cepat

Jika database sudah dibuat, Anda bisa memakai:

```bash
composer run setup
php artisan db:seed
```

`composer run setup` menjalankan install dependency, menyalin `.env`, membuat key, migrasi, dan build frontend. Perintah ini **tidak** membuat database dan **tidak** menjalankan seeder.

## Menjalankan dengan XAMPP

1. Clone repositori ke `C:\xampp\htdocs\wargalab-app`.
2. Aktifkan **Apache** dan **MySQL** dari XAMPP Control Panel.
3. Buat database `wargalab_db` melalui `http://localhost/phpmyadmin`.
4. Dari folder proyek, jalankan langkah yang sama seperti Laragon: `composer install`, `npm install`, penyalinan `.env`, `php artisan key:generate`, `php artisan migrate --seed`, dan `npm run build`.
5. Akses `http://localhost/wargalab-app/public`, atau gunakan `php artisan serve`.
6. Jika memakai URL `http://localhost/wargalab-app/public`, sesuaikan `APP_URL` di `.env` agar redirect dan link tidak mengarah ke alamat lain.

## Catatan Linux/macOS

- Gunakan `cp .env.example .env` sebagai ganti `copy`.
- Jika muncul error permission, jalankan:

  ```bash
  chmod -R 775 storage bootstrap/cache
  ```

- Gunakan MySQL/MariaDB lokal, lalu jalankan `php artisan serve` seperti biasa.

## Menjalankan dengan SQLite (opsional)

Jika tidak ingin menyiapkan MySQL, ubah `.env`:

```env
DB_CONNECTION=sqlite
# DB_DATABASE=wargalab_db
```

Baris `DB_DATABASE` perlu dikomentari agar Laravel memakai `database/database.sqlite`. Jika ingin memakai path absolut, isi `DB_DATABASE` dengan path lengkap ke file SQLite.

Buat file database:

**macOS/Linux:**

```bash
touch database/database.sqlite
```

**Windows (CMD):**

```bat
type nul > database\database.sqlite
```

**PowerShell:**

```powershell
New-Item database/database.sqlite
```

Lalu jalankan:

```bash
php artisan migrate --seed
```

Test tetap memakai SQLite in-memory, jadi ekstensi `pdo_sqlite` harus aktif.

## Data Demo

`DatabaseSeeder` menjalankan `UserSeeder` dan `WargaLabDemoSeeder`. Setelah `php artisan migrate --seed` pada database kosong, data yang tersedia adalah:

| Data | Jumlah | Keterangan |
| --- | ---: | --- |
| User | 35 | 1 koordinator, 3 panitia, 31 calon asisten |
| Periode rekrutmen | 3 | 1 `open`, 1 `closed`, 1 `draft` |
| Kuota | 6 | 2 kuota per periode |
| Jadwal tes | 5 | 2 di periode arsip, 3 di periode aktif |
| Kelas mengajar | 10 | 3 kelas arsip, 7 kelas aktif |
| Pendaftaran | 36 | 10 di periode arsip, 26 di periode aktif |
| Penilaian | 28 | 10 arsip, 18 periode aktif |
| Plotting kelas | 19 baris | 17 selected (8 arsip + 9 aktif) + 2 cancelled |

Catatan:

- `calon1`–`calon10` memiliki 2 pendaftaran (periode arsip dan periode aktif).
- `calon11`–`calon26` memiliki 1 pendaftaran di periode aktif.
- `calon27`–`calon30` dan `calon@wargalab.test` belum memiliki pendaftaran, cocok untuk menguji tampilan kosong.
- Seeder memakai `updateOrCreate`, jadi `php artisan db:seed` boleh diulang di database demo tanpa menggandakan data.
- Seeder memakai email, NIM, dan kode kelas tetap. Jangan jalankan di database yang sudah berisi data nyata karena dapat bentrok dengan unique constraint.
- Tanggal di seeder bersifat contoh. Yang menentukan alur adalah status periode (`open`, `closed`, `draft`), bukan tanggal tampilannya.

## Akun Demo

Semua akun memakai password: `password`.

| Email | Peran | Data yang bisa dilihat |
| --- | --- | --- |
| `koordinator@wargalab.test` | koordinator | Semua modul staf |
| `panitia1@wargalab.test` | panitia | Verifikator dan penilai |
| `panitia2@wargalab.test` | panitia | Verifikator |
| `panitia@wargalab.test` | panitia | Akun dasar, bukan verifikator |
| `calon1@wargalab.test` | calon_asisten | 2 pendaftaran, accepted + confirmed, punya plotting kelas aktif |
| `calon10@wargalab.test` | calon_asisten | Periode aktif: accepted, menunggu konfirmasi |
| `calon12@wargalab.test` | calon_asisten | Periode aktif: accepted, declined |
| `calon13@wargalab.test` | calon_asisten | Periode aktif: rejected |
| `calon16@wargalab.test` | calon_asisten | Periode aktif: lolos administrasi, belum dinilai |
| `calon19@wargalab.test` | calon_asisten | Periode aktif: admin pending |
| `calon24@wargalab.test` | calon_asisten | Periode aktif: admin failed |
| `calon27@wargalab.test` | calon_asisten | Belum ada pendaftaran |
| `calon@wargalab.test` | calon_asisten | Akun dasar, belum ada pendaftaran |

## Alur Demo yang Disarankan

### Sebagai staf

1. Login sebagai `koordinator@wargalab.test`.
2. Buka `/periods` untuk melihat 3 periode dan 6 kuota.
3. Buka `/applications` untuk melihat 36 pendaftar, memverifikasi peserta `pending`, dan mencatat hardcopy.
4. Buka `/selection` untuk melihat 5 jadwal tes, menilai 28 peserta yang lolos administrasi (18 periode aktif + 10 arsip), dan melihat hasil akhir.
5. Buka `/classes` untuk melihat 10 kelas dan plotting asisten aktif, lalu coba tambah kelas baru.

### Sebagai calon asisten

1. Login sebagai `calon1@wargalab.test`.
2. Buka `/applications` untuk melihat 2 pendaftaran.
3. Buka `/selection` untuk melihat hasil seleksi dan status konfirmasi.
4. Buka `/classes` untuk mencoba memilih atau membatalkan kelas.

### Skenario edge case

| Login sebagai | Skenario |
| --- | --- |
| `calon10@wargalab.test` | Diterima, tetapi belum konfirmasi kesediaan |
| `calon12@wargalab.test` | Diterima, lalu mengundurkan diri |
| `calon13@wargalab.test` | Ditolak pada penilaian |
| `calon16@wargalab.test` | Lolos administrasi, tetapi belum dinilai |
| `calon19@wargalab.test` | Menunggu verifikasi administrasi |
| `calon24@wargalab.test` | Tidak lolos administrasi |
| `calon27@wargalab.test` | Belum punya pendaftaran (empty state) |

## Mengulang atau Reset Seeder

```bash
# Menjalankan seluruh seeder (UserSeeder + WargaLabDemoSeeder)
php artisan db:seed

# Hanya akun dasar
php artisan db:seed --class=UserSeeder

# Hanya data demo
php artisan db:seed --class=WargaLabDemoSeeder

# Reset total: HAPUS SEMUA TABEL lalu buat ulang data demo
php artisan migrate:fresh --seed
```

Jika sebelumnya sudah menjalankan `php artisan migrate` tanpa `--seed`, cukup jalankan `php artisan db:seed`.

`--class=WargaLabDemoSeeder` hanya menjalankan seeder demo. Akun dasar dari `UserSeeder` (`panitia@wargalab.test` dan `calon@wargalab.test`) tidak ikut dibuat. Gunakan `php artisan db:seed` jika ingin menjalankan keduanya.

## Pengujian

Tes memakai SQLite in-memory (lihat `phpunit.xml`), jadi tidak menyentuh database pengembangan dan tidak memerlukan MySQL. Pastikan ekstensi `pdo_sqlite` aktif.

```bash
php artisan test
vendor/bin/pint --test
```

## Troubleshooting

| Gejala | Solusi |
| --- | --- |
| `Unknown database 'wargalab_db'` | Buat database `wargalab_db` terlebih dahulu. |
| `Access denied for user 'root'` | Isi `DB_USERNAME`/`DB_PASSWORD` di `.env` sesuai MySQL Anda. |
| `could not find driver` | Aktifkan `pdo_mysql`; untuk test aktifkan `pdo_sqlite`, lalu restart Apache/PHP. |
| `Vite manifest not found` | Jalankan `npm install` lalu `npm run build`, atau `npm run dev`. |
| `npm run build` gagal karena versi Node | Upgrade Node.js ke 20.19+ atau 22.12+. |
| `403 Forbidden` di halaman modul | Login dengan role yang sesuai: staf untuk `/periods`, calon asisten untuk fitur pendaftaran. |
| `419 Page Expired` | Pastikan `.env` ada, jalankan `php artisan key:generate`, cek `APP_URL`, lalu hapus cookie lama. |
| `DB_HOST=db` | Itu sisa konfigurasi Docker. Untuk Laragon/XAMPP gunakan `127.0.0.1`. |
| Perubahan `.env` tidak terbaca | Jalankan `php artisan optimize:clear`. |
| Email verifikasi/reset tidak masuk | `MAIL_MAILER=log`, jadi cek `storage/logs/laravel.log`. |
| Port 8000 sudah dipakai | Jalankan `php artisan serve --port=8001`. |
| `http://wargalab-app.test` tidak terbuka | Aktifkan Pretty URLs di Laragon, atau gunakan `http://localhost/wargalab-app/public` / `php artisan serve`. |
| `Permission denied` di storage/bootstrap cache | Jalankan `chmod -R 775 storage bootstrap/cache` (Linux/macOS). |
| Seeder gagal karena unique constraint | Jalankan di database demo yang bersih, atau gunakan `php artisan migrate:fresh --seed`. |

## Keamanan

- Data demo hanya untuk lokal. Semua akun demo memakai password `password`.
- `.env.example` memakai `APP_ENV=local` dan `APP_DEBUG=true`; jangan dipakai apa adanya di production.
- File `.env` tidak masuk git. Jangan commit kredensial.
- Sebelum deploy: hapus akun demo, ganti password, set `APP_ENV=production`, `APP_DEBUG=false`, gunakan password database yang kuat, lalu jalankan `php artisan config:cache`.
- Backup database sebelum menjalankan `php artisan migrate:fresh`.

## Struktur Penting

```text
app/Actions/            Aksi domain (verifikasi, penilaian, konfirmasi, pemilihan kelas)
app/Enums/              Enum status domain
app/Http/Requests/      Validasi per modul
app/Policies/           Otorisasi berbasis peran dan kepemilikan
database/migrations/    Skema database
database/seeders/       UserSeeder dan WargaLabDemoSeeder
resources/views/        Layout Blade + partial per modul
```

## Lisensi

Aplikasi ini dibangun di atas Laravel dan dilisensikan under [MIT license](https://opensource.org/licenses/MIT).
