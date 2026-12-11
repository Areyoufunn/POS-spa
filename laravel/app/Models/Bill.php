<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Bill extends Model
{
    protected $fillable = [
        'bill_number',
        'user_id',
        'room_id',
        'wristband_id',
        'parent_bill_id',
        'merge_tag',
        'customer_name',
        'member_number',
        'subtotal',
        'discount',
        'tax',
        'total_amount',
        'paid_amount',
        'change_amount',
        'tip_amount',
        'payment_method',
        'split_payments',
        'status',
    ];

    protected $casts = [
        'split_payments' => 'array',
        'subtotal' => 'decimal:2',
        'discount' => 'decimal:2',
        'tax' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'change_amount' => 'decimal:2',
        'tip_amount' => 'decimal:2',
    ];

    // Relasi ke detail item transaksi (1 Bill punya banyak BillItem)
    public function items(): HasMany
    {
        return $this->hasMany(BillItem::class);
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function wristband(): BelongsTo
    {
        return $this->belongsTo(Wristband::class);
    }

    public function cashier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relasi Parent/Child untuk Gabung Bill
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Bill::class, 'parent_bill_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(Bill::class, 'parent_bill_id');
    }
}