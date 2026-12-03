<x-app-layout>
    <x-slot name="header">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
            <div>
                <p class="editorial-label mb-1">Member Account</p>
                <h1 class="font-editorial h2 fw-bold mb-0">Selamat Datang, {{ Auth::user()->name }}</h1>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ url('/') }}" class="btn btn-editorial-dark">
                    Jelajahi Koleksi <i class="bi bi-arrow-right ms-1"></i>
                </a>
                @if(Auth::user()->role === 'admin')
                    <a href="/admin" class="btn btn-editorial-outline">
                        Panel Admin
                    </a>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="container">
        <!-- Ringkasan Status Akun -->
        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <div class="editorial-card p-4 h-100">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <span class="editorial-label mb-0">Status Keanggotaan</span>
                        <i class="bi bi-patch-check fs-5 text-dark"></i>
                    </div>
                    <h3 class="h5 fw-bold text-uppercase mb-1">{{ Auth::user()->role }}</h3>
                    <p class="small text-muted mb-0">
                        {{ Auth::user()->google_id ? 'Terhubung dengan Google OAuth' : 'Akun Terdaftar' }}
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="editorial-card p-4 h-100">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <span class="editorial-label mb-0">Tas Belanja</span>
                        <i class="bi bi-bag fs-5 text-dark"></i>
                    </div>
                    <h3 class="h5 fw-bold mb-1">0 Item</h3>
                    <p class="small text-muted mb-0">Siap untuk checkout koleksi terbaru</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="editorial-card p-4 h-100">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <span class="editorial-label mb-0">Total Pesanan</span>
                        <i class="bi bi-receipt fs-5 text-dark"></i>
                    </div>
                    <h3 class="h5 fw-bold mb-1">0 Transaksi</h3>
                    <p class="small text-muted mb-0">Riwayat pembelian akan tampil di sini</p>
                </div>
            </div>
        </div>

        <!-- Detail Informasi Akun & Riwayat Pesanan -->
        <div class="row g-4">
            <div class="col-lg-5">
                <div class="editorial-card p-4 h-100">
                    <h2 class="h6 fw-bold text-uppercase mb-3 pb-2 border-bottom" style="letter-spacing: 0.08em;">
                        Detail Akun
                    </h2>
                    <div class="mb-3">
                        <div class="editorial-label">Nama Lengkap</div>
                        <div class="fw-medium">{{ Auth::user()->name }}</div>
                    </div>
                    <div class="mb-3">
                        <div class="editorial-label">Alamat Email</div>
                        <div class="fw-medium">{{ Auth::user()->email }}</div>
                    </div>
                    <div class="mb-4">
                        <div class="editorial-label">Bergabung Sejak</div>
                        <div class="fw-medium">{{ Auth::user()->created_at->translatedFormat('d F Y') }}</div>
                    </div>
                    <a href="{{ route('profile.edit') }}" class="btn btn-editorial-outline w-100">
                        Edit Profil &amp; Keamanan
                    </a>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="editorial-card p-4 h-100 d-flex flex-column justify-content-between">
                    <div>
                        <h2 class="h6 fw-bold text-uppercase mb-3 pb-2 border-bottom" style="letter-spacing: 0.08em;">
                            Pesanan Terbaru
                        </h2>
                        <div class="text-center py-5">
                            <i class="bi bi-bag-x fs-1 text-muted d-block mb-2"></i>
                            <p class="fw-medium mb-1">Belum ada riwayat pesanan</p>
                            <p class="small text-muted mb-3">Mulai eksplorasi katalog untuk menambahkan item pertama Anda.</p>
                            <a href="{{ url('/') }}" class="btn btn-editorial-dark">
                                Lihat Katalog
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>