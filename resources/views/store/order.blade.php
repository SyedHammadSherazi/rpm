@extends('store.layout')

@section('title', 'Order '.$order->order_number)

@section('content')
<div class="container page-head">
    <div class="crumbs"><a href="{{ route('store.home') }}">Home</a> / Order {{ $order->order_number }}</div>
    <h1>Order {{ $order->order_number }}</h1>
</div>

<section style="padding-top:20px">
    <div class="container checkout-layout">
        <div style="display:grid;gap:18px">
            @if (session('success'))<div class="alert ok">{{ session('success') }}</div>@endif

            @if ($order->status === \App\Models\Order::PENDING)
                <div class="status pending">
                    <h2>⏳ Payment under verification</h2>
                    <p>Thank you! We received your order and payment reference. Our team will verify the payment and confirm your order.</p>
                </div>
            @elseif ($order->status === \App\Models\Order::APPROVED)
                <div class="status approved">
                    <h2>✔ Order confirmed</h2>
                    <p>Your payment is verified and your order is confirmed. Thank you for shopping with us.</p>
                </div>
            @else
                <div class="status rejected">
                    <h2>✖ Order not approved</h2>
                    <p>We could not verify this payment, so the order was cancelled and the stock was released.</p>
                    @if ($order->admin_note)<p><strong>Note from our team:</strong> {{ $order->admin_note }}</p>@endif
                    <p>If you think this is a mistake, contact us with your order number.</p>
                </div>
            @endif

            <div class="panel">
                <h2>Items</h2>
                <table class="items">
                    <thead><tr><th>Item</th><th>SKU</th><th class="r">Price</th><th class="r">Qty</th><th class="r">Total</th></tr></thead>
                    <tbody>
                        @foreach ($order->items as $item)
                            <tr>
                                <td>{{ $item->product_name }}</td>
                                <td class="muted">{{ $item->sku }}</td>
                                <td class="r">{{ number_format($item->unit_price) }}</td>
                                <td class="r">{{ $item->quantity }}</td>
                                <td class="r">{{ number_format($item->line_total) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="sum-row total" style="margin-top:14px"><span>Total</span><span>{{ $site['currency'] }} {{ number_format($order->total) }}</span></div>
            </div>
        </div>

        <aside style="display:grid;gap:18px">
            <div class="panel">
                <h2>Details</h2>
                <dl class="kv">
                    <dt>Order no.</dt><dd>{{ $order->order_number }}</dd>
                    <dt>Placed on</dt><dd>{{ $order->created_at->format('d M Y, h:i A') }}</dd>
                    <dt>Status</dt><dd>{{ ucfirst($order->status) }}</dd>
                    <dt>Name</dt><dd>{{ $order->customer_name }}</dd>
                    <dt>Phone</dt><dd>{{ $order->customer_phone }}</dd>
                    <dt>City</dt><dd>{{ $order->city }}</dd>
                    <dt>Address</dt><dd>{{ $order->address }}</dd>
                    <dt>Payment</dt><dd>{{ $order->paymentMethodLabel() }}</dd>
                    <dt>Reference</dt><dd>{{ $order->payment_reference }}</dd>
                </dl>
            </div>
            <a href="{{ route('orders.invoice', $order->token) }}" target="_blank" class="btn btn-outline-sm" style="text-align:center;padding:12px">🧾 View / print bill</a>
            <a href="{{ route('store.parts') }}" class="muted" style="text-align:center">← Continue shopping</a>
        </aside>
    </div>
</section>
@endsection
