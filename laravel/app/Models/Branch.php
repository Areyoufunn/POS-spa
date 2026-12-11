<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Branch extends Model
{
    protected $fillable = ['code', 'name', 'address'];

    public function employees()
    {
        return $this->hasMany(Employee::class);
    }

    public function uidRanges()
    {
        return $this->hasMany(UidRange::class);
    }
}