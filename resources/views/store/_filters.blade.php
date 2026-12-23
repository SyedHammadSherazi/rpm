<form method="GET" action="{{ $action }}" class="filters">
    <input type="search" name="search" value="{{ request('search') }}" placeholder="Search part name or SKU...">
    <select name="category_id">
        <option value="">All categories</option>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}" @selected((string) request('category_id') === (string) $category->id)>{{ $category->name }}</option>
        @endforeach
    </select>
    <button class="btn btn-primary" type="submit">Apply</button>
    @if (request()->hasAny(['search', 'category_id']))
        <a href="{{ $action }}" class="muted">Clear</a>
    @endif
</form>
