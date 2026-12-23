<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\JsonResponse;

/** Polled by the admin header bell. Returns pending orders and the newest order id. */
class NotificationController extends Controller
{
    public function __invoke(): JsonResponse
    {
        $pending = Order::query()->where('status', Order::PENDING);

        $orders = (clone $pending)->latest()->limit(8)->get();

        return response()->json([
            'count' => (clone $pending)->count(),
            'latest_id' => (int) Order::max('id'),
            'orders' => $orders->map(fn (Order $order) => [
                'id' => $order->id,
                'order_number' => $order->order_number,
                'customer_name' => $order->customer_name,
                'total' => number_format($order->total),
                'time' => $order->created_at->diffForHumans(),
                'url' => route('admin.orders.show', $order),
            ])->values(),
        ]);
    }
}
