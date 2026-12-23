<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Support\Cart;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function create(Request $request): View|RedirectResponse
    {
        $items = Cart::items();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        return view('store.checkout', [
            'items' => $items,
            'subtotal' => Cart::subtotal(),
            'paymentMethods' => Order::PAYMENT_METHODS,
            'user' => $request->user(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        if (Cart::items()->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:100'],
            'customer_phone' => ['required', 'string', 'regex:/^\+?[0-9\s\-]{10,20}$/'],
            'customer_email' => ['nullable', 'email', 'max:120'],
            'city' => ['required', 'string', 'max:80'],
            'address' => ['required', 'string', 'max:500'],
            'notes' => ['nullable', 'string', 'max:500'],
            'payment_method' => ['required', Rule::in(array_keys(Order::PAYMENT_METHODS))],
            'payment_reference' => ['required', 'string', 'min:4', 'max:60'],
        ], [
            'customer_phone.regex' => 'Enter a valid phone number, e.g. 0300 1234567.',
            'payment_reference.min' => 'Enter the transaction ID or reference from your payment.',
        ]);

        // Price, stock and the order are written in one transaction. Product rows are
        // locked so two customers cannot both buy the last unit.
        $order = DB::transaction(function () use ($data, $request) {
            $lines = Cart::lines();
            $products = Product::whereIn('id', array_keys($lines))->lockForUpdate()->get()->keyBy('id');

            $rows = [];
            $subtotal = 0.0;

            foreach ($lines as $id => $quantity) {
                $product = $products->get((int) $id);

                if (! $product || ! $product->is_active) {
                    throw ValidationException::withMessages([
                        'cart' => 'Some items in your cart are no longer available. Please review your cart.',
                    ]);
                }

                if ($product->stock_quantity < $quantity) {
                    throw ValidationException::withMessages([
                        'cart' => "Only {$product->stock_quantity} of {$product->name} left in stock. Please update your cart.",
                    ]);
                }

                $lineTotal = $product->effectivePrice() * $quantity;
                $subtotal += $lineTotal;

                $rows[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'sku' => $product->sku,
                    'unit_price' => $product->effectivePrice(),
                    'quantity' => $quantity,
                    'line_total' => $lineTotal,
                ];
            }

            $order = Order::create([
                ...$data,
                'order_number' => $this->newOrderNumber(),
                'token' => Str::random(40),
                'user_id' => $request->user()?->id,
                'subtotal' => $subtotal,
                'total' => $subtotal,
                'status' => Order::PENDING,
            ]);

            $order->items()->createMany($rows);

            foreach ($lines as $id => $quantity) {
                Product::whereKey((int) $id)->decrement('stock_quantity', $quantity);
            }

            return $order;
        });

        Cart::clear();

        return redirect()->route('orders.show', $order->token);
    }

    private function newOrderNumber(): string
    {
        do {
            $number = 'RPM-'.strtoupper(Str::random(7));
        } while (Order::where('order_number', $number)->exists());

        return $number;
    }
}
