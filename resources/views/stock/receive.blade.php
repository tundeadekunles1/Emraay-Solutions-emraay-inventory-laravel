@extends('layouts.app')

@section('title', 'Receive Stock')

@section('content')
<div class="container mx-auto px-4 py-6">
    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Receive Stock</h1>
            <p class="text-gray-600 mt-1">Add new inventory batches with different cost prices</p>
        </div>
        <a href="{{ route('stock.index') }}" class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 flex items-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Back to Stock
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Stock Receiving Form -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Stock Receiving Form</h3>
            </div>
            <form action="{{ route('stock.receive.store') }}" method="POST" class="p-6">
                @csrf
                
                <!-- Display Errors -->
                @if($errors->any())
                    <div class="mb-6 bg-red-50 border border-red-200 rounded-lg p-4">
                        <h4 class="text-red-800 font-medium mb-2">Please fix the following errors:</h4>
                        <ul class="text-red-700 text-sm space-y-1">
                            @foreach($errors->all() as $error)
                                <li>• {{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                
                <!-- Product Selection -->
                <div class="mb-6">
                    <label for="product_id" class="block text-sm font-medium text-gray-700 mb-2">Select Product</label>
                    <select name="product_id" id="product_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                        <option value="">Choose a product...</option>
                        @foreach($products as $product)
                        <option value="{{ $product->id }}" data-product='@json($product)'>{{ $product->name }}@if($product->sku) ({{ $product->sku }})@endif</option>
                        @endforeach
                    </select>
                </div>

                <!-- Product Details (Hidden initially) -->
                <div id="product-details" class="hidden mb-6 p-4 bg-gray-50 rounded-lg">
                    <h4 class="font-medium text-gray-900 mb-3">Current Product Information</h4>
                    <div class="grid grid-cols-2 gap-4 text-sm">
                        <div>
                            <span class="text-gray-600">Current Stock:</span>
                            <span id="current-stock" class="font-medium"></span>
                        </div>
                        <div>
                            <span class="text-gray-600">Current Cost:</span>
                            <span id="current-cost" class="font-medium"></span>
                        </div>
                        <div>
                            <span class="text-gray-600">Suggested Price:</span>
                            <span id="current-selling" class="font-medium"></span>
                        </div>
                        <div>
                            <span class="text-gray-600">Profit Margin:</span>
                            <span id="current-margin" class="font-medium text-green-600"></span>
                        </div>
                    </div>
                </div>

                <!-- Quantity and Cost -->
                <div class="grid grid-cols-2 gap-4 mb-6">
                    <div>
                        <label for="quantity" class="block text-sm font-medium text-gray-700 mb-2">Quantity Received</label>
                        <input type="number" name="quantity" id="quantity" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" min="1" required>
                    </div>
                    <div>
                        <label for="cost_price" class="block text-sm font-medium text-gray-700 mb-2">Cost Price per Unit (₦)</label>
                        <input type="number" name="cost_price" id="cost_price" step="0.01" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" min="0" required>
                    </div>
                </div>

                <!-- Supplier and Batch Info -->
                <div class="grid grid-cols-2 gap-4 mb-6">
                    <div>
                        <label for="supplier" class="block text-sm font-medium text-gray-700 mb-2">Supplier (Optional)</label>
                        <input type="text" name="supplier" id="supplier" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label for="batch_number" class="block text-sm font-medium text-gray-700 mb-2">Batch Number (Optional)</label>
                        <input type="text" name="batch_number" id="batch_number" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>

                <!-- Expiry Date -->
                <div class="mb-6">
                    <label for="expiry_date" class="block text-sm font-medium text-gray-700 mb-2">Expiry Date (Optional)</label>
                    <input type="date" name="expiry_date" id="expiry_date" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <!-- Notes -->
                <div class="mb-6">
                    <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">Notes (Optional)</label>
                    <textarea name="notes" id="notes" rows="3" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                </div>

                <!-- Suggested Price Update -->
                <div class="mb-6 p-4 bg-blue-50 rounded-lg">
                    <div class="flex items-center mb-3">
                        <input type="hidden" name="update_selling_price" value="0">
                        <input type="checkbox" name="update_selling_price" id="update_selling_price" value="1" class="mr-2">
                        <label for="update_selling_price" class="text-sm font-medium text-gray-700">Update suggested price for this product</label>
                    </div>
                    <div id="selling-price-input" class="hidden">
                        <label for="new_suggested_price" class="block text-sm font-medium text-gray-700 mb-2">New Suggested Price (₦)</label>
                        <input type="number" name="new_suggested_price" id="new_suggested_price" step="0.01" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" min="0">
                    </div>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="w-full bg-blue-600 text-white py-2 px-4 rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    Receive Stock
                </button>
            </form>
        </div>

        <!-- Batch Preview -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Batch Preview</h3>
            </div>
            <div class="p-6">
                <div id="batch-preview" class="text-gray-500 text-center">
                    <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <p>Select a product to see batch preview</p>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const productSelect = document.getElementById('product_id');
    const productDetails = document.getElementById('product-details');
    const batchPreview = document.getElementById('batch-preview');
    const updateSellingPrice = document.getElementById('update_selling_price');
    const sellingPriceInput = document.getElementById('selling-price-input');

    // Show/hide selling price update option
    updateSellingPrice.addEventListener('change', function() {
        if (this.checked) {
            sellingPriceInput.classList.remove('hidden');
        } else {
            sellingPriceInput.classList.add('hidden');
        }
    });

    // Handle product selection
    productSelect.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        if (selectedOption.value) {
            const product = JSON.parse(selectedOption.dataset.product);
            showProductDetails(product);
            showBatchPreview(product);
        } else {
            hideProductDetails();
            hideBatchPreview();
        }
    });

    function showProductDetails(product) {
        document.getElementById('current-stock').textContent = product.stock_quantity + ' ' + product.unit;
        document.getElementById('current-cost').textContent = '₦' + parseFloat(product.cost_price).toLocaleString();
        document.getElementById('current-selling').textContent = '₦' + parseFloat(product.suggested_price).toLocaleString();
        
        const profitMargin = ((product.suggested_price - product.cost_price) / product.cost_price * 100).toFixed(1);
        document.getElementById('current-margin').textContent = profitMargin + '%';
        
        productDetails.classList.remove('hidden');
    }

    function hideProductDetails() {
        productDetails.classList.add('hidden');
    }

    function showBatchPreview(product) {
        batchPreview.innerHTML = `
            <div class="space-y-4">
                <div class="text-center">
                    <h4 class="font-medium text-gray-900">${product.name}</h4>
                    <p class="text-sm text-gray-500">${product.sku}</p>
                </div>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Current Stock:</span>
                        <span class="font-medium">${product.stock_quantity} ${product.unit}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Current Cost:</span>
                        <span class="font-medium">₦${parseFloat(product.cost_price).toLocaleString()}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Suggested Price:</span>
                        <span class="font-medium">₦${parseFloat(product.suggested_price).toLocaleString()}</span>
                    </div>
                </div>
                <div class="p-3 bg-yellow-50 rounded-lg">
                    <p class="text-sm text-yellow-800">
                        <strong>Note:</strong> After receiving new stock, the system will automatically calculate a weighted average cost based on current and new inventory.
                    </p>
                </div>
            </div>
        `;
    }

    function hideBatchPreview() {
        batchPreview.innerHTML = `
            <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
            </svg>
            <p>Select a product to see batch preview</p>
        `;
    }
});
</script>
@endpush
@endsection
