<x-app-layout>
    <x-slot name="header">
        <p class="editorial-label mb-1">Account Settings</p>
        <h1 class="font-editorial h2 fw-bold mb-0">Pengaturan Profil</h1>
    </x-slot>

    <div class="container">
        <div class="row g-4">
            <!-- Update Profil -->
            <div class="col-lg-6">
                <div class="editorial-card p-4 h-100">
                    <h2 class="h6 fw-bold text-uppercase mb-1" style="letter-spacing: 0.08em;">Informasi Dasar</h2>
                    <p class="small text-muted mb-4">Perbarui nama tampilan dan alamat email akun Anda.</p>

                    <form method="post" action="{{ route('profile.update') }}">
                        @csrf
                        @method('patch')

                        <div class="mb-3">
                            <label for="name" class="editorial-label">Nama Lengkap</label>
                            <input id="name" name="name" type="text" class="form-control editorial-input @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required autofocus>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="email" class="editorial-label">Email</label>
                            <input id="email" name="email" type="email" class="form-control editorial-input @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex align-items-center gap-3">
                            <button type="submit" class="btn btn-editorial-dark">Simpan Perubahan</button>
                            @if (session('status') === 'profile-updated')
                                <span class="small text-success fw-medium"><i class="bi bi-check2 me-1"></i>Tersimpan.</span>
                            @endif
                        </div>
                    </form>
                </div>
            </div>

            <!-- Update Password -->
            <div class="col-lg-6">
                <div class="editorial-card p-4 h-100">
                    <h2 class="h6 fw-bold text-uppercase mb-1" style="letter-spacing: 0.08em;">Ubah Kata Sandi</h2>
                    <p class="small text-muted mb-4">Gunakan kombinasi kata sandi yang kuat untuk keamanan akun.</p>

                    <form method="post" action="{{ route('password.update') }}">
                        @csrf
                        @method('put')

                        <div class="mb-3">
                            <label for="update_password_current_password" class="editorial-label">Kata Sandi Saat Ini</label>
                            <input id="update_password_current_password" name="current_password" type="password" class="form-control editorial-input @error('current_password', 'updatePassword') is-invalid @enderror">
                            @error('current_password', 'updatePassword')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="update_password_password" class="editorial-label">Kata Sandi Baru</label>
                            <input id="update_password_password" name="password" type="password" class="form-control editorial-input @error('password', 'updatePassword') is-invalid @enderror">
                            @error('password', 'updatePassword')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="update_password_password_confirmation" class="editorial-label">Konfirmasi Kata Sandi Baru</label>
                            <input id="update_password_password_confirmation" name="password_confirmation" type="password" class="form-control editorial-input">
                        </div>

                        <div class="d-flex align-items-center gap-3">
                            <button type="submit" class="btn btn-editorial-dark">Perbarui Sandi</button>
                            @if (session('status') === 'password-updated')
                                <span class="small text-success fw-medium"><i class="bi bi-check2 me-1"></i>Sandi diperbarui.</span>
                            @endif
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>