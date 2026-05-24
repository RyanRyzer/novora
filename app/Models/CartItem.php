<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CartItem extends Model
{
    protected $fillable = [
        'cart_id',
        'book_id',
        'quantity',
        'purchase_type',
        'price'
    ];

    public function book()
    {
        return $this->belongsTo(Book::class);
    }
}