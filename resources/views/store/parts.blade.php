@extends('store.layout')

@section('title', __('store.parts.title'))

@section('content')
<div class="container page-head">
    <div class="crumbs"><a href="{{ route('store.home') }}">{{ __('store.nav.home') }}</a> / {{ __('store.parts.crumb') }}</div>
    <h1>{{ __('store.parts.title') }}</h1>
</div>

<section style="padding-top:20px">
    <div class="container">
        <form method="GET" action="{{ route('store.parts') }}" class="filters">
            <input type="search" name="search" value="{{ request('search') }}" placeholder="{{ __('store.parts.search') }}">
            <select name="make" aria-label="{{ __('store.parts.all_brands') }}">
                <option value="">{{ __('store.parts.all_brands') }}</option>
                @foreach ($makes as $make)
                    <option value="{{ $make }}" @selected(request('make') === $make)>{{ $make }}</option>
                @endforeach
            </select>
            <select name="bike_model_id" aria-label="{{ __('store.parts.all_models') }}">
                <option value="">{{ __('store.parts.all_models') }}</option>
                @foreach ($bikeOptions as $bike)
                    <option value="{{ $bike->id }}" @selected((string) request('bike_model_id') === (string) $bike->id)>{{ $bike->full_name }}</option>
                @endforeach
            </select>
            <select name="category_id" aria-label="{{ __('store.parts.all_categories') }}">
                <option value="">{{ __('store.parts.all_categories') }}</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) request('category_id') === (string) $category->id)>{{ $category->display_name }}</option>
                @endforeach
            </select>
            <button class="btn btn-red" type="submit">{{ __('store.parts.apply') }}</button>
            @if (request()->hasAny(['search', 'make', 'bike_model_id', 'category_id']))
                <a href="{{ route('store.parts') }}" class="muted">{{ __('store.parts.clear') }}</a>
            @endif
        </form>

        @include('store._products')
    </div>
</section>
@endsection
