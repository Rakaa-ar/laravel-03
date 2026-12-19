<x-app-layout>
    @php
        $statusClass = match ($order->status) {
            'paid', 'packing', 'shipped', 'completed' => 'status-paid',
            'cancelled' => 'status-cancelled',
            default => 'status-pending',
        };
    @endphp

    <div class="noirv-checkout-wrap">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    {{-- Header Invoice --}}
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                        <div>
                            <div class="text-muted small mb-1">Detail Pesanan</div>
                            <h1 class="h4 fw-bold mb-0" style="letter-spacing: -0.02em; color: #18181b;">
                                {{ $order->order_number }}
                            </h1>
                        </div>
                        <span class="invoice-status-badge {{ $statusClass }}">
                            {{ strtoupper($order->status) }}
                        </span>
                    </div>

                    <div class="checkout-card p-4 p-md-4">
                        {{-- Info Penerima & Alamat --}}
                        <div class="row g-4 pb-4 mb-4 border-bottom checkout-divider">
                            <div class="col-md-6">
                                <div class="checkout-label text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.04em;">
                                    Penerima
                                </div>
                                <div class="fw-semibold text-dark">{{ $order->shipping_name }}</div>
                                <div class="text-muted small">{{ $order->shipping_phone }}</div>
                            </div>
                            <div class="col-md-6">
                                <div class="checkout-label text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.04em;">
                                    Alamat Pengiriman
                                </div>
                                <div class="text-dark small" style="line-height: 1.55;">
                                    {{ $order->shipping_address }}
                                </div>
                            </div>
                        </div>

                        {{-- Daftar Item --}}
                        <div class="table-responsive mb-4">
                            <table class="table align-middle mb-0">
                                <thead>
                                    <tr class="text-muted small" style="border-bottom: 1px solid #f1f1ef;">
                                        <th class="ps-0 fw-semibold">Produk</th>
                                        <th class="text-center fw-semibold">Size</th>
                                        <th class="text-center fw-semibold">Qty</th>
                                        <th class="text-end fw-semibold">Harga</th>
                                        <th class="pe-0 text-end fw-semibold">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($order->items as $item)
                                        <tr style="border-bottom: 1px solid #f1f1ef;">
                                            <td class="ps-0 py-3 fw-semibold text-dark">
                                                {{ $item->product_name }}
                                            </td>
                                            <td class="text-center text-muted small">
                                                {{ $item->size }}
                                            </td>
                                            <td class="text-center text-dark">
                                                {{ $item->quantity }}
                                            </td>
                                            <td class="text-end text-muted small text-nowrap">
                                                Rp {{ number_format($item->price, 0, ',', '.') }}
                                            </td>
                                            <td class="pe-0 text-end fw-semibold text-dark text-nowrap">
                                                Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        {{-- Total --}}
                        <div class="d-flex justify-content-between align-items-center pt-2 pb-4 border-bottom checkout-divider">
                            <span class="fw-bold text-dark">Total Bayar</span>
                            <span class="fw-bold fs-4 text-dark" style="letter-spacing: -0.02em;">
                                Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                            </span>
                        </div>

                        {{-- Tombol Aksi --}}
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 pt-4">
                            <a href="{{ url('/') }}" class="btn btn-noirv-outline">
                                Kembali ke Toko
                            </a>

                            @if ($order->status === 'pending' && $order->snap_token)
                                <button type="button" id="pay-button" class="btn btn-noirv-pay px-4">
                                    Bayar Sekarang
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Midtrans Snap JS --}}
    @if ($order->status === 'pending' && $order->snap_token)
        <script
            src="{{ config('services.midtrans.is_production') ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' }}"
            data-client-key="{{ config('services.midtrans.client_key') }}">
        </script>
        <script>
            document.getElementById('pay-button').addEventListener('click', function () {
                window.snap.pay(@json($order->snap_token), {
                    onSuccess: function () {
                        window.location.reload();
                    },
                    onPending: function () {
                        window.location.reload();
                    },
                    onError: function () {
                        alert('Pembayaran gagal, silakan coba lagi.');
                    }
                });
            });
        </script>
    @endif
</x-app-layout>
