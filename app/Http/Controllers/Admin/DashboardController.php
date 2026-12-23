<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'productCount' => Product::count(),
            'activeProductCount' => Product::where('is_active', true)->count(),
            'categoryCount' => Category::count(),
            'brandCount' => Brand::count(),
            'lowStockCount' => Product::where('stock_quantity', '<=', Product::LOW_STOCK_THRESHOLD)->count(),
            'inventoryValue' => Product::query()
                ->select(DB::raw('COALESCE(SUM(COALESCE(sale_price, price) * stock_quantity), 0) as total'))
                ->value('total'),
            'lowStockProducts' => Product::with('category')
                ->where('stock_quantity', '<=', Product::LOW_STOCK_THRESHOLD)
                ->orderBy('stock_quantity')
                ->limit(5)
                ->get(),
            'latestProducts' => Product::with(['category', 'brand'])
                ->latest()
                ->limit(5)
                ->get(),
        ]);
    }
}
