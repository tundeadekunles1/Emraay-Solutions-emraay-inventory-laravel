@extends('layouts.app')

@section('title', 'Sale Details')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center space-y-4 sm:space-y-0">
        <div>
            <h1 class="text-2xl lg:text-3xl font-bold text-gray-900">Sale Details</h1>
            <p class="text-sm lg:text-base text-gray-600">Invoice #{{ $sale->invoice_number }}</p>
        </div>
        <div class="flex space-x-3">
            <a href="{{ route('sales.index') }}" 
               class="w-full sm:w-auto bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded-lg transition-colors text-sm">
                <i class="fas fa-arrow-left mr-2"></i>Back to Sales
            </a>
            <a href="{{ route('sales.edit', $sale) }}" 
               class="w-full sm:w-auto bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg transition-colors text-sm">
                <i class="fas fa-edit mr-2"></i>Edit Sale
            </a>
        </div>
    </div>

    <!-- Sale Information -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Sale Details -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Sale Overview -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Sale Overview</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="text-sm font-medium text-gray-500">Invoice Number</label>
                        <p class="text-sm text-gray-900">{{ $sale->invoice_number }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500">Sale Date</label>
                        <p class="text-sm text-gray-900">{{ $sale->sale_date->format('M d, Y') }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500">Sale Type</label>
                        <p class="text-sm text-gray-900">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $sale->type === 'retail' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800' }}">
                                {{ ucfirst($sale->type) }}
                            </span>
                        </p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500">Status</label>
                        <p class="text-sm text-gray-900">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $sale->status === 'completed' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                {{ ucfirst($sale->status) }}
                            </span>
                        </p>
                    </div>
                </div>
            </div>

            <!-- Customer Information -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Customer Information</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="text-sm font-medium text-gray-500">Customer Name</label>
                        <p class="text-sm text-gray-900">{{ $sale->customer->name ?? 'Walk-in Customer' }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500">Customer Email</label>
                        <p class="text-sm text-gray-900">{{ $sale->customer->email ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500">Customer Phone</label>
                        <p class="text-sm text-gray-900">{{ $sale->customer->phone ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500">Customer Type</label>
                        <p class="text-sm text-gray-900">
                            @if($sale->customer)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $sale->customer->type === 'individual' ? 'bg-blue-100 text-blue-800' : 'bg-purple-100 text-purple-800' }}">
                                    {{ ucfirst($sale->customer->type) }}
                                </span>
                            @else
                                <span class="text-gray-500">N/A</span>
                            @endif
                        </p>
                    </div>
                </div>
            </div>

            <!-- Sale Items -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Sale Items</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Product</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quantity</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Unit Price</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($sale->items as $item)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-10 w-10">
                                            @if($item->product->image)
                                                <img class="h-10 w-10 rounded-full object-cover" src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product->name }}">
                                            @else
                                                <div class="h-10 w-10 rounded-full bg-gray-200 flex items-center justify-center">
                                                    <i class="fas fa-box text-gray-400"></i>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-gray-900">{{ $item->product->name }}</div>
                                            <div class="text-sm text-gray-500">{{ $item->product->sku }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $item->quantity }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${{ number_format($item->unit_price, 2) }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${{ number_format($item->total_price, 2) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Financial Summary -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Financial Summary</h3>
                <div class="space-y-3">
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-600">Subtotal:</span>
                        <span class="text-sm font-medium text-gray-900">${{ number_format($sale->total_amount, 2) }}</span>
                    </div>
                    @if($sale->discount_amount > 0)
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-600">Discount:</span>
                        <span class="text-sm font-medium text-red-600">-${{ number_format($sale->discount_amount, 2) }}</span>
                    </div>
                    @endif
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-600">Tax:</span>
                        <span class="text-sm font-medium text-gray-900">${{ number_format($sale->tax_amount, 2) }}</span>
                    </div>
                    <hr class="my-2">
                    <div class="flex justify-between">
                        <span class="text-sm font-semibold text-gray-900">Total:</span>
                        <span class="text-sm font-semibold text-gray-900">${{ number_format($sale->total_amount, 2) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-600">Paid:</span>
                        <span class="text-sm font-medium text-green-600">${{ number_format($sale->paid_amount, 2) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-600">Balance:</span>
                        <span class="text-sm font-medium {{ $sale->balance_amount > 0 ? 'text-red-600' : 'text-green-600' }}">
                            ${{ number_format($sale->balance_amount, 2) }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Payment Information -->
            @if($sale->payments->count() > 0)
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Payment History</h3>
                <div class="space-y-3">
                    @foreach($sale->payments as $payment)
                    <div class="border-l-4 border-blue-400 pl-4">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="text-sm font-medium text-gray-900">${{ number_format($payment->amount, 2) }}</p>
                                <p class="text-xs text-gray-500">{{ $payment->payment_date->format('M d, Y') }}</p>
                            </div>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                {{ ucfirst($payment->payment_method) }}
                            </span>
                        </div>
                        @if($payment->notes)
                        <p class="text-xs text-gray-600 mt-1">{{ $payment->notes }}</p>
                        @endif
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Serial Numbers -->
            @if($sale->serialNumbers->count() > 0)
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Serial Numbers</h3>
                <div class="space-y-2">
                    @foreach($sale->serialNumbers as $serial)
                    <div class="flex justify-between items-center p-2 bg-gray-50 rounded">
                        <span class="text-sm text-gray-900">{{ $serial->serial_number }}</span>
                        <span class="text-xs text-gray-500">{{ $serial->product->name }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Sale Actions -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Actions</h3>
                <div class="space-y-3">
                    <a href="{{ route('sales.edit', $sale) }}" 
                       class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg transition-colors text-sm text-center block">
                        <i class="fas fa-edit mr-2"></i>Edit Sale
                    </a>
                    <a href="{{ route('sales.index') }}" 
                       class="w-full bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded-lg transition-colors text-sm text-center block">
                        <i class="fas fa-list mr-2"></i>View All Sales
                    </a>
                    @if($sale->balance_amount > 0)
                    <a href="#" 
                       class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded-lg transition-colors text-sm text-center block">
                        <i class="fas fa-credit-card mr-2"></i>Record Payment
                    </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

