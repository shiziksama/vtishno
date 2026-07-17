<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Collection;

class CartService
{
    private const SESSION_KEY = 'cart.items';

    public function raw(): array
    {
        return session(self::SESSION_KEY, []);
    }

    public function add(Product $product, int $quantity = 1): void
    {
        abort_unless($product->is_published && $product->stock_quantity > 0, 422);
        $items = $this->raw();
        $items[$product->id] = min(($items[$product->id] ?? 0) + max(1, $quantity), $product->stock_quantity);
        session([self::SESSION_KEY => $items]);
    }

    public function update(Product $product, int $quantity): void
    {
        $items = $this->raw();

        if ($quantity <= 0) {
            unset($items[$product->id]);
        } elseif ($product->is_published && $product->stock_quantity > 0) {
            $items[$product->id] = min($quantity, $product->stock_quantity);
        }

        session([self::SESSION_KEY => $items]);
    }

    public function remove(Product $product): void
    {
        $items = $this->raw();
        unset($items[$product->id]);
        session([self::SESSION_KEY => $items]);
    }

    public function clear(): void
    {
        session()->forget(self::SESSION_KEY);
    }

    public function lines(): Collection
    {
        $quantities = $this->raw();

        if ($quantities === []) {
            return collect();
        }

        return Product::query()
            ->published()
            ->with(['translations', 'images'])
            ->whereIn('id', array_keys($quantities))
            ->get()
            ->map(function (Product $product) use ($quantities) {
                $quantity = min((int) $quantities[$product->id], $product->stock_quantity);

                return (object) [
                    'product' => $product,
                    'quantity' => $quantity,
                    'total_usd_cents' => $product->price_usd_cents * $quantity,
                ];
            })
            ->filter(fn ($line) => $line->quantity > 0)
            ->values();
    }

    public function count(): int
    {
        return $this->lines()->sum('quantity');
    }

    public function subtotal(): int
    {
        return $this->lines()->sum('total_usd_cents');
    }
}
