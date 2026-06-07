<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dish extends Model
{
    protected $table = 'dishes';
    protected $primaryKey = 'd_id';
    public $timestamps = false;

    protected $fillable = [
        'title', 'slogan', 'price', 'img', 'c_id'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class, 'c_id', 'c_id');
    }
}

