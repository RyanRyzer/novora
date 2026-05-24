<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Book;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function add(Request $request)
    {
        $book = Book::findOrFail($request->book_id);

        $cart = Cart::firstOrCreate([
            'user_id' => auth()->id()
        ]);

        $price = $request->purchase_type == 'digital'
            ? $book->price_digital
            : $book->price_physical;

        CartItem::create([
            'cart_id' => $cart->id,
            'book_id' => $book->id,
            'quantity' => $request->quantity,
            'purchase_type' => $request->purchase_type,
            'price' => $price
        ]);

        return redirect('/cart')
            ->with('success', 'Buku berhasil masuk cart');
    }

    public function index()
    {
        $cart = Cart::where('user_id', auth()->id())
            ->first();

        return view('dashboard.cart', compact('cart'));
    }
}