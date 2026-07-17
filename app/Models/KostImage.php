<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KostImage extends Model
{
    protected $fillable = [
        'kost_id',
        'path',
    ];

    public function kost(): BelongsTo
    {
        return $this->belongsTo(Kost::class);
    }
}
