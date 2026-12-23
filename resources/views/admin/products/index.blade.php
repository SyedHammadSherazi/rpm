@extends('admin.layout')

@section('title', 'Products')
@section('heading', 'Products')
@section('breadcrumb', 'Catalog')

@section('content')
<div class="rounded-xl border border-slate-200 bg-white shadow-sm">
    {{-- Toolbar --}}
    <div class="space-y-4 border-b border-slate-200 p-5">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <form method="GET" action="{{ route('admin.products.index') }}" class="flex flex-wrap gap-2">
                <input type="search" name="search" value="{{ request('search') }}" placeholder="Search name or SKU..."
                       class="w-56 rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">

                <select name="category_id" class="rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="">All categories</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>

                <select name="status" class="rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="">All statuses</option>
                    <option value="active" @selected(request('status') === 'active')>Active</option>
                    <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
                </select>

                <button class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-medium text-white hover:bg-slate-900">Filter</button>
                @if (request()->hasAny(['search', 'category_id', 'status']))
                    <a href="{{ route('admin.products.index') }}" class="px-2 py-2 text-sm text-slate-500 hover:text-slate-800">Clear</a>
                @endif
            </form>

            <a href="{{ route('admin.products.create') }}" class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
                + New product
            </a>
        </div>
    </div>

    {{-- Table --}}
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                <tr>
                    <th class="px-5 py-3">Product</th>
                    <th class="px-5 py-3">Category</th>
                    <th class="px-5 py-3">Brand</th>
                    <th class="px-5 py-3 text-right">Price</th>
                    <th class="px-5 py-3 text-center">Stock</th>
                    <th class="px-5 py-3 text-center">Status</th>
                    <th class="px-5 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($products as $product)
                    <tr class="hover:bg-slate-50">
                        <td class="px-5 py-3">
                            <a href="{{ route('admin.products.show', $product) }}" class="font-medium text-slate-900 hover:text-indigo-600">{{ $product->name }}</a>
                            <div class="font-mono text-xs text-slate-500">{{ $product->sku }}</div>
                        </td>
                        <td class="px-5 py-3 text-slate-600">{{ $product->category->name }}</td>
                        <td class="px-5 py-3 text-slate-600">{{ $product->brand->name ?? '—' }}</td>
                        <td class="px-5 py-3 text-right">
                            @if ($product->sale_price !== null)
                                <div class="font-semibold text-slate-900">Rs. {{ number_format($product->sale_price, 2) }}</div>
                                <div class="text-xs text-slate-400 line-through">Rs. {{ number_format($product->price, 2) }}</div>
                            @else
                                <div class="font-semibold text-slate-900">Rs. {{ number_format($product->price, 2) }}</div>
                            @endif
                        </td>
                        <td class="px-5 py-3 text-center">
                            <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $product->isLowStock() ? 'bg-red-100 text-red-700' : 'bg-emerald-100 text-emerald-700' }}">
                                {{ $product->stock_quantity }}
                            </span>
                        </td>
                        <td class="px-5 py-3 text-center">
                            <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $product->is_active ? 'bg-indigo-100 text-indigo-700' : 'bg-slate-200 text-slate-600' }}">
                                {{ $product->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td class="px-5 py-3">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('admin.products.show', $product) }}" class="rounded-md border border-slate-300 px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50">View</a>
                                <a href="{{ route('admin.products.edit', $product) }}" class="rounded-md border border-slate-300 px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50">Edit</a>
                                <form method="POST" action="{{ route('admin.products.destroy', $product) }}"
                                      onsubmit="return confirm('Delete product {{ addslashes($product->name) }}? This cannot be undone.');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="rounded-md border border-red-200 px-3 py-1.5 text-xs font-medium text-red-600 hover:bg-red-50">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-5 py-10 text-center text-slate-500">
                            No products found.
                            <a href="{{ route('admin.products.create') }}" class="font-medium text-indigo-600 hover:underline">Add a product</a>.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($products->hasPages())
        <div class="border-t border-slate-200 px-5 py-4">{{ $products->links() }}</div>
    @endif
</div>
@endsection
