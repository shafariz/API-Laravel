# 📚 API Novel - Sistem Manajemen & Layanan Informasi Novel

<p align="center">
  <img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="300" alt="Laravel Logo">
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-v13.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel Version">
  <img src="https://img.shields.io/badge/PHP-%5E8.3-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP Version">
  <img src="https://img.shields.io/badge/Database-SQLite-003B57?style=for-the-badge&logo=sqlite&logoColor=white" alt="Database SQLite">
  <img src="https://img.shields.io/badge/License-MIT-green?style=for-the-badge" alt="License MIT">
</p>

---

## 📝 Tentang Proyek

**API Novel** adalah sebuah platform backend berbasis RESTful API yang dirancang untuk mengelola dan menyajikan data informasi novel. Proyek ini dibangun menggunakan framework **Laravel** dengan fokus pada performa tinggi, struktur kode yang bersih (clean code), dan kemudahan integrasi untuk aplikasi frontend (seperti Vue, React, Next.js, atau Mobile Apps).

Backend ini memanfaatkan fitur-fitur modern Laravel untuk menangani request dengan respons format JSON yang konsisten, database relasional yang ringan menggunakan SQLite, serta kemudahan dalam setup dan deployment lokal.

---

## 🚀 Fitur Utama

- ⚡ **RESTful API Endpoint**: Endpoint bersih untuk mengambil daftar novel.
- 🗃️ **Manajemen Database Terstruktur**: Menggunakan SQLite yang cepat dan tanpa konfigurasi server database eksternal yang rumit.
- 🛠️ **Automated Developer Setup**: Script kustom untuk mempermudah developer baru menginstal dan menjalankan proyek hanya dengan satu baris perintah.
- 🔄 **Hot Reloading & Assets Bundling**: Terintegrasi dengan Vite untuk integrasi aset frontend jika diperlukan di kemudian hari.
- 🚦 **Layanan Concurrent Serving**: Menjalankan server, queue listener, logs, dan Vite secara simultan melalui satu command `composer dev`.

---

## 🛠️ Tech Stack & Spesifikasi

- **Framework**: [Laravel 13.x](https://laravel.com)
- **Bahasa Pemrograman**: PHP ^8.3
- **Database**: SQLite (Default)
- **Asset Bundler**: Vite (Konfigurasi Laravel standar)
- **Package Manager**: Composer & NPM

---

## 📂 Struktur Database (Skema Tabel)

Tabel utama yang digunakan untuk menyimpan informasi novel adalah **`novels`** dengan skema sebagai berikut:

| Nama Kolom | Tipe Data | Deskripsi |
| :--- | :--- | :--- |
| `id` | `BigInteger` (Primary Key, Auto Increment) | ID unik setiap record novel. |
| `judul` | `String` | Judul dari novel. |
| `penulis` | `String` | Nama pengarang/penulis novel. |
| `genre` | `String` | Aliran/genre novel (misalnya: Fantasy, Romance, Sci-Fi, dll). |
| `tahun` | `Integer` | Tahun terbit novel. |
| `created_at` | `Timestamp` | Waktu data dibuat. |
| `updated_at` | `Timestamp` | Waktu data terakhir kali diperbarui. |

---

## 📋 Persyaratan Sistem

Sebelum memulai instalasi, pastikan komputer Anda telah memenuhi persyaratan berikut:
- **PHP** versi `8.3` atau lebih baru
- **Composer** (Dependency manager untuk PHP)
- **Node.js** & **NPM** (Untuk asset bundling Vite)
- **SQLite Extension** diaktifkan pada konfigurasi PHP Anda

---

## 📥 Panduan Instalasi & Setup

Proyek ini telah dilengkapi dengan script kustom `setup` di dalam `composer.json` sehingga proses instalasi dapat diselesaikan dengan sangat cepat.

### Langkah-langkah Setup:

1. **Clone repositori ini atau buka direktori proyek**:
   ```bash
   cd api_novel
   ```

2. **Jalankan Setup Otomatis**:
   Cukup jalankan perintah di bawah ini. Script ini akan secara otomatis melakukan `composer install`, menduplikasi berkas `.env`, men-generate App Key, melakukan migrasi database database SQLite, menginstal NPM package, dan mem-build aset frontend:
   ```bash
   composer setup
   ```

3. **Database SQLite**:
   Secara default, Laravel akan menggunakan database SQLite. Jika database belum terbentuk atau terjadi kendala, Anda dapat membuat file kosong secara manual di direktori `database`:
   ```bash
   touch database/database.sqlite
   ```
   Setelah itu, pastikan konfigurasi pada `.env` mengarah ke SQLite:
   ```env
   DB_CONNECTION=sqlite
   ```

---

## 🖥️ Cara Menjalankan Aplikasi

Untuk mempermudah pengembangan, Anda dapat menjalankan seluruh layanan yang dibutuhkan dalam mode development (termasuk Server, Queue, Pail Logs, dan Vite) sekaligus secara paralel dengan satu perintah:

```bash
composer dev
```

> [!NOTE]
> Perintah di atas memanfaatkan package `concurrently` untuk memantau log server, queue, dan Vite secara bersamaan dalam satu tab terminal Anda.
> Server development secara default akan berjalan di alamat **[http://127.0.0.1:8000](http://127.0.0.1:8000)**.

---

## 🔌 Dokumentasi API Endpoint

Berikut adalah endpoint API yang tersedia saat ini:

### 1. Mendapatkan Daftar Semua Novel
Mengembalikan semua daftar novel yang tersimpan di dalam database.

- **URL Endpoint**: `/novels` (diakses via Web route atau disesuaikan dengan domain lokal Anda)
- **HTTP Method**: `GET`
- **Headers**:
  - `Accept: application/json`
- **Contoh Request**:
  ```bash
  curl -X GET http://127.0.0.1:8000/novels -H "Accept: application/json"
  ```
- **Contoh Respons Sukses (`200 OK`)**:
  ```json
  [
    {
      "id": 1,
      "judul": "Laskar Pelangi",
      "penulis": "Andrea Hirata",
      "genre": "Drama, Inspiratif",
      "tahun": 2005,
      "created_at": "2026-05-20T10:24:00.000000Z",
      "updated_at": "2026-05-20T10:24:00.000000Z"
    },
    {
      "id": 2,
      "judul": "Bumi",
      "penulis": "Tere Liye",
      "genre": "Fiksi Petualangan",
      "tahun": 2014,
      "created_at": "2026-05-20T10:25:30.000000Z",
      "updated_at": "2026-05-20T10:25:30.000000Z"
    }
  ]
  ```

---

## 📂 Struktur Direktori Utama

Memahami letak komponen penting pada proyek ini:

```bash
api_novel/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       └── Api/
│   │           └── NovelController.php  # Menangani logika request & respons API Novel
│   └── Models/
│       └── Novel.php                     # Eloquent Model yang merepresentasikan tabel 'novels'
├── database/
│   ├── migrations/
│   │   └── *_create_novels_table.php     # Skema tabel database novel
│   └── database.sqlite                   # Berkas database SQLite
├── routes/
│   └── web.php                           # Route URL penunjuk ke NovelController
└── composer.json                         # Dependensi dan script kustom setup & dev
```

---

## 🧪 Menjalankan Unit & Feature Test

Untuk memastikan aplikasi berjalan dengan baik dan tidak ada fungsi yang rusak (broken), jalankan pengujian dengan perintah berikut:

```bash
composer test
```

---

## 📄 Lisensi

Proyek ini dilisensikan di bawah **MIT License** - bebas digunakan untuk pembelajaran, pengembangan pribadi, maupun komersial.
