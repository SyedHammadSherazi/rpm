@extends('admin.layout')

@section('title', 'Orders')
@section('heading', 'Orders')
@section('breadcrumb', 'Sales')

@section('content')
@php
    $tabs = [
        '' => ['All', array_sum($counts->all())],
        'pending' => ['Pending', $counts['pending'] ?? 0],
        'approved' => ['Approved', $counts['approved'] ?? 0],
        'rejected' => ['Rejected', $counts['rejected'] ?? 0],
    ];
    $badge = ['pending' => 'bg-amber-100 text-amber-800', 'approved' => 'bg-emerald-100 text-emerald-800', 'rejected' => 'bg-red-100 text-red-700'];
@endphp

<div class="rounded-xl border border-slate-200 bg-white shadow-sm">
    <div class="flex flex-col gap-4 border-b border-slate-200 p-5 lg:flex-row lg:items-center lg:justify-between">
        <div class="flex flex-wrap gap-2">
            @foreach ($tabs as $key => [$label, $count])
                <a href="{{ route('admin.orders.index', array_filter(['status' => $key, 'search' => request('search')])) }}"
                   class="rounded-full px-3.5 py-1.5 text-sm font-medium {{ $status === $key ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                    {{ $label }} <span class="{{ $status === $key ? 'text-slate-300' : 'text-slate-500' }}">({{ $count }})</span>
                </a>
            @endforeach
        </div>

        <form method="GET" action="{{ route('admin.orders.index') }}" class="flex gap-2">
            <input type="hidden" name="status" value="{{ $status }}">
            <input type="search" name="search" value="{{ request('search') }}" placeholder="Order no, name or phone..."
                   class="w-64 rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
            <button class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-medium text-white hover:bg-slate-900">Search</button>
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                <tr>
                    <th class="px-5 py-3">Order</th>
                    <th class="px-5 py-3">Customer</th>
                    <th class="px-5 py-3">Payment</th>
                    <th class="px-5 py-3 text-center">Items</th>
                    <th class="px-5 py-3 text-right">Total</th>
                    <th class="px-5 py-3 text-center">Status</th>
                    <th class="px-5 py-3">Placed</th>
                    <th class="px-5 py-3 text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($orders as $order)
                    <tr class="hover:bg-slate-50">
                        <td class="px-5 py-3 font-mono font-semibold text-slate-900">{{ $order->order_number }}</td>
                        <td class="px-5 py-3">
                            <div class="font-medium text-slate-900">{{ $order->customer_name }}</div>
                            <div class="text-xs text-slate-500">{{ $order->customer_phone }} · {{ $order->city }}</div>
                        </td>
                        <td class="px-5 py-3">
                            <div>{{ $order->paymentMethodLabel() }}</div>
                            <div class="font-mono text-xs text-slate-500">Ref: {{ $order->payment_reference }}</div>
                        </td>
                        <td class="px-5 py-3 text-center">{{ $order->items_count }}</td>
                        <td class="px-5 py-3 text-right font-semibold">Rs. {{ number_format($order->total) }}</td>
                        <td class="px-5 py-3 text-center">
                            <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $badge[$order->status] ?? '' }}">{{ ucfirst($order->status) }}</span>
                        </td>
                        <td class="px-5 py-3 text-slate-600">{{ $order->created_at->format('d M Y') }}<div class="text-xs text-slate-400">{{ $order->created_at->format('h:i A') }}</div></td>
                        <td class="px-5 py-3 text-right">
                            <a href="{{ route('admin.orders.show', $order) }}" class="rounded-md border border-slate-300 px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50">
                                {{ $order->isPending() ? 'Verify' : 'View' }}
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="px-5 py-10 text-center text-slate-500">No orders found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($orders->hasPages())
        <div class="border-t border-slate-200 px-5 py-4">{{ $orders->links() }}</div>
    @endif
</div>
@endsection
