<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Nirwana Grand Hotel')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">
    <style>
        :root {
            --ink: #17324d;
            --ink-soft: #4e6172;
            --mist: #eef4f2;
            --cream: #fbf7ee;
            --sand: #e7d6bd;
            --sage: #7f927d;
            --gold: #c59b58;
            --white: #fffdf8;
        }

        body {
            background:
                radial-gradient(circle at 12% 10%, rgba(197, 155, 88, 0.20), transparent 28%),
                radial-gradient(circle at 85% 5%, rgba(127, 146, 125, 0.22), transparent 34%),
                linear-gradient(135deg, var(--cream) 0%, var(--mist) 58%, #e9efe9 100%);
            color: var(--ink);
            font-family: "Manrope", sans-serif;
            min-height: 100vh;
        }

        body.home-bg,
        body.rooms-bg,
        body.auth-bg {
            background-attachment: fixed;
            background-size: cover;
        }

        body.home-bg {
            background:
                linear-gradient(135deg, rgba(251, 247, 238, 0.92), rgba(238, 244, 242, 0.86)),
                url("https://images.unsplash.com/photo-1540541338287-41700207dee6?auto=format&fit=crop&w=1800&q=80");
            background-attachment: fixed;
            background-position: center;
            background-size: cover;
        }

        body.rooms-bg {
            background:
                linear-gradient(135deg, rgba(244, 250, 246, 0.94), rgba(239, 246, 242, 0.88)),
                url("https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1800&q=80");
            background-attachment: fixed;
            background-position: center;
            background-size: cover;
        }

        body.auth-bg {
            background:
                radial-gradient(circle at 18% 10%, rgba(197, 155, 88, 0.22), transparent 28%),
                linear-gradient(135deg, rgba(234, 244, 236, 0.96), rgba(248, 241, 226, 0.92)),
                url("https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=1800&q=80");
            background-attachment: fixed;
            background-position: center;
            background-size: cover;
        }

        h1,
        h2,
        h3,
        .navbar-brand {
            font-family: "Playfair Display", serif;
        }

        .navbar {
            background: rgba(251, 247, 238, 0.82);
            border-bottom: 1px solid rgba(23, 50, 77, 0.08);
            backdrop-filter: blur(16px);
        }

        .navbar-brand,
        .nav-link {
            color: var(--ink) !important;
        }

        .nav-link.active {
            color: var(--gold) !important;
            font-weight: 800;
        }

        .soft-shell {
            background: rgba(255, 253, 248, 0.74);
            border: 1px solid rgba(23, 50, 77, 0.08);
            border-radius: 34px;
            box-shadow: 0 24px 80px rgba(23, 50, 77, 0.10);
        }

        .hero {
            background:
                linear-gradient(110deg, rgba(23, 50, 77, 0.82), rgba(23, 50, 77, 0.24)),
                url("https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=1800&q=80");
            background-position: center;
            background-size: cover;
            border-radius: 36px;
            color: #fff;
            overflow: hidden;
            padding: 112px 36px;
            position: relative;
        }

        .home-hero {
            min-height: 620px;
            padding: 46px;
        }

        .booking-ribbon {
            background: rgba(255, 253, 248, 0.92);
            border: 1px solid rgba(255, 255, 255, 0.46);
            border-radius: 28px;
            box-shadow: 0 24px 70px rgba(23, 50, 77, 0.18);
            color: var(--ink);
        }

        .path-action {
            text-align: center;
            text-decoration: none;
            transition: transform 180ms ease, background 180ms ease, color 180ms ease;
        }

        .path-action:hover {
            background: var(--ink);
            color: #fff;
            transform: translateY(-2px);
        }

        .eyebrow {
            color: var(--gold);
            font-size: 0.78rem;
            font-weight: 800;
            letter-spacing: 0.18em;
            text-transform: uppercase;
        }

        .hotel-card {
            background: rgba(255, 253, 248, 0.88);
            border: 1px solid rgba(23, 50, 77, 0.08);
            border-radius: 28px;
            box-shadow: 0 18px 54px rgba(23, 50, 77, 0.09);
            overflow: hidden;
            transition: transform 220ms ease, box-shadow 220ms ease;
        }

        .hotel-card:hover {
            box-shadow: 0 24px 70px rgba(23, 50, 77, 0.14);
            transform: translateY(-4px);
        }

        .ota-panel {
            background: rgba(255, 253, 248, 0.92);
            border: 1px solid rgba(23, 50, 77, 0.08);
            border-radius: 26px;
            box-shadow: 0 18px 44px rgba(23, 50, 77, 0.08);
        }

        .search-pill {
            background: #fff;
            border: 1px solid rgba(23, 50, 77, 0.10);
            border-radius: 18px;
            padding: 14px 16px;
        }

        .deal-badge {
            background: rgba(48, 123, 98, 0.12);
            border: 1px solid rgba(48, 123, 98, 0.18);
            border-radius: 999px;
            color: #307b62;
            font-weight: 800;
            padding: 0.42rem 0.75rem;
        }

        .room-card-horizontal {
            display: grid;
            gap: 22px;
            grid-template-columns: 260px minmax(0, 1fr);
        }

        .room-thumb-grid {
            display: grid;
            gap: 8px;
            grid-template-columns: 1fr 1fr;
        }

        .room-thumb-grid img:first-child {
            grid-column: span 2;
        }

        .room-thumb-grid img {
            aspect-ratio: 16 / 9;
            border-radius: 18px;
            object-fit: cover;
            width: 100%;
        }

        .room-list-shell {
            display: grid;
            gap: 24px;
            grid-template-columns: 280px minmax(0, 1fr);
        }

        .sticky-filter {
            position: sticky;
            top: 92px;
        }

        .reservation-link {
            background: rgba(197, 155, 88, 0.16);
            border: 1px solid rgba(197, 155, 88, 0.26);
            border-radius: 999px;
            color: var(--ink) !important;
            font-weight: 800;
            padding-inline: 0.9rem !important;
        }

        .floating-reservation {
            background: var(--ink);
            border-radius: 999px;
            bottom: 22px;
            box-shadow: 0 18px 48px rgba(23, 50, 77, 0.28);
            color: #fff;
            font-weight: 800;
            padding: 14px 18px;
            position: fixed;
            right: 22px;
            text-decoration: none;
            z-index: 20;
        }

        .floating-reservation:hover {
            background: #244866;
            color: #fff;
        }

        .receipt-card {
            background:
                linear-gradient(135deg, rgba(255, 253, 248, 0.96), rgba(238, 244, 242, 0.94));
            border: 1px dashed rgba(23, 50, 77, 0.22);
            border-radius: 28px;
        }

        .qr-scan {
            background:
                linear-gradient(90deg, var(--ink) 10px, transparent 10px) 0 0 / 24px 24px,
                linear-gradient(var(--ink) 10px, transparent 10px) 0 0 / 24px 24px,
                #fff;
            border: 10px solid #fff;
            border-radius: 20px;
            box-shadow: inset 0 0 0 2px rgba(23, 50, 77, 0.12);
            height: 150px;
            width: 150px;
        }

        .room-cover {
            height: 245px;
            object-fit: cover;
            width: 100%;
        }

        .teaser-card {
            min-height: 410px;
            position: relative;
        }

        .teaser-card::after {
            background: linear-gradient(180deg, transparent 15%, rgba(23, 50, 77, 0.82));
            content: "";
            inset: 0;
            position: absolute;
        }

        .teaser-card img {
            height: 100%;
            inset: 0;
            object-fit: cover;
            position: absolute;
            width: 100%;
        }

        .teaser-card-content {
            color: #fff;
            margin-top: 220px;
            position: relative;
            z-index: 1;
        }

        .gallery-img {
            aspect-ratio: 4 / 3;
            border-radius: 24px;
            object-fit: cover;
            width: 100%;
        }

        .chip {
            background: rgba(127, 146, 125, 0.14);
            border: 1px solid rgba(127, 146, 125, 0.22);
            border-radius: 999px;
            color: var(--ink);
            display: inline-flex;
            font-size: 0.86rem;
            font-weight: 700;
            padding: 0.46rem 0.8rem;
        }

        .price {
            color: var(--sage);
            font-weight: 800;
        }

        .btn-hotel {
            background: var(--ink);
            border: 0;
            color: #fff;
            font-weight: 800;
        }

        .btn-hotel:hover {
            background: #244866;
            color: #fff;
        }

        .btn-gold {
            background: var(--gold);
            border: 0;
            color: #fff;
            font-weight: 800;
        }

        .btn-gold:hover {
            background: #aa803d;
            color: #fff;
        }

        .auth-panel {
            max-width: 520px;
        }

        .form-control {
            border-color: rgba(23, 50, 77, 0.12);
            border-radius: 16px;
            padding: 0.85rem 1rem;
        }

        .review-stream {
            margin-inline: calc(50% - 50vw);
            overflow: hidden;
            position: relative;
        }

        .review-stream::before,
        .review-stream::after {
            content: "";
            height: 100%;
            pointer-events: none;
            position: absolute;
            top: 0;
            width: min(120px, 18vw);
            z-index: 2;
        }

        .review-stream::before {
            background: linear-gradient(90deg, var(--cream), transparent);
            left: 0;
        }

        .review-stream::after {
            background: linear-gradient(270deg, var(--cream), transparent);
            right: 0;
        }

        .review-track {
            animation: review-marquee 34s linear infinite;
            display: flex;
            gap: 18px;
            width: max-content;
        }

        .review-stream:hover .review-track,
        .review-stream.is-paused .review-track {
            animation-play-state: paused;
        }

        .review-card {
            background: rgba(255, 253, 248, 0.92);
            border: 1px solid rgba(23, 50, 77, 0.08);
            border-radius: 24px;
            box-shadow: 0 18px 44px rgba(23, 50, 77, 0.10);
            flex: 0 0 360px;
            padding: 22px;
        }

        .stars {
            color: var(--gold);
            letter-spacing: 0.12em;
        }

        @keyframes review-marquee {
            from {
                transform: translateX(0);
            }

            to {
                transform: translateX(-50%);
            }
        }

        footer {
            color: var(--ink-soft);
        }

        @media (max-width: 767.98px) {
            .home-hero {
                min-height: auto;
                padding: 32px 22px;
            }

            .review-card {
                flex-basis: 300px;
            }

            .room-card-horizontal {
                grid-template-columns: 1fr;
            }

            .room-list-shell {
                grid-template-columns: 1fr;
            }

            .sticky-filter {
                position: static;
            }
        }
    </style>
</head>
<body class="@yield('body_class')">
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container py-2">
            <a class="navbar-brand fw-bold" href="{{ route('home') }}">Nirwana Grand Hotel</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarHotel" aria-controls="navbarHotel" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarHotel">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('produk.*') ? 'active' : '' }}" href="{{ route('produk.index') }}">Kamar</a>
                    </li>
                    @if (session('hotel_user'))
                        @if (request()->routeIs('produk.*') || request()->routeIs('reservasi.*'))
                            <li class="nav-item">
                                <a class="nav-link reservation-link {{ request()->routeIs('reservasi.*') ? 'active' : '' }}" href="{{ route('reservasi.index') }}">
                                    Reservasi Kamar ({{ count(session('reservation_cart', [])) }})
                                </a>
                            </li>
                        @endif
                        <li class="nav-item">
                            <span class="chip">Halo, {{ session('hotel_user.name') }}</span>
                        </li>
                        <li class="nav-item">
                            <form action="{{ route('logout') }}" method="POST" class="m-0">
                                @csrf
                                <button class="btn btn-sm btn-outline-secondary rounded-pill px-3" type="submit">Logout</button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('login') ? 'active' : '' }}" href="{{ route('login') }}">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-sm btn-gold rounded-pill px-3" href="{{ route('register') }}">Register</a>
                        </li>
                    @endif
                </ul>
            </div>
        </div>
    </nav>

    <main class="container py-5">
        @if (session('success'))
            <div class="alert alert-success rounded-4 border-0 shadow-sm" data-aos="fade-down">{{ session('success') }}</div>
        @endif
        @if (session('notice'))
            <div class="alert alert-warning rounded-4 border-0 shadow-sm" data-aos="fade-down">{{ session('notice') }}</div>
        @endif

        @yield('content')
    </main>

    @if (session('hotel_user') && (request()->routeIs('produk.*') || request()->routeIs('reservasi.*')))
        <a class="floating-reservation" href="{{ route('reservasi.index') }}">
            Reservasi Kamar: {{ count(session('reservation_cart', [])) }}
        </a>
    @endif

    <footer class="py-4 mt-4">
        <div class="container d-flex flex-column flex-md-row justify-content-between gap-2">
            <span>&copy; {{ date('Y') }} Nirwana Grand Hotel</span>
            <span>Katalog kamar hotel dengan akses tamu berbasis session</span>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
    <script>
        AOS.init({
            duration: 760,
            easing: 'ease-out-cubic',
            once: true,
            offset: 70
        });
    </script>
    @stack('scripts')
</body>
</html>
