<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Ticket;

class Event extends Model
{
    protected $fillable = [
        'nama',
        'lokasi',
        'tanggal',
        'deskripsi',
    ];

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }
}