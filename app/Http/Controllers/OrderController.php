<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Cart;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function store(Request $request)
{
    $cartItems = Cart::with('fest')
        ->where('user_id', auth()->id())
        ->get();

    if ($cartItems->isEmpty()) {
        return back()->with('error','Корзина пуста');
    }

   foreach ($cartItems as $item) {

    Order::create([
        'festival_id' => $item->fest_id,

        'phone' => $request->phone,
        'email' => $request->email,
        'quantity' => $item->quantity,
       'total' => $item->fest ? $item->quantity * $item->fest->price : 0,
        'payment' => $request->payment,
        'user_id' => Auth::id(),
    ]);

}

    Cart::where('user_id', auth()->id())->delete();

    return redirect()->route('profile')
        ->with('success','Заказ оформлен');
}

  public function destroy(Order $order)
    {
        $order->delete();

        return redirect()->back()->with('success','Заказ удалён');
    }
}