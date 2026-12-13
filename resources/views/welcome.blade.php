<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script>
        document.documentElement.setAttribute('data-bs-theme', localStorage.getItem('theme') === 'dark' || (localStorage
                .getItem('theme') === 'auto' && window.matchMedia('(prefers-color-scheme: dark)').matches) ? 'dark' :
            'light');
    </script>
    <title>{{ config('app.name', 'NOIRV') }} — Monochrome Editorial Menswear</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-body text-body">

    <!-- Navbar -->
    <nav class="border-bottom bg-body sticky-top">
        <div class="container py-3 d-flex justify-content-between align-items-center">
            <a href="{{ route('home') }}" class="brand-logo">NOIRV</a>

            <div class="d-none d-md-flex align-items-center gap-4">
                <a href="{{ route('home') }}" class="nav-link-editorial active">Storefront</a>
                <a href="#katalog" class="nav-link-editorial">Koleksi</a>
                @auth
                    <a href="{{ route('dashboard') }}" class="nav-link-editorial">Member Hub</a>
                    @if (Auth::user()->role === 'admin')
                        <a href="{{ url('/admin') }}" class="nav-link-editorial text-body">Admin Studio</a>
                    @endif
                @endauth
            </div>

            <div class="d-flex align-items-center gap-3">
                <a href="{{ route('cart.index') }}" class="nav-link-editorial">
                    <i class="bi bi-bag me-1"></i> Tas ({{ count(session('cart', [])) }})
                </a>
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-noirv-outline">
                        <i class="bi bi-person me-1"></i> {{ Str::words(Auth::user()->name, 1, '') }}
                    </a>
                @else
                    <a href="{{ route('login') }}" class="nav-link-editorial">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-noirv-outline">Daftar</a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Hero Banner -->
    <header class="hero-section py-5 border-bottom">
        <div class="container py-lg-4">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <p class="text-uppercase small fw-semibold text-secondary mb-2 tracking-wide-lg">
                        ARCHIVE COLLECTION 01 / 2026
                    </p>
                    <h1 class="font-editorial display-4 fw-semibold mb-3 lh-sm text-body">
                        Siluet Monokrom. Struktur Tanpa Kompromi.
                    </h1>
                    <p class="text-secondary mb-4 lh-lg" style="max-width: 540px;">
                        Koleksi pakaian esensial harian dengan potongan boxy, material heavyweight pilihan, dan palet
                        warna netral yang dirancang bertahan melampaui musim.
                    </p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="#katalog" class="btn btn-noirv">
                            Jelajahi Katalog <i class="bi bi-arrow-down ms-2"></i>
                        </a>
                        @guest
                            <a href="{{ route('login') }}" class="btn btn-noirv-outline">
                                Akses Member NOIRV
                            </a>
                        @endguest
                    </div>
                </div>
                <div class="col-lg-4 d-none d-lg-block">
                    <div class="border p-4 bg-body">
                        <div class="d-flex justify-content-between small text-secondary mb-3">
                            <span>EDITION</span>
                            <span>001 — JKT</span>
                        </div>
                        <p class="font-editorial fs-3 fst-italic mb-3 text-body">
                            "Simplicity is the sharpest form of presence."
                        </p>
                        <div class="border-top pt-3 d-flex justify-content-between small fw-semibold">
                            <span>TOTAL KATALOG</span>
                            <span>{{ $products->count() }} ARTIKEL</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Katalog Produk -->
    <main id="katalog" class="py-5">
        <div class="container">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4 gap-3">
                <div>
                    <p class="text-uppercase small text-secondary fw-semibold mb-1 tracking-wide-md">
                        SELECTED PIECES
                    </p>
                    <h2 class="font-editorial fs-1 fw-semibold mb-0">Katalog Koleksi</h2>
                </div>

                <!-- Filter Kategori -->
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('home') }}#katalog"
                        class="filter-tab {{ !request('category') ? 'active' : '' }}">
                        Semua
                    </a>
                    @foreach ($categories as $category)
                        <a href="{{ route('home', ['category' => $category->slug]) }}#katalog"
                            class="filter-tab {{ request('category') === $category->slug ? 'active' : '' }}">
                            {{ $category->name }} ({{ $category->products_count }})
                        </a>
                    @endforeach
                </div>
            </div>

            @if ($products->isEmpty())
                <div class="border p-5 text-center my-4">
                    <p class="font-editorial fs-3 mb-2">Belum Ada Artikel di Kategori Ini</p>
                    <p class="text-secondary small mb-3">Silakan pilih kategori lain atau tambahkan produk melalui Admin
                        Studio.</p>
                    <a href="{{ route('home') }}" class="btn btn-noirv-outline">Reset Filter</a>
                </div>
            @else
                <div class="row g-4">
                    @foreach ($products as $index => $product)
                        @php
                            $totalStock = $product->variants->sum('stock');
                            $availableSizes = $product->variants->where('stock', '>', 0)->pluck('size')->unique();
                        @endphp
                        <div class="col-12 col-sm-6 col-lg-4">
                            <div class="product-card h-100 d-flex flex-column border">
                                <!-- Editorial Typography Cover -->
                                <a href="{{ route('product.show', $product->slug) }}" class="text-decoration-none">
                                    <div
                                        class="editorial-canvas {{ !$product->image && $index % 2 === 1 ? 'alt-tone' : '' }} {{ $product->image ? 'has-image' : '' }} p-4 d-flex flex-column justify-content-between">
                                        @if ($product->image)
                                            <img src="{{ asset('storage/' . $product->image) }}"
                                                alt="{{ $product->name }}" class="editorial-bg-img">
                                            <div class="editorial-overlay"></div>
                                        @endif

                                        <div
                                            class="position-relative z-2 d-flex justify-content-between align-items-center small tracking-wide-md opacity-75">
                                            <span>NOIRV // 0{{ $index + 1 }}</span>
                                            <span>{{ strtoupper($product->category->name ?? 'ARCHIVE') }}</span>
                                        </div>

                                        <div class="position-relative z-2 my-auto py-3">
                                            <p class="font-editorial display-6 fw-semibold mb-1 lh-1">
                                                {{ $product->name }}
                                            </p>
                                            <span class="small text-uppercase tracking-wide-lg opacity-75">
                                                {{ $product->variants->pluck('color')->unique()->implode(' / ') ?: 'MONOCHROME EDITION' }}
                                            </span>
                                        </div>

                                        <div
                                            class="position-relative z-2 d-flex justify-content-between align-items-center border-top border-light border-opacity-25 pt-2">
                                            <span class="small tracking-wide-sm">
                                                {{ $totalStock > 0 ? 'READY STOCK' : 'SOLD OUT' }}
                                            </span>
                                            <i class="bi bi-arrow-up-right"></i>
                                        </div>
                                    </div>
                                </a>

                                <!-- Info Produk -->
                                <div class="p-4 d-flex flex-column flex-grow-1 justify-content-between">
                                    <div>
                                        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                            <a href="{{ route('product.show', $product->slug) }}"
                                                class="text-decoration-none text-body">
                                                <h3 class="fs-6 fw-semibold mb-0">{{ $product->name }}</h3>
                                            </a>
                                            <span class="fw-semibold small text-nowrap">
                                                Rp {{ number_format($product->base_price, 0, ',', '.') }}
                                            </span>
                                        </div>

                                        <p class="text-secondary small mb-3 line-clamp-2">
                                            {{ $product->description ?? 'Essential wardrobe piece crafted with precision silhouette.' }}
                                        </p>
                                    </div>

                                    <div>
                                        <div class="d-flex flex-wrap align-items-center gap-1 mb-3">
                                            <span class="text-secondary small me-1">SIZE:</span>
                                            @forelse($availableSizes as $size)
                                                <span class="size-pill">{{ $size }}</span>
                                            @empty
                                                <span class="text-muted small">Habis</span>
                                            @endforelse
                                        </div>

                                        <a href="{{ route('product.show', $product->slug) }}"
                                            class="btn btn-noirv-outline w-100">
                                            Lihat Detail & Ukuran
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </main>

    <!-- Footer -->
    <footer class="border-top py-4 mt-5 bg-body">
        <div
            class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 small text-secondary">
            <span class="brand-logo fs-5">NOIRV</span>
            <span>&copy; {{ date('Y') }} NOIRV Studio. All rights reserved.</span>
        </div>
    </footer>
</body>

</html>
