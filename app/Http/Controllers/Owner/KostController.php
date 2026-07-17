<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Kost;
use App\Models\KostImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KostController extends Controller
{
    public function index()
    {
        $kosts = Kost::where('owner_id', Auth::id())->with('images')->latest()->paginate(10);
        return view('owner.kost.index', compact('kosts'));
    }

    public function create()
    {
        return view('owner.kost.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string',
            'kota' => 'required|string|max:255',
            'harga' => 'required|integer|min:0',
            'tipe' => 'required|in:putra,putri,campur',
            'deskripsi' => 'required|string',
            'fasilitas' => 'array',
            'jumlah_kamar' => 'required|integer|min:1',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $kost = Kost::create([
            'owner_id' => Auth::id(),
            'nama' => $request->nama,
            'alamat' => $request->alamat,
            'kota' => $request->kota,
            'harga' => $request->harga,
            'tipe' => $request->tipe,
            'deskripsi' => $request->deskripsi,
            'fasilitas' => $request->fasilitas ?? [],
            'jumlah_kamar' => $request->jumlah_kamar,
            'kamar_terisi' => 0,
            'views' => 0,
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $path = $file->store('kost_images', 'public');
                KostImage::create([
                    'kost_id' => $kost->id,
                    'path' => '/storage/' . $path,
                ]);
            }
        }

        return redirect()->route('owner.kosts.index')->with('success', 'Data kost berhasil ditambahkan.');
    }

    public function edit(Kost $kost)
    {
        if ($kost->owner_id !== Auth::id()) abort(403);
        return view('owner.kost.edit', compact('kost'));
    }

    public function update(Request $request, Kost $kost)
    {
        if ($kost->owner_id !== Auth::id()) abort(403);

        $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string',
            'kota' => 'required|string|max:255',
            'harga' => 'required|integer|min:0',
            'tipe' => 'required|in:putra,putri,campur',
            'deskripsi' => 'required|string',
            'fasilitas' => 'array',
            'jumlah_kamar' => 'required|integer|min:1',
            'kamar_terisi' => 'required|integer|min:0|lte:jumlah_kamar',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $kost->update($request->only(['nama', 'alamat', 'kota', 'harga', 'tipe', 'deskripsi', 'jumlah_kamar', 'kamar_terisi']));
        $kost->fasilitas = $request->fasilitas ?? [];
        $kost->save();

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $path = $file->store('kost_images', 'public');
                KostImage::create([
                    'kost_id' => $kost->id,
                    'path' => '/storage/' . $path,
                ]);
            }
        }

        return redirect()->route('owner.kosts.index')->with('success', 'Data kost berhasil diperbarui.');
    }

    public function destroy(Kost $kost)
    {
        if ($kost->owner_id !== Auth::id()) abort(403);
        $kost->delete();
        return redirect()->route('owner.kosts.index')->with('success', 'Kost berhasil dihapus.');
    }
}
