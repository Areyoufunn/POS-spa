<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $fillable = [
        'nik', 'name', 'employee_type', 'can_authorize', 'role', 'phone', 
        'attendance_uid', 'room_uid', 'auth_uid', 'pin_code', 'status', 'user_id', 'therapist_id', 
        'branch_id', 'therapist_category',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function therapist()
    {
        return $this->belongsTo(Therapist::class);
    }
    
    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }
}