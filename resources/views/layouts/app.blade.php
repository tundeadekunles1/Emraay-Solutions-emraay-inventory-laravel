<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Inventory Pro Management System')</title>
    
    <!-- Working Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Alpine.js -->
    <script defer src="https://unpkg.com/alpinejs@3.13.5/dist/cdn.min.js"></script>
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    @stack('styles')
    
    <style>
        [x-cloak] { display: none !important; }
        .mobile-backdrop { display: none !important; }
        .mobile-backdrop[x-show="true"] { display: block !important; }
    </style>
</head>
<body class="bg-gray-50">
    <div>
        <!-- Sidebar -->
        <div id="sidebar" class="fixed inset-y-0 left-0 z-50 w-64 bg-white shadow-lg transform transition-transform duration-300 ease-in-out -translate-x-full lg:translate-x-0">
            <div class="flex items-center justify-center h-16 bg-blue-600">
                <h1 class="text-white text-xl font-bold">Battery Store Pro</h1>
            </div>
            <nav class="mt-5">
                <!-- Home -->
                <a href="{{ route('welcome') }}" data-nav-item="welcome"
                   class="flex items-center px-6 py-2 text-gray-700 hover:bg-gray-100 {{ request()->routeIs('welcome') ? 'bg-gray-100' : '' }}">
                    <i class="fas fa-home mr-3"></i>
                    Home
                </a>
                
                <!-- Divider -->
                <div class="border-t border-gray-200 my-2"></div>
                
                <!-- Main Actions -->
                <div class="px-6 py-2">
                    <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3">What would you like to do?</h3>
                </div>
                
                <!-- Record Sale (POS) -->
                @if(auth()->user()->hasPermission('access_pos'))
                <a href="{{ route('pos') }}" data-nav-item="pos"
                   class="flex items-center px-6 py-3 text-gray-700 hover:bg-gray-100 {{ request()->routeIs('pos') ? 'bg-gray-100' : '' }}">
                    <div class="h-10 w-10 bg-green-100 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-cash-register text-green-600"></i>
                    </div>
                    <div>
                        <div class="font-medium">Record Sale</div>
                        <div class="text-xs text-gray-500">Process battery sales</div>
                    </div>
                </a>
                @endif
                
                <!-- Add Inventory -->
                @if(auth()->user()->hasAnyPermission(['view_products', 'create_products', 'edit_products', 'delete_products']))
                <a href="{{ route('products.index') }}" data-nav-item="products"
                   class="flex items-center px-6 py-3 text-gray-700 hover:bg-gray-100 {{ request()->routeIs('products.*') ? 'bg-gray-100' : '' }}">
                    <div class="h-10 w-10 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-plus-circle text-blue-600"></i>
                    </div>
                    <div>
                        <div class="font-medium">Products Management</div>
                        <div class="text-xs text-gray-500">Manage battery stock</div>
                    </div>
                </a>
                @endif
                
                <!-- Divider -->
                <div class="border-t border-gray-200 my-4"></div>
                
                <!-- Secondary Actions (Collapsible) -->
                <div class="px-6 py-2">
                    <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3">More Options</h3>
                </div>
                
                <!-- Sales History -->
                <a href="{{ route('sales.index') }}" data-nav-item="sales"
                   class="flex items-center px-6 py-2 text-gray-700 hover:bg-gray-100 {{ request()->routeIs('sales.*') ? 'bg-gray-100' : '' }}">
                    <i class="fas fa-receipt mr-3"></i>
                    Sales History
                </a>
                
                <!-- Stock Management (Manager and Super Admin only) -->
                @if(!str_contains(strtolower(auth()->user()->name), 'cashier'))
                <a href="{{ route('stock.index') }}" data-nav-item="stock"
                   class="flex items-center px-6 py-2 text-gray-700 hover:bg-gray-100 {{ request()->routeIs('stock.*') ? 'bg-gray-100' : '' }}">
                    <i class="fas fa-warehouse mr-3"></i>
                    Stock Management
                </a>
                @endif
                
                <!-- Reports (Manager and Super Admin only) -->
                @if(!str_contains(strtolower(auth()->user()->name), 'cashier'))
                <a href="{{ route('reports.index') }}" data-nav-item="reports"
                   class="flex items-center px-6 py-2 text-gray-700 hover:bg-gray-100 {{ request()->routeIs('reports.*') ? 'bg-gray-100' : '' }}">
                    <i class="fas fa-chart-bar mr-3"></i>
                    Reports
                </a>
                @endif
                
                <!-- Users (Super Admin only) -->
                @if(str_contains(strtolower(auth()->user()->name), 'super admin'))
                <a href="{{ route('users.index') }}" data-nav-item="users"
                   class="flex items-center px-6 py-2 text-gray-700 hover:bg-gray-100 {{ request()->routeIs('users.*') ? 'bg-gray-100' : '' }}">
                    <i class="fas fa-users-cog mr-3"></i>
                    Users
                </a>
                @endif
            </nav>
        </div>
        
        <!-- Mobile backdrop -->
        <div id="mobile-backdrop" class="fixed inset-0 z-40 bg-gray-600 bg-opacity-75 lg:hidden hidden" onclick="closeSidebar()">
        </div>
        
        <!-- Main Content -->
        <div class="lg:ml-64">
            <!-- Top Navigation -->
            <header class="bg-white shadow-sm border-b border-gray-200">
                <div class="flex items-center justify-between px-4 md:px-6 py-4">
                    <!-- Mobile menu button -->
                    <button onclick="toggleSidebar()" class="lg:hidden p-3 rounded-md text-gray-600 hover:text-gray-800 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-blue-500 border border-gray-300">
                        <i class="fas fa-bars text-lg"></i>
                    </button>
                    
                    <div class="flex-1 min-w-0 ml-2 lg:ml-0">
                        <h2 class="text-lg md:text-xl font-semibold text-gray-800 truncate">@yield('page-title', 'Dashboard')</h2>
                        <p class="text-sm text-gray-600 hidden sm:block">@yield('page-description', 'Manage your inventory and sales')</p>
                    </div>
                    
                    <div class="flex items-center space-x-2 md:space-x-4">
                        <!-- Notifications -->
                        <button class="p-2 text-gray-400 hover:text-gray-600 transition-colors">
                            <i class="fas fa-bell w-5 h-5"></i>
                        </button>
                        
                        <!-- User Menu -->
                        <div class="flex items-center space-x-2 md:space-x-3">
                            <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center">
                                <span class="text-white text-sm font-medium">A</span>
                            </div>
                            <span class="hidden md:block text-sm font-medium text-gray-700">
                                {{ auth()->user() ? auth()->user()->name : 'Guest' }}
                            </span>
                            @auth
                                <form action="{{ route('logout') }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="text-gray-500 hover:text-gray-700 text-sm">
                                        <i class="fas fa-sign-out-alt"></i>
                                    </button>
                                </form>
                            @endauth
                        </div>
                    </div>
                </div>
            </header>
            
            <!-- Page Content -->
            <main class="p-2 sm:p-4 md:p-6">
                @if(session('success'))
                    <div class="mb-6 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg">
                        <i class="fas fa-check-circle mr-2"></i>
                        {{ session('success') }}
                    </div>
                @endif
                
                @if(session('error'))
                    <div class="mb-6 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg">
                        <i class="fas fa-exclamation-circle mr-2"></i>
                        {{ session('error') }}
                    </div>
                @endif
                
                @yield('content')
            </main>
        </div>
    </div>
    
    @stack('scripts')
    
    <!-- Mobile Navigation Scripts -->
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const backdrop = document.getElementById('mobile-backdrop');
            
            if (sidebar.classList.contains('-translate-x-full')) {
                // Open sidebar
                sidebar.classList.remove('-translate-x-full');
                sidebar.classList.add('translate-x-0');
                backdrop.classList.remove('hidden');
                console.log('Sidebar opened');
            } else {
                // Close sidebar
                sidebar.classList.add('-translate-x-full');
                sidebar.classList.remove('translate-x-0');
                backdrop.classList.add('hidden');
                console.log('Sidebar closed');
            }
        }
        
        function closeSidebar() {
            const sidebar = document.getElementById('sidebar');
            const backdrop = document.getElementById('mobile-backdrop');
            
            sidebar.classList.add('-translate-x-full');
            sidebar.classList.remove('translate-x-0');
            backdrop.classList.add('hidden');
            console.log('Sidebar closed via backdrop');
        }
        
        // Handle window resize
        window.addEventListener('resize', function() {
            const sidebar = document.getElementById('sidebar');
            const backdrop = document.getElementById('mobile-backdrop');
            
            if (window.innerWidth >= 1024) {
                // Desktop - show sidebar, hide backdrop
                sidebar.classList.remove('-translate-x-full');
                sidebar.classList.add('translate-x-0');
                backdrop.classList.add('hidden');
            } else {
                // Mobile - hide sidebar and backdrop
                sidebar.classList.add('-translate-x-full');
                sidebar.classList.remove('translate-x-0');
                backdrop.classList.add('hidden');
            }
        });
        
        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Mobile navigation initialized');
        });
    </script>
    
    @stack('styles')
    @yield('scripts')
</body>
</html>


