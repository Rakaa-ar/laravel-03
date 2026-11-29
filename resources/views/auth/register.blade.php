<x-guest-layout>
    <div class="mb-4">
        <h1 class="h5 fw-bold text-uppercase mb-1" style="letter-spacing: 0.08em;">Create Account</h1>
        <p class="text-muted small mb-0">Daftar untuk checkout lebih cepat dan pantau riwayat pesanan.</p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div class="mb-3">
            <label for="name" class="form-label small text-uppercase fw-semibold" style="letter-spacing: 0.05em;">Nama Lengkap</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}"
                   class="form-control @error('name') is-invalid @enderror" required autofocus autocomplete="name">
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Email -->
        <div class="mb-3">
            <label for="email" class="form-label small text-uppercase fw-semibold" style="letter-spacing: 0.05em;">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}"
                   class="form-control @error('email') is-invalid @enderror" required autocomplete="username">
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Password -->
        <div class="mb-3">
            <label for="password" class="form-label small text-uppercase fw-semibold" style="letter-spacing: 0.05em;">Password</label>
            <input id="password" type="password" name="password"
                   class="form-control @error('password') is-invalid @enderror" required autocomplete="new-password">
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Confirm Password -->
        <div class="mb-4">
            <label for="password_confirmation" class="form-label small text-uppercase fw-semibold" style="letter-spacing: 0.05em;">Konfirmasi Password</label>
            <input id="password_confirmation" type="password" name="password_confirmation"
                   class="form-control @error('password_confirmation') is-invalid @enderror" required autocomplete="new-password">
            @error('password_confirmation')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-editorial w-100 mb-3">
            Create Account
        </button>
    </form>

    <!-- Divider OAuth -->
    <div class="position-relative my-4 text-center">
        <hr class="text-muted">
        <span class="position-absolute top-50 start-50 translate-middle bg-white px-3 text-muted small text-uppercase" style="letter-spacing: 0.08em; font-size: 0.72rem;">
            Atau daftar dengan
        </span>
    </div>

    <!-- Tombol Socialite -->
    <div class="d-grid gap-2 mb-4">
        <a href="{{ url('/auth/google') }}" class="btn btn-oauth d-flex align-items-center justify-content-center gap-2">
            <i class="bi bi-google"></i>
            <span>Continue with Google</span>
        </a>
    </div>

    <div class="text-center border-top pt-3">
        <span class="small text-muted">Sudah punya akun?</span>
        <a href="{{ route('login') }}" class="small fw-semibold text-dark text-decoration-underline ms-1">
            Sign in
        </a>
    </div>
</x-guest-layout>