<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Sale;
use App\Models\Customer;
use App\Models\Category;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Get current date ranges
        $now = Carbon::now();
        $startOfWeek = $now->copy()->startOfWeek();
        $endOfWeek = $now->copy()->endOfWeek();
        $startOfMonth = $now->copy()->startOfMonth();
        $endOfMonth = $now->copy()->endOfMonth();

        // Battery Store statistics
        $stats = [
            'totalProducts' => Product::active()->count(), // Should be 13 battery products
            'totalSales' => Sale::completed()
                ->whereDate('sale_date', $now->toDateString())
                ->count(),
            'totalOrders' => Sale::completed()->count(),
            'lowStockItems' => Product::lowStock()->count(),
            'weeklyRevenue' => Sale::completed()
                ->whereBetween('sale_date', [$startOfWeek, $endOfWeek])
                ->sum('total_amount'),
            'monthlyRevenue' => Sale::completed()
                ->whereBetween('sale_date', [$startOfMonth, $endOfMonth])
                ->sum('total_amount'),
            'averageDailyRevenue' => Sale::completed()
                ->whereBetween('sale_date', [$startOfMonth, $endOfMonth])
                ->sum('total_amount') / $now->daysInMonth,
        ];

        // Recent sales
        $recentSales = Sale::with(['customer', 'items'])
            ->latest('sale_date')
            ->take(5)
            ->get();

        // Low stock products
        $lowStockProducts = Product::with('category')
            ->lowStock()
            ->take(5)
            ->get();

        // Top selling categories
        $topCategories = Category::withCount(['products as product_count'])
            ->orderBy('product_count', 'desc')
            ->take(5)
            ->get();

        return view('dashboard', compact('stats', 'recentSales', 'lowStockProducts', 'topCategories'));
    }
}
