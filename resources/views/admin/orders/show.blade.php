@extends('admin.layout')

@section('title', 'Order '.$order->order_number)
@section('heading', 'Order '.$order->order_number)
@section('breadcrumb', 'Sales / Orders')

@section('content')
@php
    $badge = ['pending' => 'bg-amber-100 text-amber-800', 'approved' => 'bg-emerald-100 text-emerald-800', 'rejected' => 'bg-red-100 text-red-700'];
@endphp

<div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
    <div class="space-y-6 lg:col-span-2">
        <div class="rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="flex items-center justify-between border-b border-slate-200 px-6 py-4">
                <h2 class="font-semibold text-slate-900">Items</h2>
                <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $badge[$order->status] }}">{{ ucfirst($order->status) }}</span>
            </div>
            <table class="min-w-full divide-y divide-slate-100 text-sm">
                <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500">
                    <tr><th class="px-6 py-2">Product</th><th class="px-6 py-2">SKU</th><th class="px-6 py-2 text-right">Price</th><th class="px-6 py-2 text-right">Qty</th><th class="px-6 py-2 text-right">Amount</th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($order->items as $item)
                        <tr>
                            <td class="px-6 py-3 font-medium text-slate-900">{{ $item->product_name }}</td>
                            <td class="px-6 py-3 font-mono text-xs text-slate-500">{{ $item->sku }}</td>
                            <td class="px-6 py-3 text-right">Rs. {{ number_format($item->unit_price) }}</td>
                            <td class="px-6 py-3 text-right">{{ $item->quantity }}</td>
                            <td class="px-6 py-3 text-right font-semibold">Rs. {{ number_format($item->line_total) }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr><td colspan="4" class="px-6 py-3 text-right text-base font-semibold">Total</td><td class="px-6 py-3 text-right text-base font-bold">Rs. {{ number_format($order->total) }}</td></tr>
                </tfoot>
            </table>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="mb-4 font-semibold text-slate-900">Customer &amp; delivery</h2>
            <dl class="grid grid-cols-1 gap-4 text-sm sm:grid-cols-2">
                <div><dt class="text-slate-500">Name</dt><dd class="font-medium">{{ $order->customer_name }}</dd></div>
                <div><dt class="text-slate-500">Phone</dt><dd class="font-medium">{{ $order->customer_phone }}</dd></div>
                <div><dt class="text-slate-500">Email</dt><dd class="font-medium">{{ $order->customer_email ?: '—' }}</dd></div>
                <div><dt class="text-slate-500">City</dt><dd class="font-medium">{{ $order->city }}</dd></div>
                <div class="sm:col-span-2"><dt class="text-slate-500">Address</dt><dd class="font-medium">{{ $order->address }}</dd></div>
                @if ($order->notes)<div class="sm:col-span-2"><dt class="text-slate-500">Customer notes</dt><dd>{{ $order->notes }}</dd></div>@endif
            </dl>
        </div>
    </div>

    <div class="space-y-6">
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="mb-4 font-semibold text-slate-900">Payment</h2>
            <dl class="space-y-3 text-sm">
                <div class="flex justify-between"><dt class="text-slate-500">Method</dt><dd class="font-medium">{{ $order->paymentMethodLabel() }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-500">Transaction ID</dt><dd class="font-mono font-semibold">{{ $order->payment_reference }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-500">Placed</dt><dd>{{ $order->created_at->format('d M Y, h:i A') }}</dd></div>
                @if ($order->decided_at)<div class="flex justify-between"><dt class="text-slate-500">Decided</dt><dd>{{ $order->decided_at->format('d M Y, h:i A') }}</dd></div>@endif
            </dl>

            @if ($order->isPending())
                <div class="mt-6 space-y-3 border-t border-slate-200 pt-5">
                    <p class="text-sm text-slate-600">Check the transaction ID in your bank or wallet app, then decide:</p>

                    <form method="POST" action="{{ route('admin.orders.approve', $order) }}"
                          onsubmit="return confirm('Approve this order? Confirm the payment of Rs. {{ number_format($order->total) }} was received.');">
                        @csrf
                        <button class="w-full rounded-lg bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-700">✔ Approve (payment received)</button>
                    </form>

                    <form method="POST" action="{{ route('admin.orders.reject', $order) }}" class="space-y-2"
                          onsubmit="return confirm('Reject this order? Reserved stock will be returned to inventory.');">
                        @csrf
                        <textarea name="admin_note" rows="2" maxlength="500" placeholder="Reason (shown to the customer)"
                                  class="w-full rounded-lg border-slate-300 text-sm focus:border-red-500 focus:ring-red-500"></textarea>
                        <button class="w-full rounded-lg border border-red-300 bg-white px-4 py-2.5 text-sm font-semibold text-red-600 hover:bg-red-50">✖ Reject order</button>
                    </form>
                </div>
            @else
                <div class="mt-6 border-t border-slate-200 pt-5 text-sm text-slate-600">
                    This order was {{ $order->status }}. Decisions are final.
                    @if ($order->admin_note)<p class="mt-2"><strong>Note:</strong> {{ $order->admin_note }}</p>@endif
                </div>
            @endif
        </div>

        <a href="{{ route('admin.orders.invoice', $order) }}" target="_blank" class="block rounded-lg bg-slate-900 px-4 py-2.5 text-center text-sm font-semibold text-white hover:bg-slate-800">🧾 Open bill / print</a>
        <a href="{{ route('admin.orders.index') }}" class="block text-center text-sm text-slate-500 hover:text-slate-800">← Back to orders</a>
    </div>
</div>
@endsection
