<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Support\Cart;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(): View
    {
        return view('store.cart', [
            'items' => Cart::items(),
            'subtotal' => Cart::subtotal(),
        ]);
    }

    /** Works for both the AJAX button (JSON) and a plain form post (redirect). */
    public function add(Request $request, Product $product): RedirectResponse|JsonResponse
    {
        $quantity = max(1, (int) $request->input('quantity', 1));
        $newQuantity = Cart::quantityFor($product->id) + $quantity;

        if ($error = $this->availabilityError($product, $newQuantity)) {
            return $this->failed($request, $error);
        }

        Cart::put($product->id, $newQuantity);

        return $this->succeeded($request, __('store.cart.added', ['name' => $product->display_name]));
    }

    public function update(Request $request, int $productId): RedirectResponse|JsonResponse
    {
        $quantity = (int) $request->input('quantity', 0);
        $product = Product::find($productId);

        if ($quantity <= 0 || ! $product) {
            Cart::put($productId, 0);

            return $this->succeeded($request, __('store.cart.removed'), $product);
        }

        if ($error = $this->availabilityError($product, $quantity)) {
            return $this->failed($request, $error);
        }

        Cart::put($productId, $quantity);

        return $this->succeeded($request, __('store.cart.updated'), $product);
    }

    public function remove(Request $request, int $productId): RedirectResponse|JsonResponse
    {
        Cart::put($productId, 0);

        return $this->succeeded($request, __('store.cart.removed'), Product::find($productId));
    }

    private function availabilityError(Product $product, int $quantity): ?string
    {
        if (! $product->is_active) {
            return __('store.cart.inactive');
        }

        if (! $product->isInStock()) {
            return "{$product->name} is out of stock.";
        }

        if ($quantity > $product->stock_quantity) {
            return __('store.cart.only', ['stock' => $product->stock_quantity, 'name' => $product->display_name]);
        }

        if ($quantity > Cart::MAX_LINE_QTY) {
            return __('store.cart.max', ['max' => Cart::MAX_LINE_QTY]);
        }

        return null;
    }

    private function succeeded(Request $request, string $message, ?Product $product = null): RedirectResponse|JsonResponse
    {
        if ($request->expectsJson()) {
            $quantity = $product ? Cart::quantityFor($product->id) : 0;

            return response()->json([
                'message' => $message,
                'count' => Cart::count(),
                'subtotal' => Cart::subtotal(),
                // Row data so the cart page can update in place.
                'product_id' => $product?->id,
                'quantity' => $quantity,
                'removed' => $quantity === 0,
                'line_total' => $product ? $product->effectivePrice() * $quantity : 0,
                'max' => $product ? min(Cart::MAX_LINE_QTY, $product->stock_quantity) : 0,
            ]);
        }

        return back()->with('success', $message);
    }

    private function failed(Request $request, string $message): RedirectResponse|JsonResponse
    {
        if ($request->expectsJson()) {
            return response()->json(['message' => $message, 'count' => Cart::count()], 422);
        }

        return back()->with('error', $message);
    }
}
