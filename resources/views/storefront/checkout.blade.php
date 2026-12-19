<x-app-layout>
    <div class="noirv-checkout-wrap">
        <div class="container">
            {{-- Breadcrumb & Header --}}
            <div class="mb-4">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <a href="{{ route('cart.index') }}" class="breadcrumb-link">Keranjang</a>
                    <span class="text-muted small">/</span>
                    <span class="small fw-semibold text-dark">Checkout</span>
                </div>
                <h1 class="h3 fw-bold mb-1" style="letter-spacing: -0.02em; color: #18181b;">Checkout</h1>
                <p class="text-muted small mb-0">Lengkapi alamat pengiriman untuk melanjutkan pembayaran via Midtrans.</p>
            </div>

            @if (session('error'))
                <div class="alert alert-danger border-0 rounded-3 shadow-sm mb-4 small">
                    {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('checkout.store') }}" method="POST">
                @csrf
                <div class="row g-4 align-items-start">
                    {{-- Kolom Kiri: Form Pengiriman --}}
                    <div class="col-lg-7">
                        <div class="checkout-card p-4 p-md-4">
                            <div class="d-flex align-items-center gap-2 mb-4 pb-3 border-bottom" style="border-color: #f1f1ef !important;">
                                <span class="checkout-step-badge">1</span>
                                <h2 class="checkout-section-title mb-0">Informasi Pengiriman</h2>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="recipient_name" class="form-label checkout-label">Nama Penerima</label>
                                    <input type="text" name="recipient_name" id="recipient_name"
                                        class="form-control checkout-input @error('recipient_name') is-invalid @enderror"
                                        value="{{ old('recipient_name', auth()->user()->name) }}"
                                        placeholder="Nama lengkap penerima" required>
                                    @error('recipient_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="recipient_phone" class="form-label checkout-label">No. WhatsApp / Telepon</label>
                                    <input type="text" name="recipient_phone" id="recipient_phone"
                                        class="form-control checkout-input @error('recipient_phone') is-invalid @enderror"
                                        value="{{ old('recipient_phone') }}"
                                        placeholder="08xxxxxxxxxx" required>
                                    @error('recipient_phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <label for="shipping_address" class="form-label checkout-label">Alamat Lengkap</label>
                                    <textarea name="shipping_address" id="shipping_address" rows="3"
                                        class="form-control checkout-input @error('shipping_address') is-invalid @enderror"
                                        placeholder="Nama jalan, nomor rumah, RT/RW, kelurahan, kecamatan" required>{{ old('shipping_address') }}</textarea>
                                    @error('shipping_address')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-8">
                                    <label for="city" class="form-label checkout-label">Kota / Kabupaten</label>
                                    <input type="text" name="city" id="city"
                                        class="form-control checkout-input @error('city') is-invalid @enderror"
                                        value="{{ old('city') }}"
                                        placeholder="Contoh: Jakarta Utara" required>
                                    @error('city')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4">
                                    <label for="postal_code" class="form-label checkout-label">Kode Pos</label>
                                    <input type="text" name="postal_code" id="postal_code"
                                        class="form-control checkout-input @error('postal_code') is-invalid @enderror"
                                        value="{{ old('postal_code') }}"
                                        placeholder="14140" required>
                                    @error('postal_code')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        {{-- Info Metode Pembayaran --}}
                        <div class="checkout-card p-4 mt-3">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <span class="checkout-step-badge">2</span>
                                <h2 class="checkout-section-title mb-0">Pembayaran</h2>
                            </div>
                            <p class="text-muted small mb-0 ps-4 ms-2">
                                Setelah klik tombol bayar, popup <strong>Midtrans Snap</strong> akan muncul. Mendukung Virtual Account, QRIS, e-Wallet, dan Kartu Kredit/Debit.
                            </p>
                        </div>
                    </div>

                    {{-- Kolom Kanan: Ringkasan Pesanan --}}
                    <div class="col-lg-5">
                        <div class="checkout-card p-4 checkout-sticky">
                            <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom" style="border-color: #f1f1ef !important;">
                                <h2 class="checkout-section-title mb-0">Ringkasan Pesanan</h2>
                                <span class="badge bg-light text-dark rounded-pill border px-2 py-1" style="font-size: 0.75rem;">
                                    {{ collect($cart)->sum('qty') }} Item
                                </span>
                            </div>

                            <div class="d-flex flex-column gap-3 mb-4">
                                @foreach ($cart as $item)
                                    <div class="d-flex gap-3 align-items-center">
                                        @if (!empty($item['image']))
                                            <img src="{{ asset('storage/' . $item['image']) }}" alt="{{ $item['name'] ?? $item['product_name'] ?? 'Produk' }}" class="summary-item-thumb">
                                        @else
                                            <div class="summary-item-thumb fw-semibold">NOIRV</div>
                                        @endif

                                        <div class="flex-grow-1 min-w-0">
                                            <div class="fw-semibold text-dark text-truncate" style="font-size: 0.9rem;">
                                                {{ $item['name'] ?? $item['product_name'] ?? '-' }}
                                            </div>
                                            <div class="text-muted" style="font-size: 0.8rem;">
                                                {{ $item['variant_label'] ?? '' }}
                                                @if (!empty($item['variant_label'])) &bull; @endif
                                                Qty: {{ $item['qty'] }}
                                            </div>
                                        </div>

                                        <div class="fw-semibold text-dark text-nowrap" style="font-size: 0.9rem;">
                                            Rp {{ number_format($item['price'] * $item['qty'], 0, ',', '.') }}
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <div class="border-top pt-3 mb-4" style="border-color: #f1f1ef !important;">
                                <div class="d-flex justify-content-between text-muted small mb-2">
                                    <span>Subtotal</span>
                                    <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                                </div>
                                <div class="d-flex justify-content-between text-muted small mb-3">
                                    <span>Ongkos Kirim</span>
                                    <span class="text-success fw-medium">Dihitung / Gratis</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center pt-2 border-top" style="border-color: #f1f1ef !important;">
                                    <span class="fw-bold text-dark">Total Bayar</span>
                                    <span class="fw-bold fs-5 text-dark" style="letter-spacing: -0.01em;">
                                        Rp {{ number_format($total, 0, ',', '.') }}
                                    </span>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-noirv-pay w-100">
                                Buat Pesanan &amp; Bayar
                            </button>

                            <div class="text-center mt-3">
                                <span class="text-muted" style="font-size: 0.78rem;">
                                    🔒 Transaksi aman &amp; terenkripsi oleh Midtrans
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
