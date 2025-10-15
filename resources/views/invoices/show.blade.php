@extends('layouts.app')

@section('title', 'Invoice ' . $invoice->invoice_number)

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Invoice #{{ $invoice->invoice_number }}</h1>
            <p class="text-gray-600">Invoice details and management</p>
        </div>
        
        <div class="flex items-center space-x-3">
            <!-- View PDF Button -->
            <a href="{{ route('invoices.view-pdf', $invoice) }}" 
               target="_blank"
               class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg transition-colors">
                <i class="fas fa-eye mr-2"></i>View PDF
            </a>
            
            <!-- Download PDF Button -->
            <a href="{{ route('invoices.pdf', $invoice) }}" 
               class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded-lg transition-colors">
                <i class="fas fa-download mr-2"></i>Download PDF
            </a>
            
            <!-- Send Email Button -->
            @if($invoice->customer->email)
                <form action="{{ route('invoices.send-email', $invoice) }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" 
                            class="bg-purple-600 hover:bg-purple-700 text-white font-bold py-2 px-4 rounded-lg transition-colors"
                            onclick="return confirm('Send invoice email to {{ $invoice->customer->email }}?')">
                        <i class="fas fa-envelope mr-2"></i>Send Email
                    </button>
                </form>
            @else
                <button disabled 
                        class="bg-gray-400 text-white font-bold py-2 px-4 rounded-lg cursor-not-allowed"
                        title="Customer has no email address">
                    <i class="fas fa-envelope mr-2"></i>No Email
                </button>
            @endif
            
            <!-- Edit Button -->
            @if($invoice->status !== 'paid')
            <a href="{{ route('invoices.edit', $invoice) }}" 
               class="bg-yellow-600 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded-lg transition-colors">
                <i class="fas fa-edit mr-2"></i>Edit
            </a>
            @endif
            
            <!-- Back Button -->
            <a href="{{ route('invoices.index') }}" 
               class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded-lg transition-colors">
                <i class="fas fa-arrow-left mr-2"></i>Back
            </a>
        </div>
    </div>

    <!-- Invoice Status Alert -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <div>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                        @if($invoice->status === 'paid') bg-green-100 text-green-800
                        @elseif($invoice->status === 'overdue') bg-red-100 text-red-800
                        @elseif($invoice->status === 'sent') bg-blue-100 text-blue-800
                        @else bg-gray-100 text-gray-800
                        @endif">
                        {{ ucfirst($invoice->status) }}
                    </span>
                </div>
                
                <div class="text-sm text-gray-600">
                    <span class="font-medium">Created:</span> {{ $invoice->created_at->format('M d, Y g:i A') }}
                    @if($invoice->updated_at !== $invoice->created_at)
                        <span class="ml-4"><span class="font-medium">Updated:</span> {{ $invoice->updated_at->format('M d, Y g:i A') }}</span>
                    @endif
                </div>
            </div>
            
            <div class="text-right">
                <div class="text-2xl font-bold text-gray-900">₦{{ number_format($invoice->total_amount, 2) }}</div>
                <div class="text-sm text-gray-600">Total Amount</div>
            </div>
        </div>
    </div>

    <!-- Invoice Details Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Customer Information -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Customer Information</h3>
            <div class="space-y-3">
                <div>
                    <span class="text-sm font-medium text-gray-600">Name:</span>
                    <span class="ml-2 text-gray-900">{{ $invoice->customer->name }}</span>
                </div>
                @if($invoice->customer->email)
                <div>
                    <span class="text-sm font-medium text-gray-600">Email:</span>
                    <span class="ml-2 text-gray-900">{{ $invoice->customer->email }}</span>
                </div>
                @endif
                @if($invoice->customer->phone)
                <div>
                    <span class="text-sm font-medium text-gray-600">Phone:</span>
                    <span class="ml-2 text-gray-900">{{ $invoice->customer->phone }}</span>
                </div>
                @endif
                @if($invoice->customer->address)
                <div>
                    <span class="text-sm font-medium text-gray-600">Address:</span>
                    <span class="ml-2 text-gray-900">{{ $invoice->customer->address }}</span>
                </div>
                @endif
            </div>
        </div>

        <!-- Invoice Information -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Invoice Information</h3>
            <div class="space-y-3">
                <div>
                    <span class="text-sm font-medium text-gray-600">Invoice Number:</span>
                    <span class="ml-2 text-gray-900 font-mono">{{ $invoice->invoice_number }}</span>
                </div>
                <div>
                    <span class="text-sm font-medium text-gray-600">Invoice Date:</span>
                    <span class="ml-2 text-gray-900">{{ $invoice->invoice_date->format('M d, Y') }}</span>
                </div>
                <div>
                    <span class="text-sm font-medium text-gray-600">Due Date:</span>
                    <span class="ml-2 text-gray-900">{{ $invoice->due_date->format('M d, Y') }}</span>
                </div>
                @if($invoice->paid_date)
                <div>
                    <span class="text-sm font-medium text-gray-600">Paid Date:</span>
                    <span class="ml-2 text-gray-900">{{ $invoice->paid_date->format('M d, Y') }}</span>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Invoice Items -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-800">Invoice Items</h3>
        </div>
        
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Product</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Description</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Quantity</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Unit Price</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($invoice->items as $item)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">{{ $item->product->name }}</div>
                            <div class="text-sm text-gray-500">{{ $item->product->sku }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-900">{{ $item->description ?? 'N/A' }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            <div class="text-sm text-gray-900">{{ $item->quantity }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right">
                            <div class="text-sm text-gray-900">₦{{ number_format($item->unit_price, 2) }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right">
                            <div class="text-sm font-medium text-gray-900">₦{{ number_format($item->total_price, 2) }}</div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Invoice Totals -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex justify-end">
            <div class="w-80 space-y-3">
                <div class="flex justify-between text-sm">
                    <span class="text-gray-600">Subtotal:</span>
                    <span class="text-gray-900">₦{{ number_format($invoice->items->sum('total_price'), 2) }}</span>
                </div>
                
                @if($invoice->tax_amount > 0)
                <div class="flex justify-between text-sm">
                    <span class="text-gray-600">Tax ({{ $invoice->tax_rate ?? 0 }}%):</span>
                    <span class="text-gray-900">₦{{ number_format($invoice->tax_amount, 2) }}</span>
                </div>
                @endif
                
                @if($invoice->discount_amount > 0)
                <div class="flex justify-between text-sm">
                    <span class="text-gray-600">Discount:</span>
                    <span class="text-gray-900">-₦{{ number_format($invoice->discount_amount, 2) }}</span>
                </div>
                @endif
                
                <div class="flex justify-between text-lg font-bold border-t pt-3">
                    <span class="text-gray-900">Total:</span>
                    <span class="text-blue-600">₦{{ number_format($invoice->total_amount, 2) }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Notes and Terms -->
    @if($invoice->notes || $invoice->terms)
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        @if($invoice->notes)
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Notes</h3>
            <div class="text-gray-700">{{ $invoice->notes }}</div>
        </div>
        @endif
        
        @if($invoice->terms)
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Terms & Conditions</h3>
            <div class="text-gray-700">{{ $invoice->terms }}</div>
        </div>
        @endif
    </div>
    @endif
</div>
@endsection
