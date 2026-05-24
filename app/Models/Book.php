<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $table = 'books';

    protected $fillable = [
        'category_id',
        'title',
        'slug',
        'author',
        'publisher',
        'publication_year',
        'isbn',
        'price_physical',
        'price_digital',
        'stock',
        'weight',
        'pages',
        'cover_image',
        'ebook_file',
        'synopsis',
        'average_rating',
        'status'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}