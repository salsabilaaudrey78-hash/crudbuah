# Aplikasi Data Buah - CRUD Laravel

Aplikasi Data Buah adalah sebuah web application berbasis Laravel yang berfungsi untuk mengelola data buah (Create, Read, Update, Delete). Aplikasi ini dibuat dengan Laravel versi 12/13, PHP, dan MySQL. Tampilan antarmuka menggunakan Tailwind CSS untuk desain yang modern dan responsif.

## Fitur
- Menampilkan daftar buah beserta informasi harga dan stok.
- Menambahkan data buah baru.
- Mengedit data buah yang sudah ada.
- Menghapus data buah.
- Validasi form input.

## Persyaratan Sistem (Requirements)
Sebelum memulai, pastikan sistem Anda sudah terinstal perangkat lunak berikut:
- PHP >= 8.3
- Composer
- Node.js & NPM
- MySQL Database

## Prosedur Instalasi & Menjalankan Aplikasi

Ikuti langkah-langkah di bawah ini untuk menginstal dan menjalankan aplikasi ini secara lokal di komputer Anda:

1. **Clone Repository**
   Buka terminal atau command prompt dan jalankan perintah berikut untuk meng-clone repository ini (ganti `[username-anda]` dengan username GitHub Anda):
   ```bash
   git clone https://github.com/[username-anda]/audrey-web.git
   cd audrey-web
   ```

2. **Install Dependensi PHP**
   Jalankan composer untuk menginstal semua library PHP yang dibutuhkan oleh Laravel:
   ```bash
   composer install
   ```

3. **Install Dependensi Node/NPM (Opsional jika menggunakan CDN)**
   ```bash
   npm install
   ```

4. **Konfigurasi Environment (.env)**
   Salin file `.env.example` menjadi `.env`:
   ```bash
   cp .env.example .env
   ```
   Atau jika Anda menggunakan Windows (Command Prompt):
   ```cmd
   copy .env.example .env
   ```

5. **Konfigurasi Database**
   Buka file `.env` yang baru saja dibuat di code editor Anda. Sesuaikan konfigurasi database berikut dengan pengaturan database MySQL lokal Anda:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=audrey_web
   DB_USERNAME=root
   DB_PASSWORD=
   ```
   *Pastikan Anda telah membuat database kosong bernama `audrey_web` (atau nama lain yang Anda tentukan di DB_DATABASE) di MySQL Anda (misalnya melalui phpMyAdmin).*

6. **Generate Application Key**
   Jalankan perintah ini untuk membuat *application key* unik:
   ```bash
   php artisan key:generate
   ```

7. **Migrasi Database**
   Jalankan perintah berikut untuk membuat tabel-tabel yang dibutuhkan di dalam database:
   ```bash
   php artisan migrate
   ```

8. **Jalankan Aplikasi**
   Setelah semua langkah di atas selesai, jalankan development server bawaan Laravel:
   ```bash
   php artisan serve
   ```
   Aplikasi akan berjalan dan bisa diakses melalui web browser di alamat:
   [http://localhost:8000](http://localhost:8000)

## Penggunaan
Setelah aplikasi berjalan, buka browser dan arahkan ke `http://localhost:8000`. Halaman akan otomatis diarahkan ke menu manajemen Data Buah di mana Anda bisa mulai menambah, mengubah, melihat, atau menghapus data buah.

## Lisensi
Aplikasi ini bersifat open source.
