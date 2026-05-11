# Checklist Proyek Katalog Hotel Laravel

## Setup Laravel

- [x] Project Laravel dibuat di `C:\laragon\www\Hotel`.
- [x] Menggunakan Laravel 10 karena PHP lokal adalah 8.1.
- [x] File `.env` dan `APP_KEY` sudah dibuat oleh proses scaffold Laravel.

## Routing

- [x] Route `/` mengarah ke halaman Home.
- [x] Route `/login` dan `/register` tersedia untuk akses tamu.
- [x] Route `/logout` tersedia untuk keluar dari session tamu.
- [x] Route `/kamar` mengarah ke halaman katalog kamar.
- [x] Route `/kamar/{id}` memakai route parameter untuk halaman detail.
- [x] Route `/produk` tetap diarahkan ke `/kamar` agar instruksi awal tidak putus.
- [x] Route diberi nama agar navigasi Blade lebih rapi.

## Controller

- [x] `HomeController` mengirim variabel sambutan, visi, dan misi ke halaman Home.
- [x] `AuthController` menangani login, register, dan logout berbasis session.
- [x] `ReservationController` menangani daftar reservasi kamar, tambah kamar, hapus kamar, dan resi checkout berbasis session.
- [x] `ProductController` menyimpan minimal 5 produk dalam array multidimensi.
- [x] Data produk berisi ID, nama produk, harga, kategori, dan deskripsi singkat.
- [x] Data kamar dibagi menjadi Kamar Biasa, Kamar Medium, dan Kamar Suite.
- [x] Katalog kamar kosong hanya bisa dilihat setelah user login atau register.
- [x] Detail produk dicari berdasarkan ID dari route parameter.
- [x] Jika ID tidak ditemukan, view menampilkan pesan "Produk tidak tersedia".

## Blade Templating

- [x] Layout utama dibuat di `resources/views/layouts/main.blade.php`.
- [x] Layout memakai `@yield` untuk title dan content.
- [x] Halaman memakai `@extends` dan `@section`.
- [x] Katalog memakai `@foreach` untuk menampilkan data.
- [x] Detail memakai `@if` untuk kondisi data ditemukan atau tidak.
- [x] View login dan register memakai form Blade dengan CSRF.

## UI/UX Dasar

- [x] Navbar memiliki link Home dan Katalog.
- [x] Link navbar aktif berubah sesuai halaman.
- [x] Home memiliki banner/hero section bertema hotel.
- [x] Home memiliki layout katalog hotel yang lebih lengkap: hero, quick guest path, statistik, kategori kamar, experience, review, dan CTA akhir.
- [x] Quick Guest Path bisa diklik dan diarahkan ke halaman Kamar dengan proteksi login/register.
- [x] Halaman Home, Kamar, Login, dan Register memakai background asri yang berbeda.
- [x] Halaman Kamar memakai pola katalog booking hotel: filter visual, fasilitas, rekomendasi, kartu kamar horizontal, foto, harga, CTA detail, dan CTA Reservasi Kamar.
- [x] Menu dan floating button Reservasi Kamar hanya muncul saat user login di halaman Kamar, Detail Kamar, dan Reservasi.
- [x] Halaman Reservasi Kamar menampilkan item checkout, total harga, kode scan check-in, dan tombol cetak resi.
- [x] Gambar/teks balkon dikoreksi sebagai platform luar bangunan bertingkat dengan pagar pembatas.
- [x] Produk ditampilkan dalam Bootstrap Card.
- [x] Setiap produk memiliki tombol Detail ke URL spesifik.
- [x] Tampilan memakai Bootstrap, tone warna soft luxury, dan styling hotel yang lebih nyaman di mata.
- [x] Animasi scroll memakai library AOS.
- [x] Running review bergerak dari kanan ke kiri dan berhenti saat kursor mendekat atau hover.
- [x] Setiap kamar memiliki galeri gambar beberapa sudut ruangan.

## Struktur File Sesuai Instruksi

- [x] `app/Http/Controllers/AuthController.php`
- [x] `app/Http/Controllers/ProductController.php`
- [x] `app/Http/Controllers/ReservationController.php`
- [x] `resources/views/layouts/main.blade.php`
- [x] `resources/views/home.blade.php`
- [x] `resources/views/auth/login.blade.php`
- [x] `resources/views/auth/register.blade.php`
- [x] `resources/views/produk/index.blade.php`
- [x] `resources/views/produk/show.blade.php`
- [x] `resources/views/reservasi/index.blade.php`
- [x] `routes/web.php`
