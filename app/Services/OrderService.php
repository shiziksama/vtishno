<?php

namespace App\Services;

use App\Mail\AdminNewOrderMail;
use App\Mail\OrderConfirmationMail;
use App\Models\Order;
use App\Models\Product;
use App\Models\ShippingZone;
use App\Support\Money;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use RuntimeException;
use Throwable;

class OrderService
{
    public function __construct(private readonly CartService $cart) {}

    public function create(array $data): Order
    {
        $cartItems = $this->cart->raw();
        throw_if($cartItems === [], RuntimeException::class, 'The cart is empty.');

        $zone = ShippingZone::forCountry($data['country_code']);
        throw_unless($zone, RuntimeException::class, 'Delivery is unavailable for this country.');

        $displayCurrency = Money::currency()->code;

        $order = DB::transaction(function () use ($cartItems, $data, $zone, $displayCurrency): Order {
            $products = Product::query()
                ->published()
                ->with('translations')
                ->whereIn('id', array_keys($cartItems))
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            if ($products->count() !== count($cartItems)) {
                throw new RuntimeException('One of the products is no longer available.');
            }

            $quantity = 0;
            $subtotal = 0;

            foreach ($cartItems as $productId => $requestedQuantity) {
                $product = $products->get($productId);
                $requestedQuantity = (int) $requestedQuantity;
                if ($requestedQuantity < 1 || $product->stock_quantity < $requestedQuantity) {
                    throw new RuntimeException("Insufficient stock for {$product->localized('name')}.");
                }
                $quantity += $requestedQuantity;
                $subtotal += $product->price * $requestedQuantity;
            }

            $shipping = $zone->rate_per_item_usd_cents * $quantity;
            $order = Order::create([
                ...$data,
                'locale' => app()->getLocale(),
                'display_currency' => $displayCurrency,
                'shipping_zone_name' => $zone->name,
                'shipping_rate_per_item_usd_cents' => $zone->rate_per_item_usd_cents,
                'shipping_items_count' => $quantity,
                'subtotal_usd_cents' => $subtotal,
                'shipping_usd_cents' => $shipping,
                'total_usd_cents' => $subtotal + $shipping,
            ]);

            foreach ($cartItems as $productId => $itemQuantity) {
                $product = $products->get($productId);
                $order->items()->create([
                    'product_id' => $product->id,
                    'sku' => $product->sku,
                    'name' => $product->localized('name'),
                    'unit_price_usd_cents' => $product->price,
                    'quantity' => $itemQuantity,
                    'line_total_usd_cents' => $product->price * $itemQuantity,
                ]);
                $product->decrement('stock_quantity', $itemQuantity);
            }

            return $order->load('items');
        }, 3);

        $this->cart->clear();
        $this->sendEmails($order);

        return $order;
    }

    private function sendEmails(Order $order): void
    {
        try {
            Mail::to($order->email)->locale($order->locale)->send(new OrderConfirmationMail($order));

            if (config('shop.admin_email')) {
                Mail::to(config('shop.admin_email'))->send(new AdminNewOrderMail($order));
            }
        } catch (Throwable $exception) {
            report($exception);
        }
    }
}
