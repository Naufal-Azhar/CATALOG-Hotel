@extends('layouts.main')

@section('title', 'Detail Kamar - Nirwana Grand Hotel')
@section('body_class', 'rooms-bg')

@section('content')
    @if ($product)
        <section class="row g-4 align-items-stretch mb-5">
            <div class="col-lg-7" data-aos="fade-right">
                <div class="hotel-card h-100 p-4 p-lg-5">
                    <span class="chip mb-3">{{ $product['kategori'] }} - {{ $product['status'] }}</span>
                    <h1 class="display-5 fw-bold mb-3">{{ $product['nama'] }}</h1>
                    <p class="lead text-secondary">{{ $product['deskripsi'] }}</p>
                    <p class="price display-6 mb-4">Rp {{ number_format($product['harga'], 0, ',', '.') }} / malam</p>

                    <div class="row g-3 mb-4">
                        <div class="col-sm-6">
                            <div class="soft-shell p-3">
                                <strong>Luas Kamar</strong>
                                <p class="mb-0">{{ $product['luas'] }}</p>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="soft-shell p-3">
                                <strong>Kapasitas</strong>
                                <p class="mb-0">{{ $product['kapasitas'] }}</p>
                            </div>
                        </div>
                    </div>

                    <h2 class="h5 fw-bold">Bagian Ruangan</h2>
                    <div class="d-flex flex-wrap gap-2 mb-4">
                        @foreach ($product['komposisi'] as $item)
                            <span class="chip">{{ $item }}</span>
                        @endforeach
                    </div>

                    <h2 class="h5 fw-bold">Fasilitas</h2>
                    <ul class="list-group list-group-flush mb-4">
                        @foreach ($product['fasilitas'] as $facility)
                            <li class="list-group-item bg-transparent px-0">{{ $facility }}</li>
                        @endforeach
                    </ul>

                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('produk.index') }}" class="btn btn-outline-secondary rounded-pill px-4">Kembali ke Kamar</a>
                        <form action="{{ route('reservasi.store', $product['id']) }}" method="POST">
                            @csrf
                            <button class="btn btn-hotel rounded-pill px-4" type="submit">Reservasi Kamar</button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-lg-5" data-aos="fade-left">
                <img src="{{ $product['galeri'][0]['url'] }}" class="gallery-img h-100" alt="{{ $product['nama'] }}" style="min-height: 480px;">
            </div>
        </section>

        <section>
            <div class="mb-4" data-aos="fade-up">
                <p class="eyebrow mb-2">Room Corners</p>
                <h2 class="fw-bold">Galeri setiap sudut kamar</h2>
            </div>
            <div class="row g-4">
                @foreach ($product['galeri'] as $image)
                    <div class="col-md-6 col-xl-4" data-aos="zoom-in" data-aos-delay="{{ $loop->index * 70 }}">
                        <div class="hotel-card p-3 h-100">
                            <img src="{{ $image['url'] }}" class="gallery-img mb-3" alt="{{ $image['label'] }}">
                            <h3 class="h5 fw-bold mb-0">{{ $image['label'] }}</h3>
                            @if ($image['label'] === 'Balkon')
                                <p class="text-secondary small mt-2 mb-0">Platform luar bertingkat dengan pagar pembatas.</p>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @else
        <div class="card hotel-card">
            <div class="card-body p-5 text-center">
                <span class="chip mb-3">Tidak ditemukan</span>
                <h1 class="fw-bold">Produk tidak tersedia</h1>
                <p class="text-secondary">ID kamar yang diminta tidak ada di katalog.</p>
                <a href="{{ route('produk.index') }}" class="btn btn-hotel rounded-pill px-4">Kembali ke Kamar</a>
            </div>
        </div>
    @endif
@endsection
