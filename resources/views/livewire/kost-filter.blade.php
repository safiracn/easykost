<div class="flex flex-col md:flex-row gap-6">
    <!-- Sidebar Filters -->
    <div class="w-full md:w-1/4">
        <div class="bg-white p-6 rounded-xl shadow-sm space-y-6 sticky top-6">
            <h3 class="text-lg font-bold text-gray-900 border-b pb-2">Filter Pencarian</h3>
            
            <!-- Lokasi -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Kota</label>
                <select wire:model.live="kota" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                    <option value="">Semua Kota</option>
                    @foreach($cities as $city)
                        <option value="{{ $city }}">{{ $city }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Tipe -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Tipe Kost</label>
                <select wire:model.live="tipe" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                    <option value="">Semua Tipe</option>
                    <option value="putra">Putra</option>
                    <option value="putri">Putri</option>
                    <option value="campur">Campur</option>
                </select>
            </div>

            <!-- Harga Maksimal -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Harga Maks (Bulan)</label>
                <input type="range" wire:model.live="hargaMax" min="500000" max="10000000" step="100000" class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer accent-blue-600">
                <div class="text-sm text-gray-600 mt-2 font-medium">Rp {{ number_format($hargaMax, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>

    <!-- Listing -->
    <div class="w-full md:w-3/4">
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
            @forelse($kosts as $kost)
                <div class="bg-white rounded-xl shadow-sm overflow-hidden border border-gray-100 hover:shadow-md transition duration-300 flex flex-col h-full">
                    <div class="relative h-48 bg-gray-200">
                        @if($kost->images->count() > 0)
                            <img src="{{ Str::startsWith($kost->images->first()->path, 'http') ? $kost->images->first()->path : asset($kost->images->first()->path) }}" alt="{{ $kost->nama }}" class="w-full h-full object-cover">
                        @else
                            <div class="flex items-center justify-center w-full h-full text-gray-400">
                                <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            </div>
                        @endif
                        
                        <div class="absolute top-4 left-4">
                            <span class="px-2 py-1 text-xs font-semibold rounded bg-white text-gray-800 shadow capitalize">
                                {{ $kost->tipe }}
                            </span>
                        </div>
                    </div>
                    
                    <div class="p-5 flex-1 flex flex-col">
                        <div class="flex justify-between items-start mb-2">
                            <h3 class="text-lg font-bold text-gray-900 line-clamp-1">
                                <a href="{{ route('kost.show', $kost) }}" class="hover:text-blue-600">{{ $kost->nama }}</a>
                            </h3>
                        </div>
                        <p class="text-sm text-gray-500 mb-4 line-clamp-1"><svg class="w-4 h-4 inline-block mr-1 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>{{ $kost->kota }}</p>
                        
                        <div class="mt-auto">
                            <div class="text-blue-600 font-bold text-lg">
                                Rp {{ number_format($kost->harga, 0, ',', '.') }}<span class="text-sm font-normal text-gray-500">/bln</span>
                            </div>
                            <div class="mt-4 flex justify-between items-center text-sm text-gray-500">
                                <span>Kamar sisa: <span class="font-bold text-gray-900">{{ $kost->jumlah_kamar - $kost->kamar_terisi }}</span></span>
                            </div>
                            <a href="{{ route('kost.show', $kost) }}" class="mt-4 block w-full text-center bg-blue-50 text-blue-700 hover:bg-blue-100 font-semibold py-2 px-4 rounded transition duration-200">
                                Detail Kost
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-1 md:col-span-2 xl:col-span-3 text-center py-12 bg-white rounded-xl shadow-sm border border-gray-100">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">Kost tidak ditemukan</h3>
                    <p class="mt-1 text-sm text-gray-500">Ubah filter pencarian Anda untuk melihat lebih banyak hasil.</p>
                </div>
            @endforelse
        </div>
        
        <div class="mt-8">
            {{ $kosts->links() }}
        </div>
    </div>
</div>
