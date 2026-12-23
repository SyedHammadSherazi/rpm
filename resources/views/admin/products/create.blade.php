@extends('admin.layout')

@section('title', 'New product')
@section('heading', 'New product')
@section('breadcrumb', 'Catalog / Products')

@section('content')
<div class="max-w-4xl">
    @include('admin.products._form')
</div>
@endsection
