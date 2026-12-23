@if ($products->isEmpty())
    <div class="empty">No parts found{{ request()->hasAny(['search', 'category_id', 'make', 'bike_model_id']) ? ' for these filters' : ' yet' }}.</div>
@else
    <div class="grid-4">
        @foreach ($products as $product)
            @php $fitsBike = $product->bikeModels->first()?->full_name; @endphp
            <article class="product">
                <div class="thumb">
                    @if ($product->sale_price !== null)<span class="sale">SALE</span>@endif
                    <span class="code" style="font-family:ui-monospace,Consolas,monospace;font-size:13px;font-weight:700;color:#475569">{{ $product->sku }}</span>
                </div>
                <h3>{{ $product->name }}</h3>
                <div class="fits">{{ $product->category->name }}{{ $product->brand ? ' · '.$product->brand->name : '' }}</div>
                @if ($fitsBike)<div class="fits">Fits {{ $fitsBike }}@if ($product->bikeModels->count() > 1) +{{ $product->bikeModels->count() - 1 }} more @endif</div>@endif
                <div class="price">
                    {{ $site['currency'] }} {{ number_format($product->sale_price ?? $product->price) }}
                    @if ($product->sale_price !== null)<s>{{ number_format($product->price) }}</s>@endif
                </div>
                <div class="stock {{ $product->isInStock() ? '' : 'out' }}">{{ $product->isInStock() ? '✔ In Stock' : 'Out of stock' }}</div>
                @include('store._add_to_cart')
            </article>
        @endforeach
    </div>

    @if ($products instanceof \Illuminate\Pagination\AbstractPaginator && $products->hasPages())
        <div class="pagination">{{ $products->links() }}</div>
    @endif
@endif
