@extends('layouts.main')

@section('title', 'Register Tamu - Nirwana Grand Hotel')
@section('body_class', 'auth-bg')

@section('content')
    <section class="auth-panel mx-auto soft-shell p-4 p-lg-5" data-aos="fade-up">
        <p class="eyebrow mb-2">Create Guest Pass</p>
        <h1 class="fw-bold mb-3">Daftar untuk membuka katalog kamar.</h1>
        <p class="text-secondary mb-4">Setelah daftar, Anda langsung bisa melihat kamar kosong berdasarkan kategori.</p>

        <form action="{{ route('register.store') }}" method="POST" class="d-grid gap-3">
            @csrf
            <div>
                <label class="form-label fw-bold" for="name">Nama</label>
                <input class="form-control @error('name') is-invalid @enderror" id="name" name="name" type="text" value="{{ old('name') }}" placeholder="Nama tamu" required>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div>
                <label class="form-label fw-bold" for="email">Email</label>
                <input class="form-control @error('email') is-invalid @enderror" id="email" name="email" type="email" value="{{ old('email') }}" placeholder="nama@email.com" required>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div>
                <label class="form-label fw-bold" for="password">Password</label>
                <input class="form-control @error('password') is-invalid @enderror" id="password" name="password" type="password" placeholder="Minimal 4 karakter" required>
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <button class="btn btn-gold rounded-pill py-3" type="submit">Register & Lihat Kamar</button>
        </form>

        <p class="text-secondary mt-4 mb-0">Sudah punya akses? <a href="{{ route('login') }}">Login di sini</a>.</p>
    </section>
@endsection
