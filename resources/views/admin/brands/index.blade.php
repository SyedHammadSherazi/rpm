@extends('admin.layout')

@section('title', 'Brands')
@section('heading', 'Brands')
@section('breadcrumb', 'Catalog')

@section('content')
<div class="rounded-xl border border-slate-200 bg-white shadow-sm">
    <div class="flex flex-col gap-4 border-b border-slate-200 p-5 sm:flex-row sm:items-center sm:justify-between">
        <form method="GET" action="{{ route('admin.brands.index') }}" class="flex gap-2">
            <input type="search" name="search" value="{{ request('search') }}" placeholder="Search brands..."
                   class="w-64 rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
            <button class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-medium text-white hover:bg-slate-900">Search</button>
            @if (request('search'))
                <a href="{{ route('admin.brands.index') }}" class="px-2 py-2 text-sm text-slate-500 hover:text-slate-800">Clear</a>
            @endif
        </form>
        <a href="{{ route('admin.brands.create') }}" class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
            + New brand
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                <tr>
                    <th class="px-5 py-3">Name</th>
                    <th class="px-5 py-3">Description</th>
                    <th class="px-5 py-3 text-center">Products</th>
                    <th class="px-5 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($brands as $brand)
                    <tr class="hover:bg-slate-50">
                        <td class="px-5 py-3 font-medium text-slate-900">{{ $brand->name }}</td>
                        <td class="px-5 py-3 text-slate-600">{{ \Illuminate\Support\Str::limit($brand->description, 60) ?: '—' }}</td>
                        <td class="px-5 py-3 text-center">
                            <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-700">{{ $brand->products_count }}</span>
                        </td>
                        <td class="px-5 py-3">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('admin.brands.edit', $brand) }}" class="rounded-md border border-slate-300 px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50">Edit</a>
                                <form method="POST" action="{{ route('admin.brands.destroy', $brand) }}"
                                      onsubmit="return confirm('Delete brand {{ addslashes($brand->name) }}? This cannot be undone.');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="rounded-md border border-red-200 px-3 py-1.5 text-xs font-medium text-red-600 hover:bg-red-50">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-5 py-10 text-center text-slate-500">
                            No brands found. <a href="{{ route('admin.brands.create') }}" class="font-medium text-indigo-600 hover:underline">Create one</a>.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($brands->hasPages())
        <div class="border-t border-slate-200 px-5 py-4">{{ $brands->links() }}</div>
    @endif
</div>
@endsection
