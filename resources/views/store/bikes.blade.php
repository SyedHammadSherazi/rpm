@extends('store.layout')

@section('title', __('store.nav.brands'))

@section('content')
<div class="container page-head">
    <div class="eyebrow">{{ __('store.bikes.crumb') }}</div>
    <h1>{{ __('store.bikes.title') }}</h1>
    <p class="muted" style="margin-top:6px">{{ __('store.bikes.sub') }}</p>
</div>

<section style="padding-top:20px">
    <div class="container">
        @if ($bikes->isEmpty())
            <div class="empty">{{ __('store.bikes.empty') }}</div>
        @else
            @foreach ($bikes as $make => $models)
                <h2 class="make-title" id="brand-{{ \Illuminate\Support\Str::slug($make) }}">{{ $make }}</h2>
                <div class="grid-4">
                    @foreach ($models as $bike)
                        <a href="{{ route('store.bike', $bike) }}" class="card">
                            <span class="pill">{{ $bike->make }}</span>
                            <h3>{{ $bike->name }}</h3>
                            <p>{{ $bike->engine_cc ? __('store.bikes.cc', ['cc' => $bike->engine_cc]) : __('store.bikes.engine_unknown') }}</p>
                            @if ($bike->display_description)
                                <p>{{ \Illuminate\Support\Str::limit($bike->display_description, 60) }}</p>
                            @endif
                            <div class="meta"><span>{{ __('store.bikes.parts', ['count' => $bike->active_products_count]) }}</span><span>{{ __('store.bikes.view') }} →</span></div>
                        </a>
                    @endforeach
                </div>
            @endforeach
        @endif
    </div>
</section>
@endsection
