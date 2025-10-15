@extends('layouts.app')

@section('title', 'Dashboard - Inventory Pro')

@section('page-title', 'Dashboard')
@section('page-description', 'Quick access to your most common tasks and business overview')

@section('content')
<div class="space-y-6">
    <!-- Quick Actions - Primary Focus -->
    <div class="bg-gradient-to-r from-blue-600 to-blue-700 rounded-lg shadow-lg p-4 sm:p-6 lg:p-8 text-white">
        <div class="text-center mb-6 sm:mb-8">
            <h2 class="text-2xl sm:text-3xl font-bold mb-2">What would you like to do?</h2>
            <p class="text-blue-100 text-sm sm:text-base">Quick access to your most common tasks</p>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
            <!-- Record Sale -->
            <a href="{{ route('pos') }}" class="group bg-white bg-opacity-10 hover:bg-opacity-20 active:bg-opacity-25 rounded-xl p-4 sm:p-6 text-center transition-all duration-300 transform hover:scale-105 active:scale-95 min-h-[120px] flex flex-col justify-center">
                <div class="w-12 h-12 sm:w-16 sm:h-16 mx-auto mb-3 sm:mb-4 bg-white bg-opacity-20 rounded-full flex items-center justify-center group-hover:bg-opacity-30 transition-all">
                    <i class="fas fa-cash-register text-xl sm:text-2xl text-white"></i>
                </div>
                <h3 class="text-base sm:text-lg font-semibold mb-1 sm:mb-2">Record Sale</h3>
                <p class="text-xs sm:text-sm text-blue-100">Start a new sale transaction</p>
            </a>
            
            <!-- Add Inventory -->
            <a href="{{ route('products.create') }}" class="group bg-white bg-opacity-10 hover:bg-opacity-20 active:bg-opacity-25 rounded-xl p-4 sm:p-6 text-center transition-all duration-300 transform hover:scale-105 active:scale-95 min-h-[120px] flex flex-col justify-center">
                <div class="w-12 h-12 sm:w-16 sm:h-16 mx-auto mb-3 sm:mb-4 bg-white bg-opacity-20 rounded-full flex items-center justify-center group-hover:bg-opacity-30 transition-all">
                    <i class="fas fa-boxes text-xl sm:text-2xl text-white"></i>
                </div>
                <h3 class="text-base sm:text-lg font-semibold mb-1 sm:mb-2">Add Inventory</h3>
                <p class="text-xs sm:text-sm text-blue-100">Add new products to stock</p>
            </a>
            
            
        </div>
    </div>

    <!-- Battery Store Stats -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
        <div class="bg-white rounded-lg shadow p-3 sm:p-4 text-center">
            <div class="text-xl sm:text-2xl font-bold text-blue-600">{{ number_format($stats['totalProducts']) }}</div>
            <div class="text-xs sm:text-sm text-gray-600">Battery Types</div>
        </div>
        <div class="bg-white rounded-lg shadow p-3 sm:p-4 text-center">
            <div class="text-xl sm:text-2xl font-bold text-green-600">{{ number_format($stats['totalSales']) }}</div>
            <div class="text-xs sm:text-sm text-gray-600">Sales Today</div>
        </div>
        <div class="bg-white rounded-lg shadow p-3 sm:p-4 text-center">
            <div class="text-xl sm:text-2xl font-bold text-yellow-600">{{ number_format($stats['totalOrders']) }}</div>
            <div class="text-xs sm:text-sm text-gray-600">Total Sales</div>
        </div>
        <div class="bg-white rounded-lg shadow p-3 sm:p-4 text-center">
            <div class="text-xl sm:text-2xl font-bold text-red-600">{{ number_format($stats['lowStockItems']) }}</div>
            <div class="text-xs sm:text-sm text-gray-600">Low Stock</div>
        </div>
    </div>

    <!-- Revenue Overview - Simplified -->
    <div class="bg-white rounded-lg shadow p-4 sm:p-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-4 space-y-2 sm:space-y-0">
            <h3 class="text-base sm:text-lg font-semibold text-gray-800">Revenue Overview</h3>
            <div class="flex space-x-1">
                <button id="revenue-week" 
                        class="px-3 py-1 text-xs sm:text-sm rounded-md bg-blue-600 text-white hover:bg-blue-700 transition-colors">
                    Week
                </button>
                <button id="revenue-month" 
                        class="px-3 py-1 text-xs sm:text-sm rounded-md bg-gray-200 text-gray-700 hover:bg-gray-300 transition-colors">
                    Month
                </button>
            </div>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 sm:gap-6">
            <div class="text-center">
                <p class="text-sm text-gray-600">Weekly Revenue</p>
                <p class="text-2xl font-bold text-gray-900" id="weekly-revenue">₦{{ number_format($stats['weeklyRevenue']) }}</p>
                <p class="text-xs text-green-600" id="weekly-change">+8.2% from last week</p>
            </div>
            
            <div class="text-center">
                <p class="text-sm text-gray-600">Monthly Revenue</p>
                <p class="text-2xl font-bold text-gray-900" id="monthly-revenue">₦{{ number_format($stats['monthlyRevenue']) }}</p>
                <p class="text-xs text-green-600" id="monthly-change">+12.5% from last month</p>
            </div>
            
            <div class="text-center">
                <p class="text-sm text-gray-600">Average Daily</p>
                <p class="text-2xl font-bold text-gray-900" id="daily-avg">₦{{ number_format($stats['averageDailyRevenue']) }}</p>
                <p class="text-xs text-blue-600">Revenue per day</p>
            </div>
        </div>
        
        <div class="mt-4 pt-4 border-t border-gray-200">
            <a href="{{ route('reports.index') }}" class="text-sm text-blue-600 hover:text-blue-800 flex items-center">
                <i class="fas fa-chart-line mr-2"></i>
                View detailed reports →
            </a>
        </div>
    </div>

    <!-- Recent Activity & Alerts -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Sales -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-800">Recent Sales</h3>
                <a href="{{ route('sales.index') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">View All</a>
            </div>
            @if($recentSales->count() > 0)
                <div class="space-y-3">
                    @foreach($recentSales->take(5) as $sale)
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                        <div>
                            <p class="text-sm font-medium text-gray-800">
                                {{ $sale->customer ? $sale->customer->name : 'Walk-in Customer' }}
                            </p>
                            <p class="text-xs text-gray-600">{{ $sale->invoice_number }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-medium text-gray-800">₦{{ number_format($sale->total_amount) }}</p>
                            <p class="text-xs text-gray-600">{{ $sale->sale_date->format('M d, Y') }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-8">
                    <i class="fas fa-shopping-cart text-4xl text-gray-300 mb-4"></i>
                    <p class="text-lg font-medium text-gray-400">No recent sales</p>
                    <p class="text-gray-500">Start recording sales to see them here</p>
                    <a href="{{ route('pos') }}" class="mt-4 inline-block bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                        Record First Sale
                    </a>
                </div>
            @endif
        </div>

        <!-- Low Stock Alerts -->
        @if($lowStockProducts->count() > 0)
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-800">Low Stock Alert</h3>
                <a href="{{ route('products.index') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">View All</a>
            </div>
            <div class="space-y-3">
                @foreach($lowStockProducts->take(5) as $product)
                <div class="flex items-center justify-between p-3 bg-red-50 rounded-lg">
                    <div>
                        <p class="text-sm font-medium text-gray-800">{{ $product->name }}</p>
                        <p class="text-xs text-gray-600">{{ $product->category->name ?? 'No Category' }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-medium text-red-600">{{ $product->stock_quantity }} left</p>
                        <p class="text-xs text-gray-600">Min: {{ $product->min_stock_level }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @else
        <div class="bg-white rounded-lg shadow p-6">
            <div class="text-center py-8">
                <i class="fas fa-check-circle text-4xl text-green-300 mb-4"></i>
                <p class="text-lg font-medium text-gray-400">All Good!</p>
                <p class="text-gray-500">No low stock alerts at the moment</p>
            </div>
        </div>
        @endif
    </div>

</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Revenue period switching
    const weekBtn = document.getElementById('revenue-week');
    const monthBtn = document.getElementById('revenue-month');
    
    if (weekBtn && monthBtn) {
        weekBtn.addEventListener('click', function() {
            weekBtn.className = 'px-3 py-1 text-sm rounded-md bg-blue-600 text-white hover:bg-blue-700 transition-colors';
            monthBtn.className = 'px-3 py-1 text-sm rounded-md bg-gray-200 text-gray-700 hover:bg-gray-300 transition-colors';
            
            // Update revenue display
            document.getElementById('weekly-revenue').textContent = '₦{{ number_format($stats["weeklyRevenue"]) }}';
            document.getElementById('weekly-change').textContent = '+8.2% from last week';
            document.getElementById('daily-avg').textContent = '₦{{ number_format($stats["weeklyRevenue"] / 7) }}';
        });
        
        monthBtn.addEventListener('click', function() {
            monthBtn.className = 'px-3 py-1 text-sm rounded-md bg-blue-600 text-white hover:bg-blue-700 transition-colors';
            weekBtn.className = 'px-3 py-1 text-sm rounded-md bg-gray-200 text-gray-700 hover:bg-gray-300 transition-colors';
            
            // Update revenue display
            document.getElementById('weekly-revenue').textContent = '₦{{ number_format($stats["monthlyRevenue"]) }}';
            document.getElementById('weekly-change').textContent = '+12.5% from last month';
            document.getElementById('daily-avg').textContent = '₦{{ number_format($stats["monthlyRevenue"] / 30) }}';
        });
    }
});
</script>
@endpush
