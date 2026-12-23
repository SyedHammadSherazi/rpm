<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\BikeModel;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function home(): View
    {
        return view('store.home', [
            'categories' => Category::withCount(['products as active_products_count' => fn (Builder $q) => $q->where('products.is_active', true)])
                ->orderBy('name')
                ->get(),
            'featured' => $this->activeProducts()->orderByDesc('products.created_at')->limit(5)->get(),
            'makes' => BikeModel::query()->select('make')->distinct()->orderBy('make')->pluck('make'),
            'bikeOptions' => BikeModel::orderBy('make')->orderBy('name')->get(),
        ]);
    }

    public function parts(Request $request): View
    {
        $products = $this->filter($request, $this->activeProducts())
            ->paginate(12)
            ->withQueryString();

        return view('store.parts', [
            'products' => $products,
            'categories' => Category::orderBy('name')->get(),
            'makes' => BikeModel::query()->select('make')->distinct()->orderBy('make')->pluck('make'),
            'bikeOptions' => BikeModel::orderBy('make')->orderBy('name')->get(),
        ]);
    }

    public function bikes(): View
    {
        $bikes = BikeModel::withCount(['products as active_products_count' => fn (Builder $q) => $q->where('products.is_active', true)])
            ->orderBy('make')
            ->orderBy('name')
            ->get()
            ->groupBy('make');

        return view('store.bikes', compact('bikes'));
    }

    public function bike(Request $request, BikeModel $bikeModel): View
    {
        $products = $this->filter($request, $this->activeProducts()->whereHas('bikeModels', fn (Builder $q) => $q->where('bike_models.id', $bikeModel->id)))
            ->paginate(12)
            ->withQueryString();

        return view('store.bike', [
            'bikeModel' => $bikeModel,
            'products' => $products,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    private function activeProducts(): Builder
    {
        return Product::query()
            ->where('products.is_active', true)
            ->with(['category', 'brand', 'bikeModels']);
    }

    private function filter(Request $request, Builder $query): Builder
    {
        return $query
            ->when($request->filled('search'), function (Builder $q) use ($request) {
                $term = '%'.$request->string('search').'%';
                $q->where(fn (Builder $inner) => $inner->where('products.name', 'like', $term)->orWhere('products.sku', 'like', $term));
            })
            ->when($request->filled('category_id'), fn (Builder $q) => $q->where('products.category_id', $request->integer('category_id')))
            ->when($request->filled('make'), fn (Builder $q) => $q->whereHas('bikeModels', fn (Builder $b) => $b->where('bike_models.make', $request->string('make'))))
            ->when($request->filled('bike_model_id'), fn (Builder $q) => $q->whereHas('bikeModels', fn (Builder $b) => $b->where('bike_models.id', $request->integer('bike_model_id'))))
            ->orderByDesc('products.created_at');
    }
}
