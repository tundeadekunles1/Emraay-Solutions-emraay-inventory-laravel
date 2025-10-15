@extends('layouts.app')

@section('title', 'POS - Point of Sale - Inventory Pro')

@section('page-title', 'Point of Sale')
@section('page-description', 'Process sales and manage transactions')

@section('content')
<div class="space-y-6" id="pos-container">
    <!-- Mobile Status Bar -->
    <div class="md:hidden bg-yellow-50 border border-yellow-200 rounded-lg p-3 mb-4">
        <div class="flex items-center justify-between">
            <div class="flex items-center">
                <i class="fas fa-mobile-alt text-yellow-600 mr-2"></i>
                <span class="text-sm font-medium text-yellow-800">Mobile Mode</span>
            </div>
            <div class="flex items-center space-x-2">
                <div class="w-2 h-2 rounded-full bg-green-500" id="connection-status"></div>
                <span class="text-xs text-yellow-700" id="connection-text">Online</span>
            </div>
        </div>
    </div>

    <!-- POS Header -->
    <div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-lg shadow-lg p-4 md:p-6 text-white">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between space-y-4 md:space-y-0">
            <div>
                <h1 class="text-2xl md:text-3xl font-bold">Point of Sale</h1>
                <p class="text-blue-100 text-sm md:text-base">Process sales with multiple payment methods</p>
            </div>
            <div class="text-center md:text-right">
                <div class="text-xl md:text-2xl font-bold" id="total-amount">₦0.00</div>
                <div class="text-blue-100 text-sm">Total Amount</div>
            </div>
        </div>
        <div class="mt-4 flex flex-wrap items-center justify-center md:justify-start space-x-2 md:space-x-4">
            <span class="bg-blue-500 px-3 py-1 rounded-full text-sm">
                <i class="fas fa-shopping-cart mr-2"></i>
                <span id="cart-count">0</span> items
            </span>
            <span class="bg-green-500 px-3 py-1 rounded-full text-sm">
                <i class="fas fa-clock mr-2"></i>
                <span id="current-time"></span>
            </span>
        </div>
    </div>

    <!-- Mobile Bottom Navigation (Mobile Only) -->
    <div class="md:hidden fixed bottom-0 left-0 right-0 bg-white border-t border-gray-200 z-50">
        <div class="flex items-center justify-around py-2">
            <button onclick="scrollToProducts()" class="flex flex-col items-center p-2 text-blue-600">
                <i class="fas fa-boxes text-lg mb-1"></i>
                <span class="text-xs">Products</span>
            </button>
            <button onclick="scrollToCart()" class="flex flex-col items-center p-2 text-gray-600">
                <i class="fas fa-shopping-cart text-lg mb-1"></i>
                <span class="text-xs">Cart</span>
            </button>
            <button onclick="scrollToPayment()" class="flex flex-col items-center p-2 text-gray-600">
                <i class="fas fa-credit-card text-lg mb-1"></i>
                <span class="text-xs">Payment</span>
            </button>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 md:gap-6 pb-20 md:pb-6">
        <!-- Product Selection Panel -->
        <div class="lg:col-span-2 space-y-6" id="products-section">
            <!-- Product Search and Categories -->
            <div class="bg-white rounded-lg shadow p-4 md:p-6">
                <div class="flex flex-col md:flex-row space-y-3 md:space-y-0 md:space-x-4">
                    <div class="flex-1">
                        <input type="text"
                               id="search-input"
                               oninput="filterProducts()"
                               placeholder="Search products by name or SKU..."
                               class="w-full px-4 py-3 md:py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-base md:text-sm">
                    </div>
                    <select id="category-select"
                            onchange="filterProducts()"
                            class="px-4 py-3 md:py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-base md:text-sm">
                        <option value="">All Categories</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>


                <!-- Products Grid - Mobile Optimized -->
                <div id="products-grid" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-2 md:gap-4 max-h-96 md:max-h-96 overflow-y-auto mt-4">
                    <div class="text-center text-gray-500 py-8">
                        <i class="fas fa-spinner fa-spin text-2xl mb-2"></i>
                        <p>Loading products...</p>
                    </div>
                </div>
            </div>

            <!-- Cart Items -->
            <div class="bg-white rounded-lg shadow p-4 md:p-6" id="cart-section">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Cart Items</h3>
                <div id="cart-items" class="space-y-3">
                    <div class="text-center text-gray-500 py-8">
                        <i class="fas fa-shopping-cart text-2xl mb-2"></i>
                        <p>Cart is empty</p>
                    </div>
                </div>

                <!-- Cart Summary -->
                <div class="mt-4 pt-4 border-t border-gray-200">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 md:gap-4 text-sm">
                        <div>
                            <span class="text-gray-600">Subtotal:</span>
                            <span id="cart-subtotal" class="ml-2 font-medium">₦0.00</span>
                        </div>
                        <div>
                            <span class="text-gray-600">Items:</span>
                            <span id="cart-item-count" class="ml-2 font-medium">0</span>
                        </div>
                        <div>
                            <span class="text-gray-600">Total Profit:</span>
                            <span id="cart-profit" class="ml-2 font-medium text-green-600">₦0.00</span>
                        </div>
                        <div>
                            <span class="text-gray-600">Profit Margin:</span>
                            <span id="cart-margin" class="ml-2 font-medium text-green-600">0.0%</span>
                        </div>
                        <div>
                            <span class="text-gray-600">Battery Items:</span>
                            <span id="battery-count" class="ml-2 font-medium">0</span>
                        </div>
                        <div>
                            <span class="text-gray-600">Missing Serials:</span>
                            <span id="missing-serials" class="ml-2 font-medium text-red-600">0</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Payment and Checkout Panel -->
        <div class="space-y-6" id="payment-section">
            <!-- Customer Information -->
            <div class="bg-white rounded-lg shadow p-4 md:p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Customer Information</h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Customer Name</label>
                        <input type="text"
                               name="customer_name"
                               placeholder="Enter customer name (optional)"
                               class="w-full px-3 py-3 md:py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-base md:text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                        <input type="email"
                               name="customer_email"
                               placeholder="Enter email address (optional)"
                               class="w-full px-3 py-3 md:py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-base md:text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Phone Number</label>
                        <input type="tel"
                               name="customer_phone"
                               placeholder="Enter phone number (optional)"
                               class="w-full px-3 py-3 md:py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-base md:text-sm">
                    </div>
                </div>
                <p class="text-xs text-gray-500 mt-2">Customer information is optional. Leave blank for walk-in customers.</p>
            </div>

            <!-- Payment Methods - Mobile Optimized -->
            <div  class="bg-white rounded-lg shadow p-4 md:p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-2">Payment Methods</h3>
                <p class="text-sm text-red-600 mb-4 flex items-center">
                    <i class="fas fa-exclamation-triangle mr-2"></i>
                    <span id="payment-warning">Please select at least one payment method and enter amount</span>
                </p>
                <div class="space-y-4">
                    <!-- Cash Payment -->
                    <div class="border border-gray-200 rounded-lg p-4">
                        <label class="flex items-center mb-3">
                            <input type="checkbox" id="cash-payment" class="mr-3 w-5 h-5">
                            <span class="flex items-center font-medium text-base">
                                <i class="fas fa-money-bill-wave mr-2 text-green-600"></i>
                                Cash Payment
                            </span>
                        </label>
                        <div id="cash-amount" class="ml-6 hidden">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Amount (₦)</label>
                            <input type="number" id="cash-amount-input"

                                   class="w-full px-3 py-3 md:py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-base"

                                   >
                            <div  class="mt-2 text-sm text-gray-600">
                                Remaining: <span id="cash-remaining" data-payment="cash">₦0.00</span>
                            </div>
                        </div>
                    </div>

                    <!-- Card Payment -->
                    <div class="border border-gray-200 rounded-lg p-4">
                        <label class="flex items-center mb-3">
                            <input type="checkbox" id="card-payment" class="mr-3 w-5 h-5">
                            <span class="flex items-center font-medium text-base">
                                <i class="fas fa-credit-card mr-2 text-blue-600"></i>
                                Card Payment
                            </span>
                        </label>
                        <div id="card-amount" class="ml-6 hidden">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Amount (₦)</label>
                            <input type="number" id="card-amount-input"
                                   placeholder="0.00"
                                   class="w-full px-3 py-3 md:py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-base">
                            <div class="mt-2 text-sm text-gray-600">
                                Remaining: <span id="card-remaining" data-payment="card">₦0.00</span>
                            </div>
                        </div>
                    </div>

                    <!-- Bank Transfer -->
                    <div class="border border-gray-200 rounded-lg p-4">
                        <label class="flex items-center mb-3">
                            <input type="checkbox" id="transfer-payment" class="mr-3 w-5 h-5">
                            <span class="flex items-center font-medium text-base">
                                <i class="fas fa-university mr-2 text-purple-600"></i>
                                Bank Transfer
                            </span>
                        </label>
                        <div id="transfer-amount" class="ml-6 hidden">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Amount (₦)</label>
                            <input type="number" id="transfer-amount-input"
                                   placeholder="0.00"
                                   class="w-full px-3 py-3 md:py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-base">
                            <div class="mt-2 text-sm text-gray-600">
                                Remaining: <span id="transfer-remaining" data-payment="transfer">₦0.00</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Payment Summary -->
                <div class="mt-4 p-4 bg-gray-50 rounded-lg">
                    <h4 class="font-medium text-gray-800 mb-2">Payment Summary</h4>
                    <div class="space-y-2 text-sm">
                        <div  class="flex justify-between">
                            <span>Cash:</span>
                            <span id="cash-payment-display" data-payment="cash">₦0.00</span>
                        </div>
                        <div  class="flex justify-between">
                            <span>Card:</span>
                            <span id="card-payment-display" data-payment="card">₦0.00</span>
                        </div>
                        <div  class="flex justify-between">
                            <span>Transfer:</span>
                            <span id="transfer-payment-display" data-payment="transfer">₦0.00</span>
                        </div>
                        <div class="border-t pt-2 flex justify-between font-medium">
                            <span>Total Paid:</span>
                            <span id="total-paid" data-payment="total-paid">₦0.00</span>
                        </div>
                        <div class="flex justify-between font-medium" >
                            <span>Remaining:</span>
                            <span id="remaining" data-payment="remaining">₦0.00</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Admin Comments -->
            <div  class="bg-white rounded-lg shadow p-4 md:p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Admin Notes</h3>
                <textarea
                          placeholder="Internal notes (e.g., special discount, family price, etc.)"
                          class="w-full px-3 py-3 md:py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-base"
                          rows="3"></textarea>
                <p class="text-xs text-gray-500 mt-1">These notes are for internal use only and won't appear on customer receipt</p>
            </div>

            <!-- Checkout Button - Mobile Optimized -->
            <div  class="bg-white rounded-lg shadow p-4 md:p-6">
                <button id="process-sale-btn"
                        onclick="processSale()"
                        class="w-full bg-green-600 text-white py-4 md:py-3 px-6 rounded-lg font-semibold text-lg md:text-lg hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 disabled:opacity-50 disabled:cursor-not-allowed touch-manipulation">
                    <i class="fas fa-check mr-2"></i>
                    Complete Sale
                </button>
                <p class="text-xs text-gray-500 mt-2 text-center">
                    Total: <span class="font-medium" ></span>
                </p>
            </div>
        </div>
    </div>

    <!-- Success Modal - Better Implementation -->
    <div id="success-modal"
         class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50 hidden"
         onclick="if(event.target === this) hideSuccessModal()">
        <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3 text-center">
                <!-- Success Icon -->
                <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-green-100 mb-4">
                    <i class="fas fa-check-circle text-green-600 text-3xl"></i>
                </div>

                <!-- Success Message -->
                <h3 class="text-xl font-bold text-gray-900 mb-2">Sale Completed Successfully!</h3>
                <p class="text-sm text-gray-600 mb-6">Your transaction has been processed</p>

                <!-- Invoice Details -->
                <div class="bg-gray-50 rounded-lg p-4 mb-6">
                    <div class="text-center mb-3">
                        <span class="text-xs text-gray-500 uppercase tracking-wide">Invoice Number</span>
                        <div class="text-lg font-mono font-bold text-blue-600" id="invoice-number"></div>
                    </div>

                    <!-- Payment Summary -->
                    <div class="space-y-2 text-sm">
                        <div id="cash-payment-summary" class="hidden">
                            <div class="flex justify-between items-center">
                                <span class="text-gray-600">Cash Payment:</span>
                                <span class="font-medium" id="cash-amount-summary"></span>
                            </div>
                        </div>
                        <div id="card-payment-summary" class="hidden">
                            <div class="flex justify-between items-center">
                                <span class="text-gray-600">Card Payment:</span>
                                <span class="font-medium" id="card-amount-summary"></span>
                            </div>
                        </div>
                        <div id="transfer-payment-summary" class="hidden">
                            <div class="flex justify-between items-center">
                                <span class="text-gray-600">Bank Transfer:</span>
                                <span class="font-medium" id="transfer-amount-summary"></span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-col sm:flex-row gap-3">
                    <button onclick="hideSuccessModal()"
                            class="flex-1 px-4 py-3 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors">
                        <i class="fas fa-print mr-2"></i>
                        Print Receipt
                    </button>
                    <button onclick="startNewSale()"
                            class="flex-1 px-4 py-3 bg-green-600 text-white font-medium rounded-lg hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition-colors">
                        <i class="fas fa-plus mr-2"></i>
                        New Sale
                    </button>
                </div>

                <!-- Close Button -->
                <button onclick="hideSuccessModal()"
                        class="mt-4 text-gray-400 hover:text-gray-600 transition-colors">
                    <i class="fas fa-times mr-1"></i>
                    Close
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    /* Modal animations */
    .animate-fade-in {
        animation: fadeIn 0.3s ease-out;
    }

    .animate-fade-out {
        animation: fadeOut 0.2s ease-in;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: scale(0.95) translateY(-10px);
        }
        to {
            opacity: 1;
            transform: scale(1) translateY(0);
        }
    }

    @keyframes fadeOut {
        from {
            opacity: 1;
            transform: scale(1) translateY(0);
        }
        to {
            opacity: 0;
            transform: scale(0.95) translateY(-10px);
        }
    }
</style>
@endpush

@push('scripts')
<script>
// Simple vanilla JavaScript POS system
let products = [];
let categories = [];
let cart = [];
let showAllProducts = false;

// Load data when page loads
document.addEventListener('DOMContentLoaded', function() {
    loadProducts();
    loadCategories();

    // Initialize payment methods after a short delay to ensure DOM is ready
    setTimeout(() => {
        initializePaymentMethods();
        updatePaymentSummary(); // Update payment summary on page load
        console.log('Payment methods initialized');
    }, 500);
});

// Load products from API
function loadProducts() {
    fetch('/api/products', {
        method: 'GET',
        headers: {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        credentials: 'same-origin'
    })
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            products = data;
            console.log('Products loaded from API:', data.length, 'products');
            console.log('First few products:', data.slice(0, 3).map(p => ({ id: p.id, name: p.name, stock_quantity: p.stock_quantity })));
            console.log('About to call renderProducts');
            try {
                renderProducts();
                console.log('renderProducts completed successfully');
                // Test if products are actually rendered
                setTimeout(() => {
                    const grid = document.getElementById('products-grid');
                    console.log('Products grid content after render:', grid.innerHTML.substring(0, 200));
                    console.log('Products grid element has', grid.children.length, 'children.');
                }, 100);
            } catch (error) {
                console.error('Error in renderProducts:', error);
            }
        })
        .catch(error => {
            console.error('Error loading products:', error);
            document.getElementById('products-grid').innerHTML = '<div class="text-center text-red-500 py-8">Error loading products: ' + error.message + '</div>';
        });
}

// Load categories from API
function loadCategories() {
    fetch('/api/categories', {
        method: 'GET',
        headers: {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        credentials: 'same-origin'
    })
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            categories = data;
            console.log('Categories loaded:', data);
        })
        .catch(error => {
            console.error('Error loading categories:', error);
        });
}

// Render products in the grid
function renderProducts() {
    console.log('renderProducts called, products:', products);
    const grid = document.getElementById('products-grid');
    console.log('Grid element:', grid);
    if (!products || products.length === 0) {
        console.log('No products found');
        grid.innerHTML = '<div class="text-center text-gray-500 py-8">No products found</div>';
        return;
    }
    console.log('Rendering', products.length, 'products');

    // Show only 2-3 products initially, or all if showAllProducts is true
    const productsToShow = showAllProducts ? products : products.slice(0, 3);
    console.log('Products to show:', productsToShow.length, 'showAllProducts:', showAllProducts);

    let html = '';
    productsToShow.forEach(product => {
        try {
            html += `
        <div class="bg-gray-50 rounded-lg p-3 md:p-4 cursor-pointer hover:bg-blue-50 transition-colors border-2 border-transparent hover:border-blue-200 touch-manipulation"
             onclick="addToCart(${product.id})">
            <div class="text-center">
                <div class="w-10 h-10 md:w-12 md:h-12 mx-auto mb-2 bg-blue-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-box text-blue-600 text-lg md:text-xl"></i>
                </div>
                <h3 class="font-medium text-sm text-gray-900 mb-1 leading-tight">${product.name}</h3>
                <p class="text-xs text-gray-600 mb-2">${product.sku || 'No SKU'}</p>
                <div class="text-base md:text-lg font-bold text-blue-600">${formatCurrency(product.suggested_price)}</div>
                <div class="text-xs text-gray-500">Suggested Price</div>
                <div class="text-xs text-gray-500">Stock: ${product.stock_quantity}</div>
                ${product.requires_serial ? `
                <div class="mt-1">
                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                        <i class="fas fa-barcode mr-1"></i>
                        Serial Required
                    </span>
                </div>
                ` : ''}
            </div>
        </div>
    `;
        } catch (error) {
            console.error('Error rendering product:', product, error);
            html += `<div class="text-red-500 p-4">Error rendering: ${product.name}</div>`;
        }
    });

    // Add "See More" button if there are more products and we're not showing all
    if (!showAllProducts && products.length > 3) {
        html += `
            <div class="bg-blue-50 rounded-lg p-3 md:p-4 cursor-pointer hover:bg-blue-100 transition-colors border-2 border-blue-200 touch-manipulation"
                 onclick="showAllProducts = true; renderProducts();">
                <div class="text-center">
                    <div class="w-10 h-10 md:w-12 md:h-12 mx-auto mb-2 bg-blue-200 rounded-lg flex items-center justify-center">
                        <i class="fas fa-plus text-blue-700 text-lg md:text-xl"></i>
                    </div>
                    <h3 class="font-medium text-sm text-blue-900 mb-1">See More</h3>
                    <p class="text-xs text-blue-600">+${products.length - 3} more products</p>
                </div>
            </div>
        `;
    }

    grid.innerHTML = html;
}


// Add product to cart
function addToCart(productId) {
    const product = products.find(p => p.id === productId);
    if (!product) return;

    if (product.stock_quantity <= 0) {
        alert('Product out of stock!');
        return;
    }

    const existingItem = cart.find(item => item.id === productId);
    if (existingItem) {
        if (existingItem.quantity < product.stock_quantity) {
            existingItem.quantity++;
        } else {
            alert('Maximum stock reached!');
        }
    } else {
        cart.push({
            id: product.id,
            name: product.name,
            sku: product.sku,
            suggested_price: product.suggested_price,
            unit_price: product.suggested_price, // Start with suggested price, can be edited
            cost_price: product.cost_price,
            stock_quantity: product.stock_quantity,
            quantity: 1,
            requires_serial: product.requires_serial,
            serialNumber: ''
        });
    }

    updateCartDisplay();
}

// Remove item from cart
function removeFromCart(index) {
    cart.splice(index, 1);
    updateCartDisplay();
}

// Update item quantity
function updateQuantity(index, newQuantity) {
    console.log('=== updateQuantity called ===');
    console.log('Index:', index);
    console.log('New quantity:', newQuantity);
    console.log('Current cart:', cart);
    console.log('Cart item at index:', cart[index]);
    console.log('Stock quantity:', cart[index] ? cart[index].stock_quantity : 'undefined');

    // Ensure index is valid and cart item exists
    if (index < 0 || index >= cart.length) {
        console.error('Invalid cart index:', index, 'cart length:', cart.length);
        return;
    }

    if (!cart[index]) {
        console.error('Cart item does not exist at index:', index);
        return;
    }

    // Ensure newQuantity is valid
    if (newQuantity < 0) {
        console.log('Quantity cannot be negative');
        return;
    }

    // Check stock limit
    if (newQuantity > cart[index].stock_quantity) {
        console.log('Quantity exceeds stock limit:', newQuantity, 'stock:', cart[index].stock_quantity);
        alert(`Only ${cart[index].stock_quantity} units available in stock`);
        return;
    }

    // Update quantity
    cart[index].quantity = newQuantity;
    console.log('Quantity updated successfully:', newQuantity);
    console.log('Updated cart item:', cart[index]);

    // Update display
    updateCartDisplay();
    updatePaymentSummary();
}

// Update serial number
function updateSerialNumber(index, serialNumber) {
    cart[index].serialNumber = serialNumber;
    updateCartDisplay();
}

// Update item price (new function for price negotiation)
function updateItemPrice(index, newPrice) {
    if (newPrice >= 0) {
        cart[index].unit_price = newPrice;
        updateCartDisplay();
    }
}

// Update cart display

// Global formatCurrency function
function formatCurrency(amount) {
    try {
        return new Intl.NumberFormat('en-NG', {
            style: 'currency',
            currency: 'NGN'
        }).format(amount);
    } catch (error) {
        console.error('Error formatting currency:', error, 'Amount:', amount);
        return '₦' + amount;
    }
}

// Mobile navigation functions
function scrollToProducts() {
    document.getElementById('products-section').scrollIntoView({ behavior: 'smooth' });
}

function scrollToCart() {
    document.getElementById('cart-section').scrollIntoView({ behavior: 'smooth' });
}

function scrollToPayment() {
    document.getElementById('payment-section').scrollIntoView({ behavior: 'smooth' });
}

// Filter products function
function filterProducts() {
    const searchQuery = document.getElementById('search-input').value.toLowerCase();
    const selectedCategory = document.getElementById('category-select').value;

    let filtered = products;

    if (searchQuery) {
        filtered = filtered.filter(p =>
            p.name.toLowerCase().includes(searchQuery) ||
            (p.sku && p.sku.toLowerCase().includes(searchQuery))
        );
    }

    if (selectedCategory) {
        filtered = filtered.filter(p => p.category_id == selectedCategory);
    }

    renderFilteredProducts(filtered);
}

// Render filtered products
function renderFilteredProducts(filteredProducts) {
    const grid = document.getElementById('products-grid');
    if (!filteredProducts || filteredProducts.length === 0) {
        grid.innerHTML = '<div class="text-center text-gray-500 py-8">No products found</div>';
        return;
    }

    grid.innerHTML = filteredProducts.map(product => `
        <div class="bg-gray-50 rounded-lg p-3 md:p-4 cursor-pointer hover:bg-blue-50 transition-colors border-2 border-transparent hover:border-blue-200 touch-manipulation"
             onclick="addToCart(${product.id})">
            <div class="text-center">
                <div class="w-10 h-10 md:w-12 md:h-12 mx-auto mb-2 bg-blue-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-box text-blue-600 text-lg md:text-xl"></i>
                </div>
                <h3 class="font-medium text-sm text-gray-900 mb-1 leading-tight">${product.name}</h3>
                <p class="text-xs text-gray-600 mb-2">${product.sku || 'No SKU'}</p>
                <div class="text-base md:text-lg font-bold text-blue-600">${formatCurrency(product.suggested_price)}</div>
                <div class="text-xs text-gray-500">Suggested Price</div>
                <div class="text-xs text-gray-500">Stock: ${product.stock_quantity}</div>
                ${product.requires_serial ? `
                <div class="mt-1">
                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                        <i class="fas fa-barcode mr-1"></i>
                        Serial Required
                    </span>
                </div>
                ` : ''}
            </div>
        </div>
    `).join('');
}

// Render cart items
function renderCartItems() {
    const cartContainer = document.getElementById('cart-items');

    if (cart.length === 0) {
        cartContainer.innerHTML = `
            <div class="text-center text-gray-500 py-8">
                <i class="fas fa-shopping-cart text-2xl mb-2"></i>
                <p>Cart is empty</p>
            </div>
        `;
        return;
    }

    console.log('Rendering cart items:', cart.length, 'items');
    cartContainer.innerHTML = cart.map((item, index) => {
        const profit = item.unit_price - item.cost_price;
        const profitMargin = item.cost_price > 0 ? ((profit / item.cost_price) * 100) : 0;
        const totalProfit = profit * item.quantity;

        console.log('Rendering cart item:', item.name, 'quantity:', item.quantity, 'stock:', item.stock_quantity);
        console.log('Button disabled condition:', item.quantity >= item.stock_quantity, '(', item.quantity, '>=', item.stock_quantity, ')');

        return `
        <div class="flex flex-col md:flex-row md:items-center md:justify-between p-3 bg-gray-50 rounded-lg space-y-3 md:space-y-0">
            <div class="flex-1">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                    <div>
                        <h4 class="font-medium text-gray-900 text-base">${item.name}</h4>
                        <p class="text-sm text-gray-600">${item.sku || 'No SKU'}</p>
                        <div class="text-xs text-gray-500 mt-1">
                            Suggested: ${formatCurrency(item.suggested_price)} |
                            Cost: ${formatCurrency(item.cost_price)}
                        </div>
                    </div>
                    <div class="text-right mt-2 md:mt-0">
                        <!-- Editable Price Input -->
                        <div class="flex items-center space-x-2 mb-1">
                            <span class="text-sm text-gray-600">Price:</span>
                            <input type="number"
                                   value="${item.unit_price}"
                                   onchange="updateItemPrice(${index}, parseFloat(this.value))"
                                   step="0.01"
                                   min="0"
                                   class="w-20 px-2 py-1 text-sm border border-gray-300 rounded focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>
                        <div class="text-sm text-gray-600">x ${item.quantity}</div>
                        <div class="text-xs ${profit >= 0 ? 'text-green-600' : 'text-red-600'}">
                            Profit: ${formatCurrency(profit)} (${profitMargin.toFixed(1)}%)
                        </div>
                    </div>
                </div>

                ${item.requires_serial ? `
                <!-- Serial Number Input for Battery Products -->
                <div class="mt-3">
                    <div class="flex items-center space-x-2">
                        <input type="text"
                               value="${item.serialNumber || ''}"
                               onchange="updateSerialNumber(${index}, this.value)"
                               placeholder="Enter serial number for warranty"
                               class="flex-1 px-3 py-2 text-sm border border-gray-300 rounded focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <span class="text-red-500 ${item.serialNumber ? 'hidden' : ''}">
                            <i class="fas fa-exclamation-triangle"></i>
                        </span>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">Serial number required for warranty tracking</p>
                </div>
                ` : ''}
            </div>

            <!-- Quantity Controls -->
            <div class="flex items-center justify-center md:justify-end space-x-2 md:ml-4">
                <button onclick="updateQuantity(${index}, ${item.quantity - 1})"
                        disabled="${item.quantity <= 1}"
                        class="w-10 h-10 md:w-8 md:h-8 bg-gray-200 text-gray-600 rounded-full flex items-center justify-center hover:bg-gray-300 disabled:opacity-50 touch-manipulation">
                    <i class="fas fa-minus text-sm"></i>
                </button>
                <span class="w-10 text-center font-medium text-base">${item.quantity}</span>
                <button onclick="console.log('Plus button clicked for item', ${index}, 'current quantity:', ${item.quantity}, 'stock:', ${item.stock_quantity}); updateQuantity(${index}, ${item.quantity + 1})"
                        ${item.quantity >= item.stock_quantity ? 'disabled' : ''}
                        class="w-10 h-10 md:w-8 md:h-8 bg-gray-200 text-gray-600 rounded-full flex items-center justify-center hover:bg-gray-300 disabled:opacity-50 touch-manipulation"
                        style="pointer-events: ${item.quantity >= item.stock_quantity ? 'none' : 'auto'}">
                    <i class="fas fa-plus text-sm"></i>
                </button>
                <button onclick="removeFromCart(${index})"
                        class="w-10 h-10 md:w-8 md:h-8 bg-red-100 text-red-600 rounded-full flex items-center justify-center hover:bg-red-200 touch-manipulation">
                    <i class="fas fa-trash text-sm"></i>
                </button>
            </div>
        </div>
        `;
    }).join('');
}

// Update cart display with more functionality
function updateCartDisplay() {
    console.log('updateCartDisplay called, cart:', cart);
    const subtotal = cart.reduce((sum, item) => sum + (item.quantity * item.unit_price), 0);

    // Update cart count
    document.getElementById('cart-count').textContent = cart.length;

    // Update total amount
    document.getElementById('total-amount').textContent = formatCurrency(subtotal);


    // Calculate total profit
    const totalProfit = cart.reduce((sum, item) => sum + ((item.unit_price - item.cost_price) * item.quantity), 0);
    const totalCost = cart.reduce((sum, item) => sum + (item.cost_price * item.quantity), 0);
    const overallProfitMargin = totalCost > 0 ? ((totalProfit / totalCost) * 100) : 0;

    // Update cart summary
    document.getElementById('cart-subtotal').textContent = formatCurrency(subtotal);
    document.getElementById('cart-item-count').textContent = cart.length;

    // Update profit summary if elements exist
    const profitElement = document.getElementById('cart-profit');
    const marginElement = document.getElementById('cart-margin');
    if (profitElement) profitElement.textContent = formatCurrency(totalProfit);
    if (marginElement) marginElement.textContent = overallProfitMargin.toFixed(1) + '%';

    // Count battery items and missing serials
    const batteryItems = cart.filter(item => item.requires_serial);
    const missingSerials = batteryItems.filter(item => !item.serialNumber || item.serialNumber.trim() === '');

    document.getElementById('battery-count').textContent = batteryItems.length;
    document.getElementById('missing-serials').textContent = missingSerials.length;

    // Render cart items
    renderCartItems();

    // Update payment summary
    updatePaymentSummary();

    // Enable/disable process sale button
    const processBtn = document.getElementById('process-sale-btn');
    if (processBtn) {
        processBtn.disabled = cart.length === 0;
    }
}

// Update time display
function updateTime() {
    const now = new Date();
    document.getElementById('current-time').textContent = now.toLocaleTimeString();
}

// Modal functions
function hideSuccessModal() {
    const modal = document.getElementById('success-modal');
    if (modal) {
        modal.classList.add('animate-fade-out');
        setTimeout(() => {
            modal.classList.add('hidden');
            modal.classList.remove('animate-fade-out');
        }, 200);
    }
}

function startNewSale() {
    hideSuccessModal();
    // Reset cart
    cart = [];
    updateCartDisplay();
}

// Initialize time update
setInterval(updateTime, 1000);
updateTime();

// Payment functionality
function initializePaymentMethods() {
    console.log('Initializing payment methods...');

    // Cash payment checkbox
    const cashCheckbox = document.getElementById('cash-payment');
    const cashAmount = document.getElementById('cash-amount');
    const cashInput = document.getElementById('cash-amount-input');

    if (cashCheckbox && cashAmount && cashInput) {
        console.log('Cash payment elements found');
        cashCheckbox.addEventListener('change', function() {
            console.log('Cash checkbox changed:', this.checked);
            cashAmount.classList.toggle('hidden', !this.checked);
            if (this.checked) {
                cashInput.focus();
                cashInput.value = cashInput.value || ''; // Ensure value is preserved
            } else {
                cashInput.value = '';
            }
            updatePaymentSummary();
        });

        cashInput.addEventListener('input', function() {
            console.log('Cash input changed:', this.value);
            updatePaymentSummary();
        });

        // Initialize cash payment state
        if (cashCheckbox.checked) {
            cashAmount.classList.remove('hidden');
        }
    } else {
        console.log('Cash payment elements missing:', { cashCheckbox: !!cashCheckbox, cashAmount: !!cashAmount, cashInput: !!cashInput });
    }

    // Card payment checkbox
    const cardCheckbox = document.getElementById('card-payment');
    const cardAmount = document.getElementById('card-amount');
    const cardInput = document.getElementById('card-amount-input');

    if (cardCheckbox && cardAmount && cardInput) {
        console.log('Card payment elements found');
        cardCheckbox.addEventListener('change', function() {
            console.log('Card checkbox changed:', this.checked);
            cardAmount.classList.toggle('hidden', !this.checked);
            if (this.checked) {
                cardInput.focus();
                cardInput.value = cardInput.value || ''; // Ensure value is preserved
            } else {
                cardInput.value = '';
            }
            updatePaymentSummary();
        });

        cardInput.addEventListener('input', function() {
            console.log('Card input changed:', this.value);
            updatePaymentSummary();
        });

        // Initialize card payment state
        if (cardCheckbox.checked) {
            cardAmount.classList.remove('hidden');
        }
    } else {
        console.log('Card payment elements missing:', { cardCheckbox: !!cardCheckbox, cardAmount: !!cardAmount, cardInput: !!cardInput });
    }

    // Transfer payment checkbox
    const transferCheckbox = document.getElementById('transfer-payment');
    const transferAmount = document.getElementById('transfer-amount');
    const transferInput = document.getElementById('transfer-amount-input');

    if (transferCheckbox && transferAmount && transferInput) {
        console.log('Transfer payment elements found');
        transferCheckbox.addEventListener('change', function() {
            console.log('Transfer checkbox changed:', this.checked);
            transferAmount.classList.toggle('hidden', !this.checked);
            if (this.checked) {
                transferInput.focus();
                transferInput.value = transferInput.value || ''; // Ensure value is preserved
            } else {
                transferInput.value = '';
            }
            updatePaymentSummary();
        });

        transferInput.addEventListener('input', function() {
            console.log('Transfer input changed:', this.value);
            updatePaymentSummary();
        });

        // Initialize transfer payment state
        if (transferCheckbox.checked) {
            transferAmount.classList.remove('hidden');
        }
    } else {
        console.log('Transfer payment elements missing:', { transferCheckbox: !!transferCheckbox, transferAmount: !!transferAmount, transferInput: !!transferInput });
    }

    console.log('Payment methods initialization complete');
}

// Process sale function
function processSale() {
    if (cart.length === 0) {
        alert('Cart is empty!');
        return;
    }

    // Get payment methods
    const paymentMethods = [];

    // Check cash payment
    const cashCheckbox = document.getElementById('cash-payment');
    const cashInput = document.getElementById('cash-amount-input');
    if (cashCheckbox && cashCheckbox.checked && cashInput && cashInput.value) {
        paymentMethods.push({
            method: 'cash',
            amount: parseFloat(cashInput.value),
            reference: ''
        });
    }

    // Check card payment
    const cardCheckbox = document.getElementById('card-payment');
    const cardInput = document.getElementById('card-amount-input');
    if (cardCheckbox && cardCheckbox.checked && cardInput && cardInput.value) {
        paymentMethods.push({
            method: 'card',
            amount: parseFloat(cardInput.value),
            reference: ''
        });
    }

    // Check transfer payment
    const transferCheckbox = document.getElementById('transfer-payment');
    const transferInput = document.getElementById('transfer-amount-input');
    if (transferCheckbox && transferCheckbox.checked && transferInput && transferInput.value) {
        paymentMethods.push({
            method: 'bank_transfer',
            amount: parseFloat(transferInput.value),
            reference: ''
        });
    }

    if (paymentMethods.length === 0) {
        alert('Please select at least one payment method and enter the amount!');
        // Scroll to payment section
        scrollToPayment();
        return;
    }

    // Check for missing serial numbers for products that require them
    const batteryItems = cart.filter(item => item.requires_serial);
    const missingSerials = batteryItems.filter(item => !item.serialNumber || item.serialNumber.trim() === '');

    if (missingSerials.length > 0) {
        alert(`Please enter serial numbers for ${missingSerials.length} item(s) that require them. Serial numbers are required for warranty tracking.`);
        return;
    }

    // Calculate total payment amount
    const totalPaymentAmount = paymentMethods.reduce((sum, payment) => sum + payment.amount, 0);
    const subtotal = cart.reduce((sum, item) => sum + (item.quantity * item.unit_price), 0);

    if (totalPaymentAmount < subtotal) {
        alert(`Payment amount (₦${totalPaymentAmount.toLocaleString()}) is less than subtotal (₦${subtotal.toLocaleString()}). Please adjust payment amounts.`);
        scrollToPayment();
        return;
    }

    // Check for overpayment and require confirmation
    if (totalPaymentAmount > subtotal) {
        const overpaymentAmount = totalPaymentAmount - subtotal;
        const confirmMessage = `⚠️ OVERPAYMENT DETECTED ⚠️\n\n` +
            `Subtotal: ₦${subtotal.toLocaleString()}\n` +
            `Total Paid: ₦${totalPaymentAmount.toLocaleString()}\n` +
            `Overpayment: ₦${overpaymentAmount.toLocaleString()}\n\n` +
            `This could be a typo error. Do you want to proceed with this overpayment?\n\n` +
            `Click OK to proceed or Cancel to adjust the amounts.`;

        if (!confirm(confirmMessage)) {
            console.log('Sale cancelled due to overpayment concern');
            scrollToPayment();
            return;
        }

        console.log('Overpayment confirmed by user:', overpaymentAmount);
    }

    // Get customer information
    const customerName = document.querySelector('input[name="customer_name"]').value;
    const customerEmail = document.querySelector('input[name="customer_email"]').value;
    const customerPhone = document.querySelector('input[name="customer_phone"]').value;

    // Get admin notes
    const adminNotes = document.querySelector('textarea[name="admin_notes"]');
    const notes = adminNotes ? adminNotes.value : '';

    // Prepare sale data
    const saleData = {
        customer_name: customerName || null,
        customer_email: customerEmail || null,
        customer_phone: customerPhone || null,
        items: cart.map(item => ({
            product_id: item.id,
            quantity: item.quantity,
            unit_price: item.unit_price,
            serial_number: item.serialNumber || null
        })),
        payment_methods: paymentMethods,
        admin_notes: notes,
        customer_notes: '',
        discount_amount: 0,
        tax_amount: 0
    };

    // Disable button during processing
    const processBtn = document.getElementById('process-sale-btn');
    processBtn.disabled = true;
    processBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Processing...';

    // Send sale data to server
    fetch('/sales/process', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify(saleData)
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }

        return response.json();
    })
    .then(data => {
        console.log('Sale response:', data);
        if (data.success) {
            // Show success modal
            showSuccessModal(data);
        } else {
            alert('Error processing sale: ' + (data.message || 'Unknown error'));
        }
    })
    .catch(error => {
        console.error('Sale submission error:', error);
        alert('Error processing sale: ' + error.message + '. Please try again.');
    })
    .finally(() => {
        // Re-enable button
        if (processBtn) {
            processBtn.disabled = false;
            processBtn.innerHTML = '<i class="fas fa-check mr-2"></i>Complete Sale';
        }
    });
}

// Show success modal
function showSuccessModal(data) {
    // Calculate total amount from payment methods (not cart subtotal)
    const cashAmount = parseFloat(document.getElementById('cash-amount-input')?.value || 0);
    const cardAmount = parseFloat(document.getElementById('card-amount-input')?.value || 0);
    const transferAmount = parseFloat(document.getElementById('transfer-amount-input')?.value || 0);
    const totalAmount = cashAmount + cardAmount + transferAmount;

    const modal = document.createElement('div');
    modal.id = 'success-modal';
    modal.className = 'fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50';
    modal.innerHTML = `
        <div class="bg-white rounded-lg p-8 max-w-md w-full mx-4 text-center">
            <div class="text-green-600 text-6xl mb-4">
                <i class="fas fa-check-circle"></i>
            </div>
            <h2 class="text-2xl font-bold text-gray-800 mb-4">Sale Completed Successfully!</h2>
            <div class="text-left bg-gray-50 p-4 rounded-lg mb-6">
                <p class="text-sm text-gray-600 mb-2"><strong>Invoice Number:</strong> ${data.invoice_number}</p>
                <p class="text-sm text-gray-600 mb-2"><strong>Total Amount Paid:</strong> ${formatCurrency(totalAmount)}</p>
                <p class="text-sm text-gray-600"><strong>Items Sold:</strong> ${cart.length}</p>
            </div>
            <div class="flex space-x-4">
                <button id="new-sale-btn" class="flex-1 bg-blue-600 text-white py-2 px-4 rounded-lg hover:bg-blue-700">
                    New Sale
                </button>
                <button id="close-modal-btn" class="flex-1 bg-gray-600 text-white py-2 px-4 rounded-lg hover:bg-gray-700">
                    Close
                </button>
            </div>
        </div>
    `;

    document.body.appendChild(modal);

    // Add event listeners for the buttons
    const newSaleBtn = document.getElementById('new-sale-btn');
    const closeModalBtn = document.getElementById('close-modal-btn');

    if (newSaleBtn) {
        newSaleBtn.addEventListener('click', function() {
            // Remove the modal from DOM
            document.body.removeChild(modal);

            // Reset cart and payment forms
            cart = [];
            updateCartDisplay();

            // Clear payment inputs
            document.getElementById('cash-amount-input').value = '';
            document.getElementById('card-amount-input').value = '';
            document.getElementById('transfer-amount-input').value = '';
            document.getElementById('cash-payment').checked = false;
            document.getElementById('card-payment').checked = false;
            document.getElementById('transfer-payment').checked = false;

            // Hide payment amount sections
            document.getElementById('cash-amount').classList.add('hidden');
            document.getElementById('card-amount').classList.add('hidden');
            document.getElementById('transfer-amount').classList.add('hidden');

            // Update payment summary
            updatePaymentSummary();
        });
    }

    if (closeModalBtn) {
        closeModalBtn.addEventListener('click', function() {
            // Remove the modal from DOM
            document.body.removeChild(modal);

            // Reset cart and payment forms (same as New Sale)
            cart = [];
            updateCartDisplay();

            // Clear payment inputs
            document.getElementById('cash-amount-input').value = '';
            document.getElementById('card-amount-input').value = '';
            document.getElementById('transfer-amount-input').value = '';
            document.getElementById('cash-payment').checked = false;
            document.getElementById('card-payment').checked = false;
            document.getElementById('transfer-payment').checked = false;

            // Hide payment amount sections
            document.getElementById('cash-amount').classList.add('hidden');
            document.getElementById('card-amount').classList.add('hidden');
            document.getElementById('transfer-amount').classList.add('hidden');

            // Clear customer fields
            document.getElementById('customer-name').value = '';
            document.getElementById('customer-email').value = '';
            document.getElementById('customer-phone').value = '';

            // Clear admin notes
            document.getElementById('admin-notes').value = '';

            // Update payment summary
            updatePaymentSummary();
        });
    }

    // Add smooth animation instead of bounce
    setTimeout(() => {
        modal.querySelector('.bg-white').classList.add('animate-fade-in');
    }, 100);
}

// Debug function to check payment elements
function debugPaymentElements() {
    console.log('Payment elements check:', {
        cashCheckbox: !!document.getElementById('cash-payment'),
        cashAmount: !!document.getElementById('cash-amount'),
        cashInput: !!document.getElementById('cash-amount-input'),
        cardCheckbox: !!document.getElementById('card-payment'),
        cardAmount: !!document.getElementById('card-amount'),
        cardInput: !!document.getElementById('card-amount-input'),
        transferCheckbox: !!document.getElementById('transfer-payment'),
        transferAmount: !!document.getElementById('transfer-amount'),
        transferInput: !!document.getElementById('transfer-amount-input')
    });
}

// Update payment summary
function updatePaymentSummary() {
    const subtotal = cart.reduce((sum, item) => sum + (item.quantity * item.unit_price), 0);

    // Get payment amounts - ensure we get the correct values
    const cashInput = document.getElementById('cash-amount-input');
    const cardInput = document.getElementById('card-amount-input');
    const transferInput = document.getElementById('transfer-amount-input');

    const cashAmount = cashInput ? parseFloat(cashInput.value || 0) : 0;
    const cardAmount = cardInput ? parseFloat(cardInput.value || 0) : 0;
    const transferAmount = transferInput ? parseFloat(transferInput.value || 0) : 0;

    const totalPaid = cashAmount + cardAmount + transferAmount;
    const remaining = Math.max(0, subtotal - totalPaid);

    console.log('Payment Summary Updated:', {
        subtotal,
        cashAmount,
        cardAmount,
        transferAmount,
        totalPaid,
        remaining
    });

    // Update MAIN payment summary (the visible one)
    const cashDisplay = document.getElementById('cash-payment-display');
    const cardDisplay = document.getElementById('card-payment-display');
    const transferDisplay = document.getElementById('transfer-payment-display');
    const totalPaidSpan = document.getElementById('total-paid');
    const remainingSpan = document.getElementById('remaining');

    // Update SUCCESS MODAL payment summary (for after sale completion)
    const cashSummary = document.getElementById('cash-amount-summary');
    const cardSummary = document.getElementById('card-amount-summary');
    const transferSummary = document.getElementById('transfer-amount-summary');

    console.log('Payment summary elements found:', {
        cashDisplay: !!cashDisplay,
        cardDisplay: !!cardDisplay,
        transferDisplay: !!transferDisplay,
        totalPaidSpan: !!totalPaidSpan,
        remainingSpan: !!remainingSpan,
        cashSummary: !!cashSummary,
        cardSummary: !!cardSummary,
        transferSummary: !!transferSummary
    });

    // Update MAIN display (visible payment summary)
    if (cashDisplay) {
        cashDisplay.textContent = formatCurrency(cashAmount);
        console.log('Updated cash display to:', formatCurrency(cashAmount));
    }
    if (cardDisplay) {
        cardDisplay.textContent = formatCurrency(cardAmount);
        console.log('Updated card display to:', formatCurrency(cardAmount));
    }
    if (transferDisplay) {
        transferDisplay.textContent = formatCurrency(transferAmount);
        console.log('Updated transfer display to:', formatCurrency(transferAmount));
    }
    if (totalPaidSpan) {
        totalPaidSpan.textContent = formatCurrency(totalPaid);
        console.log('Updated total paid to:', formatCurrency(totalPaid));
    }
    if (remainingSpan) {
        remainingSpan.textContent = formatCurrency(remaining);
        console.log('Updated remaining to:', formatCurrency(remaining));
    }

    // Update SUCCESS MODAL summary (for after sale completion)
    if (cashSummary) {
        cashSummary.textContent = formatCurrency(cashAmount);
    }
    if (cardSummary) {
        cardSummary.textContent = formatCurrency(cardAmount);
    }
    if (transferSummary) {
        transferSummary.textContent = formatCurrency(transferAmount);
    }

    // Update remaining amounts for each payment method (showing remaining after ALL payments)
    if (document.getElementById('cash-remaining')) {
        document.getElementById('cash-remaining').textContent = formatCurrency(Math.max(0, remaining));
    }
    if (document.getElementById('card-remaining')) {
        document.getElementById('card-remaining').textContent = formatCurrency(Math.max(0, remaining));
    }
    if (document.getElementById('transfer-remaining')) {
        document.getElementById('transfer-remaining').textContent = formatCurrency(Math.max(0, remaining));
    }

    // Show/hide payment summary sections based on which methods are selected
    const cashCheckbox = document.getElementById('cash-payment');
    const cardCheckbox = document.getElementById('card-payment');
    const transferCheckbox = document.getElementById('transfer-payment');

    const cashSummaryDiv = document.getElementById('cash-payment-summary');
    const cardSummaryDiv = document.getElementById('card-payment-summary');
    const transferSummaryDiv = document.getElementById('transfer-payment-summary');

    if (cashSummaryDiv) {
        cashSummaryDiv.classList.toggle('hidden', !cashCheckbox?.checked || cashAmount <= 0);
    }
    if (cardSummaryDiv) {
        cardSummaryDiv.classList.toggle('hidden', !cardCheckbox?.checked || cardAmount <= 0);
    }
    if (transferSummaryDiv) {
        transferSummaryDiv.classList.toggle('hidden', !transferCheckbox?.checked || transferAmount <= 0);
    }

    // Update payment warning
    updatePaymentWarning();

    // Debug logging
    console.log('Payment Summary Updated:', {
        subtotal,
        cashAmount,
        cardAmount,
        transferAmount,
        totalPaid,
        remaining
    });
}

// Update payment warning message
function updatePaymentWarning() {
    const warningElement = document.getElementById('payment-warning');
    if (!warningElement) {
        console.log('Warning element not found');
        return;
    }

    const subtotal = cart.reduce((sum, item) => sum + (item.quantity * item.unit_price), 0);
    const cashAmount = parseFloat(document.getElementById('cash-amount-input')?.value || 0);
    const cardAmount = parseFloat(document.getElementById('card-amount-input')?.value || 0);
    const transferAmount = parseFloat(document.getElementById('transfer-amount-input')?.value || 0);
    const totalPaid = cashAmount + cardAmount + transferAmount;

    // Check if any payment method is selected
    const cashChecked = document.getElementById('cash-payment')?.checked;
    const cardChecked = document.getElementById('card-payment')?.checked;
    const transferChecked = document.getElementById('transfer-payment')?.checked;
    const hasPaymentMethod = cashChecked || cardChecked || transferChecked;

    console.log('Payment Warning Debug:', {
        subtotal,
        cashAmount,
        cardAmount,
        transferAmount,
        totalPaid,
        hasPaymentMethod,
        cashChecked,
        cardChecked,
        transferChecked
    });

    if (!hasPaymentMethod) {
        warningElement.textContent = 'Please select at least one payment method and enter amount';
        warningElement.className = 'text-red-600';
        console.log('Warning: No payment method selected');
    } else if (totalPaid < subtotal) {
        warningElement.textContent = `Payment amount (₦${totalPaid.toLocaleString()}) is less than subtotal (₦${subtotal.toLocaleString()})`;
        warningElement.className = 'text-orange-600';
        console.log('Warning: Underpayment detected');
    } else if (totalPaid > subtotal) {
        warningElement.innerHTML = `⚠️ <strong>OVERPAYMENT:</strong> Payment (₦${totalPaid.toLocaleString()}) exceeds subtotal (₦${subtotal.toLocaleString()}). Overpayment: <strong>₦${(totalPaid - subtotal).toLocaleString()}</strong>`;
        warningElement.className = 'text-red-600 font-semibold';
        console.log('Warning: Overpayment detected');
    } else {
        warningElement.textContent = 'Payment methods configured correctly';
        warningElement.className = 'text-green-600';
        console.log('Warning: Payment correct');
    }
}
</script>
@endpush
