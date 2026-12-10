<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tas Belanja — NOIRV</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-body text-body">
    <nav class="border-bottom bg-body">
        <div class="container py-3 d-flex justify-content-between align-items-center">
            <a href="{{ route('home') }}" class="brand-logo">NOIRV</a>
            <a href="{{ route('home') }}#katalog" class="text-decoration-none text-body small fw-semibold" style="letter-spacing: 0.1em;">
                <i class="bi bi-arrow-left me-1"></i> LANJUT BELANJA
            </a>
        </div>
    </nav>

    <main class="container py-5">
        <p class="text-uppercase small text-secondary fw-semibold mb-1" style="letter-spacing: 0.16em;">SHOPPING BAG</p>
        <h1 class="font-editorial display-5 fw-semibold mb-4">Tas Belanja</h1>

        @if(session('success'))
            <div class="alert alert-dark rounded-0 small">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger rounded-0 small">{{ session('error') }}</div>
        @endif

        @if(empty($cart))
            <div class="border p-5 text-center my-4">
                <p class="font-editorial fs-3 mb-2">Tas Belanja Masih Kosong</p>
                <p class="text-secondary small mb-4">Jelajahi koleksi NOIRV dan pilih varian ukuran yang sesuai.</p>
                <a href="{{ route('home') }}#katalog" class="btn btn-noirv">Lihat Katalog</a>
            </div>
        @else
            <div class="row g-5">
                <div class="col-lg-8">
                    <div class="border-top">
                        @foreach($cart as $id => $item)
                            <div class="py-4 border-bottom d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3">
                                <div>
                                    <a href="{{ route('product.show', $item['slug']) }}" class="text-decoration-none text-body">
                                        <h2 class="fs-5 fw-semibold mb-1">{{ $item['product_name'] }}</h2>
                                    </a>
                                    <p class="text-secondary small mb-1">
                                        Size: <strong>{{ $item['size'] }}</strong> &bull; Warna: {{ $item['color'] }}
                                    </p>
                                    <p class="fw-semibold small mb-0">
                                        Rp {{ number_format($item['price'], 0, ',', '.') }}
                                    </p>
                                </div>

                                <div class="d-flex align-items-center gap-3">
                                    <form action="{{ route('cart.update', $id) }}" method="POST" class="d-flex align-items-center">
                                        @csrf
                                        @method('PATCH')
                                        <input type="number" name="qty" value="{{ $item['qty'] }}" min="1"
                                            class="form-control form-control-sm rounded-0 text-center" style="width: 65px;"
                                            onchange="this.form.submit()">
                                    </form>

                                    <div class="fw-semibold small text-end" style="min-width: 110px;">
                                        Rp {{ number_format($item['price'] * $item['qty'], 0, ',', '.') }}
                                    </div>

                                    <form action="{{ route('cart.remove', $id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm text-danger border-0" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="border p-4">
                        <h3 class="font-editorial fs-4 fw-semibold mb-3">Ringkasan Pesanan</h3>
                        <div class="d-flex justify-content-between small text-secondary mb-2">
                            <span>Total Item</span>
                            <span>{{ collect($cart)->sum('qty') }} pcs</span>
                        </div>
                        <div class="d-flex justify-content-between fw-bold border-top pt-3 mb-4">
                            <span>Subtotal</span>
                            <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>

                        @auth
                            <a href="{{ url('/checkout') }}" class="btn btn-noirv w-100">
                                Lanjut ke Checkout <i class="bi bi-arrow-right ms-2"></i>
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-noirv w-100">
                                Masuk untuk Checkout
                            </a>
                            <p class="text-secondary small text-center mt-2 mb-0">
                                Item di tas lo tetap tersimpan setelah login.
                            </p>
                        @endauth
                    </div>
                </div>
            </div>
        @endif
    </main>
</body>

</html>