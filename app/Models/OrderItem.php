<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Product;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id',
        'product_id',
        'quantity',
        'price'
    ];

    // رابطه با Product
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // رابطه با Order
    public function order()
    {
        return $this->belongsTo(\App\Models\Order::class);
    }
}
