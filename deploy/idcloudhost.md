# Panduan demo MedisCare di IDCloudHost

Panduan ini untuk demo MedisCare dengan data fiktif, bukan penggunaan operasional rumah sakit. Sebelum membeli atau menggunakan paket IDCloudHost, pastikan paket tersebut mendukung PHP 8.2 atau lebih baru, MySQL/MariaDB, ekstensi PHP yang dibutuhkan Laravel, dan akses SSH/Composer. Ketersediaan document root khusus, SSL, dan fitur lain bergantung pada paket yang dipilih; konfirmasikan melalui panel atau dukungan IDCloudHost.

## 1. Siapkan hosting dan database

1. Pilih layanan hosting IDCloudHost yang memenuhi prasyarat di atas. Buat domain/subdomain untuk demo.
2. Dari panel hosting, buat database MySQL/MariaDB dan user khusus aplikasi dengan hak akses hanya pada database tersebut.
3. Catat host, port, nama database, dan user dari panel. Jangan menganggap database berjalan di `127.0.0.1`; gunakan host yang diberikan IDCloudHost.
4. Simpan kredensial secara privat. Jangan kirim password, file `.env`, atau dump database melalui chat.
5. Aktifkan HTTPS/SSL untuk domain sebelum membagikan demo.

## 2. Atur PHP dan document root

1. Pilih PHP 8.2 atau lebih baru pada panel hosting.
2. Pastikan ekstensi yang dibutuhkan Laravel tersedia, terutama `pdo_mysql`, `mbstring`, `dom`, `gd`, dan `zip`. Pastikan juga PHP CLI yang dipakai Composer menggunakan versi dan ekstensi yang sesuai.
3. Atur document root domain agar menunjuk ke direktori `public` Laravel, misalnya `.../mediscare/public`. Source code, `.env`, `vendor`, dan `storage` harus berada di luar document root.
4. Jika paket tidak mengizinkan pengaturan document root ke folder `public`, jangan menaruh seluruh project Laravel di `public_html`. Minta bantuan dukungan IDCloudHost untuk konfigurasi document root yang aman sebelum melanjutkan.

## 3. Build dan unggah aplikasi

Build aset frontend di komputer lokal:

```powershell
npm ci
npm run build
```

Unggah source project melalui SFTP/SSH, termasuk `public/build`. Jangan unggah `.env`, `node_modules`, file dump/backup database, log, atau data pasien. Instal dependency production dari direktori project di server:

```sh
composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader
```

Pastikan versi PHP CLI yang dipakai Composer cocok dengan PHP situs serta ekstensi yang diperlukan tersedia. Jika paket tidak menyediakan SSH/Composer, tanyakan prosedur deployment yang didukung kepada IDCloudHost sebelum memilih paket.

## 4. Konfigurasi aplikasi

Di direktori project server, siapkan `.env` dari template:

```sh
cp .env.example .env
```

Edit `.env` langsung di server; jangan letakkan di document root. Atur setidaknya:

```dotenv
APP_ENV=production
APP_DEBUG=false
APP_URL=https://[domain-demo]
APP_TIMEZONE=Asia/Jakarta

DB_CONNECTION=mysql
DB_HOST=[host-database-dari-panel]
DB_PORT=3306
DB_DATABASE=[nama-database]
DB_USERNAME=[user-database]
DB_PASSWORD=[password-database]

SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database
FILESYSTEM_DISK=local
MAIL_MAILER=log
```

Ganti placeholder dengan nilai dari panel hosting. Buat application key, jalankan migrasi dan data demo, lalu cache konfigurasi:

```sh
php artisan key:generate
php artisan migrate --seed --force
php artisan config:cache
```

Pastikan akun proses PHP memiliki izin tulis ke `storage` dan `bootstrap/cache` sesuai mekanisme permission yang direkomendasikan paket hosting. Setelah seed, ganti password seluruh akun demo sebelum membagikan URL. Jika aplikasi menampilkan error, periksa log Laravel dan log PHP melalui panel hosting.

## Batas penggunaan

- Kapasitas, batas resource, versi PHP, akses SSH, dan fitur panel berbeda menurut paket IDCloudHost; periksa detail paket sebelum deployment.
- Gunakan hanya data seeder/fiktif. Jangan masukkan nama, NIK, rekam medis, atau data nyata pasien.
- Buat backup database dan file secara terpisah. Hosting demo bukan pengganti lingkungan produksi rumah sakit.
