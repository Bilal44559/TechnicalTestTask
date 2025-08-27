<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['product_code', 'user_id', 'name', 'description', 'price', 'status'];

    public function vendor()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
