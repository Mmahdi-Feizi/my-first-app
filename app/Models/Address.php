<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'province',
        'city',
        'address',
        'postal_code',
        'recipient_name',
        'recipient_phone',
        'is_default'
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }
}
