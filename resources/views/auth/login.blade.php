@extends('layouts.main')

@section('title', 'Login Tamu - Nirwana Grand Hotel')
@section('body_class', 'auth-bg')

@section('content')
    <section class="auth-panel mx-auto soft-shell p-4 p-lg-5" data-aos="fade-up">
        <p class="eyebrow mb-2">Guest Access</p>
        <h1 class="fw-bold mb-3">Login untuk melihat kamar kosong.</h1>
        <p class="text-secondary mb-4">Masuk sebagai tamu agar katalog kamar yang tersedia bisa dibuka.</p>

        <form action="{{ route('login.store') }}" method="POST" class="d-grid gap-3">
            @csrf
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
            <button class="btn btn-hotel rounded-pill py-3" type="submit">Login</button>
        </form>

        <p class="text-secondary mt-4 mb-0">Belum punya akses? <a href="{{ route('register') }}">Daftar sebagai tamu</a>.</p>
    </section>
@endsection
