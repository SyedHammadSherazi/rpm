@extends('admin.layout')

@section('title', $product->name)
@section('heading', $product->name)
@section('breadcrumb', 'Catalog / Products')

@section('content')
<div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
    <div class="space-y-6 lg:col-span-2">
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-sm font-semibold uppercase tracking-wide text-slate-500">Description</h2>
            <p class="mt-3 whitespace-pre-line text-slate-700">{{ $product->description ?: 'No description provided.' }}</p>

            <h2 class="mt-6 text-sm font-semibold uppercase tracking-wide text-slate-500">Fits these bikes</h2>
            @if ($product->bikeModels->isEmpty())
                <p class="mt-3 text-slate-700">Not linked to any bike yet.</p>
            @else
                <div class="mt-3 flex flex-wrap gap-2">
                    @foreach ($product->bikeModels as $bike)
                        <a href="{{ route('admin.bike-models.show', $bike) }}" class="rounded-full bg-indigo-50 px-3 py-1 text-sm font-medium text-indigo-700 hover:bg-indigo-100">{{ $bike->full_name }}</a>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <div class="space-y-6">
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex items-center justify-between">
                <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $product->is_active ? 'bg-indigo-100 text-indigo-700' : 'bg-slate-200 text-slate-600' }}">
                    {{ $product->is_active ? 'Active' : 'Inactive' }}
                </span>
                <span class="font-mono text-xs text-slate-500">{{ $product->sku }}</span>
            </div>

            <dl class="mt-6 space-y-4 text-sm">
                <div class="flex justify-between"><dt class="text-slate-500">Category</dt><dd class="font-medium">{{ $product->category->name }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-500">Brand</dt><dd class="font-medium">{{ $product->brand->name ?? '—' }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-500">Price</dt><dd class="font-medium">Rs. {{ number_format($product->price, 2) }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-500">Sale price</dt><dd class="font-medium">{{ $product->sale_price !== null ? 'Rs. '.number_format($product->sale_price, 2) : '—' }}</dd></div>
                <div class="flex justify-between">
                    <dt class="text-slate-500">Stock</dt>
                    <dd class="font-medium {{ $product->isLowStock() ? 'text-red-600' : '' }}">
                        {{ $product->stock_quantity }}{{ $product->isLowStock() ? ' (low)' : '' }}
                    </dd>
                </div>
                <div class="flex justify-between"><dt class="text-slate-500">Added</dt><dd class="font-medium">{{ $product->created_at->format('d M Y') }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-500">Last updated</dt><dd class="font-medium">{{ $product->updated_at->diffForHumans() }}</dd></div>
            </dl>
        </div>

        <div class="flex gap-3">
            <a href="{{ route('admin.products.edit', $product) }}" class="flex-1 rounded-lg bg-indigo-600 px-4 py-2.5 text-center text-sm font-semibold text-white hover:bg-indigo-700">Edit product</a>
            <form method="POST" action="{{ route('admin.products.destroy', $product) }}" class="flex-1"
                  onsubmit="return confirm('Delete this product? This cannot be undone.');">
                @csrf
                @method('DELETE')
                <button class="w-full rounded-lg border border-red-200 bg-white px-4 py-2.5 text-sm font-semibold text-red-600 hover:bg-red-50">Delete</button>
            </form>
        </div>
        <a href="{{ route('admin.products.index') }}" class="block text-center text-sm text-slate-500 hover:text-slate-800">← Back to products</a>
    </div>
</div>
@endsection
