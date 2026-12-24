@php
    $isEdit = isset($product);
    $inputClass = 'mt-1 block w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500';
    $labelClass = 'block text-sm font-medium text-slate-700';
    $errorClass = 'mt-1 text-sm text-red-600';
@endphp

<form method="POST" action="{{ $isEdit ? route('admin.products.update', $product) : route('admin.products.store') }}"
      class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm space-y-8">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    {{-- General --}}
    <section class="space-y-5">
        <h2 class="text-base font-semibold text-slate-900">General information</h2>

        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
            <div class="md:col-span-2">
                <label for="name" class="{{ $labelClass }}">Product name <span class="text-red-500">*</span></label>
                <input id="name" name="name" type="text" value="{{ old('name', $product->name ?? '') }}" required maxlength="255" class="{{ $inputClass }}">
                @error('name') <p class="{{ $errorClass }}">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="sku" class="{{ $labelClass }}">SKU <span class="text-red-500">*</span></label>
                <input id="sku" name="sku" type="text" value="{{ old('sku', $product->sku ?? '') }}" required maxlength="64" class="{{ $inputClass }} font-mono">
                @error('sku') <p class="{{ $errorClass }}">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="category_id" class="{{ $labelClass }}">Category <span class="text-red-500">*</span></label>
                <select id="category_id" name="category_id" required class="{{ $inputClass }}">
                    <option value="">Select a category</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) old('category_id', $product->category_id ?? '') === (string) $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
                @error('category_id') <p class="{{ $errorClass }}">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="brand_id" class="{{ $labelClass }}">Brand</label>
                <select id="brand_id" name="brand_id" class="{{ $inputClass }}">
                    <option value="">No brand</option>
                    @foreach ($brands as $brand)
                        <option value="{{ $brand->id }}" @selected((string) old('brand_id', $product->brand_id ?? '') === (string) $brand->id)>{{ $brand->name }}</option>
                    @endforeach
                </select>
                @error('brand_id') <p class="{{ $errorClass }}">{{ $message }}</p> @enderror
            </div>

            <div class="md:col-span-2">
                <label class="{{ $labelClass }}">Fits these bikes</label>
                <p class="mt-1 text-xs text-slate-500">Tick every bike this part is compatible with. Manage the bike list under Bike Models.</p>
                @php $selectedBikes = collect(old('bike_model_ids', isset($product) ? $product->bikeModels->pluck('id')->all() : []))->map(fn ($id) => (int) $id)->all(); @endphp
                @if ($bikeModels->isEmpty())
                    <p class="mt-3 rounded-lg border border-dashed border-slate-300 p-4 text-sm text-slate-500">
                        No bikes added yet. <a href="{{ route('admin.bike-models.create') }}" class="font-medium text-indigo-600 hover:underline">Add a bike first</a>.
                    </p>
                @else
                    <div class="mt-3 grid grid-cols-1 gap-4 rounded-lg border border-slate-200 bg-slate-50 p-4 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($bikeModels->groupBy('make') as $make => $models)
                            <div>
                                <p class="mb-2 text-xs font-semibold uppercase tracking-wide text-slate-500">{{ $make }}</p>
                                <div class="space-y-2">
                                    @foreach ($models as $bike)
                                        <label class="flex items-center gap-2 text-sm text-slate-700">
                                            <input type="checkbox" name="bike_model_ids[]" value="{{ $bike->id }}"
                                                   class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500"
                                                   @checked(in_array($bike->id, $selectedBikes, true))>
                                            {{ $bike->name }}{{ $bike->engine_cc ? ' ('.$bike->engine_cc.' cc)' : '' }}
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
                @error('bike_model_ids') <p class="{{ $errorClass }}">{{ $message }}</p> @enderror
                @error('bike_model_ids.*') <p class="{{ $errorClass }}">{{ $message }}</p> @enderror
            </div>

            <div class="md:col-span-2">
                <label for="description" class="{{ $labelClass }}">Description</label>
                <textarea id="description" name="description" rows="4" maxlength="2000" class="{{ $inputClass }}">{{ old('description', $product->description ?? '') }}</textarea>
                @error('description') <p class="{{ $errorClass }}">{{ $message }}</p> @enderror
            </div>
        </div>
    </section>

    {{-- Pricing & stock --}}
    <section class="space-y-5 border-t border-slate-200 pt-8">
        <h2 class="text-base font-semibold text-slate-900">Pricing &amp; stock</h2>

        <div class="grid grid-cols-1 gap-5 md:grid-cols-3">
            <div>
                <label for="price" class="{{ $labelClass }}">Price (Rs.) <span class="text-red-500">*</span></label>
                <input id="price" name="price" type="number" step="0.01" min="0" required value="{{ old('price', $product->price ?? '') }}" class="{{ $inputClass }}">
                @error('price') <p class="{{ $errorClass }}">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="sale_price" class="{{ $labelClass }}">Sale price (Rs.)</label>
                <input id="sale_price" name="sale_price" type="number" step="0.01" min="0" value="{{ old('sale_price', $product->sale_price ?? '') }}" class="{{ $inputClass }}">
                <p class="mt-1 text-xs text-slate-500">Must be lower than the regular price.</p>
                @error('sale_price') <p class="{{ $errorClass }}">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="stock_quantity" class="{{ $labelClass }}">Stock quantity <span class="text-red-500">*</span></label>
                <input id="stock_quantity" name="stock_quantity" type="number" min="0" required value="{{ old('stock_quantity', $product->stock_quantity ?? 0) }}" class="{{ $inputClass }}">
                @error('stock_quantity') <p class="{{ $errorClass }}">{{ $message }}</p> @enderror
            </div>
        </div>

        <label class="flex items-center gap-3">
            <input type="checkbox" name="is_active" value="1" class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500"
                   @checked(old('is_active', $product->is_active ?? true))>
            <span class="text-sm font-medium text-slate-700">Active (visible in the store)</span>
        </label>
    </section>

    <div class="rounded-lg border border-dashed border-slate-300 p-4">
        <p class="mb-3 text-sm font-semibold text-slate-700">Urdu version (اردو) <span class="font-normal text-slate-500">— shown when visitors pick Urdu. Leave empty to use English.</span></p>
        <div class="space-y-4">
            <div>
                <label for="name_ur" class="block text-sm font-medium text-slate-700">Product name (اردو)</label>
                <input id="name_ur" name="name_ur" type="text" maxlength="255" value="{{ old('name_ur', $product->name_ur ?? '') }}" dir="rtl" class="mt-1 block w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                @error('name_ur') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="description_ur" class="block text-sm font-medium text-slate-700">Description (اردو)</label>
                <textarea id="description_ur" name="description_ur" rows="3" maxlength="2000" dir="rtl" class="mt-1 block w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('description_ur', $product->description_ur ?? '') }}</textarea>
                @error('description_ur') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
        </div>
    </div>

    <div class="flex items-center justify-end gap-3 border-t border-slate-200 pt-6">
        <a href="{{ $isEdit ? route('admin.products.show', $product) : route('admin.products.index') }}"
           class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Cancel</a>
        <button type="submit" class="rounded-lg bg-indigo-600 px-5 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
            {{ $isEdit ? 'Save changes' : 'Create product' }}
        </button>
    </div>
</form>
