<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function __construct(private readonly CartService $cart) {}

    public function show(): View
    {
        return view('store.cart.show', ['lines' => $this->cart->lines(), 'subtotal' => $this->cart->subtotal()]);
    }

    public function add(Request $request, Product $product): RedirectResponse
    {
        $this->cart->add($product, $request->integer('quantity', 1));

        return back()->with('success', __('store.added_to_cart'));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $request->validate(['quantity' => ['required', 'integer', 'min:0']]);
        $this->cart->update($product, $request->integer('quantity'));

        return back()->with('success', __('store.cart_updated'));
    }

    public function remove(Product $product): RedirectResponse
    {
        $this->cart->remove($product);

        return back()->with('success', __('store.cart_updated'));
    }
}
