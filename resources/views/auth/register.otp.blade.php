<x-app-layout>
    <div class="noirv-checkout-wrap d-flex align-items-center" style="min-height: 75vh;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-5 col-lg-4">
                    <div class="checkout-card p-4">
                        <h1 class="h5 fw-bold mb-1 checkout-section-title">Verifikasi Email</h1>
                        <p class="text-muted small mb-4">
                            Masukkan 6 digit kode OTP yang dikirim ke <strong>{{ $email }}</strong>.
                        </p>

                        @if (session('status'))
                            <div class="alert alert-success small py-2 mb-3">
                                {{ session('status') }}
                            </div>
                        @endif

                        @error('otp')
                            <div class="alert alert-danger small py-2 mb-3">
                                {{ $message }}
                            </div>
                        @enderror

                        <form method="POST" action="{{ route('register.otp.verify') }}">
                            @csrf
                            <div class="mb-3">
                                <label for="otp" class="form-label checkout-label small">Kode OTP</label>
                                <input
                                    type="text"
                                    id="otp"
                                    name="otp"
                                    maxlength="6"
                                    inputmode="numeric"
                                    autocomplete="one-time-code"
                                    class="form-control checkout-input text-center fw-bold fs-4"
                                    style="letter-spacing: 0.4em;"
                                    placeholder="000000"
                                    required
                                    autofocus
                                >
                            </div>

                            <button type="submit" class="btn btn-noirv-pay w-100">
                                Verifikasi &amp; Masuk
                            </button>
                        </form>

                        <form method="POST" action="{{ route('register.otp.resend') }}" class="text-center mt-3">
                            @csrf
                            <button type="submit" class="btn btn-link btn-sm text-muted text-decoration-none p-0">
                                Belum menerima kode? <strong>Kirim ulang</strong>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
