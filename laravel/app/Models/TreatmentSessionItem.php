<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TreatmentSessionItem extends Model
{
    protected $fillable = [
        'treatment_session_id', 
        'package_id', 
        'price'
    ];

    // 👇 PASTIKAN RELASI INI ADA 👇
    public function package(): BelongsTo 
    { 
        return $this->belongsTo(Package::class); 
    }
}