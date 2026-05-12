<x-app-layout>
    <div class="min-h-screen bg-[#fcfcfc]">
        <!-- Premium Admin Sub-Navbar -->
        <div x-data="{ mobileMenuOpen: false }" class="sticky top-0 z-40 bg-white/80 backdrop-blur-md border-b border-gray-100 shadow-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-16">
                    <!-- Left: Navigation Links -->
                    <div class="flex items-center overflow-x-auto no-scrollbar">
                        <div class="flex items-center gap-2 mr-8 py-1 px-3 bg-orange-50 rounded-lg border border-orange-100 shrink-0">
                            <i class="fa fa-shield-alt text-orange-500 text-sm"></i>
                            <span class="text-xs font-bold text-orange-700 tracking-wider uppercase">Admin</span>
                        </div>

                        <nav class="flex items-center space-x-1">
                            <a href="{{ route('dashboard') }}" 
                               class="flex items-center px-4 py-2 text-sm font-semibold rounded-xl transition-all duration-200 {{ request()->routeIs('dashboard') ? 'bg-orange-600 text-white shadow-md shadow-orange-200' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900' }}">
                                <i class="fa fa-chart-pie mr-2 {{ request()->routeIs('dashboard') ? 'text-white' : 'text-gray-400' }}"></i>
                                Dashboard
                            </a>

                            <a href="{{ Route::has('products.index') ? route('products.index') : '#' }}" 
                               class="flex items-center px-4 py-2 text-sm font-semibold rounded-xl transition-all duration-200 {{ request()->routeIs('products.*') || request()->is('products*') ? 'bg-orange-600 text-white shadow-md shadow-orange-200' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900' }}">
                                <i class="fa fa-box-open mr-2 {{ request()->routeIs('products.*') || request()->is('products*') ? 'text-white' : 'text-gray-400' }}"></i>
                                Products
                            </a>

                            <a href="{{ Route::has('admin.orders.index') ? route('admin.orders.index') : '#' }}" 
                               class="flex items-center px-4 py-2 text-sm font-semibold rounded-xl transition-all duration-200 {{ request()->routeIs('admin.orders.*') || request()->is('admin/orders*') ? 'bg-orange-600 text-white shadow-md shadow-orange-200' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900' }}">
                                <i class="fa fa-shopping-bag mr-2 {{ request()->routeIs('admin.orders.*') || request()->is('admin/orders*') ? 'text-white' : 'text-gray-400' }}"></i>
                                Orders
                            </a>

                            <a href="{{ Route::has('categories.index') ? route('categories.index') : (Route::has('admin.categories.index') ? route('admin.categories.index') : '#') }}" 
                               class="flex items-center px-4 py-2 text-sm font-semibold rounded-xl transition-all duration-200 {{ request()->routeIs('*categories.*') || request()->is('*categories*') ? 'bg-orange-600 text-white shadow-md shadow-orange-200' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900' }}">
                                <i class="fa fa-tags mr-2 {{ request()->routeIs('*categories.*') || request()->is('*categories*') ? 'text-white' : 'text-gray-400' }}"></i>
                                Categories
                            </a>

                            <a href="{{ Route::has('users.index') ? route('users.index') : '#' }}" 
                               class="flex items-center px-4 py-2 text-sm font-semibold rounded-xl transition-all duration-200 {{ request()->routeIs('*users.*') || request()->is('*users*') ? 'bg-orange-600 text-white shadow-md shadow-orange-200' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900' }}">
                                <i class="fa fa-users mr-2 {{ request()->routeIs('*users.*') || request()->is('*users*') ? 'text-white' : 'text-gray-400' }}"></i>
                                Users
                            </a>
                        </nav>
                    </div>

                    <!-- Right: User Quick Info (Optional, can be hidden if top nav has it) -->
                    <div class="hidden lg:flex items-center gap-4 pl-6 border-l border-gray-100">
                        <div class="flex flex-col items-end">
                            <span class="text-xs font-bold text-gray-900">{{ Auth::user()->name }}</span>
                            <span class="text-[10px] text-green-500 font-bold uppercase tracking-tighter">System Administrator</span>
                        </div>
                        <div class="w-8 h-8 rounded-full bg-gradient-to-tr from-orange-100 to-orange-50 border border-orange-200 flex items-center justify-center text-orange-600 font-bold text-xs shadow-sm">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                    </div>

                    <!-- Mobile Menu Button (Hamburger) -->
                    <div class="flex lg:hidden">
                        <button type="button" @click="mobileMenuOpen = !mobileMenuOpen" class="text-gray-400 hover:text-gray-600">
                            <i class="fa fa-bars text-xl"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Mobile Navigation Menu -->
            <div x-show="mobileMenuOpen" x-transition class="lg:hidden bg-white border-t border-gray-100 p-4 space-y-2 shadow-xl">
                 <a href="{{ route('dashboard') }}" class="block px-4 py-3 rounded-xl {{ request()->routeIs('dashboard') ? 'bg-orange-600 text-white' : 'text-gray-600 hover:bg-gray-50' }}">Dashboard</a>
                 <a href="{{ Route::has('products.index') ? route('products.index') : '#' }}" class="block px-4 py-3 rounded-xl {{ request()->routeIs('products.*') ? 'bg-orange-600 text-white' : 'text-gray-600 hover:bg-gray-50' }}">Products</a>
                 <a href="{{ Route::has('admin.orders.index') ? route('admin.orders.index') : '#' }}" class="block px-4 py-3 rounded-xl {{ request()->routeIs('admin.orders.*') ? 'bg-orange-600 text-white' : 'text-gray-600 hover:bg-gray-50' }}">Orders</a>
                 <a href="{{ Route::has('categories.index') ? route('categories.index') : (Route::has('admin.categories.index') ? route('admin.categories.index') : '#') }}" class="block px-4 py-3 rounded-xl {{ request()->routeIs('*categories.*') ? 'bg-orange-600 text-white' : 'text-gray-600 hover:bg-gray-50' }}">Categories</a>
                 <a href="{{ Route::has('users.index') ? route('users.index') : '#' }}" class="block px-4 py-3 rounded-xl {{ request()->routeIs('*users.*') ? 'bg-orange-600 text-white' : 'text-gray-600 hover:bg-gray-50' }}">Users</a>
            </div>
        </div>

        <!-- Content Area -->
        <main class="py-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Breadcrumbs / Page Indicator -->
                <div class="flex items-center gap-2 text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-6">
                    <a href="{{ route('dashboard') }}" class="hover:text-orange-500 transition-colors">Admin</a>
                    <i class="fa fa-chevron-right text-[8px]"></i>
                    <span class="text-gray-900">{{ ucfirst(str_replace(['admin.', '.index', '.', '*'], ['', '', ' ', ''], Route::currentRouteName() ?? 'Dashboard')) }}</span>
                </div>

                {{ $slot }}
            </div>
        </main>
    </div>

    <style>
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>
</x-app-layout>

