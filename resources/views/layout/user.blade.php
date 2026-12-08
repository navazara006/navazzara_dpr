<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Masakan Sunda Rumahan') — Dapur Razka</title>
    <script>
        (function () {
            const savedTheme = localStorage.getItem('dapur_razka_theme') || 'light';
            document.documentElement.setAttribute('data-bs-theme', savedTheme);
        })();
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,500;0,600;0,700;1,500;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        /* =========================================================
           DAPUR RAZKA — MASAKAN SUNDA RUMAHAN
           Tema Organik & Adem: Hijau Sage / Emerald & Warm Cream
           Font: Lora (Heading) + Plus Jakarta Sans (Body)
           ========================================================= */
        :root {
            --bg: #FAF7F0;
            --surface: #FFFFFF;
            --surface-2: #E8F0EA;
            --ink: #1F2937;
            --ink-dim: #6B7280;
            --primary: #2E5A44;
            --primary-hover: #234735;
            --sage: #84A98C;
            --sage-soft: #E8F0EA;
            --gold: #F59E0B;
            --border: #DCE6DF;
            --shadow-soft: 0 8px 24px rgba(46, 90, 68, 0.07);
            --shadow-hover: 0 14px 32px rgba(46, 90, 68, 0.14);
            --font-heading: 'Lora', Georgia, serif;
            --font-body: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
        }

        [data-bs-theme="dark"] {
            --bg: #111815;
            --surface: #18231E;
            --surface-2: #203028;
            --ink: #F3F6F4;
            --ink-dim: #9EB3A7;
            --primary: #4E9A74;
            --primary-hover: #3D8360;
            --sage: #84A98C;
            --sage-soft: #1E3228;
            --gold: #FBBF24;
            --border: #2B3F35;
            --shadow-soft: 0 8px 24px rgba(0, 0, 0, 0.28);
            --shadow-hover: 0 14px 32px rgba(0, 0, 0, 0.4);
        }

        * {
            box-sizing: border-box;
        }

        body {
            background-color: var(--bg);
            color: var(--ink);
            font-family: var(--font-body);
            font-size: 0.94rem;
            line-height: 1.6;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: background-color 0.25s ease, color 0.25s ease;
        }

        h1, h2, h3, h4, h5, h6, .h1, .h2, .h3, .h4, .h5, .h6, .display-5, .display-6 {
            font-family: var(--font-heading);
            font-weight: 700;
            color: var(--ink);
            letter-spacing: -0.01em;
        }

        h1 em, h2 em, h3 em, .brand-name em {
            font-style: italic;
            color: var(--primary);
        }

        /* Navbar */
        .user-navbar {
            background-color: var(--surface);
            border-bottom: 1px solid var(--border);
            box-shadow: 0 2px 14px rgba(46, 90, 68, 0.05);
            transition: background-color 0.25s ease;
        }

        .brand-name {
            font-family: var(--font-heading);
            font-weight: 700;
            font-size: 1.25rem;
            line-height: 1.1;
            color: var(--ink);
        }

        .brand-tagline {
            font-size: 0.72rem;
            font-weight: 600;
            color: var(--primary);
            letter-spacing: 0.04em;
        }

        .user-navbar .nav-link {
            font-weight: 600;
            font-size: 0.88rem;
            color: var(--ink-dim) !important;
            padding: 0.45rem 0.9rem !important;
            border-radius: 999px;
            transition: all 0.2s ease;
        }

        .user-navbar .nav-link:hover {
            color: var(--primary) !important;
            background-color: var(--sage-soft);
        }

        .user-navbar .nav-link.active {
            background-color: var(--primary);
            color: #FFFFFF !important;
        }

        /* Badge & Tag Organik */
        .sage-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background-color: var(--sage-soft);
            color: var(--primary);
            border: 1px solid var(--sage);
            border-radius: 999px;
            padding: 0.3rem 0.85rem;
            font-size: 0.76rem;
            font-weight: 600;
        }

        .badge-ocean {
            background-color: var(--sage-soft);
            color: var(--primary);
            border: 1px solid rgba(132, 169, 140, 0.45);
            font-weight: 600;
            border-radius: 999px;
        }

        .badge-rating {
            background-color: rgba(255, 255, 255, 0.94);
            color: #1F2937;
            border: 1px solid rgba(245, 158, 11, 0.35);
            border-radius: 999px;
            font-weight: 700;
            font-size: 0.74rem;
            padding: 0.25rem 0.6rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        .star-gold {
            color: var(--gold);
        }

        .price-text {
            color: var(--primary);
            font-weight: 700;
        }

        /* Kartu Organik */
        .card {
            background-color: var(--surface);
            color: var(--ink);
            border: 1px solid var(--border);
            border-radius: 16px;
            box-shadow: var(--shadow-soft);
            transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
        }

        .product-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-hover);
            border-color: var(--sage);
        }

        .product-title-clamp {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            min-height: 2.6em;
            line-height: 1.35;
        }

        /* Hero Organik */
        .hero-organic {
            background: linear-gradient(135deg, var(--surface) 0%, var(--sage-soft) 100%);
            border: 1px solid var(--border);
            border-radius: 24px;
            box-shadow: var(--shadow-soft);
            position: relative;
            overflow: hidden;
        }

        /* Tombol */
        .btn {
            font-family: var(--font-body);
            font-weight: 600;
            border-radius: 12px;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        .btn-sun, .btn-primary-sage {
            background-color: var(--primary);
            border-color: var(--primary);
            color: #FFFFFF !important;
        }

        .btn-sun:hover, .btn-sun:focus, .btn-primary-sage:hover, .btn-primary-sage:focus {
            background-color: var(--primary-hover);
            border-color: var(--primary-hover);
            color: #FFFFFF !important;
            transform: translateY(-1px);
        }

        .btn-accent {
            background-color: var(--sage);
            border-color: var(--sage);
            color: #FFFFFF !important;
        }

        .btn-accent:hover, .btn-accent:focus {
            background-color: var(--primary);
            border-color: var(--primary);
            color: #FFFFFF !important;
        }

        .btn-outline-accent, .btn-outline-secondary {
            background-color: var(--surface);
            border: 1px solid var(--border);
            color: var(--ink) !important;
        }

        .btn-outline-accent:hover, .btn-outline-secondary:hover {
            background-color: var(--sage-soft);
            border-color: var(--sage);
            color: var(--primary) !important;
        }

        .btn-wa {
            background-color: #16A34A;
            border-color: #16A34A;
            color: #FFFFFF !important;
        }

        .btn-wa:hover, .btn-wa:focus {
            background-color: #15803D;
            border-color: #15803D;
            color: #FFFFFF !important;
            transform: translateY(-1px);
        }

        .fav-btn {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background-color: rgba(255, 255, 255, 0.92);
            color: #1F2937;
            border: 1px solid var(--border);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            transition: transform 0.15s ease, background-color 0.15s ease;
        }

        .fav-btn:hover {
            background-color: var(--sage-soft);
            color: var(--primary);
            transform: scale(1.06);
        }

        /* Form Input */
        .form-control, .form-select, .input-group-text {
            background-color: var(--surface);
            color: var(--ink);
            border: 1px solid var(--border);
            border-radius: 12px;
        }

        .form-control:focus, .form-select:focus {
            background-color: var(--surface);
            color: var(--ink);
            border-color: var(--primary);
            box-shadow: 0 0 0 0.2rem rgba(46, 90, 68, 0.15);
        }

        .soft-divider {
            border-bottom: 1px solid var(--border);
        }

        .table {
            --bs-table-bg: transparent;
            --bs-table-color: var(--ink);
        }

        .table thead th {
            background-color: var(--sage-soft) !important;
            color: var(--primary) !important;
            font-weight: 700;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            border-bottom: 1px solid var(--border);
        }

        .alert {
            border-radius: 14px;
            border: 1px solid var(--border);
        }

        .modal-content {
            background-color: var(--surface);
            color: var(--ink);
            border: 1px solid var(--border);
        }

        .footer-organic {
            background-color: var(--surface);
            border-top: 1px solid var(--border);
        }
    </style>
    @stack('styles')
</head>
<body>
    @php
        $jumlahFavorit = count(session('favorit', []));
        $jumlahKeranjang = array_sum(session('keranjang', []));
    @endphp

    <nav class="navbar navbar-expand-xl sticky-top user-navbar py-2">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2 text-decoration-none me-3" href="{{ route('user.beranda') }}">
                <img src="{{ asset('images/logo.png') }}" alt="Dapur Razka" width="44" height="44" class="rounded-circle object-fit-cover flex-shrink-0 border" style="border-color: var(--border) !important;">
                <div>
                    <div class="brand-name">Dapur <em>Razka</em></div>
                    <div class="brand-tagline">Masakan Sunda Rumahan</div>
                </div>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#userNavbarContent">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="userNavbarContent">
                <ul class="navbar-nav me-auto mb-2 mb-xl-0 gap-1">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('user.beranda') ? 'active' : '' }}" href="{{ route('user.beranda') }}">
                            Beranda
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('user.katalog') || request()->routeIs('user.produk.show') ? 'active' : '' }}" href="{{ route('user.katalog') }}">
                            Daftar Menu
                        </a>
                    </li>
                    @auth
                        @if (!Auth::user()->isAdmin())
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('user.keranjang*') ? 'active' : '' }}" href="{{ route('user.keranjang') }}">
                                    Keranjang
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('user.pesanan*') ? 'active' : '' }}" href="{{ route('user.pesanan') }}">
                                    Pesanan
                                </a>
                            </li>
                        @endif
                    @endauth
                </ul>

                <div class="d-flex align-items-center flex-wrap gap-2 mt-2 mt-xl-0">
                    <form action="{{ route('user.katalog') }}" method="GET" class="d-flex" style="width: 195px;">
                        <div class="input-group input-group-sm">
                            <input
                                type="text"
                                name="q"
                                class="form-control"
                                placeholder="Cari menu Sunda..."
                                value="{{ request('q') }}"
                            >
                            <button class="btn btn-sun px-2" type="submit" title="Cari Menu">
                                <i class="bi bi-search"></i>
                            </button>
                        </div>
                    </form>

                    @if (!Auth::check() || !Auth::user()->isAdmin())
                        <a href="{{ route('user.favorit') }}" class="btn btn-outline-secondary btn-sm" title="Menu Favorit">
                            <i class="bi bi-heart"></i>
                            @if ($jumlahFavorit > 0)
                                <span class="badge rounded-pill text-bg-success">{{ $jumlahFavorit }}</span>
                            @endif
                        </a>
                    @endif

                    @auth
                        @if (!Auth::user()->isAdmin())
                            <a href="{{ route('user.keranjang') }}" class="btn btn-outline-secondary btn-sm" title="Keranjang Pesanan">
                                <i class="bi bi-bag"></i>
                                @if ($jumlahKeranjang > 0)
                                    <span class="badge rounded-pill text-bg-success">{{ $jumlahKeranjang }}</span>
                                @endif
                            </a>
                        @endif
                    @endauth

                    <button type="button" id="themeToggleBtn" class="btn btn-outline-secondary btn-sm" title="Ganti Tema Light / Dark">
                        <i id="themeIcon" class="bi bi-sun"></i>
                        <span id="themeText" class="d-none d-md-inline">Terang</span>
                    </button>

                    @guest
                        <a href="{{ route('login') }}" class="btn btn-outline-accent btn-sm">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="btn btn-sun btn-sm">
                            Daftar
                        </a>
                    @endguest

                    @auth
                        @if (Auth::user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-sun btn-sm">
                                <i class="bi bi-speedometer2"></i> Admin
                            </a>
                        @else
                            <a href="{{ route('profile.edit') }}" class="btn btn-outline-secondary btn-sm">
                                <i class="bi bi-person-circle"></i>
                                {{ \Illuminate\Support\Str::before(Auth::user()->name, ' ') }}
                            </a>
                        @endif

                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <a href="{{ route('logout') }}"
                               class="btn btn-outline-danger btn-sm"
                               onclick="event.preventDefault(); this.closest('form').submit();">
                                Keluar
                            </a>
                        </form>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main class="flex-grow-1 py-4">
        <div class="container">
            @include('admin._alert')
            @yield('content')
        </div>
    </main>

    <footer class="py-4 mt-5 footer-organic">
        <div class="container d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <div class="fw-bold" style="font-family: var(--font-heading); font-size: 1.05rem;">
                    Dapur Razka <span class="text-secondary fw-normal">— Masakan Sunda Rumahan</span>
                </div>
                <small class="text-secondary">Hangat, segar, dan nikmat seperti masakan rumah sendiri.</small>
            </div>

            <ul class="nav gap-3 small">
                <li class="nav-item"><a href="{{ route('user.beranda') }}" class="nav-link p-0 text-secondary">Beranda</a></li>
                <li class="nav-item"><a href="{{ route('user.katalog') }}" class="nav-link p-0 text-secondary">Daftar Menu</a></li>
                @auth
                    @if (Auth::user()->isAdmin())
                        <li class="nav-item"><a href="{{ route('admin.dashboard') }}" class="nav-link p-0 fw-semibold" style="color: var(--primary);">Panel Admin</a></li>
                    @else
                        <li class="nav-item"><a href="{{ route('user.keranjang') }}" class="nav-link p-0 text-secondary">Keranjang</a></li>
                        <li class="nav-item"><a href="{{ route('user.pesanan') }}" class="nav-link p-0 text-secondary">Pesanan</a></li>
                    @endif
                @endauth
            </ul>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function () {
            const htmlEl = document.documentElement;
            const toggleBtn = document.getElementById('themeToggleBtn');
            const themeText = document.getElementById('themeText');
            const themeIcon = document.getElementById('themeIcon');

            function updateToggleUI(theme) {
                if (themeText) {
                    themeText.textContent = theme === 'dark' ? 'Gelap' : 'Terang';
                }
                if (themeIcon) {
                    themeIcon.className = theme === 'dark' ? 'bi bi-moon-stars' : 'bi bi-sun';
                }
            }

            updateToggleUI(htmlEl.getAttribute('data-bs-theme') || 'light');

            if (toggleBtn) {
                toggleBtn.addEventListener('click', function () {
                    const current = htmlEl.getAttribute('data-bs-theme') === 'dark' ? 'dark' : 'light';
                    const next = current === 'dark' ? 'light' : 'dark';
                    htmlEl.setAttribute('data-bs-theme', next);
                    localStorage.setItem('dapur_razka_theme', next);
                    updateToggleUI(next);
                });
            }
        })();
    </script>
    @stack('scripts')
</body>
</html>
