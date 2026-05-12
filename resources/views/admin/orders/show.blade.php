<x-admin-layout>
    <div class="mb-6 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.orders.index') }}" class="w-10 h-10 rounded-full bg-white border border-gray-200 flex items-center justify-center text-gray-500 hover:text-gray-900 hover:bg-gray-50 transition shadow-sm">
                <i class="fa fa-arrow-left"></i>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-900 tracking-tight">Order #{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</h1>
                <p class="text-sm text-gray-500 mt-1">Review items and customer details for this order.</p>
            </div>
        </div>
        
        <div>
            @if($order->status === 'pending')
                <span class="px-3 py-1.5 inline-flex text-sm font-semibold rounded-lg bg-yellow-100 text-yellow-800 border border-yellow-200 shadow-sm">
                    <i class="fa fa-clock mr-2 mt-0.5"></i> Pending
                </span>
            @elseif($order->status === 'processing')
                <span class="px-3 py-1.5 inline-flex text-sm font-semibold rounded-lg bg-blue-100 text-blue-800 border border-blue-200 shadow-sm">
                    <i class="fa fa-box mr-2 mt-0.5"></i> Processing
                </span>
            @elseif($order->status === 'completed')
                <span class="px-3 py-1.5 inline-flex text-sm font-semibold rounded-lg bg-green-100 text-green-800 border border-green-200 shadow-sm">
                    <i class="fa fa-check mr-2 mt-0.5"></i> Completed
                </span>
            @elseif($order->status === 'cancelled')
                <span class="px-3 py-1.5 inline-flex text-sm font-semibold rounded-lg bg-red-100 text-red-800 border border-red-200 shadow-sm">
                    <i class="fa fa-times mr-2 mt-0.5"></i> Cancelled
                </span>
            @else
                <span class="px-3 py-1.5 inline-flex text-sm font-semibold rounded-lg bg-gray-100 text-gray-800 border border-gray-200 shadow-sm">
                    {{ ucfirst($order->status) }}
                </span>
            @endif
        </div>
    </div>

    <div class="flex flex-col lg:flex-row gap-6">
        <!-- Order Info & Items -->
        <div class="w-full lg:w-2/3">
            <div class="bg-white shadow-sm border border-gray-100 rounded-2xl overflow-hidden mb-6">
                <div class="p-6 border-b border-gray-100 bg-gray-50/50">
                    <h3 class="text-lg font-bold text-gray-900 flex items-center">
                        <i class="fa fa-shopping-cart text-gray-400 mr-2"></i> Items Ordered
                    </h3>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        @foreach($order->items as $item)
                        <div class="flex flex-col sm:flex-row sm:items-center gap-4 {{ !$loop->last ? 'border-b border-gray-100 pb-4' : '' }}">
                            <div class="w-20 h-20 flex-shrink-0 bg-gray-50 rounded-xl border border-gray-100 flex items-center justify-center overflow-hidden shadow-sm">
                                @if($item->image)
                                    <img src="{{ $item->image }}" class="w-full h-full object-cover">
                                @else
                                    <i class="fa fa-image text-gray-300 text-xl"></i>
                                @endif
                            </div>
                            <div class="flex-1">
                                <h4 class="font-bold text-gray-900">{{ $item->product_name }}</h4>
                                <div class="mt-1 flex items-center gap-4 text-sm text-gray-500">
                                    <span>Qty: <span class="font-medium text-gray-900">{{ $item->quantity }}</span></span>
                                    <span>Unit Price: <span class="font-medium text-gray-900">${{ number_format($item->price, 2) }}</span></span>
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="font-bold text-gray-900 text-lg">
                                    ${{ number_format($item->price * $item->quantity, 2) }}
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                <div class="p-6 bg-gray-50 border-t border-gray-100 flex justify-between items-center">
                    <span class="font-bold text-gray-700">Total Order Amount</span>
                    <span class="font-bold text-2xl text-orange-600">${{ number_format($order->total_amount, 2) }}</span>
                </div>
            </div>
        </div>

        <!-- Customer Details -->
        <div class="w-full lg:w-1/3 space-y-6">
            <div class="bg-white shadow-sm border border-gray-100 rounded-2xl overflow-hidden">
                <div class="p-6 border-b border-gray-100 bg-gray-50/50">
                    <h3 class="text-lg font-bold text-gray-900 flex items-center">
                        <i class="fa fa-user text-gray-400 mr-2"></i> Customer Details
                    </h3>
                </div>
                <div class="p-6 space-y-4">
                    <div class="flex items-start gap-3">
                        <div class="w-10 h-10 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center flex-shrink-0 font-bold">
                            {{ substr($order->first_name, 0, 1) }}{{ substr($order->last_name, 0, 1) }}
                        </div>
                        <div>
                            <p class="font-bold text-gray-900">{{ $order->first_name }} {{ $order->last_name }}</p>
                            <p class="text-sm text-gray-500 hover:text-blue-600 transition">
                                <a href="mailto:{{ $order->email }}"><i class="fa fa-envelope mr-1 text-gray-400"></i> {{ $order->email }}</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white shadow-sm border border-gray-100 rounded-2xl overflow-hidden">
                <div class="p-6 border-b border-gray-100 bg-gray-50/50">
                    <h3 class="text-lg font-bold text-gray-900 flex items-center">
                        <i class="fa fa-map-marker-alt text-gray-400 mr-2"></i> Shipping Address
                    </h3>
                </div>
                <div class="p-6">
                    <address class="not-italic text-gray-600 leading-relaxed">
                        <span class="font-semibold text-gray-800">{{ $order->first_name }} {{ $order->last_name }}</span><br>
                        {{ $order->address }}<br>
                        {{ $order->city }}, {{ $order->zip_code }}
                    </address>
                </div>
            </div>

            <div class="bg-white shadow-sm border border-gray-100 rounded-2xl overflow-hidden">
                <div class="p-6 border-b border-gray-100 bg-gray-50/50">
                    <h3 class="text-lg font-bold text-gray-900 flex items-center">
                        <i class="fa fa-info-circle text-gray-400 mr-2"></i> Order Summary
                    </h3>
                </div>
                <div class="p-6 space-y-3">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Order Date</span>
                        <span class="font-medium text-gray-900">{{ $order->created_at->format('M d, Y') }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Order Time</span>
                        <span class="font-medium text-gray-900">{{ $order->created_at->format('h:i A') }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Payment Method</span>
                        <span class="font-medium text-gray-900 uppercase">{{ $order->payment_method ?? 'Card' }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
