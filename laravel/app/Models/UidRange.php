<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UidRange extends Model
{
    protected $fillable = ['branch_id', 'category_name', 'start_uid', 'end_uid'];

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }
}