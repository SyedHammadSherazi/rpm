@php
    $isEdit = isset($brand);
@endphp

<form method="POST" action="{{ $isEdit ? route('admin.brands.update', $brand) : route('admin.brands.store') }}"
      class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm space-y-6">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div>
        <label for="name" class="block text-sm font-medium text-slate-700">Name <span class="text-red-500">*</span></label>
        <input id="name" name="name" type="text" value="{{ old('name', $brand->name ?? '') }}" required maxlength="100"
               class="mt-1 block w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
        @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="description" class="block text-sm font-medium text-slate-700">Description</label>
        <textarea id="description" name="description" rows="3" maxlength="500"
                  class="mt-1 block w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('description', $brand->description ?? '') }}</textarea>
        @error('description') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div class="rounded-lg border border-dashed border-slate-300 p-4">
        <p class="mb-3 text-sm font-semibold text-slate-700">Urdu version (اردو) <span class="font-normal text-slate-500">— shown when visitors pick Urdu. Leave empty to use English.</span></p>
        <div class="space-y-4">
            <div>
                <label for="description_ur" class="block text-sm font-medium text-slate-700">Description (اردو)</label>
                <textarea id="description_ur" name="description_ur" rows="3" maxlength="500" dir="rtl" class="mt-1 block w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('description_ur', $brand->description_ur ?? '') }}</textarea>
                @error('description_ur') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
        </div>
    </div>

    <div class="flex items-center justify-end gap-3 border-t border-slate-200 pt-5">
        <a href="{{ route('admin.brands.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Cancel</a>
        <button type="submit" class="rounded-lg bg-indigo-600 px-5 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
            {{ $isEdit ? 'Save changes' : 'Create brand' }}
        </button>
    </div>
</form>
