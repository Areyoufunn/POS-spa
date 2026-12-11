<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BillItem extends Model
{
    protected $fillable = [
        'bill_id',
        'item_type', // contoh: 'PACKAGE', 'MENU', dll.
        'item_id',
        'quantity',
        'price',
        'subtotal',
    ];

    // Relasi balik ke header Bill (Banyak BillItem milik 1 Bill)
    public function bill(): BelongsTo
    {
        return $this->belongsTo(Bill::class);
    }
}