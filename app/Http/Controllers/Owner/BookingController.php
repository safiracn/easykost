<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    public function index()
    {
        $ownerId = Auth::id();
        $bookings = Booking::whereHas('kost', function($q) use ($ownerId) {
            $q->where('owner_id', $ownerId);
        })->with(['kost', 'pencari'])->latest()->paginate(10);

        return view('owner.booking.index', compact('bookings'));
    }

    public function updateStatus(Request $request, Booking $booking)
    {
        // verify owner
        if ($booking->kost->owner_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'status' => 'required|in:diterima,ditolak',
        ]);

        $booking->update(['status' => $request->status]);

        if ($request->status === 'diterima') {
            $kost = $booking->kost;
            if ($kost->kamar_terisi < $kost->jumlah_kamar) {
                $kost->increment('kamar_terisi');
            }
        }

        return back()->with('success', 'Status booking berhasil diupdate.');
    }
}
