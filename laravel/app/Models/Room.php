<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    // Tambahkan baris ini agar Laravel mengizinkan penyimpanan
    protected $fillable = [
        'name',
        'capacity',
        'status',
        'notes',
    ];

    public function treatmentSessions()
    {
        return $this->hasMany(TreatmentSession::class);
    }
}