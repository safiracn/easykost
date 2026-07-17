<x-app-layout>
    <!-- Hero Section -->
    <div class="bg-blue-600 text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl font-extrabold tracking-tight sm:text-5xl md:text-6xl">
                Cari Kost Impianmu di EasyKost
            </h1>
            <p class="mt-4 max-w-2xl text-xl mx-auto text-blue-100">
                Platform pencarian kost nomor 1 dengan pilihan terlengkap dan harga terbaik.
            </p>
        </div>
    </div>

    <!-- Livewire Component for Filtering and Listing -->
    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <livewire:kost-filter />
        </div>
    </div>
</x-app-layout>
