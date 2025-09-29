<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class SocialController extends Controller
{
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
        // jika sering error "Invalid state", coba ->stateless()->redirect()
    }

    public function handleGoogleCallback()
    {
        // Gunakan stateless() jika perlu untuk menghindari "Invalid state" di lingkungan tertentu.
        $googleUser = Socialite::driver('google')->stateless()->user();

        // 1) Cari user berdasarkan provider + provider_id
        $user = User::where('provider', 'google')
            ->where('provider_id', $googleUser->getId())
            ->first();

        // 2) Jika belum ditemukan, cek berdasarkan email (user yang register manual)
        if (! $user) {
            $user = User::where('email', $googleUser->getEmail())->first();

            if ($user) {
                // link provider ke user existing
                $user->update([
                    'provider' => 'google',
                    'provider_id' => $googleUser->getId(),
                ]);
            } else {
                // Buat user baru
                $user = User::create([
                    'nama' => $googleUser->getName() ?? $googleUser->getNickname() ?? 'User', // pakai 'nama'
                    'email' => $googleUser->getEmail(),
                    'email_verified_at' => now(),
                    'password' => bcrypt(Str::random(16)),
                    'provider' => 'google',
                    'provider_id' => $googleUser->getId(),
                ]);
            }
        }

        // Login user
        Auth::login($user, true);

        // Redirect setelah login
        return redirect()->intended('/'); // sesuaikan route tujuan
    }
}
