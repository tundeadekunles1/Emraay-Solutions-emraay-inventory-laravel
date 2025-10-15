<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Battery Store Pro - Professional Battery Sales Management</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet" />
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
            <style>
        .gradient-bg {
            background: linear-gradient(135deg, #1f2937 0%, #374151 100%);
        }
        .battery-card {
            transition: all 0.3s ease;
        }
        .battery-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        .login-sidebar {
            background: linear-gradient(180deg, #1f2937 0%, #111827 100%);
        }
            </style>
</head>
<body class="bg-gray-50 font-sans">
    <!-- Main Layout -->
    <div class="min-h-screen flex flex-col md:flex-row">
        <!-- Login Sidebar -->
        <div class="login-sidebar w-full md:w-96 p-4 md:p-8 flex flex-col justify-center">
            <div class="max-w-sm mx-auto">
                <!-- Logo -->
                <div class="text-center mb-6 md:mb-8">
                    <div class="mx-auto h-12 w-12 md:h-16 md:w-16 flex items-center justify-center rounded-full bg-blue-100 mb-3 md:mb-4">
                        <i class="fas fa-battery-full text-blue-600 text-xl md:text-2xl"></i>
                    </div>
                    <h1 class="text-2xl md:text-3xl font-bold text-white">Battery Store Pro</h1>
                    <p class="text-gray-300 mt-2 text-sm md:text-base">Professional Battery Sales Management</p>
                </div>

                <!-- Login Form -->
                <form action="{{ route('login') }}" method="POST" class="space-y-4 md:space-y-6">
                    @csrf
                    
                    @if($errors->any())
                        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded">
                            @foreach($errors->all() as $error)
                                <p class="text-sm">{{ $error }}</p>
                            @endforeach
                        </div>
        @endif
                    
                    <div class="space-y-3 md:space-y-4">
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-300 mb-2">Email Address</label>
                            <input id="email" name="email" type="email" required 
                                   class="w-full px-3 md:px-4 py-2 md:py-3 border border-gray-600 rounded-lg bg-gray-800 text-white placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm md:text-base"
                                   placeholder="Enter your email"
                                   value="{{ old('email') }}">
                        </div>
                        <div>
                            <label for="password" class="block text-sm font-medium text-gray-300 mb-2">Password</label>
                            <input id="password" name="password" type="password" required 
                                   class="w-full px-3 md:px-4 py-2 md:py-3 border border-gray-600 rounded-lg bg-gray-800 text-white placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm md:text-base"
                                   placeholder="Enter your password">
                        </div>
                    </div>

                    <button type="submit" 
                            class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 md:py-3 px-4 rounded-lg transition-colors flex items-center justify-center text-sm md:text-base">
                        <i class="fas fa-sign-in-alt mr-2"></i>
                        Sign In to POS System
                    </button>
                    
                    <div class="text-center">
                        <p class="text-blue-400 text-xs md:text-sm mb-2">Test Users:</p>
                        <div class="text-xs text-gray-300 space-y-1">
                            <div>Super Admin: superadmin@batterystore.com</div>
                            <div>Manager: manager@batterystore.com</div>
                            <div>Cashier: cashier@batterystore.com</div>
                            <div class="text-gray-400">Password: password</div>
                        </div>
                    </div>
                </form>

                <!-- Quick Actions Info -->
                <div class="mt-6 md:mt-8 p-3 md:p-4 bg-gray-800 rounded-lg">
                    <h3 class="text-white font-semibold mb-2 md:mb-3 text-sm md:text-base">Quick Actions After Login:</h3>
                    <div class="space-y-2 text-xs md:text-sm text-gray-300">
                        <div class="flex items-center">
                            <i class="fas fa-shopping-cart text-green-400 mr-2"></i>
                            <span>Record Sale</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-plus-circle text-blue-400 mr-2"></i>
                            <span>Add Inventory</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 p-4 md:p-8 bg-white">
            <div class="max-w-4xl mx-auto">
                <!-- Header -->
                <div class="text-center mb-8 md:mb-12">
                    <h2 class="text-2xl md:text-4xl font-bold text-gray-900 mb-4">
                        Welcome to Battery Store Pro
                    </h2>
                    <p class="text-base md:text-xl text-gray-600 max-w-2xl mx-auto">
                        Streamlined battery sales management system designed for efficient retail operations
                    </p>
                </div>

                <!-- Key Features -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-8 mb-8 md:mb-12">
                    <!-- Point of Sale -->
                    <div class="battery-card bg-white rounded-lg shadow-lg p-4 md:p-6 border border-gray-200">
                        <div class="flex items-center mb-4">
                            <div class="h-12 w-12 bg-green-100 rounded-lg flex items-center justify-center mr-4">
                                <i class="fas fa-cash-register text-green-600 text-xl"></i>
                            </div>
                            <h3 class="text-xl font-semibold text-gray-900">Point of Sale</h3>
                        </div>
                        <p class="text-gray-600 mb-4">
                            Fast and intuitive sales processing with real-time inventory updates and profit tracking.
                        </p>
                        <ul class="text-sm text-gray-500 space-y-1">
                            <li>• Quick battery selection</li>
                            <li>• Instant price calculations</li>
                            <li>• Multiple payment methods</li>
                            <li>• Serial number tracking</li>
                    </ul>
                    </div>

                    <!-- Inventory Management -->
                    <div class="battery-card bg-white rounded-lg shadow-lg p-4 md:p-6 border border-gray-200">
                        <div class="flex items-center mb-4">
                            <div class="h-12 w-12 bg-blue-100 rounded-lg flex items-center justify-center mr-4">
                                <i class="fas fa-warehouse text-blue-600 text-xl"></i>
                            </div>
                            <h3 class="text-xl font-semibold text-gray-900">Inventory Management</h3>
                        </div>
                        <p class="text-gray-600 mb-4">
                            Simple product management focused on battery inventory with automatic stock tracking.
                        </p>
                        <ul class="text-sm text-gray-500 space-y-1">
                            <li>• Battery-specific categories</li>
                            <li>• Stock level monitoring</li>
                            <li>• Cost and profit tracking</li>
                            <li>• Low stock alerts</li>
                    </ul>
                    </div>
                </div>

                <!-- Battery Types -->
                <div class="bg-gray-50 rounded-lg p-4 md:p-8 mb-8 md:mb-12">
                    <h3 class="text-xl md:text-2xl font-semibold text-gray-900 mb-4 md:mb-6 text-center">Supported Battery Types</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-6">
                        <div class="text-center">
                            <div class="h-16 w-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-3">
                                <i class="fas fa-car text-blue-600 text-2xl"></i>
                            </div>
                            <h4 class="font-semibold text-gray-900">Car Batteries</h4>
                            <p class="text-sm text-gray-600">12V automotive batteries</p>
                        </div>
                        <div class="text-center">
                            <div class="h-16 w-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-3">
                                <i class="fas fa-truck text-green-600 text-2xl"></i>
                            </div>
                            <h4 class="font-semibold text-gray-900">Truck Batteries</h4>
                            <p class="text-sm text-gray-600">Heavy-duty vehicle batteries</p>
                        </div>
                        <div class="text-center">
                            <div class="h-16 w-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-3">
                                <i class="fas fa-motorcycle text-purple-600 text-2xl"></i>
                            </div>
                            <h4 class="font-semibold text-gray-900">Motorcycle Batteries</h4>
                            <p class="text-sm text-gray-600">Compact bike batteries</p>
                        </div>
                    </div>
                </div>

                <!-- Benefits -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-6">
                    <div class="text-center">
                        <div class="h-12 w-12 bg-yellow-100 rounded-lg flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-clock text-yellow-600 text-xl"></i>
                        </div>
                        <h4 class="font-semibold text-gray-900 mb-2">Fast Sales Processing</h4>
                        <p class="text-sm text-gray-600">Quick checkout with minimal clicks</p>
                    </div>
                    <div class="text-center">
                        <div class="h-12 w-12 bg-red-100 rounded-lg flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-chart-line text-red-600 text-xl"></i>
                        </div>
                        <h4 class="font-semibold text-gray-900 mb-2">Profit Tracking</h4>
                        <p class="text-sm text-gray-600">Real-time profit calculations</p>
                    </div>
                    <div class="text-center">
                        <div class="h-12 w-12 bg-indigo-100 rounded-lg flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-mobile-alt text-indigo-600 text-xl"></i>
                        </div>
                        <h4 class="font-semibold text-gray-900 mb-2">Mobile Friendly</h4>
                        <p class="text-sm text-gray-600">Works on all devices</p>
                    </div>
                </div>

                <!-- Call to Action -->
                <div class="text-center mt-8 md:mt-12">
                    <p class="text-gray-600 mb-4">Ready to streamline your battery sales?</p>
                    <p class="text-sm text-gray-500">Sign in above to access your POS system</p>
                </div>
            </div>
        </div>
    </div>
    </body>
</html>