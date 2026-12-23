<?php

namespace App\Support;

use App\Models\Product;
use Illuminate\Support\Collection;

/**
 * Session-backed cart: stores product_id => quantity only.
 * Prices and names are read live from the database and snapshotted at checkout.
 */
class Cart
{
    public const KEY = 'store_cart';

    public const MAX_LINE_QTY = 20;

    /** @return array<int, int> */
    public static function lines(): array
    {
        return session(self::KEY, []);
    }

    public static function count(): int
    {
        return array_sum(self::lines());
    }

    public static function quantityFor(int $productId): int
    {
        return self::lines()[$productId] ?? 0;
    }

    public static function put(int $productId, int $quantity): void
    {
        $lines = self::lines();

        if ($quantity <= 0) {
            unset($lines[$productId]);
        } else {
            $lines[$productId] = $quantity;
        }

        session()->put(self::KEY, $lines);
    }

    public static function clear(): void
    {
        session()->forget(self::KEY);
    }

    /**
     * Cart rows with live product data. Products that were removed or deactivated are dropped.
     *
     * @return Collection<int, array{product: Product, quantity: int, line_total: float}>
     */
    public static function items(): Collection
    {
        $lines = self::lines();

        if ($lines === []) {
            return collect();
        }

        $products = Product::with(['category', 'brand'])
            ->whereIn('id', array_keys($lines))
            ->where('is_active', true)
            ->get()
            ->keyBy('id');

        return collect($lines)
            ->map(function (int $quantity, $id) use ($products) {
                $product = $products->get((int) $id);

                return $product ? [
                    'product' => $product,
                    'quantity' => $quantity,
                    'line_total' => $product->effectivePrice() * $quantity,
                ] : null;
            })
            ->filter()
            ->values();
    }

    public static function subtotal(): float
    {
        return (float) self::items()->sum('line_total');
    }
}
