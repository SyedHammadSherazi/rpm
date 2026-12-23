@extends('admin.layout')

@section('title', $bikeModel->full_name)
@section('heading', $bikeModel->full_name)
@section('breadcrumb', 'Catalog / Bike Models')

@section('content')
<div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
    <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm lg:col-span-2">
        <div class="flex items-center justify-between border-b border-slate-200 pb-4">
            <h2 class="font-semibold text-slate-900">Spare parts for this bike ({{ $products->count() }})</h2>
            <a href="{{ route('admin.products.create') }}" class="rounded-lg bg-indigo-600 px-3 py-1.5 text-sm font-semibold text-white hover:bg-indigo-700">Add part</a>
        </div>

        <ul class="divide-y divide-slate-100">
            @forelse ($products as $product)
                <li class="flex items-center justify-between gap-4 py-3">
                    <div>
                        <a href="{{ route('admin.products.show', $product) }}" class="font-medium text-slate-900 hover:text-indigo-600">{{ $product->name }}</a>
                        <p class="text-xs text-slate-500">{{ $product->category->name }} · {{ $product->brand->name ?? 'No brand' }} · <span class="font-mono">{{ $product->sku }}</span></p>
                    </div>
                    <div class="text-right text-sm">
                        <div class="font-semibold">Rs. {{ number_format($product->sale_price ?? $product->price, 2) }}</div>
                        <div class="text-xs {{ $product->isLowStock() ? 'text-red-600' : 'text-slate-500' }}">Stock: {{ $product->stock_quantity }}</div>
                    </div>
                </li>
            @empty
                <li class="py-10 text-center text-sm text-slate-500">
                    No parts linked yet. Open a product and tick this bike under "Fits these bikes".
                </li>
            @endforelse
        </ul>
    </div>

    <div class="space-y-4">
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <dl class="space-y-4 text-sm">
                <div class="flex justify-between"><dt class="text-slate-500">Make</dt><dd class="font-medium">{{ $bikeModel->make }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-500">Model</dt><dd class="font-medium">{{ $bikeModel->name }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-500">Engine</dt><dd class="font-medium">{{ $bikeModel->engine_cc ? $bikeModel->engine_cc.' cc' : '—' }}</dd></div>
            </dl>
            @if ($bikeModel->description)
                <p class="mt-4 border-t border-slate-200 pt-4 text-sm text-slate-600">{{ $bikeModel->description }}</p>
            @endif
        </div>

        <div class="flex gap-3">
            <a href="{{ route('admin.bike-models.edit', $bikeModel) }}" class="flex-1 rounded-lg bg-indigo-600 px-4 py-2.5 text-center text-sm font-semibold text-white hover:bg-indigo-700">Edit bike</a>
            <form method="POST" action="{{ route('admin.bike-models.destroy', $bikeModel) }}" class="flex-1"
                  onsubmit="return confirm('Delete this bike? Its links to spare parts will be removed.');">
                @csrf
                @method('DELETE')
                <button class="w-full rounded-lg border border-red-200 bg-white px-4 py-2.5 text-sm font-semibold text-red-600 hover:bg-red-50">Delete</button>
            </form>
        </div>
        <a href="{{ route('admin.bike-models.index') }}" class="block text-center text-sm text-slate-500 hover:text-slate-800">← Back to bikes</a>
    </div>
</div>
@endsection
