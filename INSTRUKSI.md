# PROJECT UTS

# Pengembangan Sistem Informasi Katalog Digital

## 1. Tujuan Proyek

Mahasiswa diharapkan mampu mengimplementasikan konsep dasar framework Laravel yang
meliputi **Routing** , **Controller** , dan **Blade Templating** (Layouting & Logic) untuk membangun
aplikasi web statis yang dinamis secara logika.

## 2. Skenario

Anda diminta untuk membangun sebuah website **"Katalog"** (atau tema lain seperti Toko
Buku/Kuliner/ruang/hotel/toko hp/kawasan wisata). Karena sistem database masih dalam tahap
pemeliharaan, Anda harus menggunakan **Data Static (Array)** di dalam Controller untuk
menyajikan informasi kepada pengguna.

## 3. Kebutuhan Fitur (Spesifikasi Teknis)

**A. Struktur Navigasi & Template**
● **Layout Utama** : Gunakan sistem inheritance pada Blade. Buat satu file layout (misal:
main.blade.php) yang berisi header, navbar, dan footer.
● **Navbar** : Harus memiliki link aktif yang mengarah ke halaman Home dan Katalog.
**B. Halaman Home (/)**
● Menampilkan Banner/Hero Section.
● Menampilkan visi misi singkat toko atau ucapan selamat datang yang dipersonalisasi
melalui variabel dari Controller.
**C. Halaman Katalog Produk (/produk)**
● Data minimal **5 produk** harus didefinisikan dalam bentuk **Array Multidimensi** di dalam
ProductController.
● **Isi Data** : ID, Nama Produk, Harga, Kategori, dan Deskripsi Singkat.
● Tampilkan data tersebut menggunakan loop @foreach di Blade dalam bentuk **Bootstrap
Card** atau tabel yang rapi.
● Setiap produk harus memiliki tombol "Detail" yang mengarah ke URL spesifik.
**D. Halaman Detail Produk (/produk/{id})**
● Gunakan **Route Parameter** untuk menangkap ID produk.
● Di Controller, buat logika untuk mencari data produk berdasarkan ID dari array tersebut.
● Jika ID ditemukan, tampilkan detail lengkapnya.
● Jika ID **tidak ditemukan** , tampilkan pesan "Produk tidak tersedia" menggunakan
kondisional @if atau @forelse.

## 4. Kriteria Penilaian


```
Kriteria Bobot Indikator
Routing 20% Penggunaan rute yang rapi dan implementasi route parameter
{id}.
Controller 30% Logika pengambilan data dari array dan pengiriman data ke
view (compact).
Blade
Templating
30% Penggunaan @extends, @yield, @section, serta direktif
@foreach & @if.
UI/UX Dasar 20% Kerapian tampilan (menggunakan CSS/Bootstrap) dan navigasi
yang berfungsi.
```
## 5. Struktur Folder yang Diharapkan

Mahasiswa harus memastikan struktur file mengikuti standar Laravel:
● app/Http/Controllers/ProductController.php
● resources/views/layouts/main.blade.php
● resources/views/home.blade.php
● resources/views/produk/index.blade.php
● resources/views/produk/show.blade.php
● routes/web.php
