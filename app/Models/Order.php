<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    public $timestamps = true;
    protected $table = 'users_orders';
    protected $primaryKey = 'o_id';

    protected $fillable = [
        'u_id',
        'order_code',
        'total_amount',
        'payment_method',
        'payment_status',
        'delivery_address',
        'contact_number',
        'notes',
        'status',
    ];

    public function items()
    {
        return $this->hasMany(OrderItem::class, 'order_id', 'o_id');
    }

    public function user()
    {
        return $this->belongsTo(Customer::class, 'u_id', 'u_id');
    }
}

