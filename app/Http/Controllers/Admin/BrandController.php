<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BrandController extends Controller
{
    public function index(Request $request): View
    {
        $brands = Brand::query()
            ->withCount('products')
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->where('name', 'like', '%'.$request->string('search').'%');
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.brands.index', compact('brands'));
    }

    public function create(): View
    {
        return view('admin.brands.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $brand = Brand::create($request->validate($this->rules()));

        return redirect()->route('admin.brands.index')
            ->with('success', "Brand \"{$brand->name}\" was created.");
    }

    public function edit(Brand $brand): View
    {
        return view('admin.brands.edit', compact('brand'));
    }

    public function update(Request $request, Brand $brand): RedirectResponse
    {
        $brand->update($request->validate($this->rules($brand)));

        return redirect()->route('admin.brands.index')
            ->with('success', "Brand \"{$brand->name}\" was updated.");
    }

    public function destroy(Brand $brand): RedirectResponse
    {
        if ($brand->products()->exists()) {
            return back()->with('error', "\"{$brand->name}\" still has products. Move or delete them first.");
        }

        $name = $brand->name;
        $brand->delete();

        return redirect()->route('admin.brands.index')
            ->with('success', "Brand \"{$name}\" was deleted.");
    }

    private function rules(?Brand $brand = null): array
    {
        return [
            'name' => ['required', 'string', 'max:100', 'unique:brands,name'.($brand ? ','.$brand->id : '')],
            'description' => ['nullable', 'string', 'max:500'],
            'description_ur' => ['nullable', 'string', 'max:500'],
        ];
    }
}
