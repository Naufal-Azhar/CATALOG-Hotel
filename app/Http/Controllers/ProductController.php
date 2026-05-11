<?php

namespace App\Http\Controllers;

class ProductController extends Controller
{
    public static function rooms(): array
    {
        return [
            [
                'id' => 1,
                'nama' => 'Biasa Garden Balcony',
                'harga' => 680000,
                'kategori' => 'Kamar Biasa',
                'deskripsi' => 'Kamar ringkas untuk dua tamu dengan tempat tidur nyaman, kamar mandi, dan balkon hijau.',
                'luas' => '28 m2',
                'kapasitas' => '2 tamu',
                'status' => 'Kosong',
                'komposisi' => ['Tempat tidur', 'Kamar mandi', 'Balkon'],
                'fasilitas' => ['Queen bed', 'Rain shower', 'Smart TV', 'Wi-Fi', 'Tea corner'],
                'galeri' => [
                    ['label' => 'Tempat Tidur', 'url' => 'https://images.unsplash.com/photo-1590490360182-c33d57733427?auto=format&fit=crop&w=1200&q=80'],
                    ['label' => 'Kamar Mandi', 'url' => 'https://images.unsplash.com/photo-1584622650111-993a426fbf0a?auto=format&fit=crop&w=1200&q=80'],
                    ['label' => 'Balkon', 'url' => 'https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&w=1200&q=80'],
                ],
            ],
            [
                'id' => 2,
                'nama' => 'Biasa Calm Studio',
                'harga' => 720000,
                'kategori' => 'Kamar Biasa',
                'deskripsi' => 'Studio hotel bernuansa tenang untuk tamu solo atau pasangan yang ingin istirahat cepat.',
                'luas' => '30 m2',
                'kapasitas' => '2 tamu',
                'status' => 'Kosong',
                'komposisi' => ['Tempat tidur', 'Kamar mandi', 'Balkon'],
                'fasilitas' => ['King bed', 'Standing shower', 'Work nook', 'Wi-Fi', 'Private balcony'],
                'galeri' => [
                    ['label' => 'Tempat Tidur', 'url' => 'https://images.unsplash.com/photo-1566665797739-1674de7a421a?auto=format&fit=crop&w=1200&q=80'],
                    ['label' => 'Kamar Mandi', 'url' => 'https://images.unsplash.com/photo-1600566752355-35792bedcfea?auto=format&fit=crop&w=1200&q=80'],
                    ['label' => 'Balkon', 'url' => 'https://images.unsplash.com/photo-1549294413-26f195200c16?auto=format&fit=crop&w=1200&q=80'],
                ],
            ],
            [
                'id' => 3,
                'nama' => 'Medium City Living',
                'harga' => 1180000,
                'kategori' => 'Kamar Medium',
                'deskripsi' => 'Kamar lebih lega dengan ruang tamu kecil, kamar tidur privat, dan balkon menghadap kota.',
                'luas' => '46 m2',
                'kapasitas' => '3 tamu',
                'status' => 'Kosong',
                'komposisi' => ['Ruang tamu', 'Kamar tidur', 'Balkon'],
                'fasilitas' => ['King bed', 'Living corner', 'Mini bar', 'Sofa', 'City balcony'],
                'galeri' => [
                    ['label' => 'Ruang Tamu', 'url' => 'https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?auto=format&fit=crop&w=1200&q=80'],
                    ['label' => 'Kamar Tidur', 'url' => 'https://images.unsplash.com/photo-1611892440504-42a792e24d32?auto=format&fit=crop&w=1200&q=80'],
                    ['label' => 'Balkon', 'url' => 'https://images.unsplash.com/photo-1512918728675-ed5a9ecdebfd?auto=format&fit=crop&w=1200&q=80'],
                ],
            ],
            [
                'id' => 4,
                'nama' => 'Medium Terrace Lounge',
                'harga' => 1320000,
                'kategori' => 'Kamar Medium',
                'deskripsi' => 'Unit medium dengan lounge hangat, kamar tidur nyaman, dan balkon teras untuk bersantai sore.',
                'luas' => '50 m2',
                'kapasitas' => '3 tamu',
                'status' => 'Kosong',
                'komposisi' => ['Ruang tamu', 'Kamar tidur', 'Balkon'],
                'fasilitas' => ['Queen bed', 'Lounge sofa', 'Coffee set', 'Bathtub', 'Terrace balcony'],
                'galeri' => [
                    ['label' => 'Ruang Tamu', 'url' => 'https://images.unsplash.com/photo-1600607687920-4e2a09cf159d?auto=format&fit=crop&w=1200&q=80'],
                    ['label' => 'Kamar Tidur', 'url' => 'https://images.unsplash.com/photo-1618773928121-c32242e63f39?auto=format&fit=crop&w=1200&q=80'],
                    ['label' => 'Balkon', 'url' => 'https://images.unsplash.com/photo-1560185008-b033106af5c3?auto=format&fit=crop&w=1200&q=80'],
                ],
            ],
            [
                'id' => 5,
                'nama' => 'Suite Pool Sanctuary',
                'harga' => 2850000,
                'kategori' => 'Kamar Suite',
                'deskripsi' => 'Suite eksklusif dengan ruang tamu luas, balkon, kamar mandi premium, kolam renang, dan ruang santai.',
                'luas' => '92 m2',
                'kapasitas' => '5 tamu',
                'status' => 'Kosong',
                'komposisi' => ['Ruang tamu', 'Balkon', 'Kamar mandi', 'Kolam renang', 'Ruang santai'],
                'fasilitas' => ['King bed', 'Private pool', 'Deep soaking tub', 'Dining lounge', 'Butler call'],
                'galeri' => [
                    ['label' => 'Ruang Tamu', 'url' => 'https://images.unsplash.com/photo-1600607688969-a5bfcd646154?auto=format&fit=crop&w=1200&q=80'],
                    ['label' => 'Balkon', 'url' => 'https://images.unsplash.com/photo-1574691250077-03a929faece5?auto=format&fit=crop&w=1200&q=80'],
                    ['label' => 'Kamar Mandi', 'url' => 'https://images.unsplash.com/photo-1600566753151-384129cf4e3e?auto=format&fit=crop&w=1200&q=80'],
                    ['label' => 'Kolam Renang', 'url' => 'https://images.unsplash.com/photo-1571896349842-33c89424de2d?auto=format&fit=crop&w=1200&q=80'],
                    ['label' => 'Ruang Santai', 'url' => 'https://images.unsplash.com/photo-1600210491369-e753d80a41f3?auto=format&fit=crop&w=1200&q=80'],
                ],
            ],
            [
                'id' => 6,
                'nama' => 'Suite Horizon Retreat',
                'harga' => 3400000,
                'kategori' => 'Kamar Suite',
                'deskripsi' => 'Suite premium untuk tamu keluarga atau honeymoon dengan ruang santai privat dan panorama terbuka.',
                'luas' => '110 m2',
                'kapasitas' => '6 tamu',
                'status' => 'Kosong',
                'komposisi' => ['Ruang tamu', 'Balkon', 'Kamar mandi', 'Kolam renang', 'Ruang santai'],
                'fasilitas' => ['Master bedroom', 'Private pool', 'Outdoor lounge', 'Jacuzzi', 'Breakfast set'],
                'galeri' => [
                    ['label' => 'Ruang Tamu', 'url' => 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1200&q=80'],
                    ['label' => 'Balkon', 'url' => 'https://images.unsplash.com/photo-1600566753376-12c8ab7fb75b?auto=format&fit=crop&w=1200&q=80'],
                    ['label' => 'Kamar Mandi', 'url' => 'https://images.unsplash.com/photo-1600566753051-f0b89df2dd90?auto=format&fit=crop&w=1200&q=80'],
                    ['label' => 'Kolam Renang', 'url' => 'https://images.unsplash.com/photo-1564501049412-61c2a3083791?auto=format&fit=crop&w=1200&q=80'],
                    ['label' => 'Ruang Santai', 'url' => 'https://images.unsplash.com/photo-1600607688960-e095ff83135c?auto=format&fit=crop&w=1200&q=80'],
                ],
            ],
        ];
    }

    public function index()
    {
        if (! session()->has('hotel_user')) {
            return redirect()->route('login')->with('notice', 'Silakan login atau daftar dulu untuk melihat halaman kamar.');
        }

        $products = collect(self::rooms())
            ->where('status', 'Kosong')
            ->groupBy('kategori');

        return view('produk.index', compact('products'));
    }

    public function show(int $id)
    {
        if (! session()->has('hotel_user')) {
            return redirect()->route('login')->with('notice', 'Silakan login atau daftar dulu untuk melihat detail kamar.');
        }

        $product = collect(self::rooms())->firstWhere('id', $id);

        return view('produk.show', compact('product'));
    }
}
