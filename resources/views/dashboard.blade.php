<x-admin-layout>
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 tracking-tight">Dashboard Overview</h1>
            <p class="text-sm text-gray-500 mt-1">Here's what's happening with your store today.</p>
        </div>
        <div class="flex items-center space-x-3">
            <a href="{{ route('products.index') }}" class="px-4 py-2 bg-white border border-gray-200 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 transition shadow-sm">
                Manage Products
            </a>
            <a href="{{ route('admin.orders.index') }}" class="px-4 py-2 bg-orange-600 rounded-lg text-sm font-medium text-white hover:bg-orange-700 transition shadow-sm">
                View Orders
            </a>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Products -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition-all group">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
                    <i class="fa fa-box text-xl"></i>
                </div>
                <span class="flex items-center text-xs font-semibold text-green-700 bg-green-50 px-2 py-1 rounded-md border border-green-100">
                    <i class="fa fa-arrow-up mr-1 text-[10px]"></i> Active
                </span>
            </div>
            <div>
                <h3 class="text-3xl font-bold text-gray-900">{{ $totalProducts ?? 0 }}</h3>
                <p class="text-sm font-medium text-gray-500 mt-1">Total Products</p>
            </div>
        </div>

        <!-- Total Orders -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition-all group">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-orange-50 text-orange-600 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
                    <i class="fa fa-shopping-bag text-xl"></i>
                </div>
                <span class="flex items-center text-xs font-semibold text-green-700 bg-green-50 px-2 py-1 rounded-md border border-green-100">
                    <i class="fa fa-arrow-up mr-1 text-[10px]"></i> New
                </span>
            </div>
            <div>
                <h3 class="text-3xl font-bold text-gray-900">{{ $totalOrders ?? 0 }}</h3>
                <p class="text-sm font-medium text-gray-500 mt-1">Total Orders</p>
            </div>
        </div>

        <!-- Total Categories -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition-all group">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-purple-50 text-purple-600 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
                    <i class="fa fa-tags text-xl"></i>
                </div>
                <span class="flex items-center text-xs font-semibold text-gray-600 bg-gray-50 px-2 py-1 rounded-md border border-gray-200">
                    Organized
                </span>
            </div>
            <div>
                <h3 class="text-3xl font-bold text-gray-900">{{ $totalCategories ?? 0 }}</h3>
                <p class="text-sm font-medium text-gray-500 mt-1">Total Categories</p>
            </div>
        </div>

        <!-- Total Users -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition-all group">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-teal-50 text-teal-600 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
                    <i class="fa fa-users text-xl"></i>
                </div>
                <span class="flex items-center text-xs font-semibold text-green-700 bg-green-50 px-2 py-1 rounded-md border border-green-100">
                    <i class="fa fa-arrow-up mr-1 text-[10px]"></i> Growing
                </span>
            </div>
            <div>
                <h3 class="text-3xl font-bold text-gray-900">{{ $totalUsers ?? 0 }}</h3>
                <p class="text-sm font-medium text-gray-500 mt-1">Total Users</p>
            </div>
        </div>
    </div>

    <!-- Split Content Area -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Quick Actions -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 lg:col-span-2">
            <h3 class="text-lg font-bold text-gray-900 mb-6">Quick Actions & Navigation</h3>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <a href="{{ route('admin.orders.index') }}" class="group flex items-start p-4 bg-gray-50 hover:bg-orange-50 rounded-xl transition-colors border border-transparent hover:border-orange-100">
                    <div class="w-10 h-10 rounded-lg bg-white shadow-sm flex items-center justify-center text-gray-600 group-hover:text-orange-600 mr-4 shrink-0 transition-colors">
                        <i class="fa fa-clipboard-list"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-gray-900 group-hover:text-orange-700 transition-colors">Manage Orders</h4>
                        <p class="text-sm text-gray-500 mt-1">Process pending orders and update statuses.</p>
                    </div>
                </a>
                
                <a href="{{ route('products.index') }}" class="group flex items-start p-4 bg-gray-50 hover:bg-blue-50 rounded-xl transition-colors border border-transparent hover:border-blue-100">
                    <div class="w-10 h-10 rounded-lg bg-white shadow-sm flex items-center justify-center text-gray-600 group-hover:text-blue-600 mr-4 shrink-0 transition-colors">
                        <i class="fa fa-box-open"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-gray-900 group-hover:text-blue-700 transition-colors">Inventory</h4>
                        <p class="text-sm text-gray-500 mt-1">Add, edit or remove products from catalog.</p>
                    </div>
                </a>
                
                <a href="/" class="group flex items-start p-4 bg-gray-50 hover:bg-green-50 rounded-xl transition-colors border border-transparent hover:border-green-100">
                    <div class="w-10 h-10 rounded-lg bg-white shadow-sm flex items-center justify-center text-gray-600 group-hover:text-green-600 mr-4 shrink-0 transition-colors">
                        <i class="fa fa-store"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-gray-900 group-hover:text-green-700 transition-colors">Storefront</h4>
                        <p class="text-sm text-gray-500 mt-1">View the customer-facing website.</p>
                    </div>
                </a>
            </div>
        </div>
        
        <!-- Welcome Card -->
        <div class="bg-gradient-to-br from-gray-900 to-gray-800 rounded-2xl shadow-md p-6 text-white relative overflow-hidden flex flex-col justify-center">
            <div class="absolute -right-6 -bottom-6 opacity-10">
                <i class="fa fa-paw text-9xl"></i>
            </div>
            <div class="relative z-10">
                <span class="inline-block px-3 py-1 bg-white/20 rounded-full text-xs font-bold uppercase tracking-wider mb-4 backdrop-blur-sm border border-white/20">Pawelier Admin</span>
                <h3 class="text-2xl font-bold mb-3">Welcome to your Dashboard</h3>
                <p class="text-gray-300 text-sm leading-relaxed mb-6">
                    You have full control over your e-commerce operations. Manage inventory, process customer orders, and keep track of your store's performance from this centralized hub.
                </p>
                <a href="{{ route('admin.orders.index') }}" class="inline-flex items-center px-5 py-2.5 bg-white text-gray-900 font-bold rounded-lg text-sm hover:bg-gray-100 transition shadow-sm">
                    View Recent Orders <i class="fa fa-arrow-right ml-2 text-xs"></i>
                </a>
            </div>
        </div>
    </div>
</x-admin-layout>
