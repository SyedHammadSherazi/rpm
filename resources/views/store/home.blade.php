@extends('store.layout')

@section('title', $site['hero_highlight'])

@section('content')
@php
    $icons = [
        'engine' => '⚙️', 'brake' => '🛑', 'clutch' => '🔩', 'chain' => '⛓️', 'sprocket' => '⛓️',
        'electric' => '🔋', 'battery' => '🔋', 'body' => '🏍️', 'filter' => '🛢️', 'oil' => '🛢️',
        'accessor' => '⛑️', 'suspension' => '🔧', 'tyre' => '🛞', 'tire' => '🛞', 'wheel' => '🛞', 'light' => '💡',
    ];
    $iconFor = function (string $name) use ($icons) {
        foreach ($icons as $key => $icon) {
            if (str_contains(strtolower($name), $key)) {
                return $icon;
            }
        }
        return '🔧';
    };
@endphp

<div class="hero">
    <div class="container">
        <div>
            <h1>{{ $site['hero_title'] }} <span class="yellow">{{ $site['hero_highlight'] }}</span></h1>
            <p class="sub">{{ $site['hero_subtitle'] }}</p>
            <div class="btn-row">
                <a href="{{ route('store.parts') }}" class="btn btn-red">🛒 {{ __('store.home.shop_now') }} →</a>
                <a href="{{ route('store.bikes') }}" class="btn btn-ghost">{{ __('store.home.explore') }}</a>
            </div>
        </div>
        <div class="hero-art" aria-hidden="true">
            @if ($site['hero_image'])
                <img src="{{ $site['hero_image'] }}" alt="">
            @else
                <div class="brandmark">{{ $site['name'] }}<br><small style="font-size:18px">{{ $site['full_name'] }}</small></div>
            @endif
        </div>
    </div>
</div>

<div class="container search-wrap">
    <form method="GET" action="{{ route('store.parts') }}" class="search-bar">
        <input type="search" name="search" value="{{ request('search') }}" placeholder="🔍  {{ __('store.home.search_placeholder') }}">
        <select name="make" aria-label="{{ __('store.home.select_brand') }}">
            <option value="">{{ __('store.home.select_brand') }}</option>
            @foreach ($makes as $make)
                <option value="{{ $make }}" @selected(request('make') === $make)>{{ $make }}</option>
            @endforeach
        </select>
        <select name="bike_model_id" aria-label="{{ __('store.home.select_model') }}">
            <option value="">{{ __('store.home.select_model') }}</option>
            @foreach ($bikeOptions as $bike)
                <option value="{{ $bike->id }}" @selected((string) request('bike_model_id') === (string) $bike->id)>{{ $bike->full_name }}</option>
            @endforeach
        </select>
        <button class="btn btn-red" type="submit">🔎 {{ __('store.home.search') }}</button>
    </form>
</div>

<section id="categories">
    <div class="container">
        <div class="title">{{ __('store.home.shop_by') }} <span class="red">{{ __('store.home.categories') }}</span></div>
        <div class="title-underline"></div>

        @if ($categories->isEmpty())
            <p class="muted" style="margin-top:20px">{{ __('store.home.no_categories') }}</p>
        @else
            <div class="cat-grid">
                @foreach ($categories as $category)
                    <a href="{{ route('store.parts', ['category_id' => $category->id]) }}" class="cat-card">
                        <span class="cat-icon">{{ $iconFor($category->name) }}</span>
                        <h3>{{ $category->display_name }}</h3>
                        <small>{{ __('store.home.items', ['count' => $category->active_products_count]) }}</small>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</section>

<section style="padding-top:10px">
    <div class="container featured">
        <div class="featured-intro">
            <div class="title">{{ __('store.home.featured') }} <span class="red">{{ __('store.home.products') }}</span></div>
            <div class="title-underline"></div>
            <p>{{ __('store.home.featured_sub') }}</p>
            <a href="{{ route('store.parts') }}" class="btn btn-red btn-sm">{{ __('store.home.view_all') }} →</a>
        </div>

        <div class="product-grid">
            @forelse ($featured as $product)
                @php $fitsBike = $product->bikeModels->first()?->full_name; @endphp
                <article class="product">
                    <div class="thumb">
                        @if ($product->sale_price !== null)<span class="sale">{{ __('store.product.sale') }}</span>@endif
                        <span>{{ $iconFor($product->category->name) }}</span>
                    </div>
                    <h3>{{ $product->display_name }}</h3>
                    <div class="fits">{{ $fitsBike ? __('store.product.fits', ['bike' => $fitsBike]) : ($product->brand->name ?? $product->category->display_name) }}</div>
                    <div class="price">
                        {{ $site['currency'] }} {{ number_format($product->sale_price ?? $product->price) }}
                        @if ($product->sale_price !== null)<s>{{ number_format($product->price) }}</s>@endif
                    </div>
                    <div class="stock {{ $product->isInStock() ? '' : 'out' }}">
                        {{ $product->isInStock() ? '✔ '.__('store.product.in_stock') : __('store.product.out_of_stock') }}
                    </div>
                    @include('store._add_to_cart')
                </article>
            @empty
                <div class="empty">{{ __('store.home.featured_empty') }}</div>
            @endforelse
        </div>
    </div>
</section>

<section id="brands" style="padding-top:10px">
    <div class="container split">
        <div>
            <div class="title">{{ __('store.home.shop_by') }} <span class="red">{{ __('store.home.motorcycle') }}</span></div>
            <div class="title-underline"></div>
            <div class="brand-grid">
                @foreach ($makes as $make)
                    <a href="{{ route('store.bikes') }}#brand-{{ \Illuminate\Support\Str::slug($make) }}" class="brand-tile">{{ strtoupper($make) }}</a>
                @endforeach
                <a href="{{ route('store.bikes') }}" class="brand-tile other"><span style="font-size:30px">🏍️</span>{{ __('store.home.other_brands') }}</a>
            </div>
        </div>

        <div id="why" class="why">
            <h3>{{ __('store.home.why') }} <span class="red">{{ $site['name'] }}{{ __('store.home.why_q') }}</span></h3>
            <div class="why-items">
                <div class="why-item"><div class="ico">🛡️</div><p>{{ __('store.home.genuine') }}</p></div>
                <div class="why-item"><div class="ico">🏷️</div><p>{{ __('store.home.fair') }}</p></div>
                <div class="why-item"><div class="ico">🤝</div><p>{{ __('store.home.trusted') }}</p></div>
                <div class="why-item"><div class="ico">🎧</div><p>{{ __('store.home.support') }}</p></div>
            </div>
        </div>
    </div>
</section>

<section style="padding-top:10px">
    <div class="container promo-row">
        <div class="promo">
            <h3>{{ __('store.home.promo_title') }} <span>{{ __('store.home.promo_highlight') }}</span></h3>
            <p>{{ __('store.home.promo_sub') }}</p>
        </div>
        <div class="help">
            <h3>{{ __('store.home.help_title') }}</h3>
            <p>{{ __('store.home.help_sub') }}</p>
            <a class="wa" href="https://wa.me/{{ $site['whatsapp'] }}" target="_blank" rel="noopener">💬 {{ __('store.home.whatsapp_us') }}</a>
        </div>
    </div>
</section>

<section id="contact" style="padding-top:20px">
    <div class="container">
        <div class="contact">
            <div>
                <h2>{{ __('store.home.contact_title') }}</h2>
                <p>{{ __('store.home.contact_sub') }}</p>
            </div>
            <ul>
                <li><strong>{{ __('store.home.address') }}</strong> {{ $site['address'] }}</li>
                <li><strong>{{ __('store.home.phone') }}</strong> {{ $site['phone'] }}</li>
                <li><strong>{{ __('store.home.email') }}</strong> {{ $site['email'] }}</li>
                <li><strong>{{ __('store.home.hours') }}</strong> {{ $site['hours'] }}</li>
            </ul>
        </div>
    </div>
</section>
@endsection
