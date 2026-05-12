<x-admin-layout>
    <div class="mb-6 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <a href="{{ route('products.index') }}" class="w-10 h-10 rounded-full bg-white border border-gray-200 flex items-center justify-center text-gray-500 hover:text-gray-900 hover:bg-gray-50 transition shadow-sm">
                <i class="fa fa-arrow-left"></i>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-900 tracking-tight">Edit Product: {{ $product->name }}</h1>
                <p class="text-sm text-gray-500 mt-1">Update item details, pricing, and stock.</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 md:p-8">
            
            @if ($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-6 flex items-start shadow-sm">
                    <i class="fa fa-exclamation-circle mt-1 mr-3"></i>
                    <ul class="list-disc pl-5 font-medium text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('products.update', $product) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1" for="name">Product Name *</label>
                        <input class="w-full border-gray-300 rounded-lg shadow-sm focus:border-orange-500 focus:ring focus:ring-orange-200 focus:ring-opacity-50 transition" type="text" name="name" id="name" value="{{ old('name', $product->name) }}" required>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1" for="category_id">Category</label>
                        <select class="w-full border-gray-300 rounded-lg shadow-sm focus:border-orange-500 focus:ring focus:ring-orange-200 focus:ring-opacity-50 transition bg-white" name="category_id" id="category_id">
                            <option value="">Select a Category...</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1" for="price">Price ($) *</label>
                        <input class="w-full border-gray-300 rounded-lg shadow-sm focus:border-orange-500 focus:ring focus:ring-orange-200 focus:ring-opacity-50 transition" type="number" step="0.01" name="price" id="price" value="{{ old('price', $product->price) }}" required>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1" for="stock">Inventory Stock *</label>
                        <input class="w-full border-gray-300 rounded-lg shadow-sm focus:border-orange-500 focus:ring focus:ring-orange-200 focus:ring-opacity-50 transition" type="number" name="stock" id="stock" value="{{ old('stock', $product->stock) }}" required>
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-700 mb-1" for="image">Image URL</label>
                        <input class="w-full border-gray-300 rounded-lg shadow-sm focus:border-orange-500 focus:ring focus:ring-orange-200 focus:ring-opacity-50 transition" type="text" name="image" id="image" value="{{ old('image', $product->image) }}">
                        @if($product->image)
                        <div class="mt-3">
                            <img src="{{ $product->image }}" alt="Current Image" class="h-20 w-20 object-cover rounded-lg border border-gray-200 shadow-sm">
                        </div>
                        @endif
                    </div>
                    
                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-700 mb-1" for="description">Description *</label>
                        <textarea class="w-full border-gray-300 rounded-lg shadow-sm focus:border-orange-500 focus:ring focus:ring-orange-200 focus:ring-opacity-50 transition" name="description" id="description" rows="5" required>{{ old('description', $product->description) }}</textarea>
                    </div>
                </div>

                <div class="flex items-center justify-end mt-8 pt-6 border-t border-gray-100">
                    <a href="{{ route('products.index') }}" class="px-6 py-2.5 text-gray-700 bg-white border border-gray-300 rounded-lg font-medium hover:bg-gray-50 focus:outline-none transition shadow-sm mr-4">
                        Cancel
                    </a>
                    <button class="px-6 py-2.5 text-white bg-orange-600 rounded-lg font-medium hover:bg-orange-700 focus:outline-none transition shadow-sm flex items-center">
                        <i class="fa fa-sync-alt mr-2"></i> Update Product
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-admin-layout>