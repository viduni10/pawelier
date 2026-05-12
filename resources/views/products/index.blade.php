<x-admin-layout>
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 tracking-tight">Products Management</h1>
            <p class="text-sm text-gray-500 mt-1">Manage your catalog, prices, and stock levels.</p>
        </div>
        <a href="{{ route('products.create') }}" class="px-4 py-2 bg-orange-600 text-white font-medium rounded-lg hover:bg-orange-700 transition shadow-sm flex items-center">
            <i class="fa fa-plus mr-2"></i> Add Product
        </a>
    </div>

    @if(session('success'))
        <div style="background: #d4edda; color: #155724; padding: 15px; margin-bottom: 20px; border: 1px solid #c3e6cb; border-radius: 4px;">
            {{ session('success') }}
        </div>
    @endif

    <!-- ADD PRODUCT QUICK FORM -->
    <div class="bg-white p-6 mb-8 rounded-2xl border border-gray-100 shadow-sm">
        <h2 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
            <i class="fa fa-bolt text-orange-500 mr-2"></i> Quick Add Product
        </h2>
        <form action="{{ route('products.store') }}" method="POST">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-6 gap-4 items-end">
                <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Name</label>
                    <input type="text" name="name" required class="w-full text-sm border-gray-200 rounded-lg focus:ring-orange-500 focus:border-orange-500" placeholder="Product Name">
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Category</label>
                    <select name="category_id" class="w-full text-sm border-gray-200 rounded-lg focus:ring-orange-500 focus:border-orange-500 bg-white">
                        <option value="">Select...</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Price</label>
                    <input type="number" step="0.01" name="price" required class="w-full text-sm border-gray-200 rounded-lg focus:ring-orange-500 focus:border-orange-500" placeholder="0.00">
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Stock</label>
                    <input type="number" name="stock" required class="w-full text-sm border-gray-200 rounded-lg focus:ring-orange-500 focus:border-orange-500" placeholder="0">
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Image URL</label>
                    <input type="text" name="image" class="w-full text-sm border-gray-200 rounded-lg focus:ring-orange-500 focus:border-orange-500" placeholder="/images/...">
                </div>
                <div>
                    <input type="hidden" name="description" value="Product added via quick form.">
                    <button type="submit" class="w-full py-2 bg-gray-900 text-white text-sm font-bold rounded-lg hover:bg-black transition-colors shadow-sm">
                        Add Item
                    </button>
                </div>
            </div>
        </form>
    </div>

    <div class="bg-white p-6 rounded-lg shadow-sm">
        <div style="overflow-x:auto;">
            <table style="width:100%; border-collapse: collapse; text-align: center; font-size: 14px;">
                <thead>
                    <tr style="background-color: #f9f9f9; border-bottom: 2px solid #ddd;">
                        <th style="padding: 15px 10px; border: 1px solid #eee;">ID</th>
                        <th style="padding: 15px 10px; border: 1px solid #eee;">Name</th>
                        <th style="padding: 15px 10px; border: 1px solid #eee;">Category</th>
                        <th style="padding: 15px 10px; border: 1px solid #eee;">Old Price</th>
                        <th style="padding: 15px 10px; border: 1px solid #eee;">New Price</th>
                        <th style="padding: 15px 10px; border: 1px solid #eee;">Bestseller</th>
                        <th style="padding: 15px 10px; border: 1px solid #eee;">Image</th>
                        <th style="padding: 15px 10px; border: 1px solid #eee;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                        <tr style="border-bottom: 1px solid #eee; background-color: white;">
                            <td style="padding: 15px 10px; border: 1px solid #eee;">{{ $product->id }}</td>
                            <td style="padding: 15px 10px; border: 1px solid #eee;">{{ $product->name }}</td>
                            <td style="padding: 15px 10px; border: 1px solid #eee;">{{ strtolower($product->category ? $product->category->name : 'uncategorized') }}</td>
                            <td style="padding: 15px 10px; border: 1px solid #eee;">{{ number_format($product->price, 2) }}</td>
                            <td style="padding: 15px 10px; border: 1px solid #eee;">{{ number_format($product->price, 2) }}</td>
                            <td style="padding: 15px 10px; border: 1px solid #eee;">No</td>
                            <td style="padding: 10px; border: 1px solid #eee;">
                                @if($product->image)
                                    <img src="{{ $product->image }}" alt="{{ $product->name }}" style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px; display: block; margin: 0 auto;">
                                @else
                                    <div style="width: 50px; height: 50px; background: #eee; border-radius: 4px; display: flex; align-items: center; justify-content: center; margin: 0 auto; color: #999;">
                                        <i class="fa fa-image"></i>
                                    </div>
                                @endif
                            </td>
                            <td style="padding: 15px 10px; border: 1px solid #eee;">
                                <a href="{{ route('products.edit', $product) }}" style="color: blue; text-decoration: underline;">Edit</a>
                                <span style="margin: 0 5px;">|</span>
                                <form action="{{ route('products.destroy', $product) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="color: blue; text-decoration: underline; background: none; border: none; padding: 0; cursor: pointer;">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="padding: 30px; text-align: center; color: #777;">
                                No products found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($products->hasPages())
            <div class="mt-4">
                {{ $products->links() }}
            </div>
        @endif
    </div>
</x-admin-layout>