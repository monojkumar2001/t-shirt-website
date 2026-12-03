<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /** Donut/bar palette, cycled when there are more categories than colors. */
    private const CHART_COLORS = ['#22c55e', '#4f8cff', '#ef4444', '#f59e0b', '#8b5cf6', '#06b6d4', '#ec4899', '#84cc16'];

    public function __invoke(): View
    {
        $categories = Category::query()
            ->withCount('products')
            ->orderByDesc('products_count')
            ->orderBy('name')
            ->get();

        $totalCategorised = (int) $categories->sum('products_count');

        $categoryMix = $categories->map(fn (Category $category, int $i) => [
            'name' => $category->name,
            'count' => (int) $category->products_count,
            'percent' => $totalCategorised > 0
                ? round($category->products_count / $totalCategorised * 100, 1)
                : 0.0,
            'color' => self::CHART_COLORS[$i % count(self::CHART_COLORS)],
        ])->all();

        // Orders per month for the last 6 months (including the current one).
        $start = now()->startOfMonth()->subMonths(5);
        $ordersByMonth = Order::query()
            ->where('created_at', '>=', $start)
            ->get(['created_at'])
            ->groupBy(fn (Order $order) => $order->created_at->format('Y-m'));

        $monthlyOrders = collect(range(0, 5))->map(function (int $offset) use ($start, $ordersByMonth) {
            $month = $start->copy()->addMonths($offset);

            return [
                'label' => $month->format('M'),
                'count' => (int) ($ordersByMonth->get($month->format('Y-m'))?->count() ?? 0),
            ];
        })->all();

        $maxMonthly = max(1, collect($monthlyOrders)->max('count'));

        return view('admin.dashboard', [
            'productCount' => Product::query()->count(),
            'categoryCount' => $categories->count(),
            'categoryNames' => $categories->pluck('name')->implode(' · '),
            'vitrineCount' => Product::query()->where('show_in_vitrine', true)->count(),
            'activeCount' => Product::query()->where('is_active', true)->count(),
            'recentProducts' => Product::query()
                ->with('category')
                ->latest()
                ->limit(8)
                ->get(),
            'categoryMix' => $categoryMix,
            'monthlyOrders' => $monthlyOrders,
            'maxMonthly' => $maxMonthly,
            'totalOrders' => Order::query()->count(),
        ]);
    }
}
