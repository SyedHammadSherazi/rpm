@extends('store.layout')

@section('title', 'All spare parts')

@section('content')
<div class="container page-head">
    <div class="crumbs"><a href="{{ route('store.home') }}">Home</a> / Shop</div>
    <h1>All Spare Parts</h1>
</div>

<section style="padding-top:20px">
    <div class="container">
        <form method="GET" action="{{ route('store.parts') }}" class="filters">
            <input type="search" name="search" value="{{ request('search') }}" placeholder="Search name or SKU...">
            <select name="make">
                <option value="">All bike brands</option>
                @foreach ($makes as $make)
                    <option value="{{ $make }}" @selected(request('make') === $make)>{{ $make }}</option>
                @endforeach
            </select>
            <select name="bike_model_id">
                <option value="">All bike models</option>
                @foreach ($bikeOptions as $bike)
                    <option value="{{ $bike->id }}" @selected((string) request('bike_model_id') === (string) $bike->id)>{{ $bike->full_name }}</option>
                @endforeach
            </select>
            <select name="category_id">
                <option value="">All categories</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) request('category_id') === (string) $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
            <button class="btn btn-red" type="submit">Apply</button>
            @if (request()->hasAny(['search', 'make', 'bike_model_id', 'category_id']))
                <a href="{{ route('store.parts') }}" class="muted">Clear</a>
            @endif
        </form>

        @include('store._products')
    </div>
</section>
@endsection
