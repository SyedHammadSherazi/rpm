<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bill {{ $order->order_number }} | {{ $site['name'] }}</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif; color: #111827; margin: 0; background: #f3f4f6; }
        .sheet { max-width: 820px; margin: 30px auto; background: #fff; padding: 40px; border-radius: 10px; box-shadow: 0 6px 24px rgba(0,0,0,.08); }
        header { display: flex; justify-content: space-between; gap: 20px; border-bottom: 3px solid #e11d2e; padding-bottom: 18px; }
        .brand strong { font-size: 28px; color: #e11d2e; font-style: italic; font-weight: 900; }
        .brand div { font-size: 13px; color: #374151; margin-top: 4px; line-height: 1.5; }
        .title { text-align: right; }
        .title h1 { margin: 0; font-size: 26px; letter-spacing: 1px; }
        .title div { font-size: 13px; color: #374151; margin-top: 6px; }
        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin: 24px 0; font-size: 14px; line-height: 1.6; }
        .label { font-size: 11px; text-transform: uppercase; letter-spacing: .6px; color: #6b7280; font-weight: 700; }
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th { text-align: left; background: #f9fafb; font-size: 12px; text-transform: uppercase; color: #6b7280; padding: 10px; border-bottom: 1px solid #e5e7eb; }
        td { padding: 10px; border-bottom: 1px solid #f1f5f9; }
        .r { text-align: right; }
        .totals { margin-left: auto; width: 280px; margin-top: 16px; font-size: 14px; }
        .totals div { display: flex; justify-content: space-between; padding: 6px 0; }
        .totals .grand { font-size: 18px; font-weight: 900; border-top: 2px solid #111827; margin-top: 6px; padding-top: 10px; }
        .status { display: inline-block; padding: 4px 10px; border-radius: 999px; font-size: 12px; font-weight: 700; text-transform: uppercase; }
        .status.pending { background: #fef3c7; color: #92400e; }
        .status.approved { background: #dcfce7; color: #166534; }
        .status.rejected { background: #fee2e2; color: #991b1b; }
        .foot { margin-top: 30px; font-size: 12px; color: #6b7280; border-top: 1px solid #e5e7eb; padding-top: 14px; }
        .print-btn { display: block; margin: 16px auto 0; background: #111827; color: #fff; border: 0; padding: 10px 22px; border-radius: 8px; font-weight: 700; cursor: pointer; }
        @media print {
            body { background: #fff; }
            .sheet { box-shadow: none; margin: 0; padding: 0; max-width: none; }
            .print-btn { display: none; }
        }
    </style>
</head>
<body>
<div class="sheet">
    <header>
        <div class="brand">
            <strong>{{ $site['name'] }}</strong>
            <div>{{ $site['full_name'] }}<br>{{ $site['address'] }}<br>{{ $site['phone'] }} · {{ $site['email'] }}</div>
        </div>
        <div class="title">
            <h1>INVOICE</h1>
            <div>Order no: <strong>{{ $order->order_number }}</strong><br>Date: {{ $order->created_at->format('d M Y') }}<br>
                Status: <span class="status {{ $order->status }}">{{ ucfirst($order->status) }}</span></div>
        </div>
    </header>

    <div class="grid">
        <div>
            <div class="label">Bill to</div>
            <strong>{{ $order->customer_name }}</strong><br>
            {{ $order->customer_phone }}<br>
            @if ($order->customer_email){{ $order->customer_email }}<br>@endif
            {{ $order->address }}, {{ $order->city }}
        </div>
        <div>
            <div class="label">Payment</div>
            Method: {{ $order->paymentMethodLabel() }}<br>
            Reference: {{ $order->payment_reference }}<br>
            @if ($order->decided_at)Decided on: {{ $order->decided_at->format('d M Y') }}<br>@endif
            @if ($order->notes)Notes: {{ $order->notes }}@endif
        </div>
    </div>

    <table>
        <thead>
            <tr><th>#</th><th>Item</th><th>SKU</th><th class="r">Unit price</th><th class="r">Qty</th><th class="r">Amount</th></tr>
        </thead>
        <tbody>
            @foreach ($order->items as $i => $item)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $item->product_name }}</td>
                    <td>{{ $item->sku }}</td>
                    <td class="r">{{ number_format($item->unit_price, 2) }}</td>
                    <td class="r">{{ $item->quantity }}</td>
                    <td class="r">{{ number_format($item->line_total, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="totals">
        <div><span>Subtotal</span><span>{{ $site['currency'] }} {{ number_format($order->subtotal, 2) }}</span></div>
        <div class="grand"><span>Total</span><span>{{ $site['currency'] }} {{ number_format($order->total, 2) }}</span></div>
    </div>

    @if ($order->admin_note)
        <p style="margin-top:18px;font-size:14px"><strong>Note:</strong> {{ $order->admin_note }}</p>
    @endif

    <div class="foot">
        This is a computer-generated bill. Payment is verified manually by {{ $site['name'] }} before the order is confirmed.
        Questions? {{ $site['phone'] }} · {{ $site['email'] }}
    </div>

    <button class="print-btn" onclick="window.print()">Print / Save as PDF</button>
</div>
</body>
</html>
