<?php

namespace App\Http\Controllers;

class HomeController extends Controller
{
    public function index()
    {
        $namaHotel = 'Nirwana Grand Hotel';
        $sambutan = 'Temukan kamar kosong, bandingkan suasana tiap ruang, lalu pilih pengalaman menginap yang paling pas untuk ritme perjalanan Anda.';
        $visi = 'Menjadi hotel pilihan untuk tamu yang mencari tempat istirahat tenang, hangat, dan terasa personal.';
        $misi = 'Menyajikan katalog kamar yang jelas, nyaman dilihat, dan membantu tamu mengambil keputusan dengan cepat.';

        $highlights = [
            ['label' => 'Kategori Kamar', 'value' => '3'],
            ['label' => 'Galeri Sudut Kamar', 'value' => '18+'],
            ['label' => 'Rating Tamu', 'value' => '4.9'],
            ['label' => 'Akses Katalog', 'value' => 'Login'],
        ];

        $roomTeasers = [
            [
                'nama' => 'Kamar Biasa',
                'deskripsi' => 'Untuk stay singkat: tempat tidur, kamar mandi, dan balkon privat.',
                'gambar' => 'https://images.unsplash.com/photo-1590490360182-c33d57733427?auto=format&fit=crop&w=1200&q=80',
            ],
            [
                'nama' => 'Kamar Medium',
                'deskripsi' => 'Lebih lega dengan ruang tamu, kamar tidur, dan balkon untuk sore santai.',
                'gambar' => 'https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?auto=format&fit=crop&w=1200&q=80',
            ],
            [
                'nama' => 'Kamar Suite',
                'deskripsi' => 'Ruang premium lengkap dengan lounge, balkon, bath area, dan kolam privat.',
                'gambar' => 'https://images.unsplash.com/photo-1571896349842-33c89424de2d?auto=format&fit=crop&w=1200&q=80',
            ],
        ];

        $experiences = [
            ['judul' => 'Quiet Arrival', 'teks' => 'Lobby dibuat rendah distraksi supaya tamu langsung merasa tenang saat datang.'],
            ['judul' => 'Room Preview', 'teks' => 'Setiap kamar punya galeri sudut ruangan agar pilihan terasa lebih nyata.'],
            ['judul' => 'Easy Guest Pass', 'teks' => 'Login atau register singkat sebelum melihat kamar kosong yang bisa ditempati.'],
        ];

        $reviews = [
            ['nama' => 'Alya Putri', 'rating' => 5, 'review' => 'Kamarnya wangi, balkon nyaman, dan katalog fotonya membantu banget sebelum booking.'],
            ['nama' => 'Raka Pratama', 'rating' => 5, 'review' => 'Suite pool-nya terasa privat. Detail ruang santai dan kamar mandi sesuai ekspektasi.'],
            ['nama' => 'Nadia Sari', 'rating' => 4, 'review' => 'UI katalognya adem di mata, gampang pilih kamar medium buat keluarga kecil.'],
            ['nama' => 'Bima Ardi', 'rating' => 5, 'review' => 'Check room kosong cepat, foto sudut kamar lengkap, dan tampilannya terasa premium.'],
            ['nama' => 'Clara Winata', 'rating' => 5, 'review' => 'Pilihan kamar biasa tetap terlihat rapi. Balkon kecilnya jadi nilai plus.'],
            ['nama' => 'Dimas Rey', 'rating' => 4, 'review' => 'Navigasi simpel, warna tidak capek dilihat, dan tombol detail kamar jelas.'],
        ];

        return view('home', compact(
            'namaHotel',
            'sambutan',
            'visi',
            'misi',
            'highlights',
            'roomTeasers',
            'experiences',
            'reviews'
        ));
    }
}
