<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CartItem extends Model
{
    protected $table = 'cart_items';
    protected $primaryKey = 'cart_id';
    public $timestamps = true;

    protected $fillable = ['u_id', 'd_id', 'quantity'];

    public function dish()
    {
        return $this->belongsTo(Dish::class, 'd_id', 'd_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'u_id', 'u_id');
    }
}
