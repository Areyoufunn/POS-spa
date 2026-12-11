<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model {
    protected $fillable = [
        'booking_code', 'customer_name', 'customer_type', 'pax', 
        'booking_date', 'booking_time', 'package_id', 'therapist_id', 
        'room_id', 'status', 'created_by'
    ];

    public function package(): BelongsTo { return $this->belongsTo(Package::class); }
    public function therapist(): BelongsTo { return $this->belongsTo(Therapist::class); }
    public function room(): BelongsTo { return $this->belongsTo(Room::class); }
}