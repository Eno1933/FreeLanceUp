<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar - FreelanceUp</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-50 text-[#1F2937]">

<div class="min-h-screen flex flex-col items-center justify-center px-4 py-8 sm:px-6 lg:px-8">
    <div class="w-full max-w-md">

        {{-- Card --}}
        <div class="bg-white rounded-2xl shadow-xl border border-[#E5E7EB] p-6 sm:p-8 transition-all duration-200 hover:shadow-2xl">

            {{-- Logo di dalam card --}}
            <div class="text-center mb-6">
                <img src="{{ asset('images/logo.png') }}" alt="FreelanceUp Logo" class="h-10 md:h-12 mx-auto">
            </div>

            <form method="POST" action="{{ route('register') }}" class="space-y-6">
                @csrf

                {{-- Nama Lengkap --}}
                <div>
                    <label for="name" class="block text-sm font-semibold text-[#1F2937] mb-1">Nama Lengkap</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                           placeholder="John Doe"
                           class="w-full px-4 py-3 border border-[#E5E7EB] rounded-xl shadow-sm focus:border-[#214392] focus:ring focus:ring-[#214392] focus:ring-opacity-20 transition bg-white text-[#1F2937] placeholder:text-gray-400">
                    @error('name')
                        <p class="mt-2 text-sm text-red-600 flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- Email --}}
                <div>
                    <label for="email" class="block text-sm font-semibold text-[#1F2937] mb-1">Alamat Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                           placeholder="nama@email.com"
                           class="w-full px-4 py-3 border border-[#E5E7EB] rounded-xl shadow-sm focus:border-[#214392] focus:ring focus:ring-[#214392] focus:ring-opacity-20 transition bg-white text-[#1F2937] placeholder:text-gray-400">
                    @error('email')
                        <p class="mt-2 text-sm text-red-600 flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- Password & Konfirmasi Password (Sejajar) --}}
                <div class="grid grid-cols-2 gap-4">
                    {{-- Password --}}
                    <div>
                        <label for="password" class="block text-sm font-semibold text-[#1F2937] mb-1">Password</label>
                        <div class="relative">
                            <input id="password" type="password" name="password" required autocomplete="new-password"
                                   class="w-full px-3 py-3 pr-10 text-sm border border-[#E5E7EB] rounded-xl shadow-sm focus:border-[#214392] focus:ring focus:ring-[#214392] focus:ring-opacity-20 transition"
                                   placeholder="Min. 8 karakter">
                            <button type="button" onclick="togglePassword('password')" class="absolute inset-y-0 right-0 flex items-center px-2 text-gray-500 hover:text-[#214392] focus:outline-none">
                                <svg id="eye-icon-password" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </button>
                        </div>
                        @error('password')
                            <p class="mt-2 text-sm text-red-600 flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Konfirmasi Password --}}
                    <div>
                        <label for="password_confirmation" class="block text-sm font-semibold text-[#1F2937] mb-1">Konfirmasi</label>
                        <div class="relative">
                            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                                   class="w-full px-3 py-3 pr-10 text-sm border border-[#E5E7EB] rounded-xl shadow-sm focus:border-[#214392] focus:ring focus:ring-[#214392] focus:ring-opacity-20 transition"
                                   placeholder="Ulangi password">
                            <button type="button" onclick="togglePassword('password_confirmation')" class="absolute inset-y-0 right-0 flex items-center px-2 text-gray-500 hover:text-[#214392] focus:outline-none">
                                <svg id="eye-icon-confirmation" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </button>
                        </div>
                        @error('password_confirmation')
                            <p class="mt-2 text-sm text-red-600 flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>
                </div>

                {{-- Role Selection --}}
                <div>
                    <label for="role" class="block text-sm font-semibold text-[#1F2937] mb-1">Daftar Sebagai</label>
                    <select id="role" name="role" required
                            class="w-full px-4 py-3 border border-[#E5E7EB] rounded-xl shadow-sm focus:border-[#214392] focus:ring focus:ring-[#214392] focus:ring-opacity-20 transition bg-white">
                        <option value="" disabled selected>-- Pilih Peran --</option>
                        <option value="client">💼 Client — Saya ingin merekrut freelancer</option>
                        <option value="freelancer">🚀 Freelancer — Saya ingin mencari proyek</option>
                    </select>
                    @error('role')
                        <p class="mt-2 text-sm text-red-600 flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- Submit Button --}}
                <div>
                    <button type="submit"
                            class="w-full py-3.5 px-4 rounded-xl text-white font-semibold text-base shadow-md hover:shadow-xl transform hover:-translate-y-0.5 transition duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-offset-2"
                            style="background-color: #214392; focus:ring-color: #214392;">
                        Daftar Sekarang
                    </button>
                </div>

                {{-- Divider --}}
                <div class="relative my-6">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-[#E5E7EB]"></div>
                    </div>
                    <div class="relative flex justify-center text-sm">
                        <span class="px-3 bg-white text-gray-500">Atau daftar dengan</span>
                    </div>
                </div>

                {{-- Google Register --}}
                <div>
                    <a href="{{ route('google.redirect') }}"
                       class="w-full inline-flex justify-center items-center py-3 px-4 rounded-xl border border-[#E5E7EB] shadow-sm bg-white text-base font-medium text-[#1F2937] hover:bg-gray-50 hover:shadow transition focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#214392]">
                        <svg class="w-5 h-5 mr-3" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                            <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                            <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/>
                            <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
                        </svg>
                        Google
                    </a>
                </div>

                {{-- Login Link --}}
                <div class="text-center mt-6">
                    <p class="text-sm text-gray-500">
                        Sudah punya akun?
                        <a href="{{ route('login') }}" class="font-semibold hover:underline transition" style="color: #214392;">Masuk di sini</a>
                    </p>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Script toggle password --}}
<script>
    function togglePassword(inputId) {
        const passwordInput = document.getElementById(inputId);
        let eyeIcon;
        if (inputId === 'password') {
            eyeIcon = document.getElementById('eye-icon-password');
        } else {
            eyeIcon = document.getElementById('eye-icon-confirmation');
        }

        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            eyeIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a10.02 10.02 0 012.425-3.177M6.75 6.75L4.5 4.5m0 0L2.25 2.25m2.25 2.25L6 6m12.75 9.75l2.25 2.25m0 0L23.25 23.25m-2.25-2.25L19.5 19.5M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>';
        } else {
            passwordInput.type = 'password';
            eyeIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>';
        }
    }
</script>

</body>
</html>