<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockItem extends Model
{
    // Tambahkan baris ini
    protected $fillable = [
        'name',
        'qty',
        'unit',
        'current_cogs',
    ];

    public function recipes()
    {
        return $this->hasMany(Recipe::class);
    }
}