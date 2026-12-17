# Prosedur Instalasi KBM Sarsel

Dokumentasi pengembangan sistem.

## Informasi aplikasi

- Framework: Laravel 13
- PHP: 8.4 atau lebih baru
- Database: MySQL/MariaDB
- Frontend: Vite, Tailwind CSS, dan JavaScript
- Pengelola paket PHP: Composer
- Pengelola paket JavaScript: npm

## Persyaratan

Pastikan perangkat telah memiliki:

1. Git
2. PHP 8.4 atau lebih baru beserta ekstensi yang diperlukan Laravel
3. Composer 2
4. Node.js versi LTS beserta npm
5. MySQL atau MariaDB
6. Web server lokal, seperti Apache, Nginx, atau Laravel development server

Ekstensi PHP yang umum diperlukan antara lain:

```text
openssl
pdo
pdo_mysql
mbstring
tokenizer
xml
ctype
json
bcmath
fileinfo
```

## Prosedur Instalasi

### 1. Ambil source code, Instal dependensi PHP & frontend

```powershell
git clone https://github.com/kusumalubis/kbm-app.git
cd kbm-app

git switch test

composer install
npm install
```

### 2. Buat dan isi file environment

```powershell
Copy-Item .env.example .env
php artisan key:generate
```

Buka file `.env` dan sesuaikan konfigurasi aplikasi serta database:

```dotenv
APP_NAME="KBM Sarsel"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_kbm_sarsel
DB_USERNAME=root
DB_PASSWORD=
```

Pastikan nama database yang ditulis di `DB_DATABASE` sudah dibuat pada MySQL/MariaDB. nama database db_kbm_sarsel atau sesuai dengan db di env.

### 3. Jalankan migrasi dan data awal

```powershell
php artisan migrate
php artisan db:seed
```

### 4. Siapkan penyimpanan dan aset

```powershell
php artisan storage:link
npm run build
```

### 5. Jalankan aplikasi

Jalankan frontend dan backend secara terpisah pada dua terminal.

Terminal 1:

```powershell
php artisan serve
```

Terminal 2:

```powershell
npm run dev
```

Buka aplikasi melalui alamat yang ditampilkan oleh `php artisan serve`.

## Instalasi cepat

Jika PHP, Composer, npm, dan MySQL sudah siap, proses dasar dapat dijalankan melalui Composer:

```powershell
composer run setup
npm run dev
php artisan serve
```

Perintah `composer run setup` menjalankan instalasi Composer, membuat `.env` bila belum ada, membuat application key, menjalankan migrasi, instalasi npm, dan build aset.

## Pembaruan aplikasi

Tarik pembaruan terbaru dan sinkronkan dependensi serta database:

```powershell
git pull
composer install
npm install
php artisan migrate
npm run build
```
