@extends('admin.layout')

@section('title', 'Bike Models')
@section('heading', 'Bike Models')
@section('breadcrumb', 'Catalog')

@section('content')
<div class="rounded-xl border border-slate-200 bg-white shadow-sm">
    <div class="flex flex-col gap-4 border-b border-slate-200 p-5 sm:flex-row sm:items-center sm:justify-between">
        <form method="GET" action="{{ route('admin.bike-models.index') }}" class="flex gap-2">
            <input type="search" name="search" value="{{ request('search') }}" placeholder="Search make or model..."
                   class="w-64 rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
            <button class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-medium text-white hover:bg-slate-900">Search</button>
            @if (request('search'))
                <a href="{{ route('admin.bike-models.index') }}" class="px-2 py-2 text-sm text-slate-500 hover:text-slate-800">Clear</a>
            @endif
        </form>
        <a href="{{ route('admin.bike-models.create') }}" class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
            + Add bike
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                <tr>
                    <th class="px-5 py-3">Make</th>
                    <th class="px-5 py-3">Model</th>
                    <th class="px-5 py-3 text-center">Engine</th>
                    <th class="px-5 py-3 text-center">Spare parts</th>
                    <th class="px-5 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($bikeModels as $bike)
                    <tr class="hover:bg-slate-50">
                        <td class="px-5 py-3 text-slate-600">{{ $bike->make }}</td>
                        <td class="px-5 py-3">
                            <a href="{{ route('admin.bike-models.show', $bike) }}" class="font-medium text-slate-900 hover:text-indigo-600">{{ $bike->name }}</a>
                        </td>
                        <td class="px-5 py-3 text-center text-slate-600">{{ $bike->engine_cc ? $bike->engine_cc.' cc' : '—' }}</td>
                        <td class="px-5 py-3 text-center">
                            <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-700">{{ $bike->products_count }}</span>
                        </td>
                        <td class="px-5 py-3">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('admin.bike-models.show', $bike) }}" class="rounded-md border border-slate-300 px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50">View parts</a>
                                <a href="{{ route('admin.bike-models.edit', $bike) }}" class="rounded-md border border-slate-300 px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50">Edit</a>
                                <form method="POST" action="{{ route('admin.bike-models.destroy', $bike) }}"
                                      onsubmit="return confirm('Delete {{ addslashes($bike->full_name) }}? Its links to spare parts will be removed.');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="rounded-md border border-red-200 px-3 py-1.5 text-xs font-medium text-red-600 hover:bg-red-50">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-5 py-10 text-center text-slate-500">
                            No bikes yet. <a href="{{ route('admin.bike-models.create') }}" class="font-medium text-indigo-600 hover:underline">Add the first one</a>.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($bikeModels->hasPages())
        <div class="border-t border-slate-200 px-5 py-4">{{ $bikeModels->links() }}</div>
    @endif
</div>
@endsection
