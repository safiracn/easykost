<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Kost') }}: {{ $kost->nama }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('owner.kosts.update', $kost) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                        @csrf
                        @method('PUT')
                        
                        <div>
                            <x-input-label for="nama" value="Nama Kost" />
                            <x-text-input id="nama" name="nama" type="text" class="mt-1 block w-full" :value="old('nama', $kost->nama)" required />
                            <x-input-error class="mt-2" :messages="$errors->get('nama')" />
                        </div>

                        <div>
                            <x-input-label for="alamat" value="Alamat Lengkap" />
                            <textarea id="alamat" name="alamat" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm mt-1 block w-full" rows="3" required>{{ old('alamat', $kost->alamat) }}</textarea>
                            <x-input-error class="mt-2" :messages="$errors->get('alamat')" />
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <x-input-label for="kota" value="Kota" />
                                <x-text-input id="kota" name="kota" type="text" class="mt-1 block w-full" :value="old('kota', $kost->kota)" required />
                                <x-input-error class="mt-2" :messages="$errors->get('kota')" />
                            </div>
                            <div>
                                <x-input-label for="harga" value="Harga Per Bulan (Rp)" />
                                <x-text-input id="harga" name="harga" type="number" class="mt-1 block w-full" :value="old('harga', $kost->harga)" required />
                                <x-input-error class="mt-2" :messages="$errors->get('harga')" />
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div>
                                <x-input-label for="tipe" value="Tipe Kost" />
                                <select id="tipe" name="tipe" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm mt-1 block w-full" required>
                                    <option value="putra" {{ old('tipe', $kost->tipe) == 'putra' ? 'selected' : '' }}>Putra</option>
                                    <option value="putri" {{ old('tipe', $kost->tipe) == 'putri' ? 'selected' : '' }}>Putri</option>
                                    <option value="campur" {{ old('tipe', $kost->tipe) == 'campur' ? 'selected' : '' }}>Campur</option>
                                </select>
                                <x-input-error class="mt-2" :messages="$errors->get('tipe')" />
                            </div>
                            <div>
                                <x-input-label for="jumlah_kamar" value="Total Jumlah Kamar" />
                                <x-text-input id="jumlah_kamar" name="jumlah_kamar" type="number" class="mt-1 block w-full" :value="old('jumlah_kamar', $kost->jumlah_kamar)" required min="1" />
                                <x-input-error class="mt-2" :messages="$errors->get('jumlah_kamar')" />
                            </div>
                            <div>
                                <x-input-label for="kamar_terisi" value="Kamar Terisi" />
                                <x-text-input id="kamar_terisi" name="kamar_terisi" type="number" class="mt-1 block w-full" :value="old('kamar_terisi', $kost->kamar_terisi)" required min="0" />
                                <x-input-error class="mt-2" :messages="$errors->get('kamar_terisi')" />
                            </div>
                        </div>

                        <div x-data="{ newFasilitas: '', fasilitas: {{ json_encode(old('fasilitas', $kost->fasilitas ?? [])) }} }">
                            <x-input-label value="Fasilitas (Ketik dan tekan Enter atau klik Tambah)" />
                            <div class="mt-2 flex">
                                <input type="text" x-model="newFasilitas" @keydown.enter.prevent="if(newFasilitas.trim() !== '') { fasilitas.push(newFasilitas.trim()); newFasilitas = ''; }" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full" placeholder="Contoh: AC, WiFi, dll...">
                                <button type="button" @click="if(newFasilitas.trim() !== '') { fasilitas.push(newFasilitas.trim()); newFasilitas = ''; }" class="ml-2 bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded shadow">Tambah</button>
                            </div>
                            
                            <div class="mt-3 flex flex-wrap gap-2">
                                <template x-for="(f, index) in fasilitas" :key="index">
                                    <div class="inline-flex items-center bg-blue-50 border border-blue-200 text-blue-800 text-sm px-3 py-1 rounded-full">
                                        <span x-text="f"></span>
                                        <button type="button" @click="fasilitas.splice(index, 1)" class="ml-2 text-blue-600 hover:text-red-600 focus:outline-none">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                        </button>
                                        <input type="hidden" name="fasilitas[]" :value="f">
                                    </div>
                                </template>
                            </div>
                            <x-input-error class="mt-2" :messages="$errors->get('fasilitas')" />
                        </div>

                        <div>
                            <x-input-label for="deskripsi" value="Deskripsi Lengkap" />
                            <textarea id="deskripsi" name="deskripsi" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm mt-1 block w-full" rows="5" required>{{ old('deskripsi', $kost->deskripsi) }}</textarea>
                            <x-input-error class="mt-2" :messages="$errors->get('deskripsi')" />
                        </div>

                        <div>
                            <x-input-label for="images" value="Tambah Foto Kost Baru (Biarkan kosong jika tidak ingin menambah foto)" />
                            <input type="file" id="images" name="images[]" multiple accept="image/*" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100" />
                            <x-input-error class="mt-2" :messages="$errors->get('images')" />
                            
                            @if($kost->images->count() > 0)
                            <div class="mt-4 grid grid-cols-2 md:grid-cols-4 gap-4">
                                @foreach($kost->images as $image)
                                <div class="relative">
                                    <img src="{{ Str::startsWith($image->path, 'http') ? $image->path : asset($image->path) }}" alt="Foto Kost" class="h-24 w-full object-cover rounded-md shadow-sm">
                                </div>
                                @endforeach
                            </div>
                            @endif
                        </div>

                        <div class="flex items-center justify-end mt-4">
                            <x-primary-button class="ml-4">
                                {{ __('Perbarui Kost') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
