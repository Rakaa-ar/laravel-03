<x-guest-layout>
    <div class="mb-4">
        <h1 class="h5 fw-bold text-uppercase mb-1" style="letter-spacing: 0.08em;">Sign In</h1>
        <p class="text-muted small mb-0">Masuk ke akun untuk melacak pesanan dan koleksi tersimpan.</p>
    </div>

    @if (session('status'))
        <div class="alert alert-dark rounded-0 small py-2 mb-3">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email -->
        <div class="mb-3">
            <label for="email" class="form-label small text-uppercase fw-semibold"
                style="letter-spacing: 0.05em;">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}"
                class="form-control @error('email') is-invalid @enderror" required autofocus autocomplete="username">
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Password -->
        <div class="mb-3">
            <div class="d-flex justify-content-between align-items-center">
                <label for="password" class="form-label small text-uppercase fw-semibold mb-1"
                    style="letter-spacing: 0.05em;">Password</label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-muted small text-decoration-underline">
                        Lupa password?
                    </a>
                @endif
            </div>
            <input id="password" type="password" name="password"
                class="form-control @error('password') is-invalid @enderror" required autocomplete="current-password">
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Remember Me -->
        <div class="form-check mb-4">
            <input class="form-check-input rounded-0" type="checkbox" name="remember" id="remember_me">
            <label class="form-check-label small text-muted" for="remember_me">
                Ingat sesi saya
            </label>
        </div>

        <button type="submit" class="btn btn-editorial w-100 mb-3">
            Sign In
        </button>
    </form>

    <!-- Divider OAuth -->
    <div class="position-relative my-4 text-center">
        <hr class="text-muted">
        <span class="position-absolute top-50 start-50 translate-middle bg-white px-3 text-muted small text-uppercase"
            style="letter-spacing: 0.08em; font-size: 0.72rem;">
            Atau lanjut dengan
        </span>
    </div>

    <!-- Tombol Socialite (Route akan kita buat setelah register beres) -->
    <div class="d-grid gap-2 mb-4">
        <a href="{{ url('/auth/google') }}"
            class="btn btn-oauth d-flex align-items-center justify-content-center gap-2">
            <i class="bi bi-google"></i>
            <span>Continue with Google</span>
        </a>
    </div>

    <div class="text-center border-top pt-3">
        <span class="small text-muted">Belum punya akun?</span>
        <a href="{{ route('register') }}" class="small fw-semibold text-dark text-decoration-underline ms-1">
            Daftar sekarang
        </a>
    </div>
</x-guest-layout>
