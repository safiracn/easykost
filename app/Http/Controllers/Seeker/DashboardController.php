<?php

namespace App\Http\Controllers\Seeker;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $bookings = Booking::where('pencari_id', Auth::id())
            ->with('kost')
            ->latest()
            ->paginate(10);
            
        return view('seeker.dashboard', compact('bookings'));
    }
}
