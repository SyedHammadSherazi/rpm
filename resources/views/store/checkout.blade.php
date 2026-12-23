@extends('store.layout')

@section('title', 'Checkout')

@section('content')
<div class="container page-head">
    <div class="crumbs"><a href="{{ route('store.home') }}">Home</a> / <a href="{{ route('cart.index') }}">Cart</a> / Checkout</div>
    <h1>Checkout</h1>
</div>

<section style="padding-top:20px">
    <div class="container checkout-layout">
        <div class="panel">
            <h2>Delivery &amp; payment details</h2>

            @if ($errors->any())
                <div class="alert err">
                    @if ($errors->has('cart')) {{ $errors->first('cart') }} @else Please fix the highlighted fields. @endif
                </div>
            @endif

            <form method="POST" action="{{ route('checkout.store') }}" class="form-grid">
                @csrf

                <div class="field">
                    <label for="customer_name">Full name *</label>
                    <input id="customer_name" name="customer_name" type="text" maxlength="100" required value="{{ old('customer_name', $user->name ?? '') }}">
                    @error('customer_name') <div class="err">{{ $message }}</div> @enderror
                </div>

                <div class="field">
                    <label for="customer_phone">Phone (WhatsApp) *</label>
                    <input id="customer_phone" name="customer_phone" type="tel" required value="{{ old('customer_phone') }}" placeholder="0300 1234567">
                    @error('customer_phone') <div class="err">{{ $message }}</div> @enderror
                </div>

                <div class="field">
                    <label for="customer_email">Email (optional)</label>
                    <input id="customer_email" name="customer_email" type="email" value="{{ old('customer_email', $user->email ?? '') }}">
                    @error('customer_email') <div class="err">{{ $message }}</div> @enderror
                </div>

                <div class="field">
                    <label for="city">City *</label>
                    <input id="city" name="city" type="text" maxlength="80" required value="{{ old('city') }}">
                    @error('city') <div class="err">{{ $message }}</div> @enderror
                </div>

                <div class="field full">
                    <label for="address">Delivery address *</label>
                    <textarea id="address" name="address" maxlength="500" required>{{ old('address') }}</textarea>
                    @error('address') <div class="err">{{ $message }}</div> @enderror
                </div>

                <div class="field full">
                    <label for="notes">Order notes (optional)</label>
                    <textarea id="notes" name="notes" maxlength="500">{{ old('notes') }}</textarea>
                    @error('notes') <div class="err">{{ $message }}</div> @enderror
                </div>

                <div class="field">
                    <label for="payment_method">Payment method *</label>
                    <select id="payment_method" name="payment_method" required>
                        <option value="">Select method</option>
                        @foreach ($paymentMethods as $value => $label)
                            <option value="{{ $value }}" @selected(old('payment_method') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('payment_method') <div class="err">{{ $message }}</div> @enderror
                </div>

                <div class="field">
                    <label for="payment_reference">Transaction ID / reference *</label>
                    <input id="payment_reference" name="payment_reference" type="text" maxlength="60" required value="{{ old('payment_reference') }}" placeholder="e.g. TXN8829102">
                    @error('payment_reference') <div class="err">{{ $message }}</div> @enderror
                </div>

                <div class="full" style="display:flex;justify-content:flex-end">
                    <button type="submit" class="btn btn-red" style="padding:14px 28px">Place order · {{ $site['currency'] }} {{ number_format($subtotal) }}</button>
                </div>
            </form>
        </div>

        <aside style="display:grid;gap:18px">
            <div class="panel">
                <h2>Your order</h2>
                <table class="items">
                    <thead><tr><th>Item</th><th class="r">Qty</th><th class="r">Total</th></tr></thead>
                    <tbody>
                        @foreach ($items as $row)
                            <tr>
                                <td>{{ $row['product']->name }}</td>
                                <td class="r">{{ $row['quantity'] }}</td>
                                <td class="r">{{ $site['currency'] }} {{ number_format($row['line_total']) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="sum-row total" style="margin-top:14px"><span>Total</span><span>{{ $site['currency'] }} {{ number_format($subtotal) }}</span></div>
            </div>

            <div class="panel">
                <h2>How to pay</h2>
                <div class="pay-box">
                    <p>Transfer <strong>{{ $site['currency'] }} {{ number_format($subtotal) }}</strong> using one of these, then enter the transaction ID:</p>
                    @if ($site['bank_name'] || $site['bank_account_number'])
                        <div><strong>Bank:</strong> {{ $site['bank_name'] }}</div>
                        <div><strong>Account title:</strong> {{ $site['bank_account_title'] }}</div>
                        <div><strong>Account no.:</strong> {{ $site['bank_account_number'] }}</div>
                    @endif
                    @if ($site['jazzcash_number'])<div><strong>JazzCash:</strong> {{ $site['jazzcash_number'] }}</div>@endif
                    @if ($site['easypaisa_number'])<div><strong>Easypaisa:</strong> {{ $site['easypaisa_number'] }}</div>@endif
                    @if (! $site['bank_account_number'] && ! $site['jazzcash_number'] && ! $site['easypaisa_number'])
                        <div>Payment details will be shared on WhatsApp after you place the order.</div>
                    @endif
                </div>
                <p class="muted" style="font-size:13px;margin-top:12px">Your order stays <strong>pending</strong> until our team verifies the payment. Stock is reserved for you in the meantime.</p>
            </div>
        </aside>
    </div>
</section>
@endsection
