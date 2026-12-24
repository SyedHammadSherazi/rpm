<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(Request $request): View
    {
        $categories = Category::query()
            ->withCount('products')
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->where('name', 'like', '%'.$request->string('search').'%');
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.categories.index', compact('categories'));
    }

    public function create(): View
    {
        return view('admin.categories.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $category = Category::create($request->validate($this->rules()));

        return redirect()->route('admin.categories.index')
            ->with('success', "Category \"{$category->name}\" was created.");
    }

    public function edit(Category $category): View
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $category->update($request->validate($this->rules($category)));

        return redirect()->route('admin.categories.index')
            ->with('success', "Category \"{$category->name}\" was updated.");
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->products()->exists()) {
            return back()->with('error', "\"{$category->name}\" still has products. Move or delete them first.");
        }

        $name = $category->name;
        $category->delete();

        return redirect()->route('admin.categories.index')
            ->with('success', "Category \"{$name}\" was deleted.");
    }

    private function rules(?Category $category = null): array
    {
        return [
            'name' => ['required', 'string', 'max:100', 'unique:categories,name'.($category ? ','.$category->id : '')],
            'description' => ['nullable', 'string', 'max:500'],
            'name_ur' => ['nullable', 'string', 'max:100'],
            'description_ur' => ['nullable', 'string', 'max:500'],
        ];
    }
}
