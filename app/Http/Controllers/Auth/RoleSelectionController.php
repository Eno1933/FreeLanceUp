<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleSelectionController extends Controller
{
    /**
     * Tampilkan halaman pilih role.
     */
    public function showChooseForm()
    {
        // Pastikan ada session auth_user_id
        if (!session('auth_user_id')) {
            return redirect()->route('login');
        }
        return view('auth.choose-role');
    }

    /**
     * Simpan pilihan role dan login user.
     */
    public function store(Request $request)
    {
        $request->validate([
            'role' => ['required', 'in:client,freelancer'],
        ]);

        $userId = session('auth_user_id');
        if (!$userId) {
            return redirect()->route('login');
        }

        $user = User::findOrFail($userId);
        $user->role = $request->role;
        $user->save();

        // Hapus session
        session()->forget('auth_user_id');

        // Login user
        Auth::login($user, true);

        // Redirect ke dashboard sesuai role
        return $this->redirectToDashboard($user);
    }

    protected function redirectToDashboard($user)
    {
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        } elseif ($user->role === 'freelancer') {
            return redirect()->route('freelancer.dashboard');
        } else {
            return redirect()->route('client.dashboard');
        }
    }
}