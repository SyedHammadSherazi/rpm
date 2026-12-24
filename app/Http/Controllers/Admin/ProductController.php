<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BikeModel;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $products = Product::query()
            ->with(['category', 'brand'])
            ->when($request->filled('search'), function ($query) use ($request) {
                $term = '%'.$request->string('search').'%';
                $query->where(fn ($q) => $q->where('name', 'like', $term)->orWhere('sku', 'like', $term));
            })
            ->when($request->filled('category_id'), fn ($query) => $query->where('category_id', $request->integer('category_id')))
            ->when($request->filled('status'), fn ($query) => $query->where('is_active', $request->string('status') === 'active'))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function create(): View
    {
        return view('admin.products.create', $this->formData());
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules($request));
        $bikeIds = $data['bike_model_ids'] ?? [];
        unset($data['bike_model_ids']);
        $data['is_active'] = $request->boolean('is_active');

        $product = Product::create($data);
        $product->bikeModels()->sync($bikeIds);

        return redirect()->route('admin.products.show', $product)
            ->with('success', "Product \"{$product->name}\" was created.");
    }

    public function show(Product $product): View
    {
        $product->load(['category', 'brand', 'bikeModels']);

        return view('admin.products.show', compact('product'));
    }

    public function edit(Product $product): View
    {
        $product->load('bikeModels');

        return view('admin.products.edit', array_merge(['product' => $product], $this->formData()));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $data = $request->validate($this->rules($request, $product));
        $bikeIds = $data['bike_model_ids'] ?? [];
        unset($data['bike_model_ids']);
        $data['is_active'] = $request->boolean('is_active');

        $product->update($data);
        $product->bikeModels()->sync($bikeIds);

        return redirect()->route('admin.products.show', $product)
            ->with('success', "Product \"{$product->name}\" was updated.");
    }

    public function destroy(Product $product): RedirectResponse
    {
        $name = $product->name;
        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', "Product \"{$name}\" was deleted.");
    }

    private function formData(): array
    {
        return [
            'categories' => Category::orderBy('name')->get(),
            'brands' => Brand::orderBy('name')->get(),
            'bikeModels' => BikeModel::orderBy('make')->orderBy('name')->get(),
        ];
    }

    private function rules(Request $request, ?Product $product = null): array
    {
        return [
            'category_id' => ['required', 'exists:categories,id'],
            'brand_id' => ['nullable', 'exists:brands,id'],
            'sku' => ['required', 'string', 'max:64', 'unique:products,sku'.($product ? ','.$product->id : '')],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'name_ur' => ['nullable', 'string', 'max:255'],
            'description_ur' => ['nullable', 'string', 'max:2000'],
            'bike_model_ids' => ['nullable', 'array'],
            'bike_model_ids.*' => ['integer', 'exists:bike_models,id'],
            'price' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
            'sale_price' => ['nullable', 'numeric', 'min:0', 'lt:price'],
            'stock_quantity' => ['required', 'integer', 'min:0', 'max:1000000'],
        ];
    }
}
