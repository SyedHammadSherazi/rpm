@extends('admin.layout')

@section('title', 'Add bike')
@section('heading', 'Add bike model')
@section('breadcrumb', 'Catalog / Bike Models')

@section('content')
<div class="max-w-3xl">
    @include('admin.bike-models._form')
</div>
@endsection
