@extends('store.layout')

@section('title', 'Shop by bike')

@section('content')
<div class="container page-head">
    <div class="eyebrow">Shop by bike</div>
    <h1>Choose your bike model</h1>
    <p class="muted" style="margin-top:6px">Open your bike to see every spare part that fits it.</p>
</div>

<section style="padding-top:20px">
    <div class="container">
        @if ($bikes->isEmpty())
            <div class="empty">No bike models have been added yet.</div>
        @else
            @foreach ($bikes as $make => $models)
                <h2 class="make-title" id="brand-{{ \Illuminate\Support\Str::slug($make) }}">{{ $make }}</h2>
                <div class="grid grid-4">
                    @foreach ($models as $bike)
                        <a href="{{ route('store.bike', $bike) }}" class="card">
                            <span class="pill">{{ $bike->make }}</span>
                            <h3>{{ $bike->name }}</h3>
                            <p>{{ $bike->engine_cc ? $bike->engine_cc.' cc' : 'Engine not specified' }}</p>
                            @if ($bike->description)
                                <p>{{ \Illuminate\Support\Str::limit($bike->description, 60) }}</p>
                            @endif
                            <div class="meta"><span>{{ $bike->active_products_count }} parts</span><span>View parts →</span></div>
                        </a>
                    @endforeach
                </div>
            @endforeach
        @endif
    </div>
</section>
@endsection
