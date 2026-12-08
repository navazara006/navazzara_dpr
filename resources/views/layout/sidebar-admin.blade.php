<aside class="admin-sidebar d-flex flex-column flex-shrink-0 p-3">
    <a href="{{ route('admin.dashboard') }}" class="d-flex align-items-center gap-2 mb-3 text-decoration-none pb-3" style="border-bottom: 1px solid var(--border);">
        <img src="{{ asset('images/logo.png') }}" alt="Dapur Razka" width="42" height="42" class="rounded-circle object-fit-cover flex-shrink-0 border" style="border-color: var(--border) !important;">
        <div>
            <div class="brand-title">Dapur <em>Razka</em></div>
            <small class="text-secondary" style="font-size: 0.72rem;">Masakan Sunda Rumahan</small>
        </div>
    </a>

    @auth
        <div class="p-2 px-3 mb-3 d-flex align-items-center gap-2 rounded-3" style="background: var(--sage-soft); border: 1px solid var(--border);">
            <div class="fw-bold d-flex align-items-center justify-content-center flex-shrink-0 rounded-circle" style="width: 36px; height: 36px; background: var(--primary); color: #FFFFFF;">
                {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
            </div>
            <div class="overflow-hidden">
                <div class="fw-bold small text-truncate">{{ Auth::user()->name }}</div>
                <div class="text-secondary text-truncate" style="font-size: 0.72rem;">{{ Auth::user()->email }}</div>
            </div>
        </div>
    @endauth

    <div class="text-uppercase text-secondary fw-semibold px-2 mb-2" style="font-size: 0.7rem; letter-spacing: 0.08em;">
        Navigasi Dapur
    </div>

    <ul class="nav nav-pills flex-column mb-auto gap-1">
        <li class="nav-item">
            <a href="{{ route('admin.dashboard') }}" class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2-fill"></i>
                <span>Dashboard</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('admin.produk.index') }}" class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('admin.produk.*') ? 'active' : '' }}">
                <i class="bi bi-egg-fried"></i>
                <span>Daftar Menu</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('admin.kategori.index') }}" class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}">
                <i class="bi bi-tags-fill"></i>
                <span>Kategori Menu</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('admin.penjualan.index') }}" class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('admin.penjualan.*') ? 'active' : '' }}">
                <i class="bi bi-receipt-cutoff"></i>
                <span>Daftar Penjualan</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('admin.users.index') }}" class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <i class="bi bi-people-fill"></i>
                <span>Data Pengguna</span>
            </a>
        </li>
    </ul>

    <div class="mt-auto pt-3 d-flex flex-column gap-2" style="border-top: 1px solid var(--border);">
        <a href="{{ route('user.beranda') }}" class="btn btn-outline-accent btn-sm w-100">
            <i class="bi bi-shop"></i>
            <span>Lihat Website</span>
        </a>
        @auth
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <a href="{{ route('logout') }}"
                   class="btn btn-outline-danger btn-sm w-100"
                   onclick="event.preventDefault(); this.closest('form').submit();">
                    <i class="bi bi-box-arrow-right"></i>
                    <span>Keluar</span>
                </a>
            </form>
        @endauth
    </div>
</aside>
