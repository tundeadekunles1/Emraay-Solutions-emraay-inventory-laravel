@extends('layouts.app')

@section('title', 'Invoice Management')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col lg:flex-row lg:justify-between lg:items-center space-y-4 lg:space-y-0">
        <div>
            <h1 class="text-2xl lg:text-3xl font-bold text-gray-900">Invoice Management</h1>
            <p class="text-sm lg:text-base text-gray-600">Create, manage, and track customer invoices</p>
        </div>
        <div class="flex flex-col sm:flex-row items-start sm:items-center space-y-3 sm:space-y-0 sm:space-x-3">
            <!-- Export Button -->
            <form action="{{ route('invoices.export') }}" method="POST" class="inline">
                @csrf
                <input type="hidden" name="date_from" value="{{ request('date_from') }}">
                <input type="hidden" name="date_to" value="{{ request('date_to') }}">
                <input type="hidden" name="status" value="{{ request('status') }}">
                <button type="submit" class="w-full sm:w-auto bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded-lg transition-colors text-sm">
                    <i class="fas fa-download mr-2"></i>Export Excel
                </button>
            </form>
            
            <!-- Create Invoice Button -->
            <a href="{{ route('invoices.create') }}" 
               class="w-full sm:w-auto bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg transition-colors text-sm">
                <i class="fas fa-plus mr-2"></i>Create Invoice
            </a>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-lg shadow p-4">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-blue-100">
                    <i class="fas fa-file-invoice text-blue-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Invoices</p>
                    <p class="text-xl md:text-2xl font-bold text-gray-900">{{ number_format($stats['total']) }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-4">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-orange-100">
                    <i class="fas fa-clock text-orange-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Draft</p>
                    <p class="text-xl md:text-2xl font-bold text-gray-900">{{ number_format($stats['draft']) }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-4">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-blue-100">
                    <i class="fas fa-paper-plane text-blue-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Sent</p>
                    <p class="text-xl md:text-2xl font-bold text-gray-900">{{ number_format($stats['sent']) }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-4">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-100">
                    <i class="fas fa-check-circle text-green-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Paid</p>
                    <p class="text-xl md:text-2xl font-bold text-gray-900">{{ number_format($stats['paid']) }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Outstanding Amount Alert -->
    @if($stats['outstandingAmount'] > 0)
    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
        <div class="flex items-center">
            <i class="fas fa-exclamation-triangle text-yellow-600 mr-3"></i>
            <div>
                <h3 class="text-lg font-medium text-yellow-800">Outstanding Amount</h3>
                <p class="text-yellow-700">₦{{ number_format($stats['outstandingAmount']) }} in unpaid invoices</p>
            </div>
        </div>
    </div>
    @endif

    <!-- Search and Filters -->
    <div class="bg-white rounded-lg shadow p-6">
        <form method="GET" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label for="search" class="block text-sm font-medium text-gray-700 mb-1">Search</label>
                    <input type="text" 
                           name="search" 
                           id="search" 
                           value="{{ request('search') }}"
                           placeholder="Invoice # or Customer"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                    <select name="status" id="status" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">All Status</option>
                        <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="sent" {{ request('status') === 'sent' ? 'selected' : '' }}>Sent</option>
                        <option value="paid" {{ request('status') === 'paid' ? 'selected' : '' }}>Paid</option>
                        <option value="overdue" {{ request('status') === 'overdue' ? 'selected' : '' }}>Overdue</option>
                        <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>
                
                <div>
                    <label for="date_from" class="block text-sm font-medium text-gray-700 mb-1">From Date</label>
                    <input type="date" 
                           name="date_from" 
                           id="date_from" 
                           value="{{ request('date_from') }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                
                <div>
                    <label for="date_to" class="block text-sm font-medium text-gray-700 mb-1">To Date</label>
                    <input type="date" 
                           name="date_to" 
                           id="date_to" 
                           value="{{ request('date_to') }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
            </div>
            
            <div class="flex justify-between items-center">
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
                    <i class="fas fa-search mr-2"></i>Search
                </button>
                
                @if(request('search') || request('status') || request('date_from') || request('date_to'))
                    <a href="{{ route('invoices.index') }}" class="text-gray-600 hover:text-gray-800">
                        <i class="fas fa-times mr-2"></i>Clear Filters
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Invoices Table -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">Invoices ({{ $invoices->total() }})</h3>
        </div>
        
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
                            Amount
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Status
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Due Date
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Actions
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($invoices as $invoice)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-10 w-10">
                                    <div class="h-10 w-10 rounded-lg bg-blue-100 flex items-center justify-center">
                                        <i class="fas fa-file-invoice text-blue-600"></i>
                                    </div>
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-medium text-gray-900">
                                        <a href="{{ route('invoices.show', $invoice) }}" class="text-blue-600 hover:text-blue-900">
                                            {{ $invoice->invoice_number }}
                                        </a>
                                    </div>
                                    <div class="text-sm text-gray-500">{{ $invoice->invoice_date->format('M d, Y') }}</div>
                                </div>
                            </div>
                        </td>
                        
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">{{ $invoice->customer->name }}</div>
                            <div class="text-sm text-gray-500">{{ $invoice->customer->email }}</div>
                        </td>
                        
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">₦{{ number_format($invoice->total_amount) }}</div>
                            @if($invoice->outstanding_amount > 0)
                                <div class="text-xs text-red-600">₦{{ number_format($invoice->outstanding_amount) }} outstanding</div>
                            @endif
                        </td>
                        
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-{{ $invoice->status_color }}-100 text-{{ $invoice->status_color }}-800">
                                {{ $invoice->status_display }}
                            </span>
                            @if($invoice->is_overdue)
                                <div class="text-xs text-red-600 mt-1">Overdue</div>
                            @endif
                        </td>
                        
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $invoice->due_date->format('M d, Y') }}
                        </td>
                        
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex space-x-2">
                                <a href="{{ route('invoices.show', $invoice) }}" 
                                   class="text-blue-600 hover:text-blue-900"
                                   title="View Invoice">
                                    <i class="fas fa-eye"></i>
                                </a>
                                
                                <!-- View PDF Button -->
                                <a href="{{ route('invoices.view-pdf', $invoice) }}" 
                                   target="_blank"
                                   class="text-green-600 hover:text-green-900"
                                   title="View PDF">
                                    <i class="fas fa-file-pdf"></i>
                                </a>
                                
                                <!-- Download PDF Button -->
                                <a href="{{ route('invoices.pdf', $invoice) }}" 
                                   class="text-purple-600 hover:text-purple-900"
                                   title="Download PDF">
                                    <i class="fas fa-download"></i>
                                </a>
                                
                                <!-- Send Email Button -->
                                @if($invoice->customer->email)
                                    <form action="{{ route('invoices.send-email', $invoice) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" 
                                                class="text-pink-600 hover:text-pink-900"
                                                title="Send Email to {{ $invoice->customer->email }}"
                                                onclick="return confirm('Send invoice email to {{ $invoice->customer->email }}?')">
                                            <i class="fas fa-envelope"></i>
                                        </button>
                                    </form>
                                @endif
                                
                                @if($invoice->status !== 'paid')
                                    <a href="{{ route('invoices.edit', $invoice) }}" 
                                       class="text-indigo-600 hover:text-indigo-900"
                                       title="Edit Invoice">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                @endif
                                
                                @if($invoice->status === 'draft')
                                    <form action="{{ route('invoices.update-status', $invoice) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="sent">
                                        <button type="submit" class="text-green-600 hover:text-green-900" title="Send Invoice">
                                            <i class="fas fa-paper-plane"></i>
                                        </button>
                                    </form>
                                @endif
                                
                                @if($invoice->status !== 'paid' && $invoice->status !== 'cancelled')
                                    <form action="{{ route('invoices.destroy', $invoice) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="text-red-600 hover:text-red-900"
                                                onclick="return confirm('Are you sure you want to delete this invoice?')"
                                                title="Delete Invoice">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-4 text-center text-gray-500">
                            <div class="py-8">
                                <i class="fas fa-file-invoice text-4xl text-gray-300 mb-4"></i>
                                <p class="text-lg font-medium text-gray-400">No invoices found</p>
                                <p class="text-gray-500">Create your first invoice to get started</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Mobile Cards -->
        <div class="md:hidden">
            @forelse($invoices as $invoice)
            <div class="border-b border-gray-200 p-4 hover:bg-gray-50">
                <div class="flex items-start justify-between">
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center space-x-3 mb-2">
                            <div class="flex-shrink-0 h-10 w-10">
                                <div class="h-10 w-10 rounded-lg bg-blue-100 flex items-center justify-center">
                                    <i class="fas fa-file-invoice text-blue-600"></i>
                                </div>
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="text-sm font-medium text-gray-900 truncate">
                                    <a href="{{ route('invoices.show', $invoice) }}" class="text-blue-600 hover:text-blue-900">
                                        {{ $invoice->invoice_number }}
                                    </a>
                                </div>
                                <div class="text-sm text-gray-500">{{ $invoice->invoice_date->format('M d, Y') }}</div>
                            </div>
                        </div>
                        
                        <div class="text-sm text-gray-900 mb-2">
                            <div class="font-medium">{{ $invoice->customer->name }}</div>
                            <div class="text-gray-500">{{ $invoice->customer->email }}</div>
                        </div>
                        
                        <div class="flex items-center space-x-2 mb-2">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-{{ $invoice->status_color }}-100 text-{{ $invoice->status_color }}-800">
                                {{ $invoice->status_display }}
                            </span>
                            @if($invoice->is_overdue)
                                <span class="text-xs text-red-600">Overdue</span>
                            @endif
                        </div>
                    </div>
                    
                    <div class="flex items-center space-x-2">
                        <div class="flex space-x-1">
                            <a href="{{ route('invoices.show', $invoice) }}" 
                               class="p-2 text-blue-600 hover:text-blue-900 hover:bg-blue-50 rounded"
                               title="View Invoice">
                                <i class="fas fa-eye text-sm"></i>
                            </a>
                            
                            <a href="{{ route('invoices.view-pdf', $invoice) }}" 
                               target="_blank"
                               class="p-2 text-green-600 hover:text-green-900 hover:bg-green-50 rounded"
                               title="View PDF">
                                <i class="fas fa-file-pdf text-sm"></i>
                            </a>
                            
                            <a href="{{ route('invoices.pdf', $invoice) }}" 
                               class="p-2 text-purple-600 hover:text-purple-900 hover:bg-purple-50 rounded"
                               title="Download PDF">
                                <i class="fas fa-download text-sm"></i>
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- Invoice Details Row -->
                <div class="mt-3 grid grid-cols-2 gap-4">
                    <div>
                        <div class="text-xs text-gray-600">Amount</div>
                        <div class="text-sm font-medium text-gray-900">₦{{ number_format($invoice->total_amount) }}</div>
                        @if($invoice->outstanding_amount > 0)
                            <div class="text-xs text-red-600">₦{{ number_format($invoice->outstanding_amount) }} outstanding</div>
                        @endif
                    </div>
                    
                    <div>
                        <div class="text-xs text-gray-600">Due Date</div>
                        <div class="text-sm font-medium text-gray-900">{{ $invoice->due_date->format('M d, Y') }}</div>
                    </div>
                </div>
            </div>
            @empty
            <div class="px-6 py-12 text-center">
                <i class="fas fa-file-invoice text-gray-400 text-4xl mb-4"></i>
                <h3 class="text-lg font-medium text-gray-900 mb-2">No invoices found</h3>
                <p class="text-gray-500 mb-6">Create your first invoice to get started.</p>
                <a href="{{ route('invoices.create') }}" 
                   class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150">
                    <i class="fas fa-plus mr-2"></i>
                    Create Invoice
                </a>
            </div>
            @endforelse
        </div>
        
        @if($invoices->hasPages())
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $invoices->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
