<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class GoogleAuthController extends Controller
{
    /**
     * Redirect user ke halaman login Google.
     */
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    /**
     * Callback setelah user menyetujui akses di Google.
     */
    public function callback()
    {
        try {
            $googleUser = Socialite::driver('google')->stateless()->user();
        } catch (\Exception $e) {
            return redirect()->route('login')
                ->withErrors(['email' => 'Gagal login dengan Google. Silakan coba lagi.']);
        }

        // Cari user berdasarkan email
        $user = User::where('email', $googleUser->getEmail())->first();

        if ($user) {
            // User sudah terdaftar
            if ($user->role) {
                // Role sudah ada, langsung login
                Auth::login($user, true);
                return $this->redirectToDashboard($user);
            } else {
                // User terdaftar tapi belum punya role (edge case), arahkan ke pilih role
                session(['google_user_temp' => $user->id]);
                return redirect()->route('select.role');
            }
        }

        // User baru: buat akun sementara tanpa role
        $newUser = User::create([
            'name'              => $googleUser->getName(),
            'email'             => $googleUser->getEmail(),
            'password'          => bcrypt(Str::random(16)),
            'role'              => null, // Penting: role dikosongkan dulu
            'email_verified_at' => now(),
        ]);

        // Buat profil dengan avatar dari Google
        $newUser->profile()->create([
            'avatar_url' => $googleUser->getAvatar(),
        ]);

        // Simpan ID user di session agar bisa diakses di halaman pilih role
        session(['google_user_temp' => $newUser->id]);

        // Redirect ke halaman pilih role
        return redirect()->route('select.role');
    }

    /**
     * Tampilkan halaman pilih role.
     */
    public function showRoleSelection()
    {
        $userId = session('google_user_temp');

        if (! $userId) {
            return redirect()->route('login')
                ->withErrors(['email' => 'Sesi telah berakhir. Silakan login kembali.']);
        }

        $user = User::find($userId);

        if (! $user) {
            return redirect()->route('login')
                ->withErrors(['email' => 'User tidak ditemukan.']);
        }

        return view('auth.select-role', compact('user'));
    }

    /**
     * Proses pemilihan role.
     */
    public function processRoleSelection(Request $request)
    {
        $request->validate([
            'role' => ['required', 'in:client,freelancer'],
        ]);

        $userId = session('google_user_temp');

        if (! $userId) {
            return redirect()->route('login')
                ->withErrors(['email' => 'Sesi telah berakhir.']);
        }

        $user = User::find($userId);

        if (! $user) {
            return redirect()->route('login')
                ->withErrors(['email' => 'User tidak ditemukan.']);
        }

        // Update role user
        $user->role = $request->role;
        $user->save();

        // Hapus session temporary
        session()->forget('google_user_temp');

        // Login user
        Auth::login($user, true);

        // Redirect ke dashboard sesuai role
        return $this->redirectToDashboard($user);
    }

    /**
     * Redirect user ke dashboard sesuai role.
     */
    protected function redirectToDashboard($user)
    {
        return match ($user->role) {
            'admin'      => redirect()->route('admin.dashboard'),
            'freelancer' => redirect()->route('freelancer.dashboard'),
            default      => redirect()->route('client.dashboard'),
        };
    }
}