@extends('layouts.main')

@section('title', 'Home - Nirwana Grand Hotel')
@section('body_class', 'home-bg')

@section('content')
    <section class="hero home-hero mb-5 d-flex align-items-end" data-aos="fade-up">
        <div class="row g-4 align-items-end w-100">
            <div class="col-lg-7">
                <p class="eyebrow text-white-50 mb-3">Curated Hotel Catalog</p>
                <h1 class="display-3 fw-bold mb-4">{{ $namaHotel }}</h1>
                <p class="lead mb-4">{{ $sambutan }}</p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ session('hotel_user') ? route('produk.index') : route('register') }}" class="btn btn-gold btn-lg rounded-pill px-4">
                        {{ session('hotel_user') ? 'Lihat Kamar Kosong' : 'Daftar untuk Melihat Kamar' }}
                    </a>
                    <a href="{{ route('login') }}" class="btn btn-light btn-lg rounded-pill px-4">Masuk sebagai Tamu</a>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="booking-ribbon p-4" data-aos="fade-left" data-aos-delay="160">
                    <p class="eyebrow mb-2">Quick Guest Path</p>
                    <h2 class="h3 fw-bold mb-3">Masuk dulu, baru pilih kamar yang benar-benar kosong.</h2>
                    <div class="row g-3">
                        <div class="col-6">
                            <a class="chip path-action w-100 justify-content-center" href="{{ route('produk.index') }}">Register</a>
                        </div>
                        <div class="col-6">
                            <a class="chip path-action w-100 justify-content-center" href="{{ route('produk.index') }}">Lihat Kamar</a>
                        </div>
                        <div class="col-6">
                            <a class="chip path-action w-100 justify-content-center" href="{{ route('produk.index') }}">Cek Galeri</a>
                        </div>
                        <div class="col-6">
                            <a class="chip path-action w-100 justify-content-center" href="{{ route('produk.index') }}">Pilih Stay</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="row g-3 mb-5">
        @foreach ($highlights as $highlight)
            <div class="col-6 col-lg-3" data-aos="fade-up" data-aos-delay="{{ $loop->index * 70 }}">
                <div class="soft-shell p-4 h-100 text-center">
                    <p class="eyebrow mb-2">{{ $highlight['label'] }}</p>
                    <h2 class="display-6 fw-bold mb-0">{{ $highlight['value'] }}</h2>
                </div>
            </div>
        @endforeach
    </section>

    <section class="mb-5">
        <div class="d-flex flex-column flex-lg-row justify-content-between gap-3 mb-4" data-aos="fade-up">
            <div>
                <p class="eyebrow mb-2">Room Categories</p>
                <h2 class="display-6 fw-bold mb-0">Pilih kamar dari kebutuhan, bukan dari tebak-tebakan.</h2>
            </div>
            <p class="text-secondary col-lg-4 mb-0">Homepage dibuat seperti lobby digital: visual dulu, pilihan jelas, lalu CTA yang mengantar user ke katalog.</p>
        </div>

        <div class="row g-4">
            @foreach ($roomTeasers as $room)
                <div class="col-lg-4" data-aos="fade-up" data-aos-delay="{{ $loop->index * 90 }}">
                    <article class="hotel-card teaser-card p-4">
                        <img src="{{ $room['gambar'] }}" alt="{{ $room['nama'] }}">
                        <div class="teaser-card-content">
                            <span class="chip mb-3 bg-light">{{ $room['nama'] }}</span>
                            <h3 class="fw-bold">{{ $room['nama'] }}</h3>
                            <p class="mb-0 text-white-50">{{ $room['deskripsi'] }}</p>
                        </div>
                    </article>
                </div>
            @endforeach
        </div>
    </section>

    <section class="row g-4 align-items-stretch mb-5">
        <div class="col-lg-5" data-aos="fade-right">
            <div class="hotel-card h-100 p-4 p-lg-5">
                <span class="chip mb-3">Brand Direction</span>
                <h2 class="fw-bold mb-3">Tenang, jelas, dan tidak terlalu ramai.</h2>
                <p class="text-secondary">{{ $visi }}</p>
                <p class="text-secondary mb-0">{{ $misi }}</p>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="row g-4">
                @foreach ($experiences as $experience)
                    <div class="col-md-6 {{ $loop->first ? 'col-md-12' : '' }}" data-aos="fade-left" data-aos-delay="{{ $loop->index * 80 }}">
                        <div class="soft-shell p-4 h-100">
                            <p class="eyebrow mb-2">0{{ $loop->iteration }}</p>
                            <h3 class="fw-bold">{{ $experience['judul'] }}</h3>
                            <p class="text-secondary mb-0">{{ $experience['teks'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="mb-5" data-aos="fade-up">
        <div class="text-center mb-4">
            <p class="eyebrow mb-2">Guest Reviews</p>
            <h2 class="display-6 fw-bold mb-3">Apa kata tamu yang sudah menginap?</h2>
            <p class="text-secondary mb-0">Dekatkan kursor ke area review untuk menghentikan running text.</p>
        </div>

        <div class="review-stream py-3" id="reviewStream">
            <div class="review-track">
                @foreach (array_merge($reviews, $reviews) as $review)
                    <article class="review-card">
                        <div class="stars mb-3">
                            @for ($i = 0; $i < $review['rating']; $i++)
                                ★
                            @endfor
                        </div>
                        <p class="mb-3">"{{ $review['review'] }}"</p>
                        <strong>{{ $review['nama'] }}</strong>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="soft-shell p-4 p-lg-5 text-center" data-aos="zoom-in">
        <p class="eyebrow mb-2">Ready To Stay</p>
        <h2 class="display-6 fw-bold mb-3">Lihat kamar kosong dan pilih ruang yang paling pas.</h2>
        <p class="text-secondary mb-4">Register atau login dulu agar katalog kamar tersedia bisa dibuka.</p>
        <a href="{{ session('hotel_user') ? route('produk.index') : route('register') }}" class="btn btn-hotel btn-lg rounded-pill px-5">Mulai Pilih Kamar</a>
    </section>
@endsection

@push('scripts')
    <script>
        const reviewStream = document.getElementById('reviewStream');

        if (reviewStream) {
            document.addEventListener('mousemove', (event) => {
                const rect = reviewStream.getBoundingClientRect();
                const proximity = 90;
                const isNear = event.clientX >= rect.left - proximity
                    && event.clientX <= rect.right + proximity
                    && event.clientY >= rect.top - proximity
                    && event.clientY <= rect.bottom + proximity;

                reviewStream.classList.toggle('is-paused', isNear);
            });

            document.addEventListener('mouseleave', () => {
                reviewStream.classList.remove('is-paused');
            });
        }
    </script>
@endpush
