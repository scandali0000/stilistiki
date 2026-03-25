<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Fest;
use App\Models\Cart;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    // Показать корзину
    public function index()
    {
        $cartItems = Cart::with('fest')->where('user_id', Auth::id())->get();
        return view('cart', compact('cartItems'));
    }

    // Добавить билет
    public function add(Fest $fest)
    {
        $cartItem = Cart::firstOrNew([
            'user_id' => Auth::id(),
            'fest_id' => $fest->id,
        ]);

        $cartItem->quantity = ($cartItem->quantity ?? 0) + 1;
        $cartItem->save();

        return redirect()->route('cart');
    }

    // Удалить билет
    public function remove($id)
    {
        Cart::where('user_id', Auth::id())->where('fest_id', $id)->delete();
        return redirect()->route('cart');
    }

    // Увеличить количество
    public function plus($id)
    {
        $cartItem = Cart::where('user_id', Auth::id())->where('fest_id', $id)->first();
        if ($cartItem) {
            $cartItem->quantity++;
            $cartItem->save();
        }
        return redirect()->route('cart');
    }

    // Уменьшить количество
    public function minus($id)
    {
        $cartItem = Cart::where('user_id', Auth::id())->where('fest_id', $id)->first();
        if ($cartItem && $cartItem->quantity > 1) {
            $cartItem->quantity--;
            $cartItem->save();
        }
        return redirect()->route('cart');
    }
}