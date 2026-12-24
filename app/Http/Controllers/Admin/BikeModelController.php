<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BikeModel;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BikeModelController extends Controller
{
    public function index(Request $request): View
    {
        $bikeModels = BikeModel::query()
            ->withCount('products')
            ->when($request->filled('search'), function ($query) use ($request) {
                $term = '%'.$request->string('search').'%';
                $query->where(fn ($q) => $q->where('make', 'like', $term)->orWhere('name', 'like', $term));
            })
            ->orderBy('make')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.bike-models.index', compact('bikeModels'));
    }

    public function create(): View
    {
        return view('admin.bike-models.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $bikeModel = BikeModel::create($request->validate($this->rules($request)));

        return redirect()->route('admin.bike-models.show', $bikeModel)
            ->with('success', "Bike \"{$bikeModel->full_name}\" was added.");
    }

    public function show(BikeModel $bikeModel): View
    {
        $products = $bikeModel->products()
            ->with(['category', 'brand'])
            ->orderBy('products.name')
            ->get();

        return view('admin.bike-models.show', compact('bikeModel', 'products'));
    }

    public function edit(BikeModel $bikeModel): View
    {
        return view('admin.bike-models.edit', compact('bikeModel'));
    }

    public function update(Request $request, BikeModel $bikeModel): RedirectResponse
    {
        $bikeModel->update($request->validate($this->rules($request, $bikeModel)));

        return redirect()->route('admin.bike-models.show', $bikeModel)
            ->with('success', "Bike \"{$bikeModel->full_name}\" was updated.");
    }

    public function destroy(BikeModel $bikeModel): RedirectResponse
    {
        $name = $bikeModel->full_name;
        $bikeModel->delete();

        return redirect()->route('admin.bike-models.index')
            ->with('success', "Bike \"{$name}\" was deleted.");
    }

    private function rules(Request $request, ?BikeModel $bikeModel = null): array
    {
        $uniqueName = Rule::unique('bike_models', 'name')
            ->where(fn ($query) => $query->where('make', $request->input('make')));

        if ($bikeModel) {
            $uniqueName->ignore($bikeModel->id);
        }

        return [
            'make' => ['required', 'string', 'max:50'],
            'name' => ['required', 'string', 'max:100', $uniqueName],
            'engine_cc' => ['nullable', 'integer', 'min:50', 'max:2000'],
            'description' => ['nullable', 'string', 'max:500'],
            'description_ur' => ['nullable', 'string', 'max:500'],
        ];
    }
}
