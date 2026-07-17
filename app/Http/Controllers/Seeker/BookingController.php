<?php

namespace App\Http\Controllers\Seeker;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kost;
use App\Models\Booking;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    public function store(Request $request, Kost $kost)
    {
        // Check if full
        if ($kost->jumlah_kamar - $kost->kamar_terisi <= 0) {
            return back()->with('error', 'Maaf, kamar sudah penuh.');
        }

        // Check if already booked and pending
        $existing = Booking::where('kost_id', $kost->id)
            ->where('pencari_id', Auth::id())
            ->where('status', 'pending')
            ->first();

        if ($existing) {
            return back()->with('error', 'Anda sudah mengajukan booking untuk kost ini dan sedang menunggu konfirmasi.');
        }

        Booking::create([
            'kost_id' => $kost->id,
            'pencari_id' => Auth::id(),
            'tanggal_pengajuan' => now(),
            'status' => 'pending',
        ]);

        return redirect()->route('seeker.dashboard')->with('success', 'Booking berhasil diajukan! Silakan tunggu konfirmasi pemilik kost.');
    }

    public function destroy(Booking $booking)
    {
        // Pastikan hanya pencari yang membuat booking yang bisa membatalkan
        if ($booking->pencari_id !== Auth::id()) {
            abort(403);
        }

        // Hanya booking pending yang bisa dibatalkan
        if ($booking->status !== 'pending') {
            return back()->with('error', 'Hanya booking yang masih menunggu konfirmasi yang dapat dibatalkan.');
        }

        $booking->delete();

        return back()->with('success', 'Booking berhasil dibatalkan.');
    }
}
