@extends('admin.layout')

@section('title', 'New brand')
@section('heading', 'New brand')
@section('breadcrumb', 'Catalog / Brands')

@section('content')
<div class="max-w-2xl">
    @include('admin.brands._form')
</div>
@endsection
