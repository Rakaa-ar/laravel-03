<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $product->name }} — NOIRV</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #111111;
            background: #ffffff;
        }

        .font-editorial {
            font-family: 'Cormorant Garamond', serif;
        }

        .brand-logo {
            font-family: 'Cormorant Garamond', serif;
            font-weight: 700;
            letter-spacing: 0.25em;
            font-size: 1.5rem;
            text-decoration: none;
            color: #111111;
        }

        .btn-noirv {
            background: #111111;
            color: #ffffff;
            border: 1px solid #111111;
            border-radius: 0;
            font-size: 0.75rem;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            font-weight: 600;
            padding: 0.9rem 1.5rem;
        }

        .btn-noirv:hover {
            background: #ffffff;
            color: #111111;
        }

        .variant-box {
            border: 1px solid #d4d4d4;
            cursor: pointer;
            transition: all 0.2s;
        }

        .variant-radio:checked+.variant-box {
            border-color: #111111;
            background-color: #111111;
            color: #ffffff;
        }

        .variant-radio:disabled+.variant-box {
            opacity: 0.4;
            cursor: not-allowed;
            text-decoration: line-through;
        }
    </style>
</head>

<body>

    <<nav class="border-bottom bg-white">
        <div class="container py-3 d-flex justify-content-between align-items-center">
            <a href="{{ route('home') }}" class="brand-logo">NOIRV</a>
            <div class="d-flex align-items-center gap-4">
                <a href="{{ route('home') }}" class="text-decoration-none text-dark small fw-semibold"
                    style="letter-spacing: 0.1em;">
                    <i class="bi bi-arrow-left me-1"></i> KEMBALI KE KATALOG
                </a>
                <a href="{{ route('cart.index') }}" class="text-decoration-none text-dark small fw-semibold"
                    style="letter-spacing: 0.1em;">
                    <i class="bi bi-bag me-1"></i> TAS ({{ count(session('cart', [])) }})
                </a>
            </div>
        </div>
        </nav>
        
        <main class="container py-5">
            <div class="row g-5 align-items-start">
                <!-- Visual Display -->
                <div class="col-lg-6">
                    <div class="p-5 d-flex flex-column justify-content-between"
                        style="aspect-ratio: 4/5; background: #141414; color: #ffffff;">
                        <div class="d-flex justify-content-between small" style="letter-spacing: 0.18em; opacity: 0.7;">
                            <span>NOIRV STUDIO</span>
                            <span>{{ strtoupper($product->category->name ?? 'COLLECTION') }}</span>
                        </div>
                        <div class="my-auto">
                            <h2 class="font-editorial display-4 fw-bold mb-2">{{ $product->name }}</h2>
                            <p class="small text-uppercase mb-0" style="letter-spacing: 0.2em; opacity: 0.75;">
                                DESIGNED IN JAKARTA — MONOCHROME SERIES
                            </p>
                        </div>
                        <div class="border-top border-secondary pt-3 d-flex justify-content-between small">
                            <span>AUTHENTIC GARMENT</span>
                            <span>SLUG: {{ $product->slug }}</span>
                        </div>
                    </div>
                </div>

                <!-- Detail & Pilihan Varian -->
                <div class="col-lg-6">
                    <p class="text-uppercase small text-secondary fw-semibold mb-1" style="letter-spacing: 0.16em;">
                        {{ $product->category->name ?? 'NOIRV ARCHIVE' }}
                    </p>
                    <h1 class="font-editorial display-5 fw-semibold mb-2">{{ $product->name }}</h1>
                    <p class="fs-4 fw-semibold mb-4" id="displayPrice">
                        Rp {{ number_format($product->base_price, 0, ',', '.') }}
                    </p>

                    <p class="text-secondary mb-4" style="line-height: 1.75;">
                        {{ $product->description ?? 'Potongan editorial monokrom dengan konstruksi jahitan presisi dan kenyamanan maksimal untuk pemakaian harian.' }}
                    </p>

                    <hr class="my-4">

                    @if (session('error'))
                        <div class="alert alert-danger rounded-0 small">{{ session('error') }}</div>
                    @endif

                    <form action="{{ route('cart.add') }}" method="POST">
                        @csrf
                        <label class="form-label small fw-bold text-uppercase mb-3" style="letter-spacing: 0.12em;">
                            Pilih Varian (Ukuran & Warna)
                        </label>

                        @if ($product->variants->isEmpty())
                            <div class="alert alert-light border rounded-0 small">
                                Belum ada varian ukuran/warna yang ditambahkan untuk produk ini.
                            </div>
                        @else
                            <div class="row g-2 mb-4">
                                @foreach ($product->variants as $variant)
                                    <div class="col-6 col-sm-4">
                                        <input type="radio" class="btn-check variant-radio" name="variant_id"
                                            id="var_{{ $variant->id }}" value="{{ $variant->id }}"
                                            data-price="{{ number_format($variant->price, 0, ',', '.') }}"
                                            {{ $variant->stock <= 0 ? 'disabled' : '' }}
                                            {{ $loop->first && $variant->stock > 0 ? 'checked' : '' }}>
                                        <label class="variant-box w-100 p-3 text-center d-block"
                                            for="var_{{ $variant->id }}">
                                            <div class="fw-bold">{{ $variant->size }}</div>
                                            <div style="font-size: 0.72rem; opacity: 0.85;">{{ $variant->color }}</div>
                                            <div class="mt-1" style="font-size: 0.68rem;">
                                                {{ $variant->stock > 0 ? 'Stok: ' . $variant->stock : 'Habis' }}
                                            </div>
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                            <button type="submit" class="btn btn-noirv w-100">
                                <i class="bi bi-bag-plus me-2"></i> Tambah ke Tas Belanja
                            </button>
                        @endif
                    </form>
                </div>
            </div>
        </main>

        <script>
            document.querySelectorAll('.variant-radio').forEach(radio => {
                radio.addEventListener('change', function() {
                    document.getElementById('displayPrice').textContent = 'Rp ' + this.dataset.price;
                });
            });
        </script>
</body>

</html>
