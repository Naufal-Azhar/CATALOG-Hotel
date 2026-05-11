@extends('layouts.main')

@section('title', 'Reservasi Kamar - Nirwana Grand Hotel')
@section('body_class', 'rooms-bg')

@section('content')
    <section class="soft-shell p-4 p-lg-5 mb-4" data-aos="fade-up">
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-end gap-3">
            <div>
                <p class="eyebrow mb-2">Checkout Preview</p>
                <h1 class="display-5 fw-bold mb-3">Reservasi Kamar</h1>
                <p class="text-secondary mb-0">Tempat melihat kamar yang dipilih, total checkout, resi reservasi, dan scan code untuk check-in hotel.</p>
            </div>
            <button class="btn btn-gold rounded-pill px-4" type="button" onclick="window.print()">Cetak Resi Checkout</button>
        </div>
    </section>

    @if ($rooms->isEmpty())
        <section class="ota-panel p-5 text-center" data-aos="fade-up">
            <p class="eyebrow mb-2">Belum Ada Reservasi</p>
            <h2 class="fw-bold mb-3">Belum ada kamar yang masuk checkout.</h2>
            <p class="text-secondary">Pilih kamar dulu dari halaman Kamar, lalu tekan tombol Reservasi Kamar.</p>
            <a href="{{ route('produk.index') }}" class="btn btn-hotel rounded-pill px-4">Pilih Kamar</a>
        </section>
    @else
        <section class="row g-4">
            <div class="col-lg-8">
                <div class="d-grid gap-3">
                    @foreach ($rooms as $room)
                        <article class="ota-panel p-3 room-card-horizontal" data-aos="fade-up" data-aos-delay="{{ $loop->index * 70 }}">
                            <div class="room-thumb-grid">
                                @foreach (array_slice($room['galeri'], 0, 3) as $image)
                                    <img src="{{ $image['url'] }}" alt="{{ $image['label'] }}">
                                @endforeach
                            </div>
                            <div class="d-flex flex-column">
                                <div class="d-flex flex-column flex-xl-row justify-content-between gap-3 mb-3">
                                    <div>
                                        <span class="deal-badge d-inline-block mb-2">Siap check-in</span>
                                        <h2 class="h3 fw-bold">{{ $room['nama'] }}</h2>
                                        <p class="text-secondary mb-0">{{ $room['deskripsi'] }}</p>
                                    </div>
                                    <div class="text-xl-end">
                                        <small class="text-secondary">Subtotal</small>
                                        <p class="price h4 mb-0">Rp {{ number_format($room['harga'], 0, ',', '.') }}</p>
                                    </div>
                                </div>

                                <div class="d-flex flex-wrap gap-2 mb-3">
                                    <span class="chip">{{ $room['kategori'] }}</span>
                                    <span class="chip">{{ $room['luas'] }}</span>
                                    <span class="chip">{{ $room['kapasitas'] }}</span>
                                </div>

                                <div class="mt-auto d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 pt-3 border-top">
                                    <a href="{{ route('produk.show', $room['id']) }}" class="btn btn-outline-secondary rounded-pill px-4">Lihat Detail</a>
                                    <form action="{{ route('reservasi.remove', $room['id']) }}" method="POST">
                                        @csrf
                                        <button class="btn btn-outline-danger rounded-pill px-4" type="submit">Hapus</button>
                                    </form>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>

            <div class="col-lg-4">
                <aside class="receipt-card p-4 sticky-filter" data-aos="fade-left">
                    <p class="eyebrow mb-2">Resi Checkout</p>
                    <h2 class="fw-bold mb-3">Scan untuk check-in</h2>
                    <div class="qr-scan mx-auto mb-3" aria-label="Kode scan check-in"></div>
                    <div class="text-center mb-4">
                        <strong>{{ $checkInCode }}</strong>
                        <p class="text-secondary small mb-0">Tunjukkan kode ini ke resepsionis saat check-in.</p>
                    </div>

                    <div class="d-grid gap-3">
                        <div class="d-flex justify-content-between">
                            <span class="text-secondary">Nama tamu</span>
                            <strong>{{ session('hotel_user.name') }}</strong>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-secondary">Jumlah kamar</span>
                            <strong>{{ $rooms->count() }}</strong>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-secondary">Estimasi total</span>
                            <strong>Rp {{ number_format($total, 0, ',', '.') }}</strong>
                        </div>
                        <hr>
                        <button class="btn btn-hotel rounded-pill py-3" type="button" onclick="window.print()">Cetak Resi</button>
                        <a href="{{ route('produk.index') }}" class="btn btn-outline-secondary rounded-pill py-3">Tambah Kamar</a>
                    </div>
                </aside>
            </div>
        </section>
    @endif
@endsection
