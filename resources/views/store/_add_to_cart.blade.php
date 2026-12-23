@if ($product->isInStock())
    <form method="POST" action="{{ route('cart.add', $product) }}" class="js-add-to-cart">
        @csrf
        <input type="hidden" name="quantity" value="1">
        <button type="submit" class="btn btn-red">🛒 Add to Cart</button>
    </form>
@else
    <button type="button" class="btn" style="background:#e5e7eb;color:#6b7280" disabled>Out of stock</button>
@endif
