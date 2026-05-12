<x-admin-layout>
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 tracking-tight">Categories Management</h1>
            <p class="text-sm text-gray-500 mt-1">Organize your products into meaningful categories.</p>
        </div>
        <a href="{{ route('categories.create') }}" class="px-4 py-2 bg-orange-600 text-white font-medium rounded-lg hover:bg-orange-700 transition shadow-sm flex items-center">
            <i class="fa fa-plus mr-2"></i> Add Category
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-6 flex items-center shadow-sm" role="alert">
            <i class="fa fa-check-circle mr-2"></i>
            <span class="block sm:inline font-medium">{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-6 flex items-center shadow-sm" role="alert">
            <i class="fa fa-exclamation-circle mr-2"></i>
            <span class="block sm:inline font-medium">{{ session('error') }}</span>
        </div>
    @endif

    <div style="background-color: white; padding: 20px; border-radius: 8px; border: 1px solid #eee; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
        <div style="overflow-x:auto;">
            <table style="width:100%; border-collapse: collapse; text-align: left; font-size: 14px;">
                <thead>
                    <tr style="background-color: #f9f9f9; border-bottom: 2px solid #ddd;">
                        <th style="padding: 15px 10px; border: 1px solid #eee;">ID</th>
                        <th style="padding: 15px 10px; border: 1px solid #eee;">Category Name</th>
                        <th style="padding: 15px 10px; border: 1px solid #eee;">Image</th>
                        <th style="padding: 15px 10px; border: 1px solid #eee;">Description</th>
                        <th style="padding: 15px 10px; border: 1px solid #eee; text-align: center;">Total Products</th>
                        <th style="padding: 15px 10px; border: 1px solid #eee; text-align: center;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $category)
                        <tr style="border-bottom: 1px solid #eee; background-color: white;">
                            <td style="padding: 15px 10px; border: 1px solid #eee;">{{ $category->id }}</td>
                            <td style="padding: 15px 10px; border: 1px solid #eee; font-weight: bold;">{{ $category->name }}</td>
                            <td style="padding: 10px; border: 1px solid #eee; text-align: center;">
                                @if($category->image)
                                    <img src="{{ $category->image }}" alt="{{ $category->name }}" style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px; display: block; margin: 0 auto;">
                                @else
                                    <div style="width: 50px; height: 50px; background: #eee; border-radius: 4px; display: flex; align-items: center; justify-content: center; margin: 0 auto; color: #999;">
                                        <i class="fa fa-image"></i>
                                    </div>
                                @endif
                            </td>
                            <td style="padding: 15px 10px; border: 1px solid #eee; color: #555;">{{ $category->description ?? 'No description' }}</td>
                            <td style="padding: 15px 10px; border: 1px solid #eee; text-align: center;">
                                {{ $category->products_count }}
                            </td>
                            <td style="padding: 15px 10px; border: 1px solid #eee; text-align: center;">
                                <a href="{{ route('categories.edit', $category) }}" style="color: blue; text-decoration: underline;">Edit</a>
                                <span style="margin: 0 5px;">|</span>
                                <form action="{{ route('categories.destroy', $category) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this category?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="color: blue; text-decoration: underline; background: none; border: none; padding: 0; cursor: pointer;">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="padding: 30px; text-align: center; color: #777;">
                                No categories found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-admin-layout>
