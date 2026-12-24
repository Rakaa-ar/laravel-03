<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\RegisterOtpMail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class RegisterOtpController extends Controller
{
    public function show()
    {
        $email = session('otp_email');

        if (!$email) {
            return redirect()->route('register');
        }

        return view('auth.register_otp', compact('email'));
    }

    public function verify(Request $request)
    {
        $request->validate([
            'otp' => ['required', 'digits:6'],
        ]);

        $email = session('otp_email');
        if (!$email) {
            return redirect()->route('register')->withErrors(['otp' => 'Sesi verifikasi habis, silakan daftar ulang.']);
        }

        $user = User::where('email', $email)->first();

        if (!$user || !$user->otp_code || !$user->otp_expires_at) {
            return back()->withErrors(['otp' => 'Kode OTP tidak valid.']);
        }

        if (now()->greaterThan($user->otp_expires_at)) {
            return back()->withErrors(['otp' => 'Kode OTP sudah kedaluwarsa. Silakan kirim ulang.']);
        }

        if (!Hash::check($request->otp, $user->otp_code)) {
            return back()->withErrors(['otp' => 'Kode OTP salah.']);
        }

        $user->update([
            'email_verified_at' => now(),
            'otp_code'          => null,
            'otp_expires_at'    => null,
        ]);

        session()->forget('otp_email');
        Auth::login($user);

        return redirect()->intended(url('/'));
    }

    public function resend()
    {
        $email = session('otp_email');
        if (!$email) {
            return redirect()->route('register');
        }

        $user = User::where('email', $email)->first();
        if (!$user || $user->email_verified_at) {
            return redirect()->route('login');
        }

        $otp = (string) random_int(100000, 999999);

        $user->update([
            'otp_code'       => Hash::make($otp),
            'otp_expires_at' => now()->addMinutes(10),
        ]);

        Mail::to($user->email)->send(new RegisterOtpMail($otp, $user->name));

        return back()->with('status', 'Kode OTP baru sudah dikirim.');
    }
}
