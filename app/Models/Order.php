<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\OrderItem;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'address_id',
        'total_price',
        'status',
        'payment_status',
        'payment_method',
        'payment_gateway',
        'transaction_id'
    ];

    // رابطه با OrderItem
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}
