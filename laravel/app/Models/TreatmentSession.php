<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TreatmentSession extends Model
{
    protected $fillable = [
        'wristband_id', 
        'room_id', 
        'therapist_id', 
        'gro_name', 
        'package_id', 
        'bill_id', 
        'start_time', 
        'end_time', 
        'duration_minutes', 
        'status'
    ];

    protected $casts = [
        'start_time' => 'datetime', 
        'end_time' => 'datetime'
    ];
    
    public function room(): BelongsTo { return $this->belongsTo(Room::class); }
    public function therapist(): BelongsTo { return $this->belongsTo(Therapist::class); }
    public function package(): BelongsTo { return $this->belongsTo(Package::class); }
    public function wristband(): BelongsTo { return $this->belongsTo(Wristband::class); }
    
    // 👇 PASTIKAN RELASI INI ADA 👇
    public function items(): HasMany 
    { 
        return $this->hasMany(TreatmentSessionItem::class); 
    }

    //terapist kerja
    public function therapists(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(Therapist::class, 'treatment_session_therapist');
    }
}