@extends('layouts.app')

@section('title', 'Sales - Inventory Pro')

@section('page-title', 'Sales')
@section('page-description', 'View and manage sales transactions')

@section('content')
<div class="space-y-6">
    <!-- Header Actions -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center space-y-4 sm:space-y-0">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Sales</h1>
            <p class="text-gray-600">Track all sales transactions and customer orders</p>
        </div>
        <div class="flex space-x-3">
            <a href="{{ route('pos') }}" 
               class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 focus:bg-green-700 active:bg-green-900 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150">
                <i class="fas fa-cash-register mr-2"></i>
                New Sale
            </a>
            <a href="{{ route('pos') }}" 
               class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150">
                <i class="fas fa-plus mr-2"></i>
                Add Sale
            </a>
        </div>
    </div>

    <!-- Filters and Search -->
    <div class="bg-white rounded-lg shadow p-6">
        <form method="GET" action="{{ route('sales.index') }}" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <!-- Search -->
                <div>
                    <label for="search" class="block text-sm font-medium text-gray-700 mb-1">Search</label>
                    <input type="text" 
                           name="search" 
                           id="search" 
                           value="{{ request('search') }}"
                           placeholder="Invoice number or customer name..."
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                </div>

                <!-- Status -->
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                    <select name="status" 
                            id="status"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <option value="">All Status</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        <option value="refunded" {{ request('status') === 'refunded' ? 'selected' : '' }}>Refunded</option>
                    </select>
                </div>

                <!-- Date -->
                <div>
                    <label for="date" class="block text-sm font-medium text-gray-700 mb-1">Date</label>
                    <input type="date" 
                           name="date" 
                           id="date" 
                           value="{{ request('date') }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                </div>

                <!-- Filter Button -->
                <div class="flex items-end">
                    <button type="submit" 
                            class="w-full px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2">
                        <i class="fas fa-filter mr-2"></i>
                        Filter
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Sales Table -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">
                Sales ({{ $sales->total() }})
            </h3>
        </div>

        @if($sales->count() > 0)
            <!-- Desktop Table -->
            <div class="hidden md:block overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Invoice
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Customer
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Date & Status
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Items & Total
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Payment
                            </th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($sales as $sale)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ $sale->invoice_number }}</div>
                                <div class="text-sm text-gray-500">ID: {{ $sale->id }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($sale->customer)
                                    <div class="text-sm font-medium text-gray-900">{{ $sale->customer->name }}</div>
                                    <div class="text-sm text-gray-500">{{ ucfirst($sale->customer->customer_type) }}</div>
                                @else
                                    <div class="text-sm text-gray-500">Walk-in Customer</div>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $sale->sale_date->format('M d, Y') }}</div>
                                <div class="text-sm text-gray-500">{{ $sale->sale_date->format('h:i A') }}</div>
                                <div class="mt-1">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                        {{ $sale->status === 'completed' ? 'bg-green-100 text-green-800' : 
                                           ($sale->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 
                                           ($sale->status === 'cancelled' ? 'bg-red-100 text-red-800' : 'bg-gray-100 text-gray-800')) }}">
                                        {{ ucfirst($sale->status) }}
                                    </span>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">
                                    <div class="font-medium">{{ $sale->items->count() }} items</div>
                                    <div class="text-gray-500">
                                        Total: ₦{{ number_format($sale->total_amount, 2) }}
                                    </div>
                                    @if($sale->discount_amount > 0)
                                        <div class="text-xs text-green-600">
                                            Discount: ₦{{ number_format($sale->discount_amount, 2) }}
                                        </div>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm">
                                    <div class="text-gray-900">
                                        <span class="font-medium">Paid:</span>
                                        <span class="ml-1">₦{{ number_format($sale->amount_paid, 2) }}</span>
                                    </div>
                                    @if($sale->balance > 0)
                                        <div class="text-red-600 font-medium">
                                            <span class="font-medium">Balance:</span>
                                            <span class="ml-1">₦{{ number_format($sale->balance, 2) }}</span>
                                        </div>
                                    @else
                                        <div class="text-green-600 font-medium">
                                            <span class="font-medium">Fully Paid</span>
                                        </div>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <div class="flex items-center justify-end space-x-2">
                                    <a href="{{ route('sales.show', $sale) }}" 
                                       class="text-blue-600 hover:text-blue-900 p-1">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('sales.edit', $sale) }}" 
                                       class="text-indigo-600 hover:text-indigo-900 p-1">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    @if($sale->status === 'pending')
                                        <form method="POST" action="{{ route('sales.destroy', $sale) }}" 
                                              class="inline" 
                                              onsubmit="return confirm('Are you sure you want to delete this sale?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900 p-1">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <!-- Mobile Cards -->
            <div class="md:hidden">
                @foreach($sales as $sale)
                <div class="border-b border-gray-200 p-4 hover:bg-gray-50">
                    <div class="flex items-start justify-between">
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center space-x-3 mb-2">
                                <div class="flex-shrink-0 h-10 w-10">
                                    <div class="h-10 w-10 rounded-full bg-blue-100 flex items-center justify-center">
                                        <i class="fas fa-receipt text-blue-600"></i>
                                    </div>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <div class="text-sm font-medium text-gray-900 truncate">{{ $sale->invoice_number }}</div>
                                    <div class="text-sm text-gray-500">ID: {{ $sale->id }}</div>
                                </div>
                            </div>
                            
                            <div class="text-sm text-gray-900 mb-2">
                                @if($sale->customer)
                                    <div class="font-medium">{{ $sale->customer->name }}</div>
                                    <div class="text-gray-500">{{ ucfirst($sale->customer->customer_type) }}</div>
                                @else
                                    <div class="text-gray-500">Walk-in Customer</div>
                                @endif
                            </div>
                            
                            <div class="flex items-center space-x-2 mb-2">
                                <span class="text-sm text-gray-900">{{ $sale->sale_date->format('M d, Y') }}</span>
                                <span class="text-sm text-gray-500">{{ $sale->sale_date->format('h:i A') }}</span>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                    {{ $sale->status === 'completed' ? 'bg-green-100 text-green-800' : 
                                       ($sale->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 
                                       ($sale->status === 'cancelled' ? 'bg-red-100 text-red-800' : 'bg-gray-100 text-gray-800')) }}">
                                    {{ ucfirst($sale->status) }}
                                </span>
                            </div>
                        </div>
                        
                        <div class="flex items-center space-x-2">
                            <div class="flex space-x-1">
                                <a href="{{ route('sales.show', $sale) }}" 
                                   class="p-2 text-blue-600 hover:text-blue-900 hover:bg-blue-50 rounded">
                                    <i class="fas fa-eye text-sm"></i>
                                </a>
                                
                                <a href="{{ route('sales.edit', $sale) }}" 
                                   class="p-2 text-indigo-600 hover:text-indigo-900 hover:bg-indigo-50 rounded">
                                    <i class="fas fa-edit text-sm"></i>
                                </a>
                                
                                @if($sale->status === 'pending')
                                    <form method="POST" action="{{ route('sales.destroy', $sale) }}" 
                                          class="inline" 
                                          onsubmit="return confirm('Are you sure you want to delete this sale?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 text-red-600 hover:text-red-900 hover:bg-red-50 rounded">
                                            <i class="fas fa-trash text-sm"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                    
                    <!-- Sale Details Row -->
                    <div class="mt-3 grid grid-cols-2 gap-4">
                        <div>
                            <div class="text-xs text-gray-600">Items & Total</div>
                            <div class="text-sm font-medium text-gray-900">{{ $sale->items->count() }} items</div>
                            <div class="text-sm text-gray-500">₦{{ number_format($sale->total_amount, 2) }}</div>
                            @if($sale->discount_amount > 0)
                                <div class="text-xs text-green-600">
                                    Discount: ₦{{ number_format($sale->discount_amount, 2) }}
                                </div>
                            @endif
                        </div>
                        
                        <div>
                            <div class="text-xs text-gray-600">Payment</div>
                            <div class="text-sm font-medium text-gray-900">₦{{ number_format($sale->amount_paid, 2) }}</div>
                            @if($sale->balance > 0)
                                <div class="text-sm text-red-600 font-medium">
                                    Balance: ₦{{ number_format($sale->balance, 2) }}
                                </div>
                            @else
                                <div class="text-sm text-green-600 font-medium">Fully Paid</div>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $sales->links() }}
            </div>
        @else
            <div class="px-6 py-12 text-center">
                <i class="fas fa-receipt text-gray-400 text-4xl mb-4"></i>
                <h3 class="text-lg font-medium text-gray-900 mb-2">No sales found</h3>
                <p class="text-gray-500 mb-6">
                    @if(request('search') || request('status') || request('date'))
                        Try adjusting your filters or search terms.
                    @else
                        Get started by making your first sale.
                    @endif
                </p>
                <div class="flex justify-center space-x-3">
                    <a href="{{ route('pos') }}" 
                       class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 focus:bg-green-700 active:bg-green-900 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150">
                        <i class="fas fa-cash-register mr-2"></i>
                        Start POS
                    </a>
                    <a href="{{ route('pos') }}" 
                       class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150">
                        <i class="fas fa-plus mr-2"></i>
                        Add Sale
                    </a>
                </div>
            </div>
        @endif
    </div>

    <!-- Sales Statistics -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-blue-100">
                    <i class="fas fa-receipt text-blue-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Sales</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $sales->total() }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-100">
                    <i class="fas fa-check-circle text-green-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Completed</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $sales->where('status', 'completed')->count() }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-yellow-100">
                    <i class="fas fa-clock text-yellow-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Pending</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $sales->where('status', 'pending')->count() }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-purple-100">
                    <i class="fas fa-money-bill-wave text-purple-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Revenue</p>
                    <p class="text-2xl font-bold text-gray-900">₦{{ number_format($sales->sum('total_amount'), 2) }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Auto-submit form when filters change
    document.getElementById('status').addEventListener('change', function() {
        this.form.submit();
    });
    
    document.getElementById('date').addEventListener('change', function() {
        this.form.submit();
    });
</script>
@endpush
