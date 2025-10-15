@extends('layouts.app')

@section('title', 'Reports & Analytics')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col lg:flex-row lg:justify-between lg:items-center space-y-4 lg:space-y-0">
        <div>
            <h1 class="text-2xl lg:text-3xl font-bold text-gray-900">Reports & Analytics</h1>
            <p class="text-sm lg:text-base text-gray-600">Business insights, financial reports, and performance analytics</p>
        </div>
        
        <!-- Period Selector and Export -->
        <div class="flex flex-col sm:flex-row items-start sm:items-center space-y-3 sm:space-y-0 sm:space-x-4">
            <div class="flex items-center space-x-2">
                <span class="text-sm font-medium text-gray-700">Period:</span>
                <select id="period-selector" class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                    <option value="week" {{ $period === 'week' ? 'selected' : '' }}>This Week</option>
                    <option value="month" {{ $period === 'month' ? 'selected' : '' }}>This Month</option>
                    <option value="quarter" {{ $period === 'quarter' ? 'selected' : '' }}>This Quarter</option>
                    <option value="year" {{ $period === 'year' ? 'selected' : '' }}>This Year</option>
                </select>
            </div>
            
            <!-- Export Button -->
            <form action="{{ route('reports.export') }}" method="POST" class="inline">
                @csrf
                <input type="hidden" name="period" value="{{ $period }}">
                <button type="submit" class="w-full sm:w-auto bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg transition-colors flex items-center justify-center space-x-2 text-sm">
                    <i class="fas fa-download"></i>
                    <span>Export Excel</span>
                </button>
            </form>
        </div>
    </div>

    <!-- Revenue Overview -->
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Revenue Overview</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-6">
            <div class="text-center">
                <p class="text-sm text-gray-600">Current Period</p>
                <p class="text-2xl md:text-3xl font-bold text-gray-900">₦{{ number_format($stats['revenue']['current']) }}</p>
                <div class="flex items-center justify-center mt-2">
                    @if($stats['revenue']['trend'] === 'up')
                        <i class="fas fa-arrow-up text-green-600 mr-1"></i>
                        <span class="text-sm text-green-600">+{{ number_format($stats['revenue']['change'], 1) }}%</span>
                    @else
                        <i class="fas fa-arrow-down text-red-600 mr-1"></i>
                        <span class="text-sm text-red-600">{{ number_format($stats['revenue']['change'], 1) }}%</span>
                    @endif
                    <span class="text-xs text-gray-500 ml-1">vs previous</span>
                </div>
            </div>
            
            <div class="text-center">
                <p class="text-sm text-gray-600">Previous Period</p>
                <p class="text-2xl md:text-3xl font-bold text-gray-900">₦{{ number_format($stats['revenue']['previous']) }}</p>
                <p class="text-xs text-gray-500 mt-2">Last {{ $period }}</p>
            </div>
            
            <div class="text-center">
                <p class="text-sm text-gray-600">Average Daily</p>
                <p class="text-2xl md:text-3xl font-bold text-gray-900">₦{{ number_format($stats['revenue']['current'] / max(1, $stats['sales']['total'])) }}</p>
                <p class="text-xs text-gray-500 mt-2">Revenue per sale</p>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Revenue Chart -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Revenue Trend</h3>
            <div id="chart-container">
                <canvas id="revenueChart" width="400" height="200"></canvas>
                <div id="chart-fallback" class="hidden">
                    <div class="text-center py-8">
                        <i class="fas fa-chart-line text-4xl text-gray-300 mb-4"></i>
                        <p class="text-lg font-medium text-gray-400">No Revenue Data</p>
                        <p class="text-gray-500">Revenue data will appear here once sales are recorded</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Sales Statistics -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Sales Statistics</h3>
            <div class="space-y-4">
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-600">Total Sales</span>
                    <span class="text-lg font-semibold text-gray-900">{{ number_format($stats['sales']['total']) }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-600">Average Sale</span>
                    <span class="text-lg font-semibold text-gray-900">₦{{ number_format($stats['sales']['average']) }}</span>
                </div>
                @if($stats['sales']['topDay'])
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-600">Best Day</span>
                    <span class="text-lg font-semibold text-gray-900">{{ $stats['sales']['topDay']->date }} ({{ $stats['sales']['topDay']->count }} sales)</span>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Statistics Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Products -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-blue-100">
                    <i class="fas fa-box text-blue-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Products</p>
                    <p class="text-xl md:text-2xl font-bold text-gray-900">{{ number_format($stats['products']['total']) }}</p>
                    <p class="text-xs text-blue-600">{{ number_format($stats['products']['active']) }} active</p>
                </div>
            </div>
            <div class="mt-4 space-y-2">
                <div class="flex justify-between text-sm">
                    <span class="text-gray-600">Low Stock</span>
                    <span class="font-medium text-orange-600">{{ number_format($stats['products']['lowStock']) }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-600">Out of Stock</span>
                    <span class="font-medium text-red-600">{{ number_format($stats['products']['outOfStock']) }}</span>
                </div>
            </div>
        </div>

        <!-- Customers -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-100">
                    <i class="fas fa-users text-green-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Customers</p>
                    <p class="text-xl md:text-2xl font-bold text-gray-900">{{ number_format($stats['customers']['total']) }}</p>
                    <p class="text-xs text-green-600">{{ number_format($stats['customers']['new']) }} new this {{ $period }}</p>
                </div>
            </div>
            <div class="mt-4 space-y-2">
                <div class="flex justify-between text-sm">
                    <span class="text-gray-600">Active</span>
                    <span class="font-medium text-green-600">{{ number_format($stats['customers']['active']) }}</span>
                </div>
            </div>
        </div>

        <!-- Invoices -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-purple-100">
                    <i class="fas fa-file-invoice text-purple-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Invoices</p>
                    <p class="text-xl md:text-2xl font-bold text-gray-900">{{ number_format($stats['invoices']['total']) }}</p>
                    <p class="text-xs text-purple-600">{{ number_format($stats['invoices']['draft']) }} draft</p>
                </div>
            </div>
            <div class="mt-4 space-y-2">
                <div class="flex justify-between text-sm">
                    <span class="text-gray-600">Outstanding</span>
                    <span class="font-medium text-orange-600">₦{{ number_format($stats['invoices']['outstanding']) }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-600">Overdue</span>
                    <span class="font-medium text-red-600">{{ number_format($stats['invoices']['overdue']) }}</span>
                </div>
            </div>
        </div>

        <!-- Performance -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-yellow-100">
                    <i class="fas fa-chart-line text-yellow-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Performance</p>
                    <p class="text-xl md:text-2xl font-bold text-gray-900">{{ $period === 'week' ? 'Weekly' : ($period === 'month' ? 'Monthly' : ($period === 'quarter' ? 'Quarterly' : 'Yearly')) }}</p>
                    <p class="text-xs text-yellow-600">Revenue tracking</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Top Performers -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Top Products -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Top Products</h3>
            <div class="space-y-3">
                @forelse($charts['topProducts'] as $product)
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                    <div class="flex items-center">
                        <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-box text-blue-600 text-sm"></i>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-900">{{ $product->name }}</p>
                            <p class="text-xs text-gray-500">{{ $product->category->name ?? 'No Category' }}</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-medium text-gray-900">{{ number_format($product->total_sold) }}</p>
                        <p class="text-xs text-gray-500">units sold</p>
                    </div>
                </div>
                @empty
                <p class="text-gray-500 text-center py-4">No sales data available</p>
                @endforelse
            </div>
        </div>

        <!-- Top Categories -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Top Categories</h3>
            <div class="space-y-3">
                @forelse($charts['topCategories'] as $category)
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                    <div class="flex items-center">
                        <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-tags text-green-600 text-sm"></i>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-900">{{ $category->name }}</p>
                            <p class="text-xs text-gray-500">{{ number_format($category->product_count) }} products</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-medium text-gray-900">₦{{ number_format($category->total_revenue ?? 0) }}</p>
                        <p class="text-xs text-gray-500">revenue</p>
                    </div>
                </div>
                @empty
                <p class="text-gray-500 text-center py-4">No category data available</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Export Section -->
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Export Reports</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <button class="flex items-center justify-center p-4 border-2 border-dashed border-gray-300 rounded-lg hover:border-blue-400 hover:bg-blue-50 transition-colors">
                <i class="fas fa-file-excel text-green-600 text-2xl mr-3"></i>
                <div class="text-left">
                    <p class="font-medium text-gray-900">Export to Excel</p>
                    <p class="text-sm text-gray-500">Download data as spreadsheet</p>
                </div>
            </button>
            
            <button class="flex items-center justify-center p-4 border-2 border-dashed border-gray-300 rounded-lg hover:border-blue-400 hover:bg-blue-50 transition-colors">
                <i class="fas fa-file-pdf text-red-600 text-2xl mr-3"></i>
                <div class="text-left">
                    <p class="font-medium text-gray-900">Export to PDF</p>
                    <p class="text-sm text-gray-500">Generate printable reports</p>
                </div>
            </button>
            
            <button class="flex items-center justify-center p-4 border-2 border-dashed border-gray-300 rounded-lg hover:border-blue-400 hover:bg-blue-50 transition-colors">
                <i class="fas fa-chart-bar text-blue-600 text-2xl mr-3"></i>
                <div class="text-left">
                    <p class="font-medium text-gray-900">Custom Reports</p>
                    <p class="text-sm text-gray-500">Create tailored analytics</p>
                </div>
            </button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Period selector
    document.getElementById('period-selector').addEventListener('change', function() {
        window.location.href = '{{ route("reports.index") }}?period=' + this.value;
    });

    // Revenue Chart
    try {
        const ctx = document.getElementById('revenueChart');
        const chartContainer = document.getElementById('chart-container');
        const chartFallback = document.getElementById('chart-fallback');

        if (!ctx) {
            console.error('Revenue chart canvas not found');
            return;
        }

        const chartData = @json($charts['revenueChart'] ?? ['labels' => [], 'data' => []]);
        console.log('Chart data:', chartData);

        if (!chartData.labels || !chartData.data || chartData.labels.length === 0) {
            console.warn('No chart data available');
            // Display a message instead of chart
            chartContainer.style.display = 'none';
            chartFallback.classList.remove('hidden');
            return;
        }

        const revenueChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: chartData.labels,
                datasets: [{
                    label: 'Revenue (₦)',
                    data: chartData.data,
                    borderColor: 'rgb(59, 130, 246)',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return '₦' + value.toLocaleString();
                            }
                        }
                    }
                }
            }
        });
    } catch (error) {
        console.error('Error creating revenue chart:', error);
        const ctx = document.getElementById('revenueChart');
        const chartContainer = document.getElementById('chart-container');
        const chartFallback = document.getElementById('chart-fallback');
        
        if (ctx && chartContainer && chartFallback) {
            chartContainer.style.display = 'none';
            chartFallback.classList.remove('hidden');
        }
    }
});
</script>
@endpush
