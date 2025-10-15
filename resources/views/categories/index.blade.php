@extends('layouts.app')

@section('title', 'Categories - Inventory Pro')

@section('page-title', 'Categories')
@section('page-description', 'Manage your product categories')

@section('content')
<div class="space-y-6">
    <!-- Header Actions -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center space-y-4 sm:space-y-0">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Categories</h1>
            <p class="text-gray-600">Organize your products into categories</p>
        </div>
        <a href="{{ route('categories.create') }}" 
           class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150">
            <i class="fas fa-plus mr-2"></i>
            Add Category
        </a>
    </div>

    <!-- Search -->
    <div class="bg-white rounded-lg shadow p-6">
        <form method="GET" action="{{ route('categories.index') }}" class="flex space-x-4">
            <div class="flex-1">
                <label for="search" class="sr-only">Search categories</label>
                <input type="text" 
                       name="search" 
                       id="search" 
                       value="{{ request('search') }}"
                       placeholder="Search categories..."
                       class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
            </div>
            <button type="submit" 
                    class="px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500">
                <i class="fas fa-search mr-2"></i>
                Search
            </button>
        </form>
    </div>

    <!-- Categories Table -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">
                Categories ({{ $categories->total() }})
            </h3>
        </div>

        @if($categories->count() > 0)
            <!-- Desktop Table -->
            <div class="hidden md:block overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Category
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Products
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Color & Icon
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Sort Order
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Status
                            </th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($categories as $category)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10">
                                        <div class="h-10 w-10 rounded-lg flex items-center justify-center" style="background-color: {{ $category->color }}">
                                            @if($category->icon)
                                                <i class="{{ $category->icon }} text-white text-lg"></i>
                                            @else
                                                <i class="fas fa-tag text-white text-lg"></i>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">{{ $category->name }}</div>
                                        <div class="text-sm text-gray-500">{{ Str::limit($category->description, 50) }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ number_format($category->products_count) }} products</div>
                                @if($category->products_count > 0)
                                    <div class="text-xs text-gray-500">
                                        <a href="{{ route('products.index', ['category' => $category->id]) }}" 
                                           class="text-blue-600 hover:text-blue-800">
                                            View products →
                                        </a>
                                    </div>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center space-x-3">
                                    <div class="w-6 h-6 rounded-full border border-gray-300" style="background-color: {{ $category->color }}"></div>
                                    <span class="text-sm text-gray-900 font-mono">{{ $category->color }}</span>
                                </div>
                                @if($category->icon)
                                    <div class="text-xs text-gray-500 mt-1">
                                        <i class="{{ $category->icon }} mr-1"></i>
                                        {{ $category->icon }}
                                    </div>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-sm text-gray-900">{{ $category->sort_order }}</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $category->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $category->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <div class="flex items-center justify-end space-x-2">
                                    <a href="{{ route('categories.show', $category) }}" 
                                       class="text-blue-600 hover:text-blue-900 p-1">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('categories.edit', $category) }}" 
                                       class="text-indigo-600 hover:text-indigo-900 p-1">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form method="POST" action="{{ route('categories.destroy', $category) }}" 
                                          class="inline" 
                                          onsubmit="return confirm('Are you sure you want to delete this category?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900 p-1">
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
                @foreach($categories as $category)
                <div class="border-b border-gray-200 p-4 hover:bg-gray-50">
                    <div class="flex items-start justify-between">
                        <div class="flex items-center space-x-3 flex-1 min-w-0">
                            <div class="flex-shrink-0 h-12 w-12">
                                <div class="h-12 w-12 rounded-lg flex items-center justify-center" style="background-color: {{ $category->color }}">
                                    @if($category->icon)
                                        <i class="{{ $category->icon }} text-white text-lg"></i>
                                    @else
                                        <i class="fas fa-tag text-white text-lg"></i>
                                    @endif
                                </div>
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="text-sm font-medium text-gray-900 truncate">{{ $category->name }}</div>
                                <div class="text-sm text-gray-500 truncate">{{ Str::limit($category->description, 40) }}</div>
                                <div class="text-xs text-gray-400 mt-1">Sort: {{ $category->sort_order }}</div>
                            </div>
                        </div>
                        
                        <div class="flex items-center space-x-2">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $category->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ $category->is_active ? 'Active' : 'Inactive' }}
                            </span>
                            
                            <div class="flex space-x-1">
                                <a href="{{ route('categories.show', $category) }}" 
                                   class="p-2 text-blue-600 hover:text-blue-900 hover:bg-blue-50 rounded">
                                    <i class="fas fa-eye text-sm"></i>
                                </a>
                                
                                <a href="{{ route('categories.edit', $category) }}" 
                                   class="p-2 text-indigo-600 hover:text-indigo-900 hover:bg-indigo-50 rounded">
                                    <i class="fas fa-edit text-sm"></i>
                                </a>
                                
                                <form method="POST" action="{{ route('categories.destroy', $category) }}" 
                                      class="inline" 
                                      onsubmit="return confirm('Are you sure you want to delete this category?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 text-red-600 hover:text-red-900 hover:bg-red-50 rounded">
                                        <i class="fas fa-trash text-sm"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Category Details Row -->
                    <div class="mt-3 grid grid-cols-2 gap-4">
                        <div>
                            <div class="text-xs text-gray-600">Products</div>
                            <div class="text-sm font-medium text-gray-900">{{ number_format($category->products_count) }} products</div>
                            @if($category->products_count > 0)
                                <div class="text-xs text-blue-600 mt-1">
                                    <a href="{{ route('products.index', ['category' => $category->id]) }}" 
                                       class="hover:text-blue-800">
                                        View products →
                                    </a>
                                </div>
                            @endif
                        </div>
                        
                        <div>
                            <div class="text-xs text-gray-600">Color & Icon</div>
                            <div class="flex items-center space-x-2 mt-1">
                                <div class="w-4 h-4 rounded-full border border-gray-300" style="background-color: {{ $category->color }}"></div>
                                <span class="text-xs text-gray-900 font-mono">{{ $category->color }}</span>
                            </div>
                            @if($category->icon)
                                <div class="text-xs text-gray-500 mt-1">
                                    <i class="{{ $category->icon }} mr-1"></i>
                                    {{ $category->icon }}
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $categories->links() }}
            </div>
        @else
            <div class="px-6 py-12 text-center">
                <i class="fas fa-tags text-gray-400 text-4xl mb-4"></i>
                <h3 class="text-lg font-medium text-gray-900 mb-2">No categories found</h3>
                <p class="text-gray-500 mb-6">
                    @if(request('search'))
                        Try adjusting your search terms.
                    @else
                        Get started by adding your first category.
                    @endif
                </p>
                <a href="{{ route('categories.create') }}" 
                   class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150">
                    <i class="fas fa-plus mr-2"></i>
                    Add Category
                </a>
            </div>
        @endif
    </div>

    <!-- Category Statistics -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        <div class="bg-white rounded-lg shadow p-4">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-blue-100">
                    <i class="fas fa-tags text-blue-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Categories</p>
                    <p class="text-xl md:text-2xl font-bold text-gray-900">{{ $categories->total() }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-4">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-100">
                    <i class="fas fa-check-circle text-green-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Active Categories</p>
                    <p class="text-xl md:text-2xl font-bold text-gray-900">{{ $categories->where('is_active', true)->count() }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-4">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-yellow-100">
                    <i class="fas fa-boxes text-yellow-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Products</p>
                    <p class="text-xl md:text-2xl font-bold text-gray-900">{{ $categories->sum('products_count') }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Auto-submit search form
    document.getElementById('search').addEventListener('input', function() {
        if (this.value.length >= 3 || this.value.length === 0) {
            this.form.submit();
        }
    });
</script>
@endpush
