@extends('store.layout')

@section('title', __('store.order.title', ['number' => $order->order_number]))

@section('content')
<div class="container page-head">
    <div class="crumbs"><a href="{{ route('store.home') }}">{{ __('store.nav.home') }}</a> / {{ __('store.order.title', ['number' => $order->order_number]) }}</div>
    <h1>{{ __('store.order.title', ['number' => $order->order_number]) }}</h1>
</div>

<section style="padding-top:20px">
    <div class="container checkout-layout">
        <div style="display:grid;gap:18px">
            @if (session('success'))<div class="alert ok">{{ session('success') }}</div>@endif

            @if ($order->status === \App\Models\Order::PENDING)
                <div class="status pending">
                    <h2>⏳ {{ __('store.order.pending_title') }}</h2>
                    <p>{{ __('store.order.pending_text') }}</p>
                </div>
            @elseif ($order->status === \App\Models\Order::APPROVED)
                <div class="status approved">
                    <h2>✔ {{ __('store.order.approved_title') }}</h2>
                    <p>{{ __('store.order.approved_text') }}</p>
                </div>
            @else
                <div class="status rejected">
                    <h2>✖ {{ __('store.order.rejected_title') }}</h2>
                    <p>{{ __('store.order.rejected_text') }}</p>
                    @if ($order->admin_note)<p><strong>{{ __('store.order.note') }}</strong> {{ $order->admin_note }}</p>@endif
                    <p>{{ __('store.order.mistake') }}</p>
                </div>
            @endif

            <div class="panel">
                <h2>{{ __('store.order.items') }}</h2>
                <table class="items">
                    <thead><tr><th>{{ __('store.order.items') }}</th><th>{{ __('store.order.sku') }}</th><th class="r">{{ __('store.order.price') }}</th><th class="r">{{ __('store.checkout.qty') }}</th><th class="r">{{ __('store.order.total') }}</th></tr></thead>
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
                <div class="sum-row total" style="margin-top:14px"><span>{{ __('store.order.total') }}</span><span>{{ $site['currency'] }} {{ number_format($order->total) }}</span></div>
            </div>
        </div>

        <aside style="display:grid;gap:18px">
            <div class="panel">
                <h2>{{ __('store.order.details') }}</h2>
                <dl class="kv">
                    <dt>{{ __('store.order.order_no') }}</dt><dd>{{ $order->order_number }}</dd>
                    <dt>{{ __('store.order.placed') }}</dt><dd>{{ $order->created_at->format('d M Y, h:i A') }}</dd>
                    <dt>{{ __('store.order.status') }}</dt><dd>{{ __('store.order.status_'.$order->status) }}</dd>
                    <dt>{{ __('store.order.name') }}</dt><dd>{{ $order->customer_name }}</dd>
                    <dt>{{ __('store.order.phone') }}</dt><dd>{{ $order->customer_phone }}</dd>
                    <dt>{{ __('store.order.city') }}</dt><dd>{{ $order->city }}</dd>
                    <dt>{{ __('store.order.address') }}</dt><dd>{{ $order->address }}</dd>
                    <dt>{{ __('store.order.payment') }}</dt><dd>{{ __('store.payment.'.$order->payment_method) }}</dd>
                    <dt>{{ __('store.order.reference') }}</dt><dd>{{ $order->payment_reference }}</dd>
                </dl>
            </div>
            <a href="{{ route('orders.invoice', $order->token) }}" target="_blank" class="btn btn-outline-sm" style="text-align:center;padding:12px">🧾 {{ __('store.order.bill') }}</a>
            <a href="{{ route('store.parts') }}" class="muted" style="text-align:center">{{ __('store.order.continue') }}</a>
        </aside>
    </div>
</section>
@endsection
