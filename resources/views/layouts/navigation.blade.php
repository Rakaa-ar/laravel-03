<nav class="navbar navbar-expand-lg bg-body border-bottom sticky-top py-3">
    <div class="container">
        <a class="brand-wordmark" href="{{ url('/') }}">
            {{ config('app.name', 'NOIRV') }}
        </a>

        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse"
            data-bs-target="#mainNavbar">
            <i class="bi bi-list fs-3"></i>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link nav-editorial-link" href="{{ url('/') }}">
                        Storefront
                    </a>
                </li>
                @auth
                    <li class="nav-item">
                        <a class="nav-link nav-editorial-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                            href="{{ route('dashboard') }}">
                            Member Hub
                        </a>
                    </li>
                    @if (Auth::user()->role === 'admin')
                        <li class="nav-item">
                            <a class="nav-link nav-editorial-link" href="/admin">
                                <i class="bi bi-grid-1x2 me-1"></i>Admin Studio
                            </a>
                        </li>
                    @endif
                @endauth
            </ul>

            <ul class="navbar-nav align-items-lg-center gap-2">
                @auth
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center gap-2 fw-medium small" href="#"
                            role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            @if (Auth::user()->avatar)
                                <img src="{{ Auth::user()->avatar }}" alt="{{ Auth::user()->name }}"
                                    referrerpolicy="no-referrer" class="rounded-circle object-fit-cover" width="28"
                                    height="28">
                            @else
                                <span
                                    class="d-inline-flex align-items-center justify-content-center bg-dark text-white rounded-circle small fw-bold"
                                    style="width: 28px; height: 28px;">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </span>
                            @endif
                            <span>{{ Auth::user()->name }}</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end rounded-0 border shadow-sm mt-2 p-2"
                            style="min-width: 230px;">
                            <li class="px-2 py-1 border-bottom mb-2">
                                <div class="small fw-semibold">{{ Auth::user()->name }}</div>
                                <div class="text-muted" style="font-size: 0.75rem;">{{ Auth::user()->email }}</div>
                            </li>

                            <!-- Theme Switcher 3 Tombol Ala Filament -->
                            <li class="px-1 mb-2">
                                <div class="btn-group w-100 border" role="group" aria-label="Theme switcher">
                                    <button type="button" class="btn btn-sm rounded-0 theme-btn" data-theme-value="light"
                                        title="Light Mode">
                                        <i class="bi bi-sun"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm rounded-0 theme-btn" data-theme-value="dark"
                                        title="Dark Mode">
                                        <i class="bi bi-moon-stars"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm rounded-0 theme-btn" data-theme-value="auto"
                                        title="System Theme">
                                        <i class="bi bi-display"></i>
                                    </button>
                                </div>
                            </li>

                                                        <li>
                                <a class="dropdown-item small py-2" href="{{ route('profile.edit') }}">
                                    <i class="bi bi-person me-2"></i>Pengaturan Profil
                                </a>
                            </li>
                            @if (Auth::user()->role === 'admin')
                                <li>
                                    <a class="dropdown-item small py-2" href="/admin">
                                        <i class="bi bi-sliders me-2"></i>Kelola Katalog (Filament)
                                    </a>
                                </li>
                            @endif
                            <li>
                                <a class="dropdown-item small py-2" href="{{ route('orders.index') }}">
                                    <i class="bi bi-bag-check me-2"></i>Riwayat Pesanan
                                </a>
                            </li>

                                <hr class="dropdown-divider my-1">
                            </li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item small py-2 text-danger">
                                        <i class="bi bi-box-arrow-right me-2"></i>Keluar
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @else
                    <li class="nav-item">
                        <a class="nav-link nav-editorial-link" href="{{ route('login') }}">Masuk</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-editorial-dark btn-sm" href="{{ route('register') }}">Daftar</a>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>
