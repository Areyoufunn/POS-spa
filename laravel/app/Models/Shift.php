<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Shift extends Model
{
    // Tambahkan baris ini
    protected $fillable = [
        'shift_name',
        'start_time',
        'end_time',
        'is_closing_shift',
        'target_role',
    ];

    protected $casts = [
        'is_closing_shift' => 'boolean',
    ];
}