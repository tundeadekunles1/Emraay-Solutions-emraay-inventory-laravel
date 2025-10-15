<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class RevenueController extends Controller
{
    /**
     * Display revenue and profit dashboard
     */
    public function index()
    {
        $dateRange = request('date_range', 'today');
        $startDate = $this->getStartDate($dateRange);
        $endDate = Carbon::now();

        // Get revenue and profit data
        $revenueData = $this->getRevenueData($startDate, $endDate);
        $profitData = $this->getProfitData($startDate, $endDate);
        $topProducts = $this->getTopProducts($startDate, $endDate);
        $priceNegotiationData = $this->getPriceNegotiationData($startDate, $endDate);

        return view('revenue.index', compact(
            'revenueData', 
            'profitData', 
            'topProducts', 
            'priceNegotiationData',
            'dateRange'
        ));
    }

    /**
     * Get revenue data for the period
     */
    private function getRevenueData($startDate, $endDate)
    {
        $sales = Sale::whereBetween('sale_date', [$startDate, $endDate])
            ->where('status', 'completed')
            ->get();

        return [
            'total_revenue' => $sales->sum('total_amount'),
            'total_sales' => $sales->count(),
            'average_sale' => $sales->count() > 0 ? $sales->sum('total_amount') / $sales->count() : 0,
            'daily_revenue' => $this->getDailyRevenue($startDate, $endDate)
        ];
    }

    /**
     * Get profit data for the period
     */
    private function getProfitData($startDate, $endDate)
    {
        $saleItems = SaleItem::whereHas('sale', function($query) use ($startDate, $endDate) {
            $query->whereBetween('sale_date', [$startDate, $endDate])
                  ->where('status', 'completed');
        })->get();

        $totalRevenue = $saleItems->sum(function($item) {
            return $item->quantity * $item->unit_price;
        });

        $totalCost = $saleItems->sum(function($item) {
            return $item->quantity * $item->cost_price;
        });

        $totalProfit = $totalRevenue - $totalCost;
        $profitMargin = $totalCost > 0 ? (($totalProfit / $totalCost) * 100) : 0;

        return [
            'total_revenue' => $totalRevenue,
            'total_cost' => $totalCost,
            'total_profit' => $totalProfit,
            'profit_margin' => $profitMargin,
            'daily_profit' => $this->getDailyProfit($startDate, $endDate)
        ];
    }

    /**
     * Get top products by profit
     */
    private function getTopProducts($startDate, $endDate)
    {
        return SaleItem::whereHas('sale', function($query) use ($startDate, $endDate) {
            $query->whereBetween('sale_date', [$startDate, $endDate])
                  ->where('status', 'completed');
        })
        ->select('product_name', 'product_sku')
        ->selectRaw('SUM(quantity * unit_price) as total_revenue')
        ->selectRaw('SUM(quantity * cost_price) as total_cost')
        ->selectRaw('SUM(quantity * (unit_price - cost_price)) as total_profit')
        ->selectRaw('AVG(unit_price - cost_price) as avg_profit_per_unit')
        ->selectRaw('AVG(profit_margin) as avg_profit_margin')
        ->selectRaw('SUM(quantity) as total_quantity')
        ->groupBy('product_name', 'product_sku')
        ->orderBy('total_profit', 'desc')
        ->limit(10)
        ->get();
    }

    /**
     * Get price negotiation data
     */
    private function getPriceNegotiationData($startDate, $endDate)
    {
        $saleItems = SaleItem::whereHas('sale', function($query) use ($startDate, $endDate) {
            $query->whereBetween('sale_date', [$startDate, $endDate])
                  ->where('status', 'completed');
        })->get();

        $totalItems = $saleItems->count();
        $itemsSoldAtSuggested = $saleItems->where('unit_price', '=', DB::raw('suggested_price'))->count();
        $itemsSoldAboveSuggested = $saleItems->where('unit_price', '>', DB::raw('suggested_price'))->count();
        $itemsSoldBelowSuggested = $saleItems->where('unit_price', '<', DB::raw('suggested_price'))->count();

        $avgPriceDifference = $saleItems->avg(function($item) {
            return $item->unit_price - $item->suggested_price;
        });

        return [
            'total_items' => $totalItems,
            'sold_at_suggested' => $itemsSoldAtSuggested,
            'sold_above_suggested' => $itemsSoldAboveSuggested,
            'sold_below_suggested' => $itemsSoldBelowSuggested,
            'avg_price_difference' => $avgPriceDifference,
            'negotiation_rate' => $totalItems > 0 ? (($itemsSoldAboveSuggested + $itemsSoldBelowSuggested) / $totalItems) * 100 : 0
        ];
    }

    /**
     * Get daily revenue data for charts
     */
    private function getDailyRevenue($startDate, $endDate)
    {
        return Sale::whereBetween('sale_date', [$startDate, $endDate])
            ->where('status', 'completed')
            ->selectRaw('DATE(sale_date) as date')
            ->selectRaw('SUM(total_amount) as revenue')
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->pluck('revenue', 'date');
    }

    /**
     * Get daily profit data for charts
     */
    private function getDailyProfit($startDate, $endDate)
    {
        return SaleItem::whereHas('sale', function($query) use ($startDate, $endDate) {
            $query->whereBetween('sale_date', [$startDate, $endDate])
                  ->where('status', 'completed');
        })
        ->selectRaw('DATE(sales.sale_date) as date')
        ->selectRaw('SUM(quantity * (unit_price - cost_price)) as profit')
        ->join('sales', 'sale_items.sale_id', '=', 'sales.id')
        ->groupBy('date')
        ->orderBy('date')
        ->get()
        ->pluck('profit', 'date');
    }

    /**
     * Get start date based on date range
     */
    private function getStartDate($dateRange)
    {
        switch ($dateRange) {
            case 'today':
                return Carbon::today();
            case 'yesterday':
                return Carbon::yesterday();
            case 'this_week':
                return Carbon::now()->startOfWeek();
            case 'last_week':
                return Carbon::now()->subWeek()->startOfWeek();
            case 'this_month':
                return Carbon::now()->startOfMonth();
            case 'last_month':
                return Carbon::now()->subMonth()->startOfMonth();
            case 'this_year':
                return Carbon::now()->startOfYear();
            case 'last_year':
                return Carbon::now()->subYear()->startOfYear();
            default:
                return Carbon::today();
        }
    }

    /**
     * Export revenue and profit data
     */
    public function export(Request $request)
    {
        $dateRange = $request->get('date_range', 'today');
        $startDate = $this->getStartDate($dateRange);
        $endDate = Carbon::now();

        $revenueData = $this->getRevenueData($startDate, $endDate);
        $profitData = $this->getProfitData($startDate, $endDate);
        $topProducts = $this->getTopProducts($startDate, $endDate);

        // This would integrate with Laravel Excel
        // For now, return JSON response
        return response()->json([
            'revenue' => $revenueData,
            'profit' => $profitData,
            'top_products' => $topProducts,
            'period' => $startDate->format('Y-m-d') . ' to ' . $endDate->format('Y-m-d')
        ]);
    }
}