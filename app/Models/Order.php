<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'order_code',
        'total_price',
        'shipping_cost',
        'final_price',
        'payment_method',
        'payment_status',
        'order_status'
    ];
}