<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuItem extends Model
{
    // Tambahkan baris ini
    protected $fillable = [
        'name',
        'category',
        'price',
        'is_sold_out_86',
    ];
    public function recipes()
    {
        return $this->hasMany(Recipe::class);
    }
}