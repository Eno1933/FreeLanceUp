<x-guest-layout>
    <div class="mb-6 text-center">
        <h2 class="text-2xl font-bold text-gray-900">Pilih Jenis Akun</h2>
        <p class="mt-2 text-sm text-gray-600">
            Halo {{ $user->name }}, silakan pilih bagaimana Anda ingin menggunakan FreelanceUp.
        </p>
    </div>

    <form method="POST" action="{{ route('select.role.process') }}">
        @csrf

        <div class="space-y-4">
            <!-- Pilihan Client -->
            <label class="relative flex items-start p-4 border rounded-lg cursor-pointer hover:border-blue-500 transition">
                <input type="radio" name="role" value="client" class="mt-1 mr-4" required>
                <div class="flex-1">
                    <span class="block font-semibold text-gray-800">Saya Client</span>
                    <span class="block text-sm text-gray-500">Saya ingin merekrut freelancer untuk project saya.</span>
                </div>
            </label>

            <!-- Pilihan Freelancer -->
            <label class="relative flex items-start p-4 border rounded-lg cursor-pointer hover:border-blue-500 transition">
                <input type="radio" name="role" value="freelancer" class="mt-1 mr-4">
                <div class="flex-1">
                    <span class="block font-semibold text-gray-800">Saya Freelancer</span>
                    <span class="block text-sm text-gray-500">Saya ingin mencari pekerjaan dan menawarkan jasa.</span>
                </div>
            </label>
        </div>

        <div class="mt-6">
            <x-primary-button class="w-full justify-center py-3">
                Lanjutkan ke Dashboard
            </x-primary-button>
        </div>

        <div class="mt-4 text-center">
            <p class="text-sm text-gray-500">
                Anda dapat mengubah pilihan ini nanti di pengaturan profil.
            </p>
        </div>
    </form>
</x-guest-layout>