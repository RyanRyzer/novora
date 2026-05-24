<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Order;
use App\Models\User;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalBooks = Book::count();

        $weeklyBooks = Book::whereDate(
            'created_at',
            '>=',
            now()->subDays(7)
        )->count();

        $totalUsers = User::count();

        $newUsers = User::whereDate(
            'created_at',
            '>=',
            now()->subDays(7)
        )->count();

        $ebookCount = Book::whereNotNull('ebook_file')->count();

        $totalRevenue = Order::where('payment_status', 'paid')
            ->sum('final_price');

        $books = Book::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalBooks',
            'weeklyBooks',
            'totalUsers',
            'newUsers',
            'ebookCount',
            'totalRevenue',
            'books'
        ));
    }
}