@extends('layouts.app')

@section('content')

<style>
    /* Hide the default navbar and footer for this mobile-like view */
    nav, footer { display: none !important; }
    body { background-color: #fffbf9; margin: 0; padding: 0; }
</style>

<div style="max-width: 640px; margin: 0 auto; background-color: #fffbf9; min-height: 100vh; position: relative; padding-bottom: 120px; box-shadow: 0 20px 40px rgba(0,0,0,0.1); overflow: hidden;">
    
    <!-- TOP NAVIGATION ICONS -->
    <div style="position: absolute; top: 24px; left: 0; width: 100%; padding: 0 24px; display: flex; justify-content: space-between; align-items: center; z-index: 10; box-sizing: border-box;">
        <a href="javascript:history.back()" style="width: 48px; height: 48px; background: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 10px rgba(0,0,0,0.05); color: #ff784f; text-decoration: none;">
            <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        </a>
        
        <a href="{{ route('favorites.add', ['name' => $product['name'], 'price' => $product['price'], 'image' => $product['image']]) }}" style="width: 48px; height: 48px; background: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 10px rgba(0,0,0,0.05); color: #ff784f; text-decoration: none;">
            <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
        </a>
    </div>

    <!-- PRODUCT IMAGE -->
    <div style="width: 100%; height: 350px; position: relative; background-color: #e8e2d9;">
        <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}" style="width: 100%; height: 100%; object-fit: cover; object-position: center;">
        <!-- Gradient overlay -->
        <div style="position: absolute; bottom: 0; left: 0; width: 100%; height: 80px; background: linear-gradient(to top, #fffbf9, transparent);"></div>
    </div>

    <!-- PRODUCT INFO -->
    <div style="padding: 24px; position: relative; z-index: 10;">
        
        <!-- Badge -->
        <span style="display: inline-block; background: #fff0ea; color: #ff784f; font-size: 12px; font-weight: bold; padding: 4px 12px; border-radius: 6px; margin-bottom: 16px; letter-spacing: 1px; text-transform: uppercase;">
            {{ $product['category'] }}
        </span>

        <!-- Title -->
        <h1 style="font-size: 28px; font-weight: 800; color: #111; margin: 0 0 8px 0; font-family: serif; line-height: 1.2;">
            {{ $product['name'] }}
        </h1>

        <!-- Rating -->
        <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 24px;">
            <div style="display: flex; color: #ff784f;">
                @for($i=0; $i<5; $i++)
                    <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"></path></svg>
                @endfor
            </div>
            <span style="color: #666; font-size: 14px; font-weight: 500;">{{ $product['rating'] }} ({{ $product['reviews'] }} reviews)</span>
        </div>

        <!-- Description -->
        <h3 style="font-size: 18px; font-weight: bold; color: #111; margin: 0 0 8px 0;">Description</h3>
        <p style="color: #555; font-size: 15px; line-height: 1.6; margin: 0 0 24px 0;">
            {{ $product['description'] }}
        </p>

        <!-- Selectors -->
        <div style="display: flex; gap: 16px; margin-bottom: 32px; flex-wrap: wrap;">
            <div style="background: #fff0ea; padding: 8px 16px; border-radius: 12px; font-size: 14px; color: #444; font-weight: 500; display: flex; align-items: center;">
                Size: <span style="color: #ff784f; font-weight: bold; margin-left: 4px;">Medium</span>
            </div>
            
            <!-- Quantity Selector -->
            <div style="background: #eef8fb; padding: 6px 12px; border-radius: 12px; font-size: 14px; color: #444; font-weight: 500; display: flex; align-items: center; gap: 12px;">
                <span>Qty:</span>
                <button onclick="changeQty(-1)" style="width: 26px; height: 26px; border: none; background: white; border-radius: 50%; color: #38bdf8; font-weight: bold; cursor: pointer; box-shadow: 0 2px 4px rgba(0,0,0,0.05); display: flex; align-items: center; justify-content: center; font-size: 18px; line-height: 1;">-</button>
                <span id="qty-value" style="color: #38bdf8; font-weight: bold; width: 16px; text-align: center; font-size: 16px;">1</span>
                <button onclick="changeQty(1)" style="width: 26px; height: 26px; border: none; background: white; border-radius: 50%; color: #38bdf8; font-weight: bold; cursor: pointer; box-shadow: 0 2px 4px rgba(0,0,0,0.05); display: flex; align-items: center; justify-content: center; font-size: 18px; line-height: 1;">+</button>
            </div>
        </div>
        
    </div>

    <!-- FIXED BOTTOM BAR -->
    <div style="position: fixed; bottom: 0; left: 50%; transform: translateX(-50%); width: 100%; max-width: 640px; background: white; border-top-left-radius: 24px; border-top-right-radius: 24px; box-shadow: 0 -10px 40px rgba(0,0,0,0.08); padding: 20px 24px; display: flex; align-items: center; justify-content: space-between; z-index: 50; box-sizing: border-box;">
        <div>
            <p style="font-size: 12px; color: #888; font-weight: 500; margin: 0 0 4px 0;">Total Price</p>
            <p style="color: #ff784f; font-size: 24px; font-weight: bold; margin: 0;">{{ request('currency', 'Rs.') }} <span id="total-price">{{ number_format((float)$product['price'], 2, '.', '') }}</span></p>
        </div>
        
        <button onclick="addToCartSubmit()" style="background: #ff784f; border: none; cursor: pointer; color: white; padding: 14px 28px; border-radius: 16px; font-weight: bold; display: flex; align-items: center; gap: 8px; box-shadow: 0 8px 20px rgba(255, 120, 79, 0.3); font-size: 16px;">
            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
            <span>Add to Cart</span>
        </button>
    </div>

</div>

<script>
    const basePrice = parseFloat("{{ $product['price'] }}");
    let currentQty = 1;

    function changeQty(change) {
        currentQty += change;
        if (currentQty < 1) currentQty = 1;
        
        document.getElementById('qty-value').innerText = currentQty;
        
        const newTotal = (basePrice * currentQty).toFixed(2);
        document.getElementById('total-price').innerText = newTotal;
    }

    function addToCartSubmit() {
        // Construct the URL with all params including qty
        const baseUrl = "{{ route('cart.add') }}";
        const id = "{{ md5($product['name']) }}";
        const name = encodeURIComponent("{{ $product['name'] }}");
        const price = encodeURIComponent("{{ $product['price'] }}");
        const image = encodeURIComponent("{{ $product['image'] }}");
        
        const finalUrl = `${baseUrl}?id=${id}&name=${name}&price=${price}&image=${image}&qty=${currentQty}`;
        window.location.href = finalUrl;
    }
</script>

@endsection
