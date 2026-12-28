<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class LupaPasswordController extends Controller
{
    // 1. Kirim kode OTP ke email admin
    public function kirim(Request $r)
    {
        $email = $r->validate(['email' => 'required|email'])['email'];

        if (User::where('email', $email)->exists()) {
            $otp = (string) random_int(100000, 999999);
            DB::table('password_reset_tokens')->updateOrInsert(
                ['email' => $email],
                ['token' => Hash::make($otp), 'created_at' => now()]
            );
            try {
                Mail::raw("Kode OTP reset password Anda: {$otp}\nBerlaku 10 menit.", function ($m) use ($email) {
                    $m->to($email)->subject('Kode OTP Reset Password');
                });
            } catch (\Throwable $e) {
                report($e);

                return back()->withErrors(['email' => 'Email gagal dikirim. Periksa pengaturan email di .env.']);
            }
        }

        $r->session()->put('reset_email', $email);
        $r->session()->forget('reset_lolos');

        return redirect()->route('lupa.otp')->with('sukses', 'Jika email terdaftar, kode OTP sudah dikirim.');
    }

    // 2. Periksa OTP
    public function formOtp(Request $r)
    {
        if (! $r->session()->has('reset_email')) {
            return redirect()->route('login');
        }

        return view('admin.login', ['tahap' => 'otp']);
    }

    public function cek(Request $r)
    {
        $r->validate(['otp' => 'required|digits:6']);
        $email = $r->session()->get('reset_email');
        if (! $email) {
            return redirect()->route('login');
        }

        $kunci = 'otp:'.Str::lower($email);
        if (RateLimiter::tooManyAttempts($kunci, 5)) {
            return back()->withErrors(['otp' => 'Terlalu banyak percobaan. Coba lagi beberapa menit lagi.']);
        }

        $data = DB::table('password_reset_tokens')->where('email', $email)->first();
        if (! $data || Carbon::parse($data->created_at)->addMinutes(10)->isPast() || ! Hash::check($r->otp, $data->token)) {
            RateLimiter::hit($kunci, 600);

            return back()->withErrors(['otp' => 'Kode OTP salah atau sudah kedaluwarsa.']);
        }

        RateLimiter::clear($kunci);
        DB::table('password_reset_tokens')->where('email', $email)->delete();
        $r->session()->put('reset_lolos', now()->timestamp);

        return redirect()->route('lupa.baru');
    }

    // 3. Simpan password baru
    private function boleh(Request $r): bool
    {
        return $r->session()->has('reset_email')
            && now()->timestamp - $r->session()->get('reset_lolos', 0) <= 600;
    }

    public function formBaru(Request $r)
    {
        return $this->boleh($r) ? view('admin.login', ['tahap' => 'baru']) : redirect()->route('login');
    }

    public function simpan(Request $r)
    {
        if (! $this->boleh($r)) {
            return redirect()->route('login');
        }
        $data = $r->validate(
            ['password' => ['required', 'min:8', 'confirmed', 'regex:/[A-Z]/', 'regex:/[0-9]/', 'regex:/[^A-Za-z0-9]/']],
            [
                'password.min' => 'Password minimal 8 karakter.',
                'password.regex' => 'Password wajib memakai huruf besar, angka, dan tanda.',
                'password.confirmed' => 'Ulangi password tidak sama.',
            ]
        );

        User::where('email', $r->session()->get('reset_email'))->firstOrFail()
            ->forceFill(['password' => Hash::make($data['password']), 'remember_token' => Str::random(60)])
            ->save();
        $id = sha1(strtolower($r->session()->get('reset_email')));
        foreach (["beku:$id", "salah:$id", "pernah:$id"] as $k) {
            \Illuminate\Support\Facades\Cache::forget($k);
        }
        $r->session()->forget(['reset_email', 'reset_lolos']);

        return redirect()->route('login')->with('sukses', 'Password berhasil diganti. Silakan login.');
    }
}
