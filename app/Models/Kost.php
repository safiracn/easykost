<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kost extends Model
{
    protected $fillable = [
        'owner_id',
        'nama',
        'alamat',
        'kota',
        'harga',
        'tipe',
        'deskripsi',
        'fasilitas',
        'jumlah_kamar',
        'kamar_terisi',
        'views',
    ];

    protected $casts = [
        'fasilitas' => 'array',
    ];

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function images(): HasMany
    {
        return $this->hasMany(KostImage::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}
