@extends('admin.layout')

@section('title', 'Edit brand')
@section('heading', 'Edit brand')
@section('breadcrumb', 'Catalog / Brands')

@section('content')
<div class="max-w-2xl">
    @include('admin.brands._form', ['brand' => $brand])
</div>
@endsection
