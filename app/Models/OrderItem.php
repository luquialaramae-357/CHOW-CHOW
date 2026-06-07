<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $table = 'order_items';
    protected $primaryKey = 'oi_id';

    protected $fillable = [
        'order_id',
        'd_id',
        'quantity',
        'price',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id', 'o_id');
    }

    public function dish()
    {
        return $this->belongsTo(Dish::class, 'd_id', 'd_id');
    }
}

