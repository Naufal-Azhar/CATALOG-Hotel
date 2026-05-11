<p align="center">
  <img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="320" alt="Laravel Logo" />
</p>

<h1 align="center">🏨 Nirwana Grand Hotel — Katalog Digital</h1>

<p align="center">
  Sistem katalog kamar hotel berbasis web yang dibangun dengan Laravel 10.<br/>
  Tamu bisa menjelajahi kamar, melihat galeri sudut ruangan, dan menyusun reservasi — semua dalam satu alur yang bersih.
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-10.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" />
  <img src="https://img.shields.io/badge/PHP-8.1-777BB4?style=for-the-badge&logo=php&logoColor=white" />
  <img src="https://img.shields.io/badge/Bootstrap-5-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white" />
  <img src="https://img.shields.io/badge/AOS-Scroll%20Animation-00C4CC?style=for-the-badge" />
  <img src="https://img.shields.io/badge/Session--Based%20Auth-✔-4CAF50?style=for-the-badge" />
</p>

---

## 📖 Tentang Proyek

**Nirwana Grand Hotel** adalah aplikasi web katalog kamar hotel yang dibangun sebagai proyek UTS mata kuliah Pemrograman Web. Proyek ini mengimplementasikan konsep inti Laravel — **Routing**, **Controller**, dan **Blade Templating** — tanpa ketergantungan database. Semua data kamar disimpan dalam array statis di dalam Controller.

Tamu dapat:
- 🔍 Menjelajahi katalog kamar yang dikelompokkan per kategori
- 🖼️ Melihat galeri foto beberapa sudut tiap kamar
- 🛒 Menambahkan kamar ke daftar reservasi
- 🧾 Mencetak resi check-in dengan kode unik
- 🔐 Login atau register sebagai tamu sebelum mengakses katalog

---

## ✨ Fitur Utama

| Fitur | Keterangan |
|---|---|
| 🏠 **Halaman Home** | Hero section, statistik, teaser kategori kamar, pengalaman tamu, dan running review |
| 🛏️ **Katalog Kamar** | 6 kamar dalam 3 kategori: Biasa, Medium, Suite — ditampilkan dalam card Bootstrap |
| 🔎 **Detail Kamar** | Galeri multi-sudut, fasilitas, kapasitas, luas, dan tombol reservasi |
| 📋 **Reservasi** | Keranjang reservasi berbasis session, total harga, kode check-in, dan cetak resi |
| 🔐 **Auth Tamu** | Login & register berbasis session (tanpa database) |
| 🎨 **UI Soft Luxury** | Tone warna hangat, animasi AOS, running review, background berbeda tiap halaman |

---

## 🗂️ Struktur Halaman & Route

```
GET  /              → Halaman Home
GET  /login         → Form Login
POST /login         → Proses Login
GET  /register      → Form Register
POST /register      → Proses Register
POST /logout        → Logout

GET  /kamar         → Katalog Kamar (butuh login)
GET  /kamar/{id}    → Detail Kamar  (butuh login)

GET  /reservasi         → Halaman Reservasi
POST /reservasi/{id}    → Tambah kamar ke reservasi
POST /reservasi/{id}/hapus → Hapus kamar dari reservasi

GET  /produk        → Redirect ke /kamar
GET  /produk/{id}   → Redirect ke /kamar/{id}
```

---

## 🧱 Tech Stack

| Layer | Teknologi |
|---|---|
| **Backend Framework** | [Laravel 10](https://laravel.com) |
| **Bahasa** | PHP 8.1 |
| **Templating** | Blade (extends, yield, section, foreach, if) |
| **Frontend** | Bootstrap 5, CSS kustom |
| **Animasi** | [AOS — Animate On Scroll](https://michalsnik.github.io/aos/) |
| **Gambar** | Unsplash (CDN, tanpa upload) |
| **Auth** | Session-based (tanpa database, tanpa Eloquent) |
| **Data** | Array statis di dalam Controller |
| **Server Lokal** | [Laragon](https://laragon.org) |

---

## 🚀 Cara Menjalankan

### Prasyarat

Pastikan sudah terinstal:
- [Laragon](https://laragon.org) (atau XAMPP/Herd)
- PHP **8.1+**
- Composer

### Langkah Instalasi

```bash
# 1. Masuk ke folder proyek
cd C:\laragon\www\Hotel

# 2. Install dependensi PHP
composer install

# 3. Salin file environment
copy .env.example .env

# 4. Generate application key
php artisan key:generate
```

### Jalankan Aplikasi

Jika menggunakan **Laragon**, cukup:
1. Pastikan Laragon sudah berjalan (klik **Start All**)
2. Buka browser dan akses: **http://hotel.test** atau **http://localhost/Hotel/public**

Jika ingin menggunakan server bawaan Laravel:
```bash
php artisan serve
```
Lalu buka **http://127.0.0.1:8000**

> ⚠️ Proyek ini **tidak memerlukan migrasi database**. Semua data kamar tersimpan sebagai array statis di `ProductController.php`.

---

## 🔑 Cara Menggunakan

1. **Buka halaman Home** — lihat teaser kategori kamar dan ulasan tamu
2. **Klik "Lihat Kamar"** atau navigasi ke `/kamar`
3. **Login atau Register** — masukkan email dan password apa saja (minimal 4 karakter)
4. **Jelajahi katalog** — kamar dikelompokkan: Biasa, Medium, Suite
5. **Klik "Detail"** pada kamar untuk melihat galeri dan fasilitas lengkap
6. **Klik "Reservasi Kamar"** untuk menambahkan ke daftar
7. **Buka halaman Reservasi** untuk melihat total harga, kode check-in, dan cetak resi

---

## 📁 Struktur File Penting

```
Hotel/
├── app/Http/Controllers/
│   ├── HomeController.php        ← Data sambutan, visi, misi, review
│   ├── ProductController.php     ← Array 6 kamar + logika katalog & detail
│   ├── ReservationController.php ← Keranjang reservasi berbasis session
│   └── AuthController.php        ← Login, register, logout (session)
│
├── resources/views/
│   ├── layouts/main.blade.php    ← Layout utama (navbar, footer)
│   ├── home.blade.php            ← Halaman beranda
│   ├── produk/
│   │   ├── index.blade.php       ← Katalog kamar
│   │   └── show.blade.php        ← Detail kamar + galeri
│   ├── reservasi/
│   │   └── index.blade.php       ← Keranjang & resi
│   └── auth/
│       ├── login.blade.php
│       └── register.blade.php
│
└── routes/web.php                ← Semua definisi route
```

---

## 🛏️ Data Kamar

| # | Nama | Kategori | Harga/malam | Kapasitas |
|---|---|---|---|---|
| 1 | Biasa Garden Balcony | Kamar Biasa | Rp 680.000 | 2 tamu |
| 2 | Biasa Calm Studio | Kamar Biasa | Rp 720.000 | 2 tamu |
| 3 | Medium City Living | Kamar Medium | Rp 1.180.000 | 3 tamu |
| 4 | Medium Terrace Lounge | Kamar Medium | Rp 1.320.000 | 3 tamu |
| 5 | Suite Pool Sanctuary | Kamar Suite | Rp 2.850.000 | 5 tamu |
| 6 | Suite Horizon Retreat | Kamar Suite | Rp 3.400.000 | 6 tamu |

---

## 🎓 Konteks Akademik

Proyek ini dibuat untuk memenuhi tugas **UTS Pengembangan Sistem Informasi Katalog Digital**.

---

### 📊 Kriteria Penilaian

| Kriteria | Bobot | Indikator | Bukti Implementasi |
|---|---|---|---|
| 🛣️ **Routing** | 20% | Rute rapi + route parameter `{id}` | `routes/web.php` → `GET /kamar/{id}` |
| ⚙️ **Controller** | 30% | Data array multidimensi + `compact()` ke view | `ProductController.php` → method `index()` & `show()` |
| 🖼️ **Blade Templating** | 30% | `@extends`, `@yield`, `@section`, `@foreach`, `@if` | `layouts/main.blade.php`, `produk/index.blade.php`, `produk/show.blade.php` |
| 🎨 **UI/UX Dasar** | 20% | Bootstrap Card + navigasi aktif berfungsi | `produk/index.blade.php`, `layouts/main.blade.php` |

---

### 📂 Struktur Folder yang Diharapkan

> Semua file wajib dari instruksi ditandai 🔴, file tambahan ditandai 🔵.

```
Hotel/
│
├── 🔴 routes/
│   └── web.php                              ← Semua route + parameter {id}
│
├── 🔴 app/Http/Controllers/
│   ├── ProductController.php                ← Array 6 kamar, index(), show()
│   ├── 🔵 HomeController.php               ← Sambutan, visi, misi, highlights
│   ├── 🔵 AuthController.php               ← Login, register, logout (session)
│   └── 🔵 ReservationController.php        ← Keranjang reservasi (session)
│
└── 🔴 resources/views/
    ├── 🔴 layouts/
    │   └── main.blade.php                   ← @yield('title'), @yield('content'), navbar, footer
    ├── 🔴 home.blade.php                    ← @extends + hero section + variabel Controller
    ├── 🔴 produk/
    │   ├── index.blade.php                  ← @foreach Bootstrap Card + tombol Detail
    │   └── show.blade.php                   ← @if produk ditemukan / tidak tersedia
    ├── 🔵 reservasi/
    │   └── index.blade.php                  ← Keranjang, total harga, kode check-in, cetak resi
    └── 🔵 auth/
        ├── login.blade.php                  ← Form login + CSRF
        └── register.blade.php               ← Form register + CSRF
```

**Keterangan:**
- 🔴 **File/folder wajib** sesuai instruksi UTS
- 🔵 **File/folder tambahan** sebagai pengembangan fitur

---

<p align="center">
  Dibuat dengan ☕ dan Laravel · <a href="https://laravel.com/docs">Dokumentasi Laravel</a>
</p>
