<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Payment;
use App\Models\EbookAccess;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function checkout(Request $request)
    {
        $cart = Cart::with('items.book')
            ->where('user_id', auth()->id())
            ->first();

        if (!$cart || $cart->items->count() == 0) {
            return back();
        }

        $total = 0;

        foreach ($cart->items as $item) {

            $subtotal =
                $item->price *
                $item->quantity;

            $total += $subtotal;
        }

        $shipping = 15000;

        $final = $total + $shipping;

        $order = Order::create([
            'user_id' => auth()->id(),
            'order_code' => 'ORD-' . time(),
            'total_price' => $total,
            'shipping_cost' => $shipping,
            'final_price' => $final,
            'payment_method' => $request->payment_method,
            'payment_status' =>
                $request->payment_method == 'cod'
                    ? 'pending'
                    : 'paid',
            'order_status' => 'processing'
        ]);

        foreach ($cart->items as $item) {

            $subtotal =
                $item->price *
                $item->quantity;

            OrderDetail::create([
                'order_id' => $order->id,
                'book_id' => $item->book_id,
                'purchase_type' => $item->purchase_type,
                'quantity' => $item->quantity,
                'price' => $item->price,
                'subtotal' => $subtotal
            ]);

            if ($item->purchase_type == 'physical') {

                $book = $item->book;

                $book->stock =
                    $book->stock -
                    $item->quantity;

                $book->save();
            }

            if ($item->purchase_type == 'digital') {

                EbookAccess::create([
                    'user_id' => auth()->id(),
                    'book_id' => $item->book_id
                ]);
            }
        }

        Payment::create([
            'order_id' => $order->id,
            'payment_method' => $request->payment_method,
            'payment_status' =>
                $request->payment_method == 'cod'
                    ? 'pending'
                    : 'paid',
            'amount' => $final
        ]);

        $cart->items()->delete();

        return redirect('/dashboard')
            ->with('success', 'Checkout berhasil');
    }
}