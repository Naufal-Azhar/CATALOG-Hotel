@extends('layouts.main')

@section('title', 'Kamar - Nirwana Grand Hotel')
@section('body_class', 'rooms-bg')

@section('content')
    @php
        $allRooms = $products->flatten(1);
        $minPrice = $allRooms->min('harga');
        $maxPrice = $allRooms->max('harga');
        $reservedIds = session('reservation_cart', []);
        $facilities = ['Wi-Fi cepat', 'Sarapan tersedia', 'Balkon hotel', 'Kolam privat suite', 'Galeri sudut kamar', 'Akses tamu aman'];
    @endphp

    <section class="soft-shell p-4 p-lg-5 mb-4" data-aos="fade-up">
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-end gap-4">
            <div class="col-lg-8">
                <p class="eyebrow mb-2">Hotel Room Finder</p>
                <h1 class="display-5 fw-bold mb-3">Pilih kamar yang paling cocok untuk stay kamu.</h1>
                <p class="text-secondary mb-0">Kamar ditata per kategori, lengkap dengan foto preview, fasilitas, harga, dan tombol reservasi supaya tidak terasa kosong.</p>
            </div>
            <div class="ota-panel p-3">
                <span class="deal-badge d-inline-block mb-2">4.9/5 Guest Rating</span>
                <p class="text-secondary small mb-0">{{ $allRooms->count() }} kamar tersedia</p>
            </div>
        </div>
    </section>

    <section class="row g-3 mb-4" data-aos="fade-up">
        @foreach ($facilities as $facility)
            <div class="col-6 col-lg-2">
                <span class="chip w-100 h-100 justify-content-center align-items-center text-center">{{ $facility }}</span>
            </div>
        @endforeach
    </section>

    <section class="room-list-shell">
        <aside class="sticky-filter">
            <div class="ota-panel p-4 mb-3" data-aos="fade-right">
                <p class="eyebrow mb-2">Filter Kamar</p>
                <h2 class="h4 fw-bold mb-3">Cari berdasarkan kebutuhan</h2>
                <div class="d-grid gap-3">
                    <div>
                        <small class="text-secondary d-block mb-1">Rentang harga</small>
                        <strong>Rp {{ number_format($minPrice, 0, ',', '.') }} - Rp {{ number_format($maxPrice, 0, ',', '.') }}</strong>
                    </div>
                    <div>
                        <small class="text-secondary d-block mb-2">Kategori</small>
                        <div class="d-flex flex-wrap gap-2">
                            @foreach ($products as $category => $rooms)
                                <a class="chip path-action" href="#{{ \Illuminate\Support\Str::slug($category) }}">{{ $category }}</a>
                            @endforeach
                        </div>
                    </div>
                    <div class="p-3 rounded-4" style="background: rgba(48, 123, 98, 0.10);">
                        <strong>Reservasi aktif</strong>
                        <p class="text-secondary small mb-2">{{ count($reservedIds) }} kamar masuk daftar reservasi.</p>
                        <a href="{{ route('reservasi.index') }}" class="btn btn-hotel btn-sm rounded-pill px-3">Lihat Reservasi</a>
                    </div>
                </div>
            </div>

            <div class="ota-panel p-4" data-aos="fade-right" data-aos-delay="80">
                <p class="eyebrow mb-2">Catatan Balkon</p>
                <p class="text-secondary small mb-0">Balkon adalah platform/lantai tambahan yang menjorok keluar dari dinding bangunan bertingkat dan dilindungi pagar pembatas.</p>
            </div>
        </aside>

        <div>
            <section class="ota-panel p-4 mb-4" data-aos="fade-up">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                    <div>
                        <p class="eyebrow mb-2">Rekomendasi Hari Ini</p>
                        <h2 class="h3 fw-bold mb-1">Medium room untuk stay santai, suite untuk experience penuh.</h2>
                        <p class="text-secondary mb-0">Klik detail untuk cek galeri setiap sudut, atau langsung reservasi dari kartu kamar.</p>
                    </div>
                    <a href="#kamar-suite" class="btn btn-gold rounded-pill px-4">Lihat Suite</a>
                </div>
            </section>

            @foreach ($products as $category => $rooms)
                <section class="mb-5" id="{{ \Illuminate\Support\Str::slug($category) }}">
                    <div class="d-flex align-items-center justify-content-between gap-3 mb-3" data-aos="fade-up">
                        <div>
                            <p class="eyebrow mb-2">Kategori</p>
                            <h2 class="fw-bold mb-0">{{ $category }}</h2>
                        </div>
                        <span class="chip">{{ $rooms->count() }} kamar tersedia</span>
                    </div>

                    <div class="d-grid gap-3">
                        @foreach ($rooms as $product)
                            <article class="ota-panel p-3 room-card-horizontal" data-aos="fade-up" data-aos-delay="{{ $loop->index * 70 }}">
                                <div class="room-thumb-grid">
                                    @foreach (array_slice($product['galeri'], 0, 3) as $image)
                                        <img src="{{ $image['url'] }}" alt="{{ $image['label'] }}">
                                    @endforeach
                                </div>

                                <div class="d-flex flex-column">
                                    <div class="d-flex flex-column flex-xl-row justify-content-between gap-3 mb-3">
                                        <div>
                                            <div class="d-flex flex-wrap gap-2 mb-2">
                                                <span class="deal-badge">{{ $product['status'] }}</span>
                                                <span class="chip">{{ $product['luas'] }}</span>
                                                <span class="chip">{{ $product['kapasitas'] }}</span>
                                            </div>
                                            <h3 class="fw-bold mb-2">{{ $product['nama'] }}</h3>
                                            <p class="text-secondary mb-0">{{ $product['deskripsi'] }}</p>
                                        </div>
                                        <div class="text-xl-end flex-shrink-0">
                                            <small class="text-secondary">Mulai dari</small>
                                            <p class="price h4 mb-1">Rp {{ number_format($product['harga'], 0, ',', '.') }}</p>
                                            <small class="text-secondary">per kamar / malam</small>
                                        </div>
                                    </div>

                                    <div class="d-flex flex-wrap gap-2 mb-3">
                                        @foreach ($product['komposisi'] as $item)
                                            <span class="chip">{{ $item }}</span>
                                        @endforeach
                                    </div>

                                    <div class="mt-auto d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 pt-3 border-top">
                                        <div class="text-secondary small">
                                            Preview foto, fasilitas, kapasitas, dan bagian ruangan tersedia di detail.
                                        </div>
                                        <div class="d-flex flex-wrap gap-2">
                                            <a href="{{ route('produk.show', $product['id']) }}" class="btn btn-outline-secondary rounded-pill px-4">Detail</a>
                                            <form action="{{ route('reservasi.store', $product['id']) }}" method="POST">
                                                @csrf
                                                <button class="btn btn-hotel rounded-pill px-4" type="submit">
                                                    {{ in_array($product['id'], $reservedIds, true) ? 'Sudah Direservasi' : 'Reservasi Kamar' }}
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </section>
            @endforeach
        </div>
    </section>
@endsection
