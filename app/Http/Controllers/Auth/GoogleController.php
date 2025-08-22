<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Str;

class GoogleController extends Controller
{
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();

            // Cari user by email
            $user = User::where('email', $googleUser->getEmail())->first();

            if ($user) {
                // Update google_id/provider/avatar jika belum ada/berubah
                if (!$user->google_id) {
                    $user->update([
                        'google_id' => $googleUser->getId(),
                        'provider' => 'google',
                        'avatar' => $googleUser->getAvatar(),
                    ]);
                }
            } else {
                // Role default 'user' (fallback ke id=2 kalau record tidak ada)
                $defaultRole = Role::where('nama', 'user')->first();
                $roleId = $defaultRole->id ?? 2;

                // Buat user baru (lengkapi field wajib)
                $user = User::create([
                    'nama_lengkap' => $googleUser->getName(),
                    'email' => $googleUser->getEmail(),
                    'google_id' => $googleUser->getId(),
                    'provider' => 'google',
                    'avatar' => $googleUser->getAvatar(),
                    'role_id' => $roleId,
                    'email_verified' => true,            // jika kolom ini ada di tabel
                    'email_verified_at' => now(),           // agar lolos middleware 'verified'
                    'username' => $this->generateUsername($googleUser->getName()),
                    'password' => bcrypt(Str::random(32)), // jaga-jaga kalau kolom 'password' required
                ]);
            }

            // Update last login
            $user->update(['last_login' => now()]);

            // Login + remember
            Auth::login($user, true);

            // ----- Sanitasi URL intended agar user biasa tidak diarahkan ke /admin -----
            $intended = session('url.intended');
            $isAdminIntended = fn($url) => $url && str_starts_with($url, url('/admin'));

            // Fallback tujuan setelah login
            $fallback = $user->role_id === 1
                ? route('admin.dashboard')
                : route('dashboard');

            if ($user->role_id !== 1 && $isAdminIntended($intended)) {
                session()->forget('url.intended');
                return redirect($fallback)->with('success', 'Login berhasil!');
            }

            return redirect()->intended($fallback)->with('success', 'Login berhasil!');
        } catch (\Exception $e) {
            // dd($e->getMessage()); // aktifkan saat debug jika perlu
            return redirect()->route('login')->with('error', 'Terjadi kesalahan saat login dengan Google.');
        }
    }

    private function generateUsername($name)
    {
        $baseUsername = Str::slug(Str::lower($name), '');
        $username = $baseUsername;
        $counter = 1;

        while (User::where('username', $username)->exists()) {
            $username = $baseUsername . $counter;
            $counter++;
        }

        return $username;
    }
}
