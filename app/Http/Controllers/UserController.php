<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class UserController extends Controller
{
    public function profile()
    {
        $user = auth()->user();

        $orders = Order::where('user_id', $user->id)->with('festival')->get();

        return view('profile', compact('user', 'orders'));
    }
}