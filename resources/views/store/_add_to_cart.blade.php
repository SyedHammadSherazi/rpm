@if ($product->isInStock())
    <form method="POST" action="{{ route('cart.add', $product) }}" class="js-add-to-cart">
        @csrf
        <input type="hidden" name="quantity" value="1">
        <button type="submit" class="btn btn-red">🛒 {{ __('store.product.add_to_cart') }}</button>
    </form>
@else
    <button type="button" class="btn" style="background:#e5e7eb;color:#6b7280" disabled>{{ __('store.product.out_of_stock') }}</button>
@endif
