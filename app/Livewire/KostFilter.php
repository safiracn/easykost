<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Kost;

class KostFilter extends Component
{
    use WithPagination;

    public $kota = '';
    public $tipe = '';
    public $hargaMax = 5000000;
    
    // Add pagination reset on filter change
    public function updatedKota() { $this->resetPage(); }
    public function updatedTipe() { $this->resetPage(); }
    public function updatedHargaMax() { $this->resetPage(); }

    public function render()
    {
        $query = Kost::query()->with('images');

        if ($this->kota) {
            $query->where('kota', 'like', '%' . $this->kota . '%');
        }

        if ($this->tipe) {
            $query->where('tipe', $this->tipe);
        }

        if ($this->hargaMax) {
            $query->where('harga', '<=', $this->hargaMax);
        }

        $kosts = $query->latest()->paginate(9);

        // Get unique cities for filter dropdown
        $cities = Kost::select('kota')->distinct()->pluck('kota');

        return view('livewire.kost-filter', [
            'kosts' => $kosts,
            'cities' => $cities,
        ]);
    }
}
