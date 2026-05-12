<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $product->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg flex flex-col md:flex-row p-6">
                
                <div class="md:w-1/2 flex justify-center items-center p-4">
                    @if($product->image)
                        <img src="{{ $product->image }}" alt="{{ $product->name }}" class="max-w-full h-auto rounded-lg shadow-md">
                    @else
                        <div class="w-full h-64 bg-gray-200 flex items-center justify-center rounded-lg shadow-inner">
                            <span class="text-gray-500">No image available</span>
                        </div>
                    @endif
                </div>
                
                <div class="md:w-1/2 p-4 flex flex-col justify-between">
                    <div>
                        <div class="text-sm text-indigo-600 font-bold tracking-wide uppercase">
                            {{ $product->category ? $product->category->name : 'Uncategorized' }}
                        </div>
                        <h1 class="mt-2 text-3xl leading-8 font-extrabold tracking-tight text-gray-900 sm:text-4xl">
                            {{ $product->name }}
                        </h1>
                        <p class="mt-4 text-xl text-gray-500">
                            ${{ number_format($product->price, 2) }}
                        </p>
                        
                        <div class="mt-6 prose prose-indigo prose-lg text-gray-500">
                            <p>{{ $product->description }}</p>
                        </div>
                    </div>
                    
                    <div class="mt-8 flex gap-4">
                        <div class="flex items-center">
                            <span class="mr-2 text-gray-700">Stock:</span>
                            <span class="{{ $product->stock > 0 ? 'text-green-600 font-bold' : 'text-red-600 font-bold' }}">
                                {{ $product->stock > 0 ? $product->stock . ' available' : 'Out of Stock' }}
                            </span>
                        </div>
                    </div>

                    <div class="mt-8 flex gap-4">
                        <a href="{{ route('products.index') }}" class="px-6 py-3 border border-gray-300 shadow-sm text-base font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                            Back to Products
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
