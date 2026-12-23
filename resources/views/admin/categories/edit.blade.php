@extends('admin.layout')

@section('title', 'Edit category')
@section('heading', 'Edit category')
@section('breadcrumb', 'Catalog / Categories')

@section('content')
<div class="max-w-2xl">
    @include('admin.categories._form', ['category' => $category])
</div>
@endsection
