<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Kost;
use App\Models\KostImage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create Pemilik Kost
        $pemilik1 = User::create([
            'name' => 'Budi Pemilik',
            'email' => 'pemilik1@example.com',
            'password' => Hash::make('password'),
            'role' => 'pemilik',
            'phone' => '081234567890',
        ]);
        $pemilik2 = User::create([
            'name' => 'Sari Pemilik',
            'email' => 'pemilik2@example.com',
            'password' => Hash::make('password'),
            'role' => 'pemilik',
            'phone' => '081298765432',
        ]);

        // 2. Create Pencari Kost
        User::create([
            'name' => 'Andi Pencari',
            'email' => 'pencari1@example.com',
            'password' => Hash::make('password'),
            'role' => 'pencari',
            'phone' => '085612345678',
        ]);

        // 3. Create Kosts
        $kostsData = [
            [
                'owner_id' => $pemilik1->id,
                'nama' => 'Kost Budi Jaya',
                'alamat' => 'Jl. Kebon Kacang No. 10',
                'kota' => 'Jakarta Pusat',
                'harga' => 1500000,
                'tipe' => 'campur',
                'deskripsi' => 'Kost nyaman dekat dengan pusat perbelanjaan.',
                'fasilitas' => ['AC', 'WiFi', 'Kamar Mandi Dalam', 'Kasur', 'Lemari'],
                'jumlah_kamar' => 10,
                'kamar_terisi' => 3,
                'views' => 120,
            ],
            [
                'owner_id' => $pemilik1->id,
                'nama' => 'Kost Budi Asri',
                'alamat' => 'Jl. Karet Pedurenan No. 45',
                'kota' => 'Jakarta Selatan',
                'harga' => 2500000,
                'tipe' => 'putra',
                'deskripsi' => 'Kost eksklusif khusus pria, akses kunci 24 jam.',
                'fasilitas' => ['AC', 'WiFi', 'Kamar Mandi Dalam', 'TV', 'Laundry'],
                'jumlah_kamar' => 5,
                'kamar_terisi' => 5,
                'views' => 300,
            ],
            [
                'owner_id' => $pemilik2->id,
                'nama' => 'Kost Sari Indah',
                'alamat' => 'Jl. Margonda Raya No. 120',
                'kota' => 'Depok',
                'harga' => 1000000,
                'tipe' => 'putri',
                'deskripsi' => 'Kost khusus putri dekat kampus UI. Lingkungan aman dan tenang.',
                'fasilitas' => ['WiFi', 'Kamar Mandi Luar', 'Kasur', 'Meja Belajar', 'Dapur Bersama'],
                'jumlah_kamar' => 15,
                'kamar_terisi' => 8,
                'views' => 450,
            ],
            [
                'owner_id' => $pemilik2->id,
                'nama' => 'Kost Sari Executive',
                'alamat' => 'Jl. Kemang Selatan No. 8',
                'kota' => 'Jakarta Selatan',
                'harga' => 3500000,
                'tipe' => 'putri',
                'deskripsi' => 'Kost mewah dengan fasilitas setara apartemen.',
                'fasilitas' => ['AC', 'WiFi', 'Kamar Mandi Dalam', 'Water Heater', 'Kolam Renang'],
                'jumlah_kamar' => 8,
                'kamar_terisi' => 2,
                'views' => 50,
            ],
            [
                'owner_id' => $pemilik1->id,
                'nama' => 'Kost Mahasiswa UI',
                'alamat' => 'Kukusan Kelurahan',
                'kota' => 'Depok',
                'harga' => 800000,
                'tipe' => 'putra',
                'deskripsi' => 'Kost terjangkau untuk mahasiswa.',
                'fasilitas' => ['WiFi', 'Kasur', 'Lemari', 'Kamar Mandi Luar'],
                'jumlah_kamar' => 20,
                'kamar_terisi' => 18,
                'views' => 600,
            ]
        ];

        foreach ($kostsData as $data) {
            $kost = Kost::create($data);
            // Create dummy images
            KostImage::create([
                'kost_id' => $kost->id,
                'path' => 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?w=600&h=400&fit=crop',
            ]);
            KostImage::create([
                'kost_id' => $kost->id,
                'path' => 'https://images.unsplash.com/photo-1502672260266-1c1de2d93688?w=600&h=400&fit=crop',
            ]);
        }
    }
}
