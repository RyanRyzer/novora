<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;

abstract class Controller
{
    public static function userDashboardData()
    {
        return [

            'books' => Book::with('category')
                ->latest()
                ->get(),

            'categories' => Category::latest()
                ->get(),

            'user' => Auth::user()

        ];
    }
}