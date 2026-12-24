<form method="GET" action="{{ $action }}" class="filters">
    <input type="search" name="search" value="{{ request('search') }}" placeholder="{{ __('store.parts.search') }}">
    <select name="category_id" aria-label="{{ __('store.parts.all_categories') }}">
        <option value="">{{ __('store.parts.all_categories') }}</option>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}" @selected((string) request('category_id') === (string) $category->id)>{{ $category->display_name }}</option>
        @endforeach
    </select>
    <button class="btn btn-red" type="submit">{{ __('store.parts.apply') }}</button>
    @if (request()->hasAny(['search', 'category_id']))
        <a href="{{ $action }}" class="muted">{{ __('store.parts.clear') }}</a>
    @endif
</form>
