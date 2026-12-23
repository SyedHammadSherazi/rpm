@extends('admin.layout')

@section('title', 'Dashboard')
@section('heading', 'Dashboard')
@section('breadcrumb', 'Overview')

@section('content')
    {{-- Stat cards --}}
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Total products</p>
            <p class="mt-2 text-3xl font-bold text-slate-900">{{ number_format($productCount) }}</p>
            <p class="mt-1 text-xs text-slate-500">{{ number_format($activeProductCount) }} active</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Categories</p>
            <p class="mt-2 text-3xl font-bold text-slate-900">{{ number_format($categoryCount) }}</p>
            <a href="{{ route('admin.categories.index') }}" class="mt-1 inline-block text-xs font-medium text-indigo-600 hover:underline">Manage categories →</a>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Brands</p>
            <p class="mt-2 text-3xl font-bold text-slate-900">{{ number_format($brandCount) }}</p>
            <a href="{{ route('admin.brands.index') }}" class="mt-1 inline-block text-xs font-medium text-indigo-600 hover:underline">Manage brands →</a>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Inventory value</p>
            <p class="mt-2 text-3xl font-bold text-slate-900">Rs. {{ number_format((float) $inventoryValue, 2) }}</p>
            <p class="mt-1 text-xs {{ $lowStockCount ? 'text-red-600' : 'text-slate-500' }}">{{ $lowStockCount }} low-stock item(s)</p>
        </div>
    </div>

    <div class="mt-8 grid grid-cols-1 gap-6 xl:grid-cols-3">
        {{-- Recent products --}}
        <div class="rounded-xl border border-slate-200 bg-white shadow-sm xl:col-span-2">
            <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                <h2 class="font-semibold text-slate-900">Recently added products</h2>
                <a href="{{ route('admin.products.create') }}" class="rounded-lg bg-indigo-600 px-3 py-1.5 text-sm font-semibold text-white hover:bg-indigo-700">Add product</a>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-5 py-3">Product</th>
                            <th class="px-5 py-3">Category</th>
                            <th class="px-5 py-3 text-right">Price</th>
                            <th class="px-5 py-3 text-right">Stock</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($latestProducts as $product)
                            <tr class="hover:bg-slate-50">
                                <td class="px-5 py-3">
                                    <a href="{{ route('admin.products.show', $product) }}" class="font-medium text-slate-900 hover:text-indigo-600">{{ $product->name }}</a>
                                    <div class="text-xs text-slate-500">{{ $product->sku }}</div>
                                </td>
                                <td class="px-5 py-3 text-slate-600">{{ $product->category->name }}</td>
                                <td class="px-5 py-3 text-right font-medium">Rs. {{ number_format($product->sale_price ?? $product->price, 2) }}</td>
                                <td class="px-5 py-3 text-right">{{ $product->stock_quantity }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-5 py-8 text-center text-slate-500">No products yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Low stock --}}
        <div class="rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-200 px-5 py-4">
                <h2 class="font-semibold text-slate-900">Low stock alerts</h2>
                <p class="text-xs text-slate-500">Stock of {{ \App\Models\Product::LOW_STOCK_THRESHOLD }} or less</p>
            </div>
            <ul class="divide-y divide-slate-100">
                @forelse ($lowStockProducts as $product)
                    <li class="flex items-center justify-between gap-3 px-5 py-3">
                        <div class="min-w-0">
                            <a href="{{ route('admin.products.edit', $product) }}" class="block truncate text-sm font-medium text-slate-900 hover:text-indigo-600">{{ $product->name }}</a>
                            <p class="text-xs text-slate-500">{{ $product->category->name }}</p>
                        </div>
                        <span class="shrink-0 rounded-full px-2.5 py-1 text-xs font-semibold {{ $product->stock_quantity === 0 ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-700' }}">
                            {{ $product->stock_quantity === 0 ? 'Out of stock' : $product->stock_quantity.' left' }}
                        </span>
                    </li>
                @empty
                    <li class="px-5 py-8 text-center text-sm text-slate-500">Everything is well stocked.</li>
                @endforelse
            </ul>
        </div>
    </div>
@endsection
