<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        return Cart::with(['user','product'])->get();
    }

    public function store(Request $request)
    {
        return Cart::create($request->all());
    }

    public function show(Cart $cart)
    {
        return $cart->load(['user','product']);
    }

    public function update(Request $request, Cart $cart)
    {
        $cart->update($request->all());
        return $cart;
    }

    public function destroy(Cart $cart)
    {
        $cart->delete();
        return response()->noContent();
    }
}
