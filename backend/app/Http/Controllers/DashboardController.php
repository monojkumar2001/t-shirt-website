<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'productCount' => Product::query()->count(),
            'categoryCount' => Category::query()->count(),
            'vitrineCount' => Product::query()->where('show_in_vitrine', true)->count(),
            'activeCount' => Product::query()->where('is_active', true)->count(),
            'recentProducts' => Product::query()
                ->with('category')
                ->latest()
                ->limit(8)
                ->get(),
        ]);
    }
}
