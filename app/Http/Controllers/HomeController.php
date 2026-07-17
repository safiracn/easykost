<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kost;

class HomeController extends Controller
{
    public function index()
    {
        return view('home');
    }

    public function show(Kost $kost)
    {
        $kost->increment('views'); // increase views counter
        $kost->load('images', 'owner');
        return view('kost.show', compact('kost'));
    }
}
