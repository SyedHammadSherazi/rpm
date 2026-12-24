@extends('store.layout')

@section('title', __('store.cart.title'))

@section('content')
<div class="container page-head">
    <div class="crumbs"><a href="{{ route('store.home') }}">{{ __('store.nav.home') }}</a> / {{ __('store.cart.title') }}</div>
    <h1>{{ __('store.cart.title') }}</h1>
</div>

<section style="padding-top:20px">
    <div class="container" id="cart-root" data-currency="{{ $site['currency'] }}">
        @if (session('success'))<div class="alert ok">{{ session('success') }}</div>@endif
        @if (session('error'))<div class="alert err">{{ session('error') }}</div>@endif

        @if ($items->isEmpty())
            <div class="empty">
                {{ __('store.cart.empty') }}
                <div style="margin-top:14px"><a href="{{ route('store.parts') }}" class="btn btn-red">{{ __('store.cart.continue') }}</a></div>
            </div>
        @else
            <div class="cart-layout">
                <div class="cart-list">
                    @foreach ($items as $row)
                        @php
                            $p = $row['product'];
                            $qty = $row['quantity'];
                            $max = min(\App\Support\Cart::MAX_LINE_QTY, $p->stock_quantity);
                        @endphp
                        <div class="cart-row" data-product-id="{{ $p->id }}">
                            <div class="cart-thumb">{{ $p->sku }}</div>
                            <div class="cart-info">
                                <h3>{{ $p->display_name }}</h3>
                                <p class="muted">{{ $p->category->display_name }}{{ $p->brand ? ' · '.$p->brand->name : '' }}</p>
                                <div class="price">{{ $site['currency'] }} {{ number_format($p->effectivePrice()) }}</div>
                            </div>

                            <form method="POST" action="{{ route('cart.update', $p->id) }}" class="js-cart-update stepper" data-max="{{ $max }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" name="quantity" value="{{ $qty - 1 }}" class="step" aria-label="{{ __('store.cart.decrease') }}" @disabled($qty <= 1)>−</button>
                                <span class="qty-value">{{ $qty }}</span>
                                <button type="submit" name="quantity" value="{{ $qty + 1 }}" class="step" aria-label="{{ __('store.cart.increase') }}" @disabled($qty >= $max)>+</button>
                            </form>

                            <div class="line-total">{{ $site['currency'] }} {{ number_format($row['line_total']) }}</div>

                            <form method="POST" action="{{ route('cart.remove', $p->id) }}" class="js-cart-remove">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="remove">{{ __('store.cart.remove') }}</button>
                            </form>
                        </div>
                    @endforeach
                </div>

                <aside class="summary">
                    <h3>{{ __('store.cart.summary') }}</h3>
                    <div class="sum-row"><span>{{ __('store.cart.items') }}</span><span id="cart-items">{{ $items->sum('quantity') }}</span></div>
                    <div class="sum-row total"><span>{{ __('store.cart.subtotal') }}</span><span id="cart-subtotal">{{ $site['currency'] }} {{ number_format($subtotal) }}</span></div>
                    <p class="muted" style="font-size:13px">{{ __('store.cart.payment_note') }}</p>
                    @guest
                        <div class="alert err" style="margin:0">{{ __('store.cart.login_needed') }}</div>
                    @endguest
                    <a href="{{ route('checkout.create') }}" class="btn btn-red" style="width:100%">{{ __('store.cart.checkout') }}</a>
                </aside>
            </div>
        @endif
    </div>
</section>

<script>
(function () {
    var root = document.getElementById('cart-root');
    if (!root) return;
    var currency = root.dataset.currency;

    function money(n) {
        return currency + ' ' + Math.round(n).toLocaleString('en-US');
    }

    document.addEventListener('cart:updated', function (event) {
        var data = event.detail.data;
        var form = event.detail.form;
        var row = form.closest('.cart-row');
        if (!row) return; // update came from somewhere else (e.g. the add button)

        if (data.removed) {
            row.remove();
        } else {
            var buttons = form.querySelectorAll('button');
            var minus = buttons[0];
            var plus = buttons[1];

            form.dataset.max = data.max;
            row.querySelector('.qty-value').textContent = data.quantity;
            row.querySelector('.line-total').textContent = money(data.line_total);

            minus.value = data.quantity - 1;
            minus.disabled = data.quantity <= 1;
            plus.value = data.quantity + 1;
            plus.disabled = data.quantity >= data.max;
        }

        document.getElementById('cart-subtotal').textContent = money(data.subtotal);
        document.getElementById('cart-items').textContent = data.count;

        // Last item removed: show the empty state.
        if (!document.querySelector('.cart-row')) {
            window.location.reload();
        }
    });
})();
</script>
@endsection
