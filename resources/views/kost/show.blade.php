<x-app-layout>
    <div class="bg-gray-50 py-12 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Breadcrumb -->
            <nav class="flex mb-6 text-sm text-gray-500" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-1 md:space-x-3">
                    <li class="inline-flex items-center">
                        <a href="{{ url('/') }}" class="hover:text-blue-600">Home</a>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <svg class="w-4 h-4 mx-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path></svg>
                            <span class="text-gray-400 capitalize">{{ $kost->kota }}</span>
                        </div>
                    </li>
                    <li aria-current="page">
                        <div class="flex items-center">
                            <svg class="w-4 h-4 mx-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path></svg>
                            <span class="text-gray-800 font-semibold">{{ $kost->nama }}</span>
                        </div>
                    </li>
                </ol>
            </nav>

            @if(session('success'))
                <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative shadow-sm" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative shadow-sm" role="alert">
                    <span class="block sm:inline">{{ session('error') }}</span>
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <!-- Main Content -->
                <div class="lg:col-span-2 space-y-8">
                    
                    <!-- Title and Images -->
                    <div class="bg-white rounded-2xl shadow-sm overflow-hidden border border-gray-100">
                        @if($kost->images->count() > 0)
                            <!-- Main Image -->
                            <div class="w-full h-96 relative bg-gray-200">
                                <img src="{{ Str::startsWith($kost->images->first()->path, 'http') ? $kost->images->first()->path : asset($kost->images->first()->path) }}" alt="{{ $kost->nama }}" class="w-full h-full object-cover">
                                <div class="absolute top-4 left-4">
                                    <span class="px-3 py-1 text-sm font-bold rounded bg-white text-gray-800 shadow capitalize">
                                        Kost {{ $kost->tipe }}
                                    </span>
                                </div>
                            </div>
                            <!-- Thumbnails -->
                            @if($kost->images->count() > 1)
                            <div class="grid grid-cols-4 gap-2 p-4">
                                @foreach($kost->images->skip(1) as $image)
                                    <img src="{{ Str::startsWith($image->path, 'http') ? $image->path : asset($image->path) }}" alt="Foto" class="h-24 w-full object-cover rounded-lg cursor-pointer hover:opacity-80 transition border border-gray-200">
                                @endforeach
                            </div>
                            @endif
                        @else
                            <div class="w-full h-64 bg-gray-200 flex items-center justify-center text-gray-400">
                                <span>Tidak ada foto</span>
                            </div>
                        @endif
                        
                        <div class="p-6 md:p-8">
                            <h1 class="text-3xl font-extrabold text-gray-900 mb-2">{{ $kost->nama }}</h1>
                            <p class="text-gray-500 mb-6 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                {{ $kost->alamat }}, {{ $kost->kota }}
                            </p>
                            
                            <h3 class="text-xl font-bold text-gray-900 mb-4 border-b pb-2">Deskripsi</h3>
                            <div class="prose max-w-none text-gray-600">
                                {!! nl2br(e($kost->deskripsi)) !!}
                            </div>
                        </div>
                    </div>

                    <!-- Fasilitas -->
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8">
                        <h3 class="text-xl font-bold text-gray-900 mb-6 border-b pb-2">Fasilitas Kost</h3>
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                            @forelse($kost->fasilitas ?? [] as $fasilitas)
                                <div class="flex items-center text-gray-700">
                                    <svg class="w-5 h-5 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    {{ $fasilitas }}
                                </div>
                            @empty
                                <div class="text-gray-500 italic col-span-3">Fasilitas tidak tersedia</div>
                            @endforelse
                        </div>
                    </div>

                </div>

                <!-- Sidebar / Booking Box -->
                <div class="space-y-6">
                    <div class="bg-white rounded-2xl shadow-sm p-6 sticky top-6 border border-gray-100">
                        <div class="mb-6">
                            <span class="text-3xl font-extrabold text-blue-600">Rp {{ number_format($kost->harga, 0, ',', '.') }}</span>
                            <span class="text-gray-500">/ bulan</span>
                        </div>

                        <div class="bg-blue-50 rounded-lg p-4 mb-6">
                            <div class="flex justify-between items-center mb-2">
                                <span class="text-sm text-gray-600">Kamar Tersedia</span>
                                <span class="font-bold text-gray-900">{{ $kost->jumlah_kamar - $kost->kamar_terisi }} Kamar</span>
                            </div>
                            <div class="w-full bg-blue-200 rounded-full h-2.5">
                                @php
                                    $percentage = $kost->jumlah_kamar > 0 ? ($kost->kamar_terisi / $kost->jumlah_kamar) * 100 : 0;
                                @endphp
                                <div class="bg-blue-600 h-2.5 rounded-full" style="width: {{ $percentage }}%"></div>
                            </div>
                        </div>

                        <hr class="my-6">

                        <div class="flex items-center mb-6">
                            <div class="w-12 h-12 rounded-full bg-gray-200 flex items-center justify-center text-xl font-bold text-gray-600 uppercase">
                                {{ substr($kost->owner->name, 0, 1) }}
                            </div>
                            <div class="ml-4">
                                <div class="text-sm text-gray-500">Pemilik Kost</div>
                                <div class="font-bold text-gray-900">{{ $kost->owner->name }}</div>
                            </div>
                        </div>

                        @auth
                            @if(Auth::user()->role === 'pencari')
                                @if($kost->jumlah_kamar - $kost->kamar_terisi > 0)
                                    <form action="{{ route('seeker.booking.store', $kost) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-xl shadow-lg transition duration-200 text-center flex justify-center items-center">
                                            Ajukan Booking Sekarang
                                        </button>
                                    </form>
                                @else
                                    <button disabled class="w-full bg-gray-300 text-gray-500 font-bold py-3 px-4 rounded-xl cursor-not-allowed text-center">
                                        Kamar Penuh
                                    </button>
                                @endif
                            @elseif(Auth::user()->role === 'pemilik')
                                <div class="bg-yellow-50 text-yellow-800 p-4 rounded-xl text-sm text-center">
                                    Pemilik kost tidak dapat mengajukan booking.
                                </div>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="block w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-xl shadow-lg transition duration-200 text-center">
                                Login untuk Booking
                            </a>
                        @endauth
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
