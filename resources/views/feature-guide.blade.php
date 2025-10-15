<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Feature Guide - Inventory Pro</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet" />
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <style>
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .feature-section {
            scroll-margin-top: 80px;
        }
        .step-card {
            transition: all 0.3s ease;
        }
        .step-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
        }
        .nav-link {
            transition: all 0.3s ease;
        }
        .nav-link:hover {
            background-color: #f3f4f6;
            color: #3b82f6;
        }
        .nav-link.active {
            background-color: #3b82f6;
            color: white;
        }
    </style>
</head>
<body class="bg-gray-50 font-sans">
    <!-- Navigation -->
    <nav class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <a href="{{ route('welcome') }}" class="flex items-center">
                        <h1 class="text-2xl font-bold text-gray-900">
                            <i class="fas fa-warehouse text-blue-600 mr-2"></i>
                            Inventory Pro
                        </h1>
                    </a>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="{{ route('welcome') }}" 
                       class="text-gray-700 hover:text-blue-600 px-3 py-2 rounded-md text-sm font-medium transition-colors">
                        <i class="fas fa-home mr-2"></i>
                        Home
                    </a>
                    @auth
                        <a href="{{ route('dashboard') }}" 
                           class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                            <i class="fas fa-tachometer-alt mr-2"></i>
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" 
                           class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                            <i class="fas fa-sign-in-alt mr-2"></i>
                            Login
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="gradient-bg text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h1 class="text-4xl font-bold mb-4">
                    Complete Feature Guide
                </h1>
                <p class="text-xl text-blue-100 max-w-3xl mx-auto">
                    Learn how to use every feature of Inventory Pro with step-by-step guides, 
                    interactive tutorials, and real-world examples.
                </p>
            </div>
        </div>
    </section>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Sidebar Navigation -->
            <div class="lg:w-1/4">
                <div class="bg-white rounded-lg shadow-sm p-6 sticky top-24">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Quick Navigation</h3>
                    <nav class="space-y-2">
                        <a href="#getting-started" class="nav-link block px-3 py-2 rounded-md text-sm font-medium text-gray-700">
                            <i class="fas fa-play-circle mr-2"></i>
                            Getting Started
                        </a>
                        <a href="#pos-system" class="nav-link block px-3 py-2 rounded-md text-sm font-medium text-gray-700">
                            <i class="fas fa-cash-register mr-2"></i>
                            POS System
                        </a>
                        <a href="#inventory-management" class="nav-link block px-3 py-2 rounded-md text-sm font-medium text-gray-700">
                            <i class="fas fa-boxes mr-2"></i>
                            Inventory Management
                        </a>
                        <a href="#invoicing" class="nav-link block px-3 py-2 rounded-md text-sm font-medium text-gray-700">
                            <i class="fas fa-file-invoice mr-2"></i>
                            Invoicing
                        </a>
                        <a href="#analytics" class="nav-link block px-3 py-2 rounded-md text-sm font-medium text-gray-700">
                            <i class="fas fa-chart-line mr-2"></i>
                            Analytics & Reports
                        </a>
                        <a href="#customer-management" class="nav-link block px-3 py-2 rounded-md text-sm font-medium text-gray-700">
                            <i class="fas fa-users mr-2"></i>
                            Customer Management
                        </a>
                        <a href="#advanced-features" class="nav-link block px-3 py-2 rounded-md text-sm font-medium text-gray-700">
                            <i class="fas fa-cogs mr-2"></i>
                            Advanced Features
                        </a>
                    </nav>
                </div>
            </div>

            <!-- Main Content -->
            <div class="lg:w-3/4">
                <!-- Getting Started Section -->
                <section id="getting-started" class="feature-section bg-white rounded-lg shadow-sm p-8 mb-8">
                    <h2 class="text-3xl font-bold text-gray-900 mb-6">
                        <i class="fas fa-play-circle text-blue-600 mr-3"></i>
                        Getting Started
                    </h2>
                    
                    <div class="prose max-w-none">
                        <p class="text-lg text-gray-600 mb-6">
                            Welcome to Inventory Pro! This guide will walk you through every feature 
                            and help you get the most out of your inventory management system.
                        </p>

                        <div class="bg-blue-50 border-l-4 border-blue-400 p-4 mb-6">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-lightbulb text-blue-400"></i>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm text-blue-700">
                                        <strong>Pro Tip:</strong> Start by adding your products and customers, 
                                        then try recording a test sale to see how everything works together.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <h3 class="text-xl font-semibold text-gray-900 mb-4">Quick Start Checklist</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                            <div class="flex items-center p-3 bg-gray-50 rounded-lg">
                                <i class="fas fa-check-circle text-green-500 mr-3"></i>
                                <span>Set up your account and login</span>
                            </div>
                            <div class="flex items-center p-3 bg-gray-50 rounded-lg">
                                <i class="fas fa-check-circle text-green-500 mr-3"></i>
                                <span>Add your first product</span>
                            </div>
                            <div class="flex items-center p-3 bg-gray-50 rounded-lg">
                                <i class="fas fa-check-circle text-green-500 mr-3"></i>
                                <span>Create a customer record</span>
                            </div>
                            <div class="flex items-center p-3 bg-gray-50 rounded-lg">
                                <i class="fas fa-check-circle text-green-500 mr-3"></i>
                                <span>Record your first sale</span>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- POS System Section -->
                <section id="pos-system" class="feature-section bg-white rounded-lg shadow-sm p-8 mb-8">
                    <h2 class="text-3xl font-bold text-gray-900 mb-6">
                        <i class="fas fa-cash-register text-blue-600 mr-3"></i>
                        Point of Sale (POS) System
                    </h2>
                    
                    <div class="prose max-w-none">
                        <p class="text-lg text-gray-600 mb-6">
                            Our advanced POS system makes it easy to process sales with real-time inventory updates, 
                            multiple payment methods, and negotiation-friendly pricing.
                        </p>

                        <h3 class="text-xl font-semibold text-gray-900 mb-4">Key Features</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                            <div class="step-card bg-gray-50 p-6 rounded-lg">
                                <h4 class="text-lg font-semibold text-gray-900 mb-2">
                                    <i class="fas fa-search text-blue-600 mr-2"></i>
                                    Product Search
                                </h4>
                                <p class="text-gray-600 mb-3">
                                    Quickly find products by name, SKU, or category with real-time search.
                                </p>
                                <ul class="text-sm text-gray-500 space-y-1">
                                    <li>• Type to search instantly</li>
                                    <li>• Filter by category</li>
                                    <li>• View stock levels</li>
                                </ul>
                            </div>

                            <div class="step-card bg-gray-50 p-6 rounded-lg">
                                <h4 class="text-lg font-semibold text-gray-900 mb-2">
                                    <i class="fas fa-shopping-cart text-blue-600 mr-2"></i>
                                    Shopping Cart
                                </h4>
                                <p class="text-gray-600 mb-3">
                                    Add products to cart with quantity management and real-time calculations.
                                </p>
                                <ul class="text-sm text-gray-500 space-y-1">
                                    <li>• Adjust quantities easily</li>
                                    <li>• Remove items instantly</li>
                                    <li>• Real-time totals</li>
                                </ul>
                            </div>

                            <div class="step-card bg-gray-50 p-6 rounded-lg">
                                <h4 class="text-lg font-semibold text-gray-900 mb-2">
                                    <i class="fas fa-tags text-blue-600 mr-2"></i>
                                    Price Negotiation
                                </h4>
                                <p class="text-gray-600 mb-3">
                                    Edit prices on-the-fly for B2B sales and negotiations.
                                </p>
                                <ul class="text-sm text-gray-500 space-y-1">
                                    <li>• Suggested vs actual pricing</li>
                                    <li>• Profit calculations</li>
                                    <li>• Price override capabilities</li>
                                </ul>
                            </div>

                            <div class="step-card bg-gray-50 p-6 rounded-lg">
                                <h4 class="text-lg font-semibold text-gray-900 mb-2">
                                    <i class="fas fa-credit-card text-blue-600 mr-2"></i>
                                    Payment Processing
                                </h4>
                                <p class="text-gray-600 mb-3">
                                    Accept multiple payment methods with split payment support.
                                </p>
                                <ul class="text-sm text-gray-500 space-y-1">
                                    <li>• Cash, Card, Bank Transfer</li>
                                    <li>• Split payments</li>
                                    <li>• Change calculations</li>
                                </ul>
                            </div>
                        </div>

                        <h3 class="text-xl font-semibold text-gray-900 mb-4">Step-by-Step Guide</h3>
                        <div class="space-y-4">
                            <div class="flex items-start">
                                <div class="flex-shrink-0 w-8 h-8 bg-blue-600 text-white rounded-full flex items-center justify-center text-sm font-bold mr-4">
                                    1
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-900">Access the POS</h4>
                                    <p class="text-gray-600">Click "Record Sale" from the dashboard or navigate to the POS section.</p>
                                </div>
                            </div>

                            <div class="flex items-start">
                                <div class="flex-shrink-0 w-8 h-8 bg-blue-600 text-white rounded-full flex items-center justify-center text-sm font-bold mr-4">
                                    2
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-900">Add Products</h4>
                                    <p class="text-gray-600">Search for products and click to add them to the cart. Adjust quantities as needed.</p>
                                </div>
                            </div>

                            <div class="flex items-start">
                                <div class="flex-shrink-0 w-8 h-8 bg-blue-600 text-white rounded-full flex items-center justify-center text-sm font-bold mr-4">
                                    3
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-900">Set Prices</h4>
                                    <p class="text-gray-600">Edit prices if needed for negotiations. The system shows suggested vs actual pricing.</p>
                                </div>
                            </div>

                            <div class="flex items-start">
                                <div class="flex-shrink-0 w-8 h-8 bg-blue-600 text-white rounded-full flex items-center justify-center text-sm font-bold mr-4">
                                    4
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-900">Process Payment</h4>
                                    <p class="text-gray-600">Select payment methods, enter amounts, and complete the sale.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Inventory Management Section -->
                <section id="inventory-management" class="feature-section bg-white rounded-lg shadow-sm p-8 mb-8">
                    <h2 class="text-3xl font-bold text-gray-900 mb-6">
                        <i class="fas fa-boxes text-blue-600 mr-3"></i>
                        Inventory Management
                    </h2>
                    
                    <div class="prose max-w-none">
                        <p class="text-lg text-gray-600 mb-6">
                            Complete inventory control with batch tracking, FIFO management, 
                            low stock alerts, and advanced costing methods.
                        </p>

                        <h3 class="text-xl font-semibold text-gray-900 mb-4">Core Features</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                            <div class="step-card bg-gray-50 p-6 rounded-lg">
                                <h4 class="text-lg font-semibold text-gray-900 mb-2">
                                    <i class="fas fa-layer-group text-blue-600 mr-2"></i>
                                    Batch Management
                                </h4>
                                <p class="text-gray-600 mb-3">
                                    Track products by batch with different cost prices and expiry dates.
                                </p>
                                <ul class="text-sm text-gray-500 space-y-1">
                                    <li>• Unique batch numbers</li>
                                    <li>• Different cost prices per batch</li>
                                    <li>• Expiry date tracking</li>
                                    <li>• Supplier information</li>
                                </ul>
                            </div>

                            <div class="step-card bg-gray-50 p-6 rounded-lg">
                                <h4 class="text-lg font-semibold text-gray-900 mb-2">
                                    <i class="fas fa-calculator text-blue-600 mr-2"></i>
                                    FIFO Costing
                                </h4>
                                <p class="text-gray-600 mb-3">
                                    First In, First Out inventory management with weighted average costing.
                                </p>
                                <ul class="text-sm text-gray-500 space-y-1">
                                    <li>• Automatic FIFO logic</li>
                                    <li>• Weighted average costs</li>
                                    <li>• Real-time cost updates</li>
                                    <li>• Historical cost tracking</li>
                                </ul>
                            </div>

                            <div class="step-card bg-gray-50 p-6 rounded-lg">
                                <h4 class="text-lg font-semibold text-gray-900 mb-2">
                                    <i class="fas fa-exclamation-triangle text-blue-600 mr-2"></i>
                                    Low Stock Alerts
                                </h4>
                                <p class="text-gray-600 mb-3">
                                    Automated alerts when inventory levels fall below minimum thresholds.
                                </p>
                                <ul class="text-sm text-gray-500 space-y-1">
                                    <li>• Custom minimum levels</li>
                                    <li>• Dashboard notifications</li>
                                    <li>• Email alerts</li>
                                    <li>• Reorder suggestions</li>
                                </ul>
                            </div>

                            <div class="step-card bg-gray-50 p-6 rounded-lg">
                                <h4 class="text-lg font-semibold text-gray-900 mb-2">
                                    <i class="fas fa-tags text-blue-600 mr-2"></i>
                                    Category Management
                                </h4>
                                <p class="text-gray-600 mb-3">
                                    Organize products into categories for better management and reporting.
                                </p>
                                <ul class="text-sm text-gray-500 space-y-1">
                                    <li>• Hierarchical categories</li>
                                    <li>• Category-based filtering</li>
                                    <li>• Performance analytics</li>
                                    <li>• Product count tracking</li>
                                </ul>
                            </div>
                        </div>

                        <h3 class="text-xl font-semibold text-gray-900 mb-4">Adding New Products</h3>
                        <div class="space-y-4">
                            <div class="flex items-start">
                                <div class="flex-shrink-0 w-8 h-8 bg-blue-600 text-white rounded-full flex items-center justify-center text-sm font-bold mr-4">
                                    1
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-900">Navigate to Products</h4>
                                    <p class="text-gray-600">Go to Products → Add New Product from the dashboard.</p>
                                </div>
                            </div>

                            <div class="flex items-start">
                                <div class="flex-shrink-0 w-8 h-8 bg-blue-600 text-white rounded-full flex items-center justify-center text-sm font-bold mr-4">
                                    2
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-900">Enter Product Details</h4>
                                    <p class="text-gray-600">Fill in name, description, category, and pricing information.</p>
                                </div>
                            </div>

                            <div class="flex items-start">
                                <div class="flex-shrink-0 w-8 h-8 bg-blue-600 text-white rounded-full flex items-center justify-center text-sm font-bold mr-4">
                                    3
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-900">Set Stock Levels</h4>
                                    <p class="text-gray-600">Define initial stock quantity and minimum stock level for alerts.</p>
                                </div>
                            </div>

                            <div class="flex items-start">
                                <div class="flex-shrink-0 w-8 h-8 bg-blue-600 text-white rounded-full flex items-center justify-center text-sm font-bold mr-4">
                                    4
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-900">Save Product</h4>
                                    <p class="text-gray-600">Click save to add the product to your inventory.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Invoicing Section -->
                <section id="invoicing" class="feature-section bg-white rounded-lg shadow-sm p-8 mb-8">
                    <h2 class="text-3xl font-bold text-gray-900 mb-6">
                        <i class="fas fa-file-invoice text-blue-600 mr-3"></i>
                        Professional Invoicing
                    </h2>
                    
                    <div class="prose max-w-none">
                        <p class="text-lg text-gray-600 mb-6">
                            Generate professional invoices with PDF export, email integration, 
                            and automated follow-ups to improve your cash flow.
                        </p>

                        <h3 class="text-xl font-semibold text-gray-900 mb-4">Invoice Features</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                            <div class="step-card bg-gray-50 p-6 rounded-lg">
                                <h4 class="text-lg font-semibold text-gray-900 mb-2">
                                    <i class="fas fa-file-pdf text-blue-600 mr-2"></i>
                                    PDF Generation
                                </h4>
                                <p class="text-gray-600 mb-3">
                                    Create professional, print-ready invoices with your company branding.
                                </p>
                                <ul class="text-sm text-gray-500 space-y-1">
                                    <li>• Professional templates</li>
                                    <li>• Company branding</li>
                                    <li>• Print optimization</li>
                                    <li>• Download or view online</li>
                                </ul>
                            </div>

                            <div class="step-card bg-gray-50 p-6 rounded-lg">
                                <h4 class="text-lg font-semibold text-gray-900 mb-2">
                                    <i class="fas fa-envelope text-blue-600 mr-2"></i>
                                    Email Integration
                                </h4>
                                <p class="text-gray-600 mb-3">
                                    Send invoices directly to customers with PDF attachments.
                                </p>
                                <ul class="text-sm text-gray-500 space-y-1">
                                    <li>• Professional email templates</li>
                                    <li>• PDF attachments</li>
                                    <li>• Delivery tracking</li>
                                    <li>• Status updates</li>
                                </ul>
                            </div>

                            <div class="step-card bg-gray-50 p-6 rounded-lg">
                                <h4 class="text-lg font-semibold text-gray-900 mb-2">
                                    <i class="fas fa-tasks text-blue-600 mr-2"></i>
                                    Status Tracking
                                </h4>
                                <p class="text-gray-600 mb-3">
                                    Track invoice status from draft to paid with automated updates.
                                </p>
                                <ul class="text-sm text-gray-500 space-y-1">
                                    <li>• Draft, Sent, Paid, Overdue</li>
                                    <li>• Automatic status updates</li>
                                    <li>• Payment tracking</li>
                                    <li>• Reminder system</li>
                                </ul>
                            </div>

                            <div class="step-card bg-gray-50 p-6 rounded-lg">
                                <h4 class="text-lg font-semibold text-gray-900 mb-2">
                                    <i class="fas fa-hashtag text-blue-600 mr-2"></i>
                                    Auto Numbering
                                </h4>
                                <p class="text-gray-600 mb-3">
                                    Automatic invoice numbering with customizable formats.
                                </p>
                                <ul class="text-sm text-gray-500 space-y-1">
                                    <li>• Sequential numbering</li>
                                    <li>• Custom prefixes</li>
                                    <li>• Year/month formatting</li>
                                    <li>• Duplicate prevention</li>
                                </ul>
                            </div>
                        </div>

                        <h3 class="text-xl font-semibold text-gray-900 mb-4">Creating an Invoice</h3>
                        <div class="space-y-4">
                            <div class="flex items-start">
                                <div class="flex-shrink-0 w-8 h-8 bg-blue-600 text-white rounded-full flex items-center justify-center text-sm font-bold mr-4">
                                    1
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-900">Start New Invoice</h4>
                                    <p class="text-gray-600">Go to Invoices → Create New Invoice from the dashboard.</p>
                                </div>
                            </div>

                            <div class="flex items-start">
                                <div class="flex-shrink-0 w-8 h-8 bg-blue-600 text-white rounded-full flex items-center justify-center text-sm font-bold mr-4">
                                    2
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-900">Select Customer</h4>
                                    <p class="text-gray-600">Choose an existing customer or create a new one.</p>
                                </div>
                            </div>

                            <div class="flex items-start">
                                <div class="flex-shrink-0 w-8 h-8 bg-blue-600 text-white rounded-full flex items-center justify-center text-sm font-bold mr-4">
                                    3
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-900">Add Items</h4>
                                    <p class="text-gray-600">Add products or services with quantities and prices.</p>
                                </div>
                            </div>

                            <div class="flex items-start">
                                <div class="flex-shrink-0 w-8 h-8 bg-blue-600 text-white rounded-full flex items-center justify-center text-sm font-bold mr-4">
                                    4
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-900">Send Invoice</h4>
                                    <p class="text-gray-600">Generate PDF and send via email to the customer.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Analytics Section -->
                <section id="analytics" class="feature-section bg-white rounded-lg shadow-sm p-8 mb-8">
                    <h2 class="text-3xl font-bold text-gray-900 mb-6">
                        <i class="fas fa-chart-line text-blue-600 mr-3"></i>
                        Analytics & Reports
                    </h2>
                    
                    <div class="prose max-w-none">
                        <p class="text-lg text-gray-600 mb-6">
                            Comprehensive business intelligence with revenue tracking, profit analysis, 
                            and performance insights to help you make informed decisions.
                        </p>

                        <h3 class="text-xl font-semibold text-gray-900 mb-4">Report Types</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                            <div class="step-card bg-gray-50 p-6 rounded-lg">
                                <h4 class="text-lg font-semibold text-gray-900 mb-2">
                                    <i class="fas fa-chart-bar text-blue-600 mr-2"></i>
                                    Revenue Reports
                                </h4>
                                <p class="text-gray-600 mb-3">
                                    Track revenue trends and performance over time.
                                </p>
                                <ul class="text-sm text-gray-500 space-y-1">
                                    <li>• Daily, weekly, monthly views</li>
                                    <li>• Revenue trend charts</li>
                                    <li>• Period comparisons</li>
                                    <li>• Growth analysis</li>
                                </ul>
                            </div>

                            <div class="step-card bg-gray-50 p-6 rounded-lg">
                                <h4 class="text-lg font-semibold text-gray-900 mb-2">
                                    <i class="fas fa-dollar-sign text-blue-600 mr-2"></i>
                                    Profit Analysis
                                </h4>
                                <p class="text-gray-600 mb-3">
                                    Analyze profit margins and pricing effectiveness.
                                </p>
                                <ul class="text-sm text-gray-500 space-y-1">
                                    <li>• Suggested vs actual pricing</li>
                                    <li>• Profit margin tracking</li>
                                    <li>• Top products by profit</li>
                                    <li>• Price negotiation insights</li>
                                </ul>
                            </div>

                            <div class="step-card bg-gray-50 p-6 rounded-lg">
                                <h4 class="text-lg font-semibold text-gray-900 mb-2">
                                    <i class="fas fa-boxes text-blue-600 mr-2"></i>
                                    Inventory Reports
                                </h4>
                                <p class="text-gray-600 mb-3">
                                    Monitor inventory performance and stock levels.
                                </p>
                                <ul class="text-sm text-gray-500 space-y-1">
                                    <li>• Stock level analysis</li>
                                    <li>• Low stock alerts</li>
                                    <li>• Product performance</li>
                                    <li>• Category insights</li>
                                </ul>
                            </div>

                            <div class="step-card bg-gray-50 p-6 rounded-lg">
                                <h4 class="text-lg font-semibold text-gray-900 mb-2">
                                    <i class="fas fa-users text-blue-600 mr-2"></i>
                                    Customer Analytics
                                </h4>
                                <p class="text-gray-600 mb-3">
                                    Understand customer behavior and spending patterns.
                                </p>
                                <ul class="text-sm text-gray-500 space-y-1">
                                    <li>• Customer spending analysis</li>
                                    <li>• Purchase history</li>
                                    <li>• Customer segmentation</li>
                                    <li>• Loyalty insights</li>
                                </ul>
                            </div>
                        </div>

                        <h3 class="text-xl font-semibold text-gray-900 mb-4">Exporting Reports</h3>
                        <div class="space-y-4">
                            <div class="flex items-start">
                                <div class="flex-shrink-0 w-8 h-8 bg-blue-600 text-white rounded-full flex items-center justify-center text-sm font-bold mr-4">
                                    1
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-900">Select Report Type</h4>
                                    <p class="text-gray-600">Choose from Revenue, Inventory, or Customer reports.</p>
                                </div>
                            </div>

                            <div class="flex items-start">
                                <div class="flex-shrink-0 w-8 h-8 bg-blue-600 text-white rounded-full flex items-center justify-center text-sm font-bold mr-4">
                                    2
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-900">Set Date Range</h4>
                                    <p class="text-gray-600">Filter data by specific time periods or date ranges.</p>
                                </div>
                            </div>

                            <div class="flex items-start">
                                <div class="flex-shrink-0 w-8 h-8 bg-blue-600 text-white rounded-full flex items-center justify-center text-sm font-bold mr-4">
                                    3
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-900">Export Data</h4>
                                    <p class="text-gray-600">Download as Excel or PDF with professional formatting.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Customer Management Section -->
                <section id="customer-management" class="feature-section bg-white rounded-lg shadow-sm p-8 mb-8">
                    <h2 class="text-3xl font-bold text-gray-900 mb-6">
                        <i class="fas fa-users text-blue-600 mr-3"></i>
                        Customer Management
                    </h2>
                    
                    <div class="prose max-w-none">
                        <p class="text-lg text-gray-600 mb-6">
                            Build and maintain strong customer relationships with comprehensive 
                            customer profiles and interaction tracking.
                        </p>

                        <h3 class="text-xl font-semibold text-gray-900 mb-4">Customer Features</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                            <div class="step-card bg-gray-50 p-6 rounded-lg">
                                <h4 class="text-lg font-semibold text-gray-900 mb-2">
                                    <i class="fas fa-user text-blue-600 mr-2"></i>
                                    Customer Profiles
                                </h4>
                                <p class="text-gray-600 mb-3">
                                    Store comprehensive customer information and contact details.
                                </p>
                                <ul class="text-sm text-gray-500 space-y-1">
                                    <li>• Contact information</li>
                                    <li>• Address management</li>
                                    <li>• Credit limits</li>
                                    <li>• Notes and preferences</li>
                                </ul>
                            </div>

                            <div class="step-card bg-gray-50 p-6 rounded-lg">
                                <h4 class="text-lg font-semibold text-gray-900 mb-2">
                                    <i class="fas fa-history text-blue-600 mr-2"></i>
                                    Purchase History
                                </h4>
                                <p class="text-gray-600 mb-3">
                                    Track all customer transactions and purchase patterns.
                                </p>
                                <ul class="text-sm text-gray-500 space-y-1">
                                    <li>• Complete transaction history</li>
                                    <li>• Spending analysis</li>
                                    <li>• Product preferences</li>
                                    <li>• Payment patterns</li>
                                </ul>
                            </div>

                            <div class="step-card bg-gray-50 p-6 rounded-lg">
                                <h4 class="text-lg font-semibold text-gray-900 mb-2">
                                    <i class="fas fa-chart-pie text-blue-600 mr-2"></i>
                                    Customer Analytics
                                </h4>
                                <p class="text-gray-600 mb-3">
                                    Analyze customer behavior and identify opportunities.
                                </p>
                                <ul class="text-sm text-gray-500 space-y-1">
                                    <li>• Customer segmentation</li>
                                    <li>• Lifetime value analysis</li>
                                    <li>• Purchase frequency</li>
                                    <li>• Loyalty insights</li>
                                </ul>
                            </div>

                            <div class="step-card bg-gray-50 p-6 rounded-lg">
                                <h4 class="text-lg font-semibold text-gray-900 mb-2">
                                    <i class="fas fa-envelope text-blue-600 mr-2"></i>
                                    Communication
                                </h4>
                                <p class="text-gray-600 mb-3">
                                    Send invoices and communicate with customers directly.
                                </p>
                                <ul class="text-sm text-gray-500 space-y-1">
                                    <li>• Email integration</li>
                                    <li>• Invoice delivery</li>
                                    <li>• Communication history</li>
                                    <li>• Follow-up tracking</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Advanced Features Section -->
                <section id="advanced-features" class="feature-section bg-white rounded-lg shadow-sm p-8 mb-8">
                    <h2 class="text-3xl font-bold text-gray-900 mb-6">
                        <i class="fas fa-cogs text-blue-600 mr-3"></i>
                        Advanced Features
                    </h2>
                    
                    <div class="prose max-w-none">
                        <p class="text-lg text-gray-600 mb-6">
                            Powerful advanced features for enterprise-level inventory management 
                            and business intelligence.
                        </p>

                        <h3 class="text-xl font-semibold text-gray-900 mb-4">Enterprise Features</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                            <div class="step-card bg-gray-50 p-6 rounded-lg">
                                <h4 class="text-lg font-semibold text-gray-900 mb-2">
                                    <i class="fas fa-shield-alt text-blue-600 mr-2"></i>
                                    Role-Based Access Control
                                </h4>
                                <p class="text-gray-600 mb-3">
                                    Secure access control with different permission levels for users.
                                </p>
                                <ul class="text-sm text-gray-500 space-y-1">
                                    <li>• Super Admin, Admin, Manager roles</li>
                                    <li>• Granular permissions</li>
                                    <li>• User management</li>
                                    <li>• Security controls</li>
                                </ul>
                            </div>

                            <div class="step-card bg-gray-50 p-6 rounded-lg">
                                <h4 class="text-lg font-semibold text-gray-900 mb-2">
                                    <i class="fas fa-database text-blue-600 mr-2"></i>
                                    Batch Management
                                </h4>
                                <p class="text-gray-600 mb-3">
                                    Advanced inventory tracking with batch and serial number management.
                                </p>
                                <ul class="text-sm text-gray-500 space-y-1">
                                    <li>• FIFO inventory management</li>
                                    <li>• Batch tracking</li>
                                    <li>• Serial number support</li>
                                    <li>• Expiry date management</li>
                                </ul>
                            </div>

                            <div class="step-card bg-gray-50 p-6 rounded-lg">
                                <h4 class="text-lg font-semibold text-gray-900 mb-2">
                                    <i class="fas fa-chart-line text-blue-600 mr-2"></i>
                                    Profit Intelligence
                                </h4>
                                <p class="text-gray-600 mb-3">
                                    Advanced profit tracking and pricing intelligence features.
                                </p>
                                <ul class="text-sm text-gray-500 space-y-1">
                                    <li>• Suggested vs actual pricing</li>
                                    <li>• Profit margin analysis</li>
                                    <li>• Price negotiation tracking</li>
                                    <li>• Revenue optimization</li>
                                </ul>
                            </div>

                            <div class="step-card bg-gray-50 p-6 rounded-lg">
                                <h4 class="text-lg font-semibold text-gray-900 mb-2">
                                    <i class="fas fa-download text-blue-600 mr-2"></i>
                                    Data Export
                                </h4>
                                <p class="text-gray-600 mb-3">
                                    Export data in multiple formats for external analysis.
                                </p>
                                <ul class="text-sm text-gray-500 space-y-1">
                                    <li>• Excel export with formatting</li>
                                    <li>• PDF reports</li>
                                    <li>• CSV data export</li>
                                    <li>• Custom report generation</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Call to Action -->
                <section class="bg-blue-600 rounded-lg p-8 text-white text-center">
                    <h2 class="text-3xl font-bold mb-4">
                        Ready to Get Started?
                    </h2>
                    <p class="text-xl text-blue-100 mb-6">
                        Now that you understand all the features, it's time to put them to work for your business.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center">
                        @auth
                            <a href="{{ route('dashboard') }}" 
                               class="bg-white text-blue-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition-colors">
                                <i class="fas fa-tachometer-alt mr-2"></i>
                                Go to Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" 
                               class="bg-white text-blue-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition-colors">
                                <i class="fas fa-sign-in-alt mr-2"></i>
                                Login to Get Started
                            </a>
                        @endauth
                        <a href="{{ route('welcome') }}" 
                           class="border-2 border-white text-white px-8 py-3 rounded-lg font-semibold hover:bg-white hover:text-blue-600 transition-colors">
                            <i class="fas fa-home mr-2"></i>
                            Back to Home
                        </a>
                    </div>
                </section>
            </div>
        </div>
    </div>

    <script>
        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Active navigation highlighting
        const sections = document.querySelectorAll('.feature-section');
        const navLinks = document.querySelectorAll('.nav-link');

        window.addEventListener('scroll', () => {
            let current = '';
            sections.forEach(section => {
                const sectionTop = section.offsetTop;
                const sectionHeight = section.clientHeight;
                if (scrollY >= (sectionTop - 200)) {
                    current = section.getAttribute('id');
                }
            });

            navLinks.forEach(link => {
                link.classList.remove('active');
                if (link.getAttribute('href') === '#' + current) {
                    link.classList.add('active');
                }
            });
        });
    </script>
</body>
</html>
