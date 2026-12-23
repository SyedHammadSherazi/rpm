@extends('admin.layout')

@section('title', 'New category')
@section('heading', 'New category')
@section('breadcrumb', 'Catalog / Categories')

@section('content')
<div class="max-w-2xl">
    @include('admin.categories._form')
</div>
@endsection
