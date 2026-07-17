<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Kost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $ownerId = Auth::id();
        $totalKosts = Kost::where('owner_id', $ownerId)->count();
        $totalViews = Kost::where('owner_id', $ownerId)->sum('views');
        $totalBookings = Booking::whereHas('kost', function($q) use ($ownerId) {
            $q->where('owner_id', $ownerId);
        })->count();
        $pendingBookings = Booking::whereHas('kost', function($q) use ($ownerId) {
            $q->where('owner_id', $ownerId);
        })->where('status', 'pending')->count();

        return view('owner.dashboard', compact('totalKosts', 'totalViews', 'totalBookings', 'pendingBookings'));
    }
}
