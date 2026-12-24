@extends('store.layout')

@section('title', __('store.bike.title', ['name' => $bikeModel->full_name]))

@section('content')
<div class="container page-head">
    <div class="crumbs"><a href="{{ route('store.home') }}">{{ __('store.nav.home') }}</a> / <a href="{{ route('store.bikes') }}">{{ __('store.bike.crumb') }}</a> / {{ $bikeModel->make }} / {{ $bikeModel->name }}</div>
    <div class="eyebrow">{{ $bikeModel->make }}</div>
    <h1>{{ __('store.bike.title', ['name' => $bikeModel->name]) }}</h1>
    <p class="muted" style="margin-top:6px">
        {{ $bikeModel->engine_cc ? __('store.bikes.cc', ['cc' => $bikeModel->engine_cc]) : __('store.bikes.engine_unknown') }}
        @if ($bikeModel->display_description) · {{ $bikeModel->display_description }} @endif
    </p>
</div>

<section style="padding-top:24px">
    <div class="container">
        @include('store._filters', ['action' => route('store.bike', $bikeModel)])
        @include('store._products')
    </div>
</section>
@endsection
