<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        return view('cart.index', compact('cart'));
    }

    public function add($id)
    {
        $cart = session()->get('cart', []);
        $cart[] = $id;
        session()->put('cart', $cart);

        return redirect('/cart');
    }
}
