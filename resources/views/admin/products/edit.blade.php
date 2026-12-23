@extends('admin.layout')

@section('title', 'Edit product')
@section('heading', 'Edit product')
@section('breadcrumb', 'Catalog / Products')

@section('content')
<div class="max-w-4xl">
    @include('admin.products._form', ['product' => $product])
</div>
@endsection
