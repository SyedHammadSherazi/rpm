@if ($products->isEmpty())
    <div class="empty">{{ request()->hasAny(['search', 'category_id', 'make', 'bike_model_id']) ? __('store.product.empty_filtered') : __('store.product.empty') }}</div>
@else
    <div class="grid-4">
        @foreach ($products as $product)
            @php $fitsBike = $product->bikeModels->first()?->full_name; @endphp
            <article class="product">
                <div class="thumb">
                    @if ($product->sale_price !== null)<span class="sale">{{ __('store.product.sale') }}</span>@endif
                    <span style="font-family:ui-monospace,Consolas,monospace;font-size:13px;font-weight:700;color:#475569">{{ $product->sku }}</span>
                </div>
                <h3>{{ $product->display_name }}</h3>
                <div class="fits">{{ $product->category->display_name }}{{ $product->brand ? ' · '.$product->brand->name : '' }}</div>
                @if ($fitsBike)
                    <div class="fits">
                        {{ __('store.product.fits', ['bike' => $fitsBike]) }}
                        @if ($product->bikeModels->count() > 1) {{ __('store.product.more', ['count' => $product->bikeModels->count() - 1]) }} @endif
                    </div>
                @endif
                <div class="price">
                    {{ $site['currency'] }} {{ number_format($product->sale_price ?? $product->price) }}
                    @if ($product->sale_price !== null)<s>{{ number_format($product->price) }}</s>@endif
                </div>
                <div class="stock {{ $product->isInStock() ? '' : 'out' }}">{{ $product->isInStock() ? '✔ '.__('store.product.in_stock') : __('store.product.out_of_stock') }}</div>
                @include('store._add_to_cart')
            </article>
        @endforeach
    </div>

    @if ($products instanceof \Illuminate\Pagination\AbstractPaginator && $products->hasPages())
        <div class="pagination">{{ $products->links() }}</div>
    @endif
@endif
