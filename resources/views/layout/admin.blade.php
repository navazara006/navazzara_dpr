<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Panel Admin') — Dapur Razka</title>
    <script>
        (function () {
            const savedTheme = localStorage.getItem('dapur_razka_theme') || 'light';
            document.documentElement.setAttribute('data-bs-theme', savedTheme);
        })();
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,500;0,600;0,700;1,500&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        /* =========================================================
           DAPUR RAZKA ADMIN — TEMA HIJAU SAGE / EMERALD & CREAM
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
            --border: #DCE6DF;
            --shadow-soft: 0 6px 20px rgba(46, 90, 68, 0.06);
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
            --border: #2B3F35;
            --shadow-soft: 0 6px 20px rgba(0, 0, 0, 0.25);
        }

        body {
            background-color: var(--bg);
            color: var(--ink);
            font-family: var(--font-body);
            font-size: 0.92rem;
            transition: background-color 0.25s ease, color 0.25s ease;
        }

        h1, h2, h3, h4, h5, h6, .h1, .h2, .h3, .h4, .h5, .h6 {
            font-family: var(--font-heading);
            font-weight: 700;
            color: var(--ink);
        }

        .sage-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background-color: var(--sage-soft);
            color: var(--primary);
            border: 1px solid rgba(132, 169, 140, 0.5);
            border-radius: 999px;
            padding: 0.2rem 0.7rem;
            font-size: 0.72rem;
            font-weight: 600;
        }

        .admin-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: stretch;
        }

        .admin-sidebar {
            width: 268px;
            background-color: var(--surface);
            border-right: 1px solid var(--border);
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
            transition: background-color 0.25s ease;
        }

        .brand-title {
            font-family: var(--font-heading);
            font-weight: 700;
            font-size: 1.2rem;
            line-height: 1.1;
            color: var(--ink);
        }

        .brand-title em {
            color: var(--primary);
        }

        .admin-sidebar .nav-link {
            font-size: 0.88rem;
            font-weight: 600;
            color: var(--ink-dim);
            border-radius: 12px;
            padding: 0.65rem 0.9rem;
            transition: all 0.2s ease;
        }

        .admin-sidebar .nav-link:hover {
            background-color: var(--sage-soft);
            color: var(--primary);
        }

        .admin-sidebar .nav-link.active {
            background-color: var(--primary);
            color: #FFFFFF !important;
        }

        .admin-main {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .admin-topbar {
            background-color: var(--surface);
            border-bottom: 1px solid var(--border);
        }

        .card {
            background-color: var(--surface);
            color: var(--ink);
            border: 1px solid var(--border);
            border-radius: 16px;
            box-shadow: var(--shadow-soft);
        }

        .btn {
            font-family: var(--font-body);
            font-weight: 600;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        .btn-sun {
            background-color: var(--primary);
            border-color: var(--primary);
            color: #FFFFFF !important;
        }

        .btn-sun:hover {
            background-color: var(--primary-hover);
            border-color: var(--primary-hover);
            color: #FFFFFF !important;
        }

        .btn-accent {
            background-color: var(--sage);
            border-color: var(--sage);
            color: #FFFFFF !important;
        }

        .btn-accent:hover {
            background-color: var(--primary);
            border-color: var(--primary);
            color: #FFFFFF !important;
        }

        .btn-outline-accent, .btn-outline-secondary, .btn-outline-primary {
            background-color: var(--surface);
            border: 1px solid var(--border);
            color: var(--ink) !important;
        }

        .btn-outline-accent:hover, .btn-outline-secondary:hover, .btn-outline-primary:hover {
            background-color: var(--sage-soft);
            border-color: var(--sage);
            color: var(--primary) !important;
        }

        .form-control, .form-select, .input-group-text {
            background-color: var(--surface);
            color: var(--ink);
            border: 1px solid var(--border);
            border-radius: 10px;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 0.2rem rgba(46, 90, 68, 0.15);
        }

        .table {
            --bs-table-bg: transparent;
            --bs-table-color: var(--ink);
        }

        .table thead th {
            background-color: var(--sage-soft) !important;
            color: var(--primary) !important;
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            border-bottom: 1px solid var(--border);
        }

        .table-thumb {
            width: 54px;
            height: 54px;
            object-fit: cover;
            border-radius: 10px;
            border: 1px solid var(--border);
        }

        .dropdown-menu {
            border-radius: 12px;
            border: 1px solid var(--border);
            box-shadow: var(--shadow-soft);
            background-color: var(--surface);
        }

        @media (max-width: 991.98px) {
            .admin-wrapper {
                flex-direction: column;
            }
            .admin-sidebar {
                width: 100%;
                height: auto;
                position: relative;
                border-right: none;
                border-bottom: 1px solid var(--border);
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="admin-wrapper">
        @include('layout.sidebar-admin')

        <div class="admin-main">
            <header class="admin-topbar px-4 py-3 d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <span class="sage-pill mb-1">Panel Admin • Dapur Razka</span>
                    <h1 class="h4 fw-bold mb-0">@yield('title', 'Dashboard')</h1>
                    @hasSection('subtitle')
                        <p class="text-secondary small mb-0 mt-1">@yield('subtitle')</p>
                    @endif
                </div>

                <div class="d-flex align-items-center gap-2">
                    <button type="button" id="themeToggleBtn" class="btn btn-outline-secondary btn-sm px-3 py-2" title="Ganti Tema Light / Dark">
                        <i id="themeIcon" class="bi bi-sun"></i>
                        <span id="themeText" class="small fw-semibold">Mode Terang</span>
                    </button>

                    @auth
                        <div class="dropdown">
                            <button class="btn btn-sun btn-sm dropdown-toggle px-3 py-2" type="button" id="profile-dropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                <span class="d-none d-md-inline">{{ Auth::user()->name }}</span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profile-dropdown">
                                <li class="dropdown-header fw-bold">Halo, {{ Auth::user()->name }}</li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                        <i class="bi bi-person me-2"></i> Profil Saya
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('user.beranda') }}">
                                        <i class="bi bi-house me-2"></i> Lihat Website
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <a class="dropdown-item text-danger fw-semibold" href="{{ route('logout') }}"
                                           onclick="event.preventDefault(); this.closest('form').submit();">
                                            <i class="bi bi-box-arrow-right me-2"></i> Keluar
                                        </a>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @endauth
                </div>
            </header>

            <main class="p-4 flex-grow-1">
                @include('admin._alert')
                @yield('content')
            </main>

            <footer class="px-4 py-3 text-center text-secondary small" style="border-top: 1px solid var(--border); background: var(--surface);">
                <strong>Dapur Razka</strong> — Masakan Sunda Rumahan
            </footer>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function () {
            const htmlEl = document.documentElement;
            const toggleBtn = document.getElementById('themeToggleBtn');
            const themeText = document.getElementById('themeText');
            const themeIcon = document.getElementById('themeIcon');

            function updateToggleUI(theme) {
                if (themeText) {
                    themeText.textContent = theme === 'dark' ? 'Mode Gelap' : 'Mode Terang';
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
