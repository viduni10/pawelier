<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pawelier</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 font-sans antialiased">
    <nav class="bg-white shadow p-4 flex justify-between items-center max-w-7xl mx-auto mt-4 rounded">
        <div class="text-2xl font-bold text-indigo-600"><a href="/">Pawelier</a></div>
        <div>
            @auth
                <div class="flex items-center space-x-6">
                    <span class="text-gray-700">Welcome, <strong>{{ Auth::user()->name }}</strong></span>
                    <a href="{{ route('dashboard') }}" class="text-indigo-600 hover:text-indigo-800">Dashboard</a>
                    <a href="{{ route('products.index') }}" class="text-indigo-600 hover:text-indigo-800">Products</a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="text-red-600 hover:text-red-800 font-semibold">Logout</button>
                    </form>
                </div>
            @else
                <a href="{{ route('login') }}" class="text-gray-600 hover:text-gray-900 mr-4 font-semibold">Log in</a>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="bg-indigo-600 text-white px-4 py-2 rounded shadow hover:bg-indigo-700">Register</a>
                @endif
            @endauth
        </div>
    </nav>

    <div class="max-w-7xl mx-auto py-12 px-4">
        <h1 class="text-4xl font-extrabold text-center text-gray-800 mb-2">Welcome to Pawelier!</h1>
        <p class="text-center text-gray-500 mb-12">The best place for your pet's needs.</p>

        <h2 class="text-2xl font-bold text-gray-800 mb-6 border-b pb-2">Featured Products</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @forelse($products as $product)
                <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition">
                    <h3 class="text-lg font-bold text-gray-800">{{ $product->name }}</h3>
                    <p class="text-sm text-gray-500 mt-2 line-clamp-2">{{ $product->description }}</p>
                    <div class="mt-4 flex justify-between items-center">
                        <span class="text-indigo-600 font-bold text-xl">${{ number_format($product->price, 2) }}</span>
                        <span class="text-xs bg-green-100 text-green-800 px-2 py-1 rounded-full">In Stock: {{ $product->stock }}</span>
                    </div>
                </div>
            @empty
                <p class="text-gray-500 col-span-full text-center py-12 bg-white rounded shadow">No products available at the moment.</p>
            @endforelse
        </div>
    </div>
</body>
</html>
