<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderDetail extends Model
{
    protected $fillable = [
        'order_id',
        'book_id',
        'purchase_type',
        'quantity',
        'price',
        'subtotal'
    ];
}