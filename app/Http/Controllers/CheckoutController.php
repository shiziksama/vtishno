<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutRequest;
use App\Models\Order;
use App\Models\ShippingZone;
use App\Services\CartService;
use App\Services\OrderService;
use App\Support\Countries;
use App\Support\Money;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use RuntimeException;

class CheckoutController extends Controller
{
    public function show(CartService $cart): View|RedirectResponse
    {
        if ($cart->lines()->isEmpty()) {
            return redirect()->route(app()->getLocale().'.catalog.index');
        }

        $currency = Money::currency();

        return view('store.checkout.show', [
            'lines' => $cart->lines(),
            'subtotal' => $cart->subtotal(),
            'countries' => Countries::options(app()->getLocale()),
            'zones' => ShippingZone::query()->where('is_enabled', true)->with('countries')->get(),
            'currency' => $currency,
        ]);
    }

    public function store(CheckoutRequest $request, OrderService $orders): JsonResponse
    {
        try {
            $order = $orders->create($request->validated());
        } catch (RuntimeException $exception) {
            return response()->json(['message' => $exception->getMessage()], 422);
        }

        return response()->json([
            'redirectUrl' => route(app()->getLocale().'.checkout.success', $order),
        ]);
    }

    public function success(Order $order): View
    {
        return view('store.checkout.success', compact('order'));
    }
}
