@extends('store.layout')

@section('title', __('store.checkout.title'))

@section('content')
<div class="container page-head">
    <div class="crumbs"><a href="{{ route('store.home') }}">{{ __('store.nav.home') }}</a> / <a href="{{ route('cart.index') }}">{{ __('store.cart.title') }}</a> / {{ __('store.checkout.title') }}</div>
    <h1>{{ __('store.checkout.title') }}</h1>
</div>

<section style="padding-top:20px">
    <div class="container checkout-layout">
        <div class="panel">
            <h2>{{ __('store.checkout.details') }}</h2>

            @if ($errors->any())
                <div class="alert err">
                    @if ($errors->has('cart')) {{ $errors->first('cart') }} @else {{ __('store.checkout.fix') }} @endif
                </div>
            @endif

            <form method="POST" action="{{ route('checkout.store') }}" class="form-grid">
                @csrf

                <div class="field">
                    <label for="customer_name">{{ __('store.checkout.name') }} *</label>
                    <input id="customer_name" name="customer_name" type="text" maxlength="100" required value="{{ old('customer_name', $user->name ?? '') }}">
                    @error('customer_name') <div class="err">{{ $message }}</div> @enderror
                </div>

                <div class="field">
                    <label for="customer_phone">{{ __('store.checkout.phone') }} *</label>
                    <input id="customer_phone" name="customer_phone" type="tel" required value="{{ old('customer_phone') }}" placeholder="0300 1234567">
                    @error('customer_phone') <div class="err">{{ $message }}</div> @enderror
                </div>

                <div class="field">
                    <label for="customer_email">{{ __('store.checkout.email') }}</label>
                    <input id="customer_email" name="customer_email" type="email" value="{{ old('customer_email', $user->email ?? '') }}">
                    @error('customer_email') <div class="err">{{ $message }}</div> @enderror
                </div>

                <div class="field">
                    <label for="city">{{ __('store.checkout.city') }} *</label>
                    <input id="city" name="city" type="text" maxlength="80" required value="{{ old('city') }}">
                    @error('city') <div class="err">{{ $message }}</div> @enderror
                </div>

                <div class="field full">
                    <label for="address">{{ __('store.checkout.address') }} *</label>
                    <textarea id="address" name="address" maxlength="500" required>{{ old('address') }}</textarea>
                    @error('address') <div class="err">{{ $message }}</div> @enderror
                </div>

                <div class="field full">
                    <label for="notes">{{ __('store.checkout.notes') }}</label>
                    <textarea id="notes" name="notes" maxlength="500">{{ old('notes') }}</textarea>
                    @error('notes') <div class="err">{{ $message }}</div> @enderror
                </div>

                <div class="field">
                    <label for="payment_method">{{ __('store.checkout.payment_method') }} *</label>
                    <select id="payment_method" name="payment_method" required>
                        <option value="">{{ __('store.checkout.select_method') }}</option>
                        @foreach ($paymentMethods as $value => $label)
                            <option value="{{ $value }}" @selected(old('payment_method') === $value)>{{ __('store.payment.'.$value) }}</option>
                        @endforeach
                    </select>
                    @error('payment_method') <div class="err">{{ $message }}</div> @enderror
                </div>

                <div class="field">
                    <label for="payment_reference">{{ __('store.checkout.reference') }} *</label>
                    <input id="payment_reference" name="payment_reference" type="text" maxlength="60" required value="{{ old('payment_reference') }}" placeholder="{{ __('store.checkout.reference_ph') }}">
                    @error('payment_reference') <div class="err">{{ $message }}</div> @enderror
                </div>

                <div class="full" style="display:flex;justify-content:flex-end">
                    <button type="submit" class="btn btn-red" style="padding:14px 28px">{{ __('store.checkout.place') }} · {{ $site['currency'] }} {{ number_format($subtotal) }}</button>
                </div>
            </form>
        </div>

        <aside style="display:grid;gap:18px">
            <div class="panel">
                <h2>{{ __('store.checkout.your_order') }}</h2>
                <table class="items">
                    <thead><tr><th>{{ __('store.checkout.item') }}</th><th class="r">{{ __('store.checkout.qty') }}</th><th class="r">{{ __('store.checkout.total') }}</th></tr></thead>
                    <tbody>
                        @foreach ($items as $row)
                            <tr>
                                <td>{{ $row['product']->display_name }}</td>
                                <td class="r">{{ $row['quantity'] }}</td>
                                <td class="r">{{ $site['currency'] }} {{ number_format($row['line_total']) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="sum-row total" style="margin-top:14px"><span>{{ __('store.checkout.total') }}</span><span>{{ $site['currency'] }} {{ number_format($subtotal) }}</span></div>
            </div>

            <div class="panel">
                <h2>{{ __('store.checkout.how_pay') }}</h2>
                <div class="pay-box">
                    <p>{{ __('store.checkout.pay_intro', ['amount' => $site['currency'].' '.number_format($subtotal)]) }}</p>
                    @if ($site['bank_name'] || $site['bank_account_number'])
                        <div><strong>{{ __('store.checkout.bank') }}:</strong> {{ $site['bank_name'] }}</div>
                        <div><strong>{{ __('store.checkout.account_title') }}:</strong> {{ $site['bank_account_title'] }}</div>
                        <div><strong>{{ __('store.checkout.account_no') }}:</strong> {{ $site['bank_account_number'] }}</div>
                    @endif
                    @if ($site['jazzcash_number'])<div><strong>{{ __('store.checkout.jazzcash') }}:</strong> {{ $site['jazzcash_number'] }}</div>@endif
                    @if ($site['easypaisa_number'])<div><strong>{{ __('store.checkout.easypaisa') }}:</strong> {{ $site['easypaisa_number'] }}</div>@endif
                    @if (! $site['bank_account_number'] && ! $site['jazzcash_number'] && ! $site['easypaisa_number'])
                        <div>{{ __('store.checkout.pay_later') }}</div>
                    @endif
                </div>
                <p class="muted" style="font-size:13px;margin-top:12px">{{ __('store.checkout.pending_note') }}</p>
            </div>
        </aside>
    </div>
</section>
@endsection
