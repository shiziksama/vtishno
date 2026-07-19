<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function __construct(private readonly CartService $cart) {}

    public function show(): View
    {
        return view('store.cart.show', ['lines' => $this->cart->lines(), 'subtotal' => $this->cart->subtotal()]);
    }

    public function add(Request $request, Product $product): JsonResponse
    {
        $this->cart->add($product, $request->integer('quantity', 1));

        return $this->jsonResponse(__('store.added_to_cart'));
    }

    public function update(Request $request, Product $product): JsonResponse
    {
        $request->validate(['quantity' => ['required', 'integer', 'min:0']]);
        $this->cart->update($product, $request->integer('quantity'));

        return $this->jsonResponse(__('store.cart_updated'));
    }

    public function remove(Product $product): JsonResponse
    {
        $this->cart->remove($product);

        return $this->jsonResponse(__('store.cart_updated'));
    }

    private function jsonResponse(string $message): JsonResponse
    {
        return response()->json([
            'message' => $message,
            'cartCount' => $this->cart->count(),
            'cartHtml' => view('store.cart.partials.content', [
                'lines' => $this->cart->lines(),
                'subtotal' => $this->cart->subtotal(),
            ])->render(),
        ]);
    }
}
