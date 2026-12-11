<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany; // Tambahkan ini

class Therapist extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'therapist_code',
        'name',
        'status',
    ];

    public function schedules(): HasMany
    {
        return $this->hasMany(EmployeeSchedule::class);
    }

    // HANYA SISAKAN FUNGSI INI (Many-to-Many)
    public function treatmentSessions(): BelongsToMany
    {
        return $this->belongsToMany(TreatmentSession::class, 'treatment_session_therapist');
    }
}