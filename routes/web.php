<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Client\DashboardController as ClientDashboardController;
use App\Http\Controllers\Freelancer\DashboardController as FreelancerDashboardController;
use App\Http\Controllers\Auth\GoogleAuthController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// --- Halaman Utama ---
Route::get('/', function () {
    return view('welcome');
})->name('home');

// --- Google OAuth Routes ---
Route::get('/auth/google/redirect', [GoogleAuthController::class, 'redirect'])->name('google.redirect');
Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])->name('google.callback');

// --- Role Selection Routes (Setelah Google Callback) ---
Route::middleware('guest')->group(function () {
    Route::get('/select-role', [GoogleAuthController::class, 'showRoleSelection'])->name('select.role');
    Route::post('/select-role', [GoogleAuthController::class, 'processRoleSelection'])->name('select.role.process');
});

// --- Redirect Dashboard Berdasarkan Role ---
Route::get('/dashboard', function () {
    $user = Auth::user();

    // Jika user tidak punya role (seharusnya tidak terjadi karena sudah dicegah)
    if (!$user->role) {
        return redirect()->route('select.role');
    }

    if ($user->role === 'admin') {
        return redirect()->route('admin.dashboard');
    } elseif ($user->role === 'freelancer') {
        return redirect()->route('freelancer.dashboard');
    } else {
        return redirect()->route('client.dashboard');
    }
})->middleware(['auth', 'verified'])->name('dashboard');

// --- Profile Routes (Umum untuk Semua Role) ---
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// --- Grup Route Khusus CLIENT ---
Route::middleware(['auth', 'role:client'])->prefix('client')->name('client.')->group(function () {
    Route::get('/dashboard', [ClientDashboardController::class, 'index'])->name('dashboard');
});

// --- Grup Route Khusus FREELANCER ---
Route::middleware(['auth', 'role:freelancer'])->prefix('freelancer')->name('freelancer.')->group(function () {
    Route::get('/dashboard', [FreelancerDashboardController::class, 'index'])->name('dashboard');
});

// --- Grup Route Khusus ADMIN ---
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');
});

// --- Auth Routes (Login, Register, dll dari Laravel Breeze) ---
require __DIR__ . '/auth.php';
