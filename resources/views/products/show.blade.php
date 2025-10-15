@extends('layouts.app')

@section('title', $product->name . ' - Inventory Pro')

@section('page-title', $product->name)
@section('page-description', 'Product details and information')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">
    <!-- Header Actions -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center space-y-4 sm:space-y-0">
        <div class="flex items-center space-x-3">
            <a href="{{ route('products.index') }}" 
               class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-arrow-left text-xl"></i>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-900">{{ $product->name }}</h1>
                <p class="text-gray-600">{{ $product->sku }}</p>
            </div>
        </div>
        <div class="flex space-x-3">
            <a href="{{ route('products.edit', $product) }}" 
               class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                <i class="fas fa-edit mr-2"></i>
                Edit Product
            </a>
            <form method="POST" action="{{ route('products.destroy', $product) }}" 
                  class="inline" 
                  onsubmit="return confirm('Are you sure you want to delete this product?')">
                @csrf
                @method('DELETE')
                <button type="submit" 
                        class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 focus:bg-red-700 active:bg-red-900 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150">
                    <i class="fas fa-trash mr-2"></i>
                    Delete
                </button>
            </form>
        </div>
    </div>

    <!-- Product Overview -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Product Info -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Basic Information -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Basic Information</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Product Name</label>
                        <p class="mt-1 text-sm text-gray-900">{{ $product->name }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-500">SKU</label>
                        <p class="mt-1 text-sm text-gray-900 font-mono">{{ $product->sku }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Category</label>
                        <div class="mt-1 flex items-center">
                            <div class="w-3 h-3 rounded-full mr-2" style="background-color: {{ $product->category->color }}"></div>
                            <span class="text-sm text-gray-900">{{ $product->category->name }}</span>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Unit</label>
                        <p class="mt-1 text-sm text-gray-900">{{ $product->unit }}</p>
                    </div>
                </div>
                
                @if($product->description)
                <div class="mt-6">
                    <label class="block text-sm font-medium text-gray-500">Description</label>
                    <p class="mt-1 text-sm text-gray-900">{{ $product->description }}</p>
                </div>
                @endif

                @if($product->barcode)
                <div class="mt-6">
                    <label class="block text-sm font-medium text-gray-500">Barcode</label>
                    <p class="mt-1 text-sm text-gray-900 font-mono">{{ $product->barcode }}</p>
                </div>
                @endif
            </div>

            <!-- Pricing Information -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Pricing Information</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Cost Price</label>
                        <p class="mt-1 text-2xl font-bold text-gray-900">₦{{ number_format($product->cost_price, 2) }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Selling Price</label>
                        <p class="mt-1 text-2xl font-bold text-blue-600">₦{{ number_format($product->selling_price, 2) }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Wholesale Price</label>
                        <p class="mt-1 text-2xl font-bold text-gray-900">
                            {{ $product->wholesale_price ? '₦' . number_format($product->wholesale_price, 2) : 'Not set' }}
                        </p>
                    </div>
                </div>
                
                <!-- Profit Analysis -->
                <div class="mt-6 p-4 bg-gray-50 rounded-lg">
                    <h4 class="text-sm font-medium text-gray-700 mb-3">Profit Analysis</h4>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <span class="text-sm text-gray-600">Profit Margin:</span>
                            <span class="ml-2 text-lg font-semibold text-green-600">{{ $product->profit_margin }}%</span>
                        </div>
                        <div>
                            <span class="text-sm text-gray-600">Profit per Unit:</span>
                            <span class="ml-2 text-lg font-semibold text-green-600">₦{{ number_format($product->profit_margin_amount, 2) }}</span>
                        </div>
                        <div>
                            <span class="text-sm text-gray-600">Total Value:</span>
                            <span class="ml-2 text-lg font-semibold text-blue-600">₦{{ number_format($product->total_value, 2) }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Inventory Status -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Inventory Status</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Current Stock</label>
                        <p class="mt-1 text-3xl font-bold {{ $product->is_low_stock ? 'text-red-600' : 'text-green-600' }}">
                            {{ number_format($product->stock_quantity) }} {{ $product->unit }}
                        </p>
                        @if($product->is_low_stock)
                            <p class="mt-1 text-sm text-red-600">⚠️ Low stock alert</p>
                        @endif
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Minimum Stock Level</label>
                        <p class="mt-1 text-2xl font-bold text-gray-900">{{ number_format($product->min_stock_level) }} {{ $product->unit }}</p>
                    </div>
                </div>

                <!-- Stock Status Bar -->
                <div class="mt-6">
                    <div class="flex justify-between text-sm text-gray-600 mb-2">
                        <span>Stock Level</span>
                        <span>{{ number_format($product->stock_quantity) }} / {{ number_format($product->min_stock_level) }}</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-3">
                        @php
                            $stockPercentage = $product->min_stock_level > 0 ? min(100, ($product->stock_quantity / $product->min_stock_level) * 100) : 100;
                            $barColor = $stockPercentage >= 100 ? 'bg-green-600' : ($stockPercentage >= 50 ? 'bg-yellow-500' : 'bg-red-500');
                        @endphp
                        <div class="h-3 rounded-full {{ $barColor }}" style="width: {{ $stockPercentage }}%"></div>
                    </div>
                </div>

                <!-- Special Features -->
                @if($product->requires_serial)
                <div class="mt-6 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                    <div class="flex items-center">
                        <i class="fas fa-barcode text-blue-600 mr-2"></i>
                        <span class="text-sm font-medium text-blue-800">Serial Number Required</span>
                    </div>
                    <p class="text-xs text-blue-700 mt-1">This product requires serial number tracking for warranty purposes</p>
                </div>
                @endif
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Quick Actions -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Quick Actions</h3>
                <div class="space-y-3">
                    <a href="{{ route('pos') }}?product={{ $product->id }}" 
                       class="w-full flex items-center justify-center px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 transition-colors">
                        <i class="fas fa-cash-register mr-2"></i>
                        Sell This Product
                    </a>
                    <button class="w-full flex items-center justify-center px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors">
                        <i class="fas fa-plus mr-2"></i>
                        Add Stock
                    </button>
                    <button class="w-full flex items-center justify-center px-4 py-2 bg-yellow-600 text-white rounded-md hover:bg-yellow-700 transition-colors">
                        <i class="fas fa-chart-line mr-2"></i>
                        View Reports
                    </button>
                </div>
            </div>

            <!-- Product Status -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Status</h3>
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600">Active Status</span>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $product->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ $product->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600">Stock Status</span>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $product->is_low_stock ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800' }}">
                            {{ $product->is_low_stock ? 'Low Stock' : 'Well Stocked' }}
                        </span>
                    </div>
                    @if($product->requires_serial)
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600">Serial Tracking</span>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                            Required
                        </span>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Product Image Placeholder -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Product Image</h3>
                <div class="w-full h-48 bg-gray-200 rounded-lg flex items-center justify-center">
                    @if($product->image)
                        <img src="{{ $product->image }}" alt="{{ $product->name }}" class="w-full h-full object-cover rounded-lg">
                    @else
                        <div class="text-center">
                            <i class="fas fa-image text-gray-400 text-4xl mb-2"></i>
                            <p class="text-sm text-gray-500">No image uploaded</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Sales History -->
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-medium text-gray-900 mb-4">Sales History</h3>
        @if($product->saleItems->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Invoice</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Customer</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quantity</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Unit Price</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($product->saleItems->take(10) as $item)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $item->sale->sale_date->format('M d, Y') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                <a href="{{ route('sales.show', $item->sale) }}" class="text-blue-600 hover:text-blue-800">
                                    {{ $item->sale->invoice_number }}
                                </a>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $item->sale->customer ? $item->sale->customer->name : 'Walk-in Customer' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ number_format($item->quantity) }} {{ $product->unit }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                ₦{{ number_format($item->unit_price, 2) }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                ₦{{ number_format($item->total_amount, 2) }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if($product->saleItems->count() > 10)
                <div class="mt-4 text-center">
                    <a href="{{ route('sales.index') }}?product={{ $product->id }}" class="text-blue-600 hover:text-blue-800 text-sm">
                        View all {{ $product->saleItems->count() }} sales records →
                    </a>
                </div>
            @endif
        @else
            <div class="text-center py-8">
                <i class="fas fa-chart-line text-gray-400 text-4xl mb-4"></i>
                <h4 class="text-lg font-medium text-gray-900 mb-2">No sales history</h4>
                <p class="text-gray-500">This product hasn't been sold yet.</p>
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
    // You can add interactive features here
    console.log('Product details loaded for: {{ $product->name }}');
</script>
@endpush
