@extends('layouts.app')

@section('title', 'Edit Product - Inventory Pro')

@section('page-title', 'Edit Product')
@section('page-description', 'Update product information')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-lg shadow p-6">
        <form method="POST" action="{{ route('products.update', $product) }}" class="space-y-6">
            @csrf
            @method('PUT')
            
            <!-- Basic Information -->
            <div class="border-b border-gray-200 pb-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Basic Information</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Product Name -->
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                            Product Name <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               name="name" 
                               id="name" 
                               value="{{ old('name', $product->name) }}"
                               required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('name') border-red-500 @enderror"
                               placeholder="e.g., 12V Car Battery 60Ah">
                        @error('name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- SKU -->
                    <div>
                        <label for="sku" class="block text-sm font-medium text-gray-700 mb-2">
                            SKU
                        </label>
                        <input type="text" 
                               name="sku" 
                               id="sku" 
                               value="{{ old('sku', $product->sku) }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('sku') border-red-500 @enderror"
                               placeholder="e.g., BAT-001 (optional)">
                        @error('sku')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Category -->
                    <div>
                        <label for="category_id" class="block text-sm font-medium text-gray-700 mb-2">
                            Category
                        </label>
                        <select name="category_id" 
                                id="category_id" 
                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('category_id') border-red-500 @enderror">
                            <option value="">No category (optional)</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Unit -->
                    <div>
                        <label for="unit" class="block text-sm font-medium text-gray-700 mb-2">
                            Unit
                        </label>
                        <input type="text" 
                               name="unit" 
                               id="unit" 
                               value="{{ old('unit', $product->unit) }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('unit') border-red-500 @enderror"
                               placeholder="e.g., piece, kg, liter (optional)">
                        @error('unit')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Description -->
                <div class="mt-6">
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                        Description
                    </label>
                    <textarea name="description" 
                              id="description" 
                              rows="3"
                              class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('description') border-red-500 @enderror"
                              placeholder="Product description...">{{ old('description', $product->description) }}</textarea>
                    @error('description')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Pricing -->
            <div class="border-b border-gray-200 pb-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Pricing Information</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- Cost Price -->
                    <div>
                        <label for="cost_price" class="block text-sm font-medium text-gray-700 mb-2">
                            Cost Price (₦) <span class="text-red-500">*</span>
                        </label>
                        <input type="number" 
                               name="cost_price" 
                               id="cost_price" 
                               value="{{ old('cost_price', $product->cost_price) }}"
                               step="0.01"
                               min="0"
                               required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('cost_price') border-red-500 @enderror"
                               placeholder="0.00">
                        @error('cost_price')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Suggested Price -->
                    <div>
                        <label for="suggested_price" class="block text-sm font-medium text-gray-700 mb-2">
                            Suggested Price (₦) <span class="text-red-500">*</span>
                        </label>
                        <input type="number" 
                               name="suggested_price" 
                               id="suggested_price" 
                               value="{{ old('suggested_price', $product->suggested_price) }}"
                               step="0.01"
                               min="0"
                               required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('suggested_price') border-red-500 @enderror"
                               placeholder="0.00">
                        @error('suggested_price')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Wholesale Price -->
                    <div>
                        <label for="wholesale_price" class="block text-sm font-medium text-gray-700 mb-2">
                            Wholesale Price (₦)
                        </label>
                        <input type="number" 
                               name="wholesale_price" 
                               id="wholesale_price" 
                               value="{{ old('wholesale_price', $product->wholesale_price) }}"
                               step="0.01"
                               min="0"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('wholesale_price') border-red-500 @enderror"
                               placeholder="0.00">
                        @error('wholesale_price')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Profit Display -->
                <div class="mt-4 p-4 bg-gray-50 rounded-lg">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                        <div>
                            <span class="font-medium text-gray-700">Profit Margin:</span>
                            <span class="ml-2 text-green-600 font-semibold">{{ $product->profit_margin }}%</span>
                        </div>
                        <div>
                            <span class="font-medium text-gray-700">Profit per Unit:</span>
                            <span class="ml-2 text-green-600 font-semibold">₦{{ number_format($product->profit_margin_amount, 2) }}</span>
                        </div>
                        <div>
                            <span class="font-medium text-gray-700">Total Value:</span>
                            <span class="ml-2 text-blue-600 font-semibold">₦{{ number_format($product->total_value, 2) }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Inventory -->
            <div class="border-b border-gray-200 pb-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Inventory Management</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Stock Quantity -->
                    <div>
                        <label for="stock_quantity" class="block text-sm font-medium text-gray-700 mb-2">
                            Stock Quantity <span class="text-red-500">*</span>
                        </label>
                        <input type="number" 
                               name="stock_quantity" 
                               id="stock_quantity" 
                               value="{{ old('stock_quantity', $product->stock_quantity) }}"
                               min="0"
                               required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('stock_quantity') border-red-500 @enderror"
                               placeholder="0">
                        @error('stock_quantity')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Minimum Stock Level -->
                    <div>
                        <label for="min_stock_level" class="block text-sm font-medium text-gray-700 mb-2">
                            Minimum Stock Level <span class="text-red-500">*</span>
                        </label>
                        <input type="number" 
                               name="min_stock_level" 
                               id="min_stock_level" 
                               value="{{ old('min_stock_level', $product->min_stock_level) }}"
                               min="0"
                               required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('min_stock_level') border-red-500 @enderror"
                               placeholder="5">
                        @error('min_stock_level')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Stock Status -->
                <div class="mt-4 p-4 rounded-lg {{ $product->is_low_stock ? 'bg-red-50 border border-red-200' : 'bg-green-50 border border-green-200' }}">
                    <div class="flex items-center">
                        <i class="fas {{ $product->is_low_stock ? 'fa-exclamation-triangle text-red-600' : 'fa-check-circle text-green-600' }} mr-2"></i>
                        <span class="text-sm font-medium {{ $product->is_low_stock ? 'text-red-800' : 'text-green-800' }}">
                            {{ $product->is_low_stock ? 'Low Stock Alert' : 'Stock Level Healthy' }}
                        </span>
                    </div>
                    <p class="text-xs {{ $product->is_low_stock ? 'text-red-700' : 'text-green-700' }} mt-1">
                        Current: {{ number_format($product->stock_quantity) }} {{ $product->unit }} | 
                        Minimum: {{ number_format($product->min_stock_level) }} {{ $product->unit }}
                    </p>
                </div>
            </div>

            <!-- Additional Information -->
            <div class="border-b border-gray-200 pb-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Additional Information</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Barcode -->
                    <div>
                        <label for="barcode" class="block text-sm font-medium text-gray-700 mb-2">
                            Barcode
                        </label>
                        <input type="text" 
                               name="barcode" 
                               id="barcode" 
                               value="{{ old('barcode', $product->barcode) }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('barcode') border-red-500 @enderror"
                               placeholder="e.g., 1234567890123">
                        @error('barcode')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Requires Serial Number -->
                    <div class="flex items-center">
                        <input type="checkbox" 
                               name="requires_serial" 
                               id="requires_serial" 
                               value="1"
                               {{ old('requires_serial', $product->requires_serial) ? 'checked' : '' }}
                               class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                        <label for="requires_serial" class="ml-2 block text-sm text-gray-700">
                            Requires Serial Number
                        </label>
                        <div class="ml-2">
                            <i class="fas fa-info-circle text-gray-400" title="Check this for products like batteries that need warranty tracking"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="flex justify-end space-x-4">
                <a href="{{ route('products.index') }}" 
                   class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Cancel
                </a>
                <button type="submit" 
                        class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    <i class="fas fa-save mr-2"></i>
                    Update Product
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Auto-calculate profit margin
    document.getElementById('cost_price').addEventListener('input', calculateProfit);
    document.getElementById('suggested_price').addEventListener('input', calculateProfit);
    
    function calculateProfit() {
        const costPrice = parseFloat(document.getElementById('cost_price').value) || 0;
        const suggestedPrice = parseFloat(document.getElementById('suggested_price').value) || 0;
        
        if (costPrice > 0 && suggestedPrice > 0) {
            const profit = suggestedPrice - costPrice;
            const margin = (profit / costPrice) * 100;
            
            // You can display this information if needed
            console.log(`Profit: ₦${profit.toFixed(2)}, Margin: ${margin.toFixed(1)}%`);
        }
    }
</script>
@endpush
