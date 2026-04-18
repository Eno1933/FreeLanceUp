<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lupa Password - FreelanceUp</title>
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

            {{-- Deskripsi --}}
            <div class="mb-6 text-sm text-gray-600 text-center">
                Lupa password? Tenang, masukkan alamat email Anda dan kami akan mengirimkan tautan untuk membuat password baru.
            </div>

            {{-- Session Status --}}
            @if (session('status'))
                <div class="mb-5 text-sm text-green-700 bg-green-50 border border-green-200 p-3 rounded-lg">
                    ✓ {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}" class="space-y-6">
                @csrf

                {{-- Email Address --}}
                <div>
                    <label for="email" class="block text-sm font-semibold text-[#1F2937] mb-1">Alamat Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                           placeholder="nama@email.com"
                           class="w-full px-4 py-3 border border-[#E5E7EB] rounded-xl shadow-sm focus:border-[#214392] focus:ring focus:ring-[#214392] focus:ring-opacity-20 transition bg-white text-[#1F2937] placeholder:text-gray-400">
                    @error('email')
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
                        Kirim Tautan Reset Password
                    </button>
                </div>

                {{-- Kembali ke Login --}}
                <div class="text-center mt-6">
                    <a href="{{ route('login') }}" class="text-sm font-medium hover:underline transition" style="color: #214392;">
                        ← Kembali ke halaman login
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>