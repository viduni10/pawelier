@extends('layouts.app')

@section('content')
<section style="padding:120px 20px 80px; background:#faf7f5; min-height: 80vh;">
    <div style="max-width:1200px; margin:auto;">
        <h1 style="text-align:center; font-size:36px; letter-spacing:4px; margin-bottom:40px; font-family:serif;">
            YOUR CART
        </h1>

        @if(session('success'))
            <div style="background:#d1fae5; color:#065f46; padding:16px; border-radius:8px; text-align:center; margin-bottom:40px;">
                {{ session('success') }}
            </div>
        @endif

        @php
            $cart = session('cart', []);
            $total = 0;
            // Also figure out currency from the first item if possible
            $currency = 'Rs.';
        @endphp

        @if(count($cart) > 0)
            <div style="display:flex; flex-wrap:wrap; gap:40px;">
                <!-- Cart Items -->
                <div style="flex:1; min-width:300px;">
                    @foreach($cart as $id => $details)
                        @php 
                            $total += (float)$details['price'] * $details['quantity']; 
                        @endphp
                        <div style="display:flex; background:white; padding:20px; border-radius:16px; margin-bottom:20px; box-shadow:0 10px 30px rgba(0,0,0,0.04); align-items:center; gap:20px;">
                            <img src="{{ $details['image'] }}" style="width:100px; height:100px; object-fit:cover; border-radius:12px;">
                            <div style="flex:1;">
                                <h3 style="margin:0 0 8px 0; font-size:18px; font-weight:bold; font-family:serif;">{{ $details['name'] }}</h3>
                                <p style="margin:0; color:#ff784f; font-weight:bold;">Price: {{ number_format((float)$details['price'], 2) }}</p>
                                <p style="margin:4px 0 0 0; color:#666; font-size:14px;">Qty: {{ $details['quantity'] }}</p>
                            </div>
                            <div style="text-align:right;">
                                <p style="margin:0 0 8px 0; font-size:18px; font-weight:bold;">{{ number_format((float)$details['price'] * $details['quantity'], 2) }}</p>
                                <a href="{{ route('cart.remove', $id) }}" style="color:#ef4444; font-size:14px; text-decoration:none; display:inline-block; margin-top:8px; padding:6px 12px; background:#fff0ea; border-radius:8px;">Remove</a>
                            </div>
                        </div>
                    @endforeach
                </div>
                
                <!-- Order Summary -->
                <div style="width:350px; background:white; padding:32px; border-radius:24px; box-shadow:0 10px 30px rgba(0,0,0,0.06); height:fit-content;">
                    <h2 style="font-family:serif; font-size:24px; margin:0 0 24px 0;">Order Summary</h2>
                    <div style="display:flex; justify-content:space-between; margin-bottom:16px; color:#555;">
                        <span>Subtotal</span>
                        <span>{{ number_format($total, 2) }}</span>
                    </div>
                    <div style="display:flex; justify-content:space-between; margin-bottom:24px; color:#555;">
                        <span>Shipping</span>
                        <span>Calculated at checkout</span>
                    </div>
                    <div style="border-top:1px solid #eee; padding-top:24px; display:flex; justify-content:space-between; margin-bottom:32px; font-weight:bold; font-size:20px;">
                        <span>Total</span>
                        <span style="color:#ff784f;">{{ number_format($total, 2) }}</span>
                    </div>
                    <a href="{{ route('checkout') }}" style="display:block; width:100%; text-align:center; background:#ff784f; color:white; padding:16px; border-radius:12px; font-weight:bold; text-decoration:none; letter-spacing:1px; box-shadow:0 8px 20px rgba(255, 120, 79, 0.3);">PROCEED TO CHECKOUT</a>
                </div>
            </div>
        @else
            <div style="text-align:center; padding:80px 0; color:#666;">
                <svg width="64" height="64" fill="none" stroke="#ccc" stroke-width="1.5" viewBox="0 0 24 24" style="margin:0 auto 20px;"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                <p style="font-size:20px; font-family:serif;">Your cart is currently empty.</p>
                <a href="{{ route('pages.shop-all') }}" style="display:inline-block; margin-top:24px; padding:12px 32px; background:black; color:white; text-decoration:none; border-radius:8px; font-weight:bold; letter-spacing:2px;">CONTINUE SHOPPING</a>
            </div>
        @endif
    </div>
</section>
@endsection
