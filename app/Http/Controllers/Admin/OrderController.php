<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Support\StoreSettings;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->string('status')->toString();

        $orders = Order::query()
            ->when(in_array($status, [Order::PENDING, Order::APPROVED, Order::REJECTED], true), fn ($q) => $q->where('status', $status))
            ->when($request->filled('search'), function ($q) use ($request) {
                $term = '%'.$request->string('search').'%';
                $q->where(fn ($w) => $w->where('order_number', 'like', $term)
                    ->orWhere('customer_name', 'like', $term)
                    ->orWhere('customer_phone', 'like', $term));
            })
            ->withCount('items')
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $counts = Order::query()->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

        return view('admin.orders.index', compact('orders', 'counts', 'status'));
    }

    public function show(Order $order): View
    {
        return view('admin.orders.show', ['order' => $order->load('items')]);
    }

    public function approve(Order $order): RedirectResponse
    {
        // Conditional update: only one decision can win, even with two admins at once.
        $updated = Order::whereKey($order->id)
            ->where('status', Order::PENDING)
            ->update(['status' => Order::APPROVED, 'decided_at' => now()]);

        if ($updated === 0) {
            return back()->with('error', 'This order has already been decided.');
        }

        return back()->with('success', "Order {$order->order_number} approved. Payment confirmed.");
    }

    public function reject(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate(['admin_note' => ['nullable', 'string', 'max:500']]);

        $rejected = DB::transaction(function () use ($order, $data) {
            $locked = Order::whereKey($order->id)->lockForUpdate()->first();

            if (! $locked || ! $locked->isPending()) {
                return false;
            }

            // Return the reserved stock to inventory.
            foreach ($locked->items as $item) {
                if ($item->product_id) {
                    Product::whereKey($item->product_id)->increment('stock_quantity', $item->quantity);
                }
            }

            $locked->update([
                'status' => Order::REJECTED,
                'admin_note' => $data['admin_note'] ?? null,
                'decided_at' => now(),
            ]);

            return true;
        });

        if (! $rejected) {
            return back()->with('error', 'This order has already been decided.');
        }

        return back()->with('success', "Order {$order->order_number} rejected and stock restored.");
    }

    public function invoice(Order $order): View
    {
        return view('invoices.order', [
            'order' => $order->load('items'),
            'site' => StoreSettings::all(),
        ]);
    }
}
