@extends('store.layout')

@section('title', $bikeModel->full_name.' spare parts')

@section('content')
<div class="container page-head">
    <div class="crumbs"><a href="{{ route('store.home') }}">Home</a> / <a href="{{ route('store.bikes') }}">Shop by bike</a> / {{ $bikeModel->make }} / {{ $bikeModel->name }}</div>
    <div class="eyebrow">{{ $bikeModel->make }}</div>
    <h1>{{ $bikeModel->name }} spare parts</h1>
    <p class="muted" style="margin-top:6px">
        {{ $bikeModel->engine_cc ? $bikeModel->engine_cc.' cc' : 'Engine not specified' }}
        @if ($bikeModel->description) · {{ $bikeModel->description }} @endif
    </p>
</div>

<section style="padding-top:24px">
    <div class="container">
        @include('store._filters', ['action' => route('store.bike', $bikeModel)])
        @include('store._products')
    </div>
</section>
@endsection
