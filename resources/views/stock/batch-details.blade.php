@extends('layouts.app')

@section('title', 'Batch Details')

@section('content')
<div class="container mx-auto px-4 py-6">
    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Batch Details</h1>
            <p class="text-gray-600 mt-1">View detailed information about this inventory batch</p>
        </div>
        <a href="{{ route('stock.batches', $batch->product_id) }}" class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 flex items-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Back to Batches
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Batch Information -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900">Batch Information</h3>
                </div>
                <div class="p-6">
                    <dl class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Batch Number</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $batch->batch_number }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Product</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $batch->product->name }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">SKU</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $batch->product->sku }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Category</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $batch->product->category->name }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Cost Price</dt>
                            <dd class="mt-1 text-sm text-gray-900">₦{{ number_format($batch->cost_price, 2) }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Quantity Received</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $batch->quantity_received }} {{ $batch->product->unit }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Quantity Remaining</dt>
                            <dd class="mt-1 text-sm text-gray-900">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $batch->quantity_remaining > 0 ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $batch->quantity_remaining }} {{ $batch->product->unit }}
                                </span>
                            </dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Remaining Percentage</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ number_format($batch->getRemainingPercentage(), 1) }}%</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Received Date</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $batch->received_date->format('M d, Y') }}</dd>
                        </div>
                        @if($batch->expiry_date)
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Expiry Date</dt>
                            <dd class="mt-1 text-sm text-gray-900">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $batch->is_expired ? 'bg-red-100 text-red-800' : ($batch->is_expiring_soon ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800') }}">
                                    {{ $batch->expiry_date->format('M d, Y') }}
                                </span>
                            </dd>
                        </div>
                        @endif
                        @if($batch->supplier)
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Supplier</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $batch->supplier }}</dd>
                        </div>
                        @endif
                        @if($batch->invoice_number)
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Invoice Number</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $batch->invoice_number }}</dd>
                        </div>
                        @endif
                    </dl>
                </div>
            </div>

            <!-- Notes -->
            @if($batch->notes)
            <div class="mt-6 bg-white rounded-lg shadow-sm border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900">Notes</h3>
                </div>
                <div class="p-6">
                    <p class="text-sm text-gray-700">{{ $batch->notes }}</p>
                </div>
            </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Batch Status -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900">Batch Status</h3>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-medium text-gray-500">Status</span>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $batch->quantity_remaining > 0 ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ $batch->quantity_remaining > 0 ? 'Active' : 'Depleted' }}
                            </span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-medium text-gray-500">Total Value</span>
                            <span class="text-sm text-gray-900">₦{{ number_format($batch->total_value, 2) }}</span>
                        </div>
                        @if($batch->expiry_date)
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-medium text-gray-500">Expiry Status</span>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $batch->is_expired ? 'bg-red-100 text-red-800' : ($batch->is_expiring_soon ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800') }}">
                                {{ $batch->is_expired ? 'Expired' : ($batch->is_expiring_soon ? 'Expiring Soon' : 'Fresh') }}
                            </span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Product Information -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900">Product Info</h3>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-medium text-gray-500">Current Stock</span>
                            <span class="text-sm text-gray-900">{{ $batch->product->stock_quantity }} {{ $batch->product->unit }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-medium text-gray-500">Selling Price</span>
                            <span class="text-sm text-gray-900">₦{{ number_format($batch->product->selling_price, 2) }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-medium text-gray-500">Weighted Avg Cost</span>
                            <span class="text-sm text-gray-900">₦{{ number_format($batch->product->weighted_average_cost, 2) }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-medium text-gray-500">Profit Margin</span>
                            <span class="text-sm text-green-600">{{ number_format($batch->product->current_profit_margin, 1) }}%</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900">Actions</h3>
                </div>
                <div class="p-6">
                    <div class="space-y-3">
                        <a href="{{ route('products.show', $batch->product_id) }}" class="w-full bg-blue-600 text-white py-2 px-4 rounded-lg hover:bg-blue-700 text-center block">
                            View Product
                        </a>
                        <a href="{{ route('stock.batches', $batch->product_id) }}" class="w-full bg-gray-600 text-white py-2 px-4 rounded-lg hover:bg-gray-700 text-center block">
                            All Batches
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

