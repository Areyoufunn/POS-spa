<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Wristband extends Model {
    protected $fillable = ['locker_number', 'code', 'status', 'member_id'];

    public function member(): BelongsTo {
        return $this->belongsTo(Member::class);
    }

    public function treatmentSession(): HasOne {
        return $this->hasOne(TreatmentSession::class)
            ->whereIn('status', ['PENDING', 'ONGOING', 'FINISHING'])
            ->latestOfMany(); // Memastikan yang diambil adalah sesi paling baru
    }
}