<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;

class DashboardController extends Controller
{
    public function index()
    {
        $books = Book::with('category')
            ->latest()
            ->take(8)
            ->get();

        $categories = Category::take(4)->get();

        return view('dashboard.user', compact(
            'books',
            'categories'
        ));
    }

    public function detail($id)
    {
        $book = Book::with('category')
            ->findOrFail($id);

        $relatedBooks = Book::with('category')
            ->where('id', '!=', $book->id)
            ->take(4)
            ->get();

        return view('dashboard.detail', compact(
            'book',
            'relatedBooks'
        ));
    }
}