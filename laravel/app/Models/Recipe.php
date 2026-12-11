<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Recipe extends Model
{
    protected $fillable = ['menu_item_id', 'stock_item_id', 'qty_needed'];

    public function menuItem()
    {
        return $this->belongsTo(MenuItem::class);
    }

    public function stockItem()
    {
        return $this->belongsTo(StockItem::class);
    }
}