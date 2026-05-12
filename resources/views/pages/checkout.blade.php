@extends('layouts.app')

@section('content')
<section style="padding:120px 20px 80px; background:#faf7f5; min-height: 80vh;">
    <div style="max-width:1200px; margin:auto;">
        <h1 style="text-align:center; font-size:36px; letter-spacing:4px; margin-bottom:40px; font-family:serif;">
            SECURE CHECKOUT
        </h1>

        @php
            $cart = session('cart', []);
            $total = 0;
        @endphp

        @if(count($cart) > 0)
            <div style="display:flex; flex-wrap:wrap; gap:40px;">
                
                <!-- Checkout Form -->
                <div style="flex:1; min-width:300px; background:white; padding:32px; border-radius:24px; box-shadow:0 10px 30px rgba(0,0,0,0.04);">
                    <h2 style="font-family:serif; font-size:24px; margin:0 0 24px 0;">Shipping Information</h2>
                    
                    <form action="{{ route('checkout.process') }}" method="POST" style="display:flex; flex-direction:column; gap:20px;">
                        @csrf
                        <div style="display:flex; gap:20px;">
                            <div style="flex:1;">
                                <label style="display:block; font-size:14px; font-weight:bold; color:#555; margin-bottom:8px;">First Name</label>
                                <input type="text" name="first_name" required placeholder="John" style="width:100%; padding:14px; border:1px solid #ddd; border-radius:12px; outline:none; font-size:16px;">
                            </div>
                            <div style="flex:1;">
                                <label style="display:block; font-size:14px; font-weight:bold; color:#555; margin-bottom:8px;">Last Name</label>
                                <input type="text" name="last_name" required placeholder="Doe" style="width:100%; padding:14px; border:1px solid #ddd; border-radius:12px; outline:none; font-size:16px;">
                            </div>
                        </div>

                        <div>
                            <label style="display:block; font-size:14px; font-weight:bold; color:#555; margin-bottom:8px;">Email Address</label>
                            <input type="email" name="email" required placeholder="john@example.com" style="width:100%; padding:14px; border:1px solid #ddd; border-radius:12px; outline:none; font-size:16px;">
                        </div>

                        <div>
                            <label style="display:block; font-size:14px; font-weight:bold; color:#555; margin-bottom:8px;">Street Address</label>
                            <input type="text" name="address" required placeholder="123 Main St" style="width:100%; padding:14px; border:1px solid #ddd; border-radius:12px; outline:none; font-size:16px;">
                        </div>

                        <div style="display:flex; gap:20px;">
                            <div style="flex:2;">
                                <label style="display:block; font-size:14px; font-weight:bold; color:#555; margin-bottom:8px;">City</label>
                                <input type="text" name="city" required placeholder="New York" style="width:100%; padding:14px; border:1px solid #ddd; border-radius:12px; outline:none; font-size:16px;">
                            </div>
                            <div style="flex:1;">
                                <label style="display:block; font-size:14px; font-weight:bold; color:#555; margin-bottom:8px;">Zip Code</label>
                                <input type="text" name="zip_code" required placeholder="10001" style="width:100%; padding:14px; border:1px solid #ddd; border-radius:12px; outline:none; font-size:16px;">
                            </div>
                        </div>

                        <h2 style="font-family:serif; font-size:24px; margin:24px 0 16px 0; border-top:1px solid #eee; padding-top:32px;">Payment Method</h2>
                        
                        <div style="border:1px solid #ddd; border-radius:12px; padding:16px; margin-bottom:12px; display:flex; align-items:center; gap:12px; background:#fafafa;">
                            <input type="radio" name="payment" value="credit_card" id="card" checked style="width:18px; height:18px; accent-color:#ff784f;">
                            <label for="card" style="font-weight:bold; cursor:pointer;">Credit Card</label>
                        </div>
                        
                        <div>
                            <label style="display:block; font-size:14px; font-weight:bold; color:#555; margin-bottom:8px;">Card Number</label>
                            <input type="text" name="card_number" required placeholder="**** **** **** ****" style="width:100%; padding:14px; border:1px solid #ddd; border-radius:12px; outline:none; font-size:16px;">
                        </div>
                    
                </div>
                
                <!-- Order Summary -->
                <div style="width:400px;">
                    <div style="background:white; padding:32px; border-radius:24px; box-shadow:0 10px 30px rgba(0,0,0,0.06); position:sticky; top:120px;">
                        <h2 style="font-family:serif; font-size:24px; margin:0 0 24px 0;">Order Summary</h2>
                        
                        <div style="margin-bottom:24px; max-height:300px; overflow-y:auto; padding-right:8px;">
                            @foreach($cart as $id => $details)
                                @php $total += (float)$details['price'] * $details['quantity']; @endphp
                                <div style="display:flex; align-items:center; gap:16px; margin-bottom:16px;">
                                    <div style="position:relative;">
                                        <img src="{{ $details['image'] }}" style="width:64px; height:64px; object-fit:cover; border-radius:8px;">
                                        <span style="position:absolute; top:-8px; right:-8px; background:#666; color:white; font-size:12px; width:20px; height:20px; display:flex; align-items:center; justify-content:center; border-radius:50%;">{{ $details['quantity'] }}</span>
                                    </div>
                                    <div style="flex:1;">
                                        <p style="margin:0; font-weight:bold; font-size:14px;">{{ $details['name'] }}</p>
                                    </div>
                                    <div style="font-weight:bold; color:#ff784f;">
                                        {{ number_format((float)$details['price'] * $details['quantity'], 2) }}
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div style="display:flex; justify-content:space-between; margin-bottom:16px; color:#555;">
                            <span>Subtotal</span>
                            <span>{{ number_format($total, 2) }}</span>
                        </div>
                        <div style="display:flex; justify-content:space-between; margin-bottom:24px; color:#555;">
                            <span>Shipping</span>
                            <span style="color:#10b981; font-weight:bold;">Free</span>
                        </div>
                        <div style="border-top:1px solid #eee; padding-top:24px; display:flex; justify-content:space-between; margin-bottom:32px; font-weight:bold; font-size:24px;">
                            <span>Total</span>
                            <span style="color:#ff784f;">{{ number_format($total, 2) }}</span>
                        </div>
                        
                        <button type="submit" style="width:100%; background:#ff784f; color:white; padding:18px; border:none; border-radius:12px; font-weight:bold; font-size:16px; letter-spacing:1px; cursor:pointer; box-shadow:0 8px 20px rgba(255, 120, 79, 0.3); transition:0.2s;" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='translateY(0)'">
                            PLACE ORDER
                        </button>
                    </div>
                    </form>
                </div>
            </div>
        @else
            <div style="text-align:center; padding:80px 0; color:#666;">
                <svg width="64" height="64" fill="none" stroke="#ccc" stroke-width="1.5" viewBox="0 0 24 24" style="margin:0 auto 20px;"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                <p style="font-size:20px; font-family:serif;">Your cart is empty.</p>
                <a href="{{ route('pages.shop-all') }}" style="display:inline-block; margin-top:24px; padding:12px 32px; background:black; color:white; text-decoration:none; border-radius:8px; font-weight:bold; letter-spacing:2px;">CONTINUE SHOPPING</a>
            </div>
        @endif
    </div>
</section>
@endsection
