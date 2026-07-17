<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Pemilik') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <!-- Stats Cards -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl p-6">
                    <div class="text-gray-500 text-sm">Total Kost</div>
                    <div class="text-3xl font-bold text-blue-600">{{ $totalKosts }}</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl p-6">
                    <div class="text-gray-500 text-sm">Total Views</div>
                    <div class="text-3xl font-bold text-blue-600">{{ $totalViews }}</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl p-6">
                    <div class="text-gray-500 text-sm">Total Booking Masuk</div>
                    <div class="text-3xl font-bold text-blue-600">{{ $totalBookings }}</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl p-6">
                    <div class="text-gray-500 text-sm">Booking Pending</div>
                    <div class="text-3xl font-bold text-red-500">{{ $pendingBookings }}</div>
                </div>
            </div>

            <div class="mt-8 bg-white overflow-hidden shadow-sm sm:rounded-xl">
                <div class="p-6 text-gray-900">
                    {{ __("Selamat datang di panel pemilik kost! Anda dapat mengelola data kost dan melihat pengajuan dari pencari kost melalui menu navigasi di atas.") }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
