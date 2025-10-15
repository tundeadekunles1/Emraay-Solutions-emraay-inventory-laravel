@extends('layouts.app')

@section('title', 'Customers - Inventory Pro')

@section('page-title', 'Customers')
@section('page-description', 'Manage your customer database')

@section('content')
<div class="space-y-6">
    <!-- Header Actions -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center space-y-4 sm:space-y-0">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Customers</h1>
            <p class="text-gray-600">Manage your customer relationships and credit accounts</p>
        </div>
        <a href="{{ route('customers.create') }}" 
           class="btn btn-primary">
            <i class="fas fa-user-plus mr-2"></i>
            Add Customer
        </a>
    </div>

    <!-- Filters and Search -->
    <div class="card">
        <form method="GET" action="{{ route('customers.index') }}" class="search-filters">
            <div class="filter-row">
                <div class="filter-group">
                    <label for="search" class="block text-sm font-medium text-gray-700 mb-1">Search</label>
                    <input type="text" 
                           name="search" 
                           id="search" 
                           value="{{ request('search') }}"
                           placeholder="Name, email, or phone..."
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                </div>
                
                <div class="filter-group">
                    <label for="type" class="block text-sm font-medium text-gray-700 mb-1">Type</label>
                    <select name="type" 
                            id="type"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <option value="">All Types</option>
                        <option value="retail" {{ request('type') === 'retail' ? 'selected' : '' }}>Retail</option>
                        <option value="wholesale" {{ request('type') === 'wholesale' ? 'selected' : '' }}>Wholesale</option>
                        <option value="corporate" {{ request('type') === 'corporate' ? 'selected' : '' }}>Corporate</option>
                    </select>
                </div>
                
                <div class="filter-group">
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                    <select name="status" 
                            id="status"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <option value="">All Status</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
                
                <div class="filter-group">
                    <label for="balance" class="block text-sm font-medium text-gray-700 mb-1">Balance</label>
                    <select name="balance" 
                            id="balance"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <option value="">All Balances</option>
                        <option value="overdue" {{ request('balance') === 'overdue' ? 'selected' : '' }}>With Balance</option>
                    </select>
                </div>
                
                <div class="filter-group">
                    <button type="submit" 
                            class="btn btn-secondary w-full">
                        <i class="fas fa-filter mr-2"></i>
                        Filter
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Customers Table -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">
                Customers ({{ $customers->total() }})
            </h3>
        </div>

        @if($customers->count() > 0)
            <!-- Desktop Table -->
            <div class="hidden md:block table-container">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Customer
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Contact Info
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Type & Status
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Sales & Spending
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Credit & Balance
                            </th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($customers as $customer)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10">
                                        <div class="h-10 w-10 rounded-full bg-blue-100 flex items-center justify-center">
                                            <i class="fas fa-user text-blue-600"></i>
                                        </div>
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">
                                            {{ $customer->name }}
                                        </div>
                                        <div class="text-sm text-gray-500">
                                            ID: {{ $customer->id }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $customer->email }}</div>
                                <div class="text-sm text-gray-500">{{ $customer->phone }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex flex-col space-y-1">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                        {{ $customer->type === 'retail' ? 'bg-blue-100 text-blue-800' : 
                                           ($customer->type === 'wholesale' ? 'bg-green-100 text-green-800' : 'bg-purple-100 text-purple-800') }}">
                                        {{ ucfirst($customer->type) }}
                                    </span>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                        {{ $customer->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                        {{ $customer->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $customer->total_sales ?? 0 }} sales</div>
                                <div class="text-sm text-gray-500">₦{{ number_format($customer->total_spent ?? 0) }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">₦{{ number_format($customer->credit_limit) }}</div>
                                <div class="text-sm {{ $customer->balance > 0 ? 'text-red-600' : 'text-green-600' }}">
                                    Balance: ₦{{ number_format($customer->balance) }}
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <div class="flex justify-end space-x-2">
                                    <a href="{{ route('customers.show', $customer) }}" 
                                       class="text-blue-600 hover:text-blue-900">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('customers.edit', $customer) }}" 
                                       class="text-indigo-600 hover:text-indigo-900">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('customers.destroy', $customer) }}" 
                                          method="POST" 
                                          class="inline"
                                          onsubmit="return confirm('Are you sure you want to delete this customer?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="text-red-600 hover:text-red-900">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <!-- Mobile Cards -->
            <div class="md:hidden">
                @foreach($customers as $customer)
                <div class="border-b border-gray-200 p-4 hover:bg-gray-50">
                    <div class="flex items-start justify-between">
                        <div class="flex items-center space-x-3 flex-1 min-w-0">
                            <div class="flex-shrink-0 h-12 w-12">
                                <div class="h-12 w-12 rounded-full bg-blue-100 flex items-center justify-center">
                                    <i class="fas fa-user text-blue-600 text-lg"></i>
                                </div>
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="text-sm font-medium text-gray-900 truncate">{{ $customer->name }}</div>
                                <div class="text-sm text-gray-500 truncate">{{ $customer->email }}</div>
                                <div class="text-xs text-gray-400 mt-1">ID: {{ $customer->id }}</div>
                            </div>
                        </div>
                        
                        <div class="flex items-center space-x-2">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                {{ $customer->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ $customer->is_active ? 'Active' : 'Inactive' }}
                            </span>
                            
                            <div class="flex space-x-1">
                                <a href="{{ route('customers.show', $customer) }}" 
                                   class="p-2 text-blue-600 hover:text-blue-900 hover:bg-blue-50 rounded">
                                    <i class="fas fa-eye text-sm"></i>
                                </a>
                                
                                <a href="{{ route('customers.edit', $customer) }}" 
                                   class="p-2 text-indigo-600 hover:text-indigo-900 hover:bg-indigo-50 rounded">
                                    <i class="fas fa-edit text-sm"></i>
                                </a>
                                
                                <form action="{{ route('customers.destroy', $customer) }}" 
                                      method="POST" 
                                      class="inline"
                                      onsubmit="return confirm('Are you sure you want to delete this customer?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="p-2 text-red-600 hover:text-red-900 hover:bg-red-50 rounded">
                                        <i class="fas fa-trash text-sm"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Customer Details Row -->
                    <div class="mt-3 grid grid-cols-2 gap-4">
                        <div>
                            <div class="flex items-center mb-1">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                    {{ $customer->type === 'retail' ? 'bg-blue-100 text-blue-800' : 
                                       ($customer->type === 'wholesale' ? 'bg-green-100 text-green-800' : 'bg-purple-100 text-purple-800') }}">
                                    {{ ucfirst($customer->type) }}
                                </span>
                            </div>
                            <div class="text-sm text-gray-900">{{ $customer->phone }}</div>
                        </div>
                        
                        <div>
                            <div class="text-sm font-medium text-gray-900">{{ $customer->total_sales ?? 0 }} sales</div>
                            <div class="text-sm text-gray-500">₦{{ number_format($customer->total_spent ?? 0) }}</div>
                        </div>
                    </div>
                    
                    <!-- Credit & Balance Row -->
                    <div class="mt-2 grid grid-cols-2 gap-4">
                        <div>
                            <div class="text-xs text-gray-600">Credit Limit</div>
                            <div class="text-sm font-medium text-gray-900">₦{{ number_format($customer->credit_limit) }}</div>
                        </div>
                        <div>
                            <div class="text-xs text-gray-600">Balance</div>
                            <div class="text-sm font-medium {{ $customer->balance > 0 ? 'text-red-600' : 'text-green-600' }}">
                                ₦{{ number_format($customer->balance) }}
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="pagination">
                {{ $customers->links() }}
            </div>
        @else
            <div class="text-center py-12">
                <i class="fas fa-users text-gray-400 text-4xl mb-4"></i>
                <h3 class="text-lg font-medium text-gray-900 mb-2">No customers found</h3>
                <p class="text-gray-500 mb-6">Get started by adding your first customer.</p>
                <a href="{{ route('customers.create') }}" 
                   class="btn btn-primary">
                    <i class="fas fa-user-plus mr-2"></i>
                    Add Customer
                </a>
            </div>
        @endif
    </div>

    <!-- Customer Statistics -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-lg shadow p-4">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-blue-100">
                    <i class="fas fa-users text-blue-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Customers</p>
                    <p class="text-xl md:text-2xl font-bold text-gray-900">{{ number_format($customers->total()) }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-4">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-100">
                    <i class="fas fa-user-check text-green-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Active Customers</p>
                    <p class="text-xl md:text-2xl font-bold text-gray-900">{{ number_format($customers->where('is_active', true)->count()) }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-4">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-yellow-100">
                    <i class="fas fa-credit-card text-yellow-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">With Balance</p>
                    <p class="text-xl md:text-2xl font-bold text-gray-900">{{ number_format($customers->where('balance', '>', 0)->count()) }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-4">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-purple-100">
                    <i class="fas fa-building text-purple-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Corporate</p>
                    <p class="text-xl md:text-2xl font-bold text-gray-900">{{ number_format($customers->where('type', 'corporate')->count()) }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
