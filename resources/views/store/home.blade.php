@extends('store.layout')

@section('title', 'Motorcycle Parts Partner')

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
                <a href="{{ route('store.parts') }}" class="btn btn-red">🛒 Shop Now →</a>
                <a href="{{ route('store.bikes') }}" class="btn btn-ghost">Explore Products</a>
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
        <input type="search" name="search" value="{{ request('search') }}" placeholder="🔍  Search by Product Name or SKU...">
        <select name="make" aria-label="Bike brand">
            <option value="">Select Bike Brand</option>
            @foreach ($makes as $make)
                <option value="{{ $make }}" @selected(request('make') === $make)>{{ $make }}</option>
            @endforeach
        </select>
        <select name="bike_model_id" aria-label="Bike model">
            <option value="">Select Bike Model</option>
            @foreach ($bikeOptions as $bike)
                <option value="{{ $bike->id }}" @selected((string) request('bike_model_id') === (string) $bike->id)>{{ $bike->full_name }}</option>
            @endforeach
        </select>
        <button class="btn btn-red" type="submit">🔎 Search</button>
    </form>
</div>

<section id="categories">
    <div class="container">
        <div class="title">Shop by <span class="red">Categories</span></div>
        <div class="title-underline"></div>

        @if ($categories->isEmpty())
            <p class="muted" style="margin-top:20px">Categories will appear here once added in the admin panel.</p>
        @else
            <div class="cat-grid">
                @foreach ($categories as $category)
                    <a href="{{ route('store.parts', ['category_id' => $category->id]) }}" class="cat-card">
                        <span class="cat-icon">{{ $iconFor($category->name) }}</span>
                        <h3>{{ $category->name }}</h3>
                        <small>{{ $category->active_products_count }} items</small>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</section>

<section style="padding-top:10px">
    <div class="container featured">
        <div class="featured-intro">
            <div class="title">Featured <span class="red">Products</span></div>
            <div class="title-underline"></div>
            <p>Top quality parts for your bike</p>
            <a href="{{ route('store.parts') }}" class="btn btn-red btn-sm">View All Products →</a>
        </div>

        <div class="product-grid">
            @forelse ($featured as $product)
                @php $fitsBike = $product->bikeModels->first()?->full_name; @endphp
                <article class="product">
                    <div class="thumb">
                        @if ($product->sale_price !== null)<span class="sale">SALE</span>@endif
                        <span>{{ $iconFor($product->category->name) }}</span>
                    </div>
                    <h3>{{ $product->name }}</h3>
                    <div class="fits">{{ $fitsBike ? $fitsBike : ($product->brand->name ?? $product->category->name) }}</div>
                    <div class="price">
                        {{ $site['currency'] }} {{ number_format($product->sale_price ?? $product->price) }}
                        @if ($product->sale_price !== null)<s>{{ number_format($product->price) }}</s>@endif
                    </div>
                    <div class="stock {{ $product->isInStock() ? '' : 'out' }}">
                        {{ $product->isInStock() ? '✔ In Stock' : 'Out of stock' }}
                    </div>
                    @include('store._add_to_cart')
                </article>
            @empty
                <div class="empty">Featured products will appear here once parts are added and marked active.</div>
            @endforelse
        </div>
    </div>
</section>

<section id="brands" style="padding-top:10px">
    <div class="container split">
        <div>
            <div class="title">Shop by <span class="red">Motorcycle</span></div>
            <div class="title-underline"></div>
            <div class="brand-grid">
                @foreach ($makes as $make)
                    <a href="{{ route('store.bikes') }}#brand-{{ \Illuminate\Support\Str::slug($make) }}" class="brand-tile">{{ strtoupper($make) }}</a>
                @endforeach
                <a href="{{ route('store.bikes') }}" class="brand-tile other"><span style="font-size:30px">🏍️</span>Other Brands</a>
            </div>
        </div>

        <div id="why" class="why">
            <h3>Why Choose <span class="red">{{ $site['name'] }}?</span></h3>
            <div class="why-items">
                <div class="why-item"><div class="ico">🛡️</div><p>Genuine<br>Quality</p></div>
                <div class="why-item"><div class="ico">🏷️</div><p>Fair<br>Pricing</p></div>
                <div class="why-item"><div class="ico">🤝</div><p>Trusted<br>Guidance</p></div>
                <div class="why-item"><div class="ico">🎧</div><p>Customer<br>Support</p></div>
            </div>
        </div>
    </div>
</section>

<section style="padding-top:10px">
    <div class="container promo-row">
        <div class="promo">
            <h3>Keep Your Ride <span>in Top Shape</span></h3>
            <p>Quality Parts. Better Performance.</p>
        </div>
        <div class="help">
            <h3>Need Help?</h3>
            <p>Contact us today and we will find the right part for your bike.</p>
            <a class="wa" href="https://wa.me/{{ $site['whatsapp'] }}" target="_blank" rel="noopener">💬 WhatsApp Us</a>
        </div>
    </div>
</section>

<section id="contact" style="padding-top:20px">
    <div class="container">
        <div class="contact">
            <div>
                <h2>Not sure which part fits?</h2>
                <p>Tell us your bike model and we will confirm the right spare for you.</p>
            </div>
            <ul>
                <li><strong>Address</strong> {{ $site['address'] }}</li>
                <li><strong>Phone</strong> {{ $site['phone'] }}</li>
                <li><strong>Email</strong> {{ $site['email'] }}</li>
                <li><strong>Hours</strong> {{ $site['hours'] }}</li>
            </ul>
        </div>
    </div>
</section>
@endsection
