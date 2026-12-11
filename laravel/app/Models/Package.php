<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
        protected $fillable = ['name', 'category', 'type', 'price', 'duration_minutes'];
}
