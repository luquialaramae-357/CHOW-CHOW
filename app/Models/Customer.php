<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Customer extends Authenticatable
{

    protected $table = 'users';


    protected $primaryKey = 'u_id';


    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'username',
        'f_name',
        'l_name',
        'email',
        'phone',
        'password',
        'address',
        'status',
        'is_deleted',
    ];


    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function orders()
    {
        return $this->hasMany(\App\Models\Order::class, 'u_id', 'u_id');
    }
}
