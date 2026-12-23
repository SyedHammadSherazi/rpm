@extends('admin.layout')

@section('title', 'Edit bike')
@section('heading', 'Edit bike model')
@section('breadcrumb', 'Catalog / Bike Models')

@section('content')
<div class="max-w-3xl">
    @include('admin.bike-models._form', ['bikeModel' => $bikeModel])
</div>
@endsection
