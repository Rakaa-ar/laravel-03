<x-app-layout>
    <div class="container py-5">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
            <div>
                <h1 class="h4 fw-bold mb-1">Riwayat Pesanan</h1>
                <p class="text-muted small mb-0">Pantau status pembayaran dan pengiriman pesanan NOIRV kamu.</p>
            </div>
        </div>

        {{-- Tab Filter Status --}}
        @php
            $tabs = [
                'all' => 'Semua',
                'pending' => 'Menunggu Bayar',
                'paid' => 'Diproses',
                'shipped' => 'Dikirim',
                'completed' => 'Selesai',
                'cancelled' => 'Dibatalkan',
            ];
            $currentStatus = $status ?: 'all';
        @endphp

        <ul class="nav nav-pills flex-nowrap overflow-auto gap-2 mb-4 pb-1">
            @foreach ($tabs as $key => $label)
                <li class="nav-item">
                    <a href="{{ route('orders.index', $key === 'all' ? [] : ['status' => $key]) }}"
                        class="nav-link rounded-pill px-3 py-1 small text-nowrap {{ $currentStatus === $key ? 'active' : 'bg-body-secondary text-body' }}">
                        {{ $label }}
                    </a>
                </li>
            @endforeach
        </ul>

        @if ($orders->isEmpty())
            <div class="card border-0 shadow-sm text-center py-5">
                <div class="card-body">
                    <i class="bi bi-bag-x fs-1 text-muted d-block mb-3"></i>
                    <h2 class="h6 fw-semibold mb-1">Belum ada pesanan</h2>
                    <p class="text-muted small mb-3">Pesanan yang kamu buat akan muncul di sini.</p>
                    <a href="{{ route('home') }}" class="btn btn-dark btn-sm px-4">Belanja Sekarang</a>
                </div>
            </div>
        @else
            <div class="d-flex flex-column gap-3">
                @foreach ($orders as $order)
                    @php
                        $badge = match ($order->status) {
                            'pending' => [
                                'class' => 'bg-warning-subtle text-warning-emphasis',
                                'label' => 'Menunggu Bayar',
                            ],
                            'paid' => ['class' => 'bg-info-subtle text-info-emphasis', 'label' => 'Diproses'],
                            'shipped' => ['class' => 'bg-primary-subtle text-primary-emphasis', 'label' => 'Dikirim'],
                            'completed' => ['class' => 'bg-success-subtle text-success-emphasis', 'label' => 'Selesai'],
                            'cancelled', 'expired' => [
                                'class' => 'bg-danger-subtle text-danger-emphasis',
                                'label' => 'Dibatalkan',
                            ],
                            default => [
                                'class' => 'bg-secondary-subtle text-secondary-emphasis',
                                'label' => ucfirst($order->status),
                            ],
                        };
                    @endphp

                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-4">
                            <div
                                class="d-flex flex-wrap justify-content-between align-items-start gap-2 pb-3 mb-3 border-bottom">
                                <div>
                                    <div class="fw-semibold small">
                                        <i class="bi bi-receipt me-1"></i>{{ $order->order_number }}
                                    </div>
                                    <div class="text-muted" style="font-size: 0.8rem;">
                                        {{ $order->created_at->format('d M Y, H:i') }} WIB
                                    </div>
                                </div>
                                <span class="badge rounded-pill px-3 py-2 {{ $badge['class'] }}">
                                    {{ $badge['label'] }}
                                </span>
                            </div>

                            <div class="row align-items-center g-3">
                                <div class="col-md-7">
                                    <div class="small text-muted mb-1">
                                        {{ $order->items->count() }} produk · Penerima: <strong
                                            class="text-body">{{ $order->shipping_name }}</strong>
                                    </div>
                                    @if ($order->tracking_number)
                                        <div class="small">
                                            <i class="bi bi-truck me-1 text-muted"></i>
                                            Resi: <span
                                                class="fw-semibold user-select-all">{{ $order->tracking_number }}</span>
                                        </div>
                                    @endif
                                </div>

                                <div class="col-md-5 d-flex flex-wrap justify-content-md-end align-items-center gap-3">
                                    <div class="text-md-end">
                                        <div class="text-muted" style="font-size: 0.75rem;">Total Belanja</div>
                                        <div class="fw-bold">Rp{{ number_format($order->total_amount, 0, ',', '.') }}
                                        </div>
                                    </div>

                                    <a href="{{ route('order.show', $order->order_number) }}"
                                        class="btn btn-sm {{ $order->status === 'pending' ? 'btn-dark' : 'btn-outline-secondary' }} px-3">
                                        {{ $order->status === 'pending' ? 'Bayar Sekarang' : 'Lihat Detail' }}
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-4">
                {{ $orders->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
