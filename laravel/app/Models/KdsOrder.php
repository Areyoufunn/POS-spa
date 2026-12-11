<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KdsOrder extends Model
{
    protected $fillable = ['wristband_id', 'menu_item_id', 'qty', 'status', 'is_refill'];
    
    public function menuItem()
    {
        return $this->belongsTo(MenuItem::class);
    }
    public function wristband()
    {
        return $this->belongsTo(Wristband::class);
    }
}