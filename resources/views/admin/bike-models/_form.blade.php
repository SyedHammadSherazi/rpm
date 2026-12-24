@php
    $isEdit = isset($bikeModel);
    $inputClass = 'mt-1 block w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500';
    $labelClass = 'block text-sm font-medium text-slate-700';
    $errorClass = 'mt-1 text-sm text-red-600';
@endphp

<form method="POST" action="{{ $isEdit ? route('admin.bike-models.update', $bikeModel) : route('admin.bike-models.store') }}"
      class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm space-y-6">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
        <div>
            <label for="make" class="{{ $labelClass }}">Make (brand) <span class="text-red-500">*</span></label>
            <input id="make" name="make" type="text" value="{{ old('make', $bikeModel->make ?? '') }}" required maxlength="50"
                   placeholder="e.g. Honda, Yamaha, Suzuki" class="{{ $inputClass }}">
            @error('make') <p class="{{ $errorClass }}">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="name" class="{{ $labelClass }}">Model name <span class="text-red-500">*</span></label>
            <input id="name" name="name" type="text" value="{{ old('name', $bikeModel->name ?? '') }}" required maxlength="100"
                   placeholder="e.g. CG 125, CD 70" class="{{ $inputClass }}">
            @error('name') <p class="{{ $errorClass }}">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="engine_cc" class="{{ $labelClass }}">Engine (cc)</label>
            <input id="engine_cc" name="engine_cc" type="number" min="50" max="2000" value="{{ old('engine_cc', $bikeModel->engine_cc ?? '') }}" class="{{ $inputClass }}">
            @error('engine_cc') <p class="{{ $errorClass }}">{{ $message }}</p> @enderror
        </div>

        <div class="md:col-span-2">
            <label for="description" class="{{ $labelClass }}">Description</label>
            <textarea id="description" name="description" rows="3" maxlength="500" class="{{ $inputClass }}">{{ old('description', $bikeModel->description ?? '') }}</textarea>
            @error('description') <p class="{{ $errorClass }}">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="rounded-lg border border-dashed border-slate-300 p-4">
        <p class="mb-3 text-sm font-semibold text-slate-700">Urdu version (اردو) <span class="font-normal text-slate-500">— shown when visitors pick Urdu. Leave empty to use English.</span></p>
        <div class="space-y-4">
            <div>
                <label for="description_ur" class="block text-sm font-medium text-slate-700">Description (اردو)</label>
                <textarea id="description_ur" name="description_ur" rows="3" maxlength="500" dir="rtl" class="mt-1 block w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('description_ur', $bikeModel->description_ur ?? '') }}</textarea>
                @error('description_ur') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
        </div>
    </div>

    <div class="flex items-center justify-end gap-3 border-t border-slate-200 pt-5">
        <a href="{{ route('admin.bike-models.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Cancel</a>
        <button type="submit" class="rounded-lg bg-indigo-600 px-5 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
            {{ $isEdit ? 'Save changes' : 'Add bike' }}
        </button>
    </div>
</form>
