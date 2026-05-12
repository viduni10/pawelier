@extends('layouts.app')

@section('content')
<section style="padding:120px 20px 80px; background:#faf7f5; min-height: 80vh;">
    <div style="max-width:1200px; margin:auto;">
        <h1 style="text-align:center; font-size:36px; letter-spacing:4px; margin-bottom:20px; font-family:serif;">
            YOUR FAVORITES
        </h1>
        
        @if(session('success'))
            <div style="background:#d1fae5; color:#065f46; padding:16px; border-radius:8px; text-align:center; margin-bottom:40px;">
                {{ session('success') }}
            </div>
        @endif

        @if(count($favorites) > 0)
            <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(320px, 1fr)); gap:40px;">
                @foreach($favorites as $id => $item)
                <div style="background:white; border-radius:24px; padding:24px; box-shadow:0 10px 30px rgba(0,0,0,0.06);">
                    <div style="position:relative;">
                        <img src="{{ $item['image'] }}" style="width:100%; height:260px; object-fit:cover; border-radius:16px;">
                        <button style="position:absolute; top:12px; right:12px; background:#ef4444; border:none; border-radius:50%; width:36px; height:36px; display:flex; align-items:center; justify-content:center; box-shadow:0 4px 10px rgba(0,0,0,0.1); cursor:pointer; color:white;">
                            <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24"><path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                        </button>
                    </div>
                    <h3 style="font-size:22px; margin:20px 0 10px; font-family:serif;">
                        {{ $item['name'] }}
                    </h3>
                    <div style="border:1px solid #eee; padding:14px; border-radius:12px; font-size:18px; width:120px;">
                        Rs.{{ $item['price'] }}
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <div style="text-align:center; padding:80px 0; color:#666;">
                <svg width="64" height="64" fill="none" stroke="#ccc" stroke-width="1.5" viewBox="0 0 24 24" style="margin:0 auto 20px;"><path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                <p style="font-size:20px; font-family:serif;">Your favorites list is currently empty.</p>
                <a href="{{ route('pages.shop-all') }}" style="display:inline-block; margin-top:24px; padding:12px 32px; background:black; color:white; text-decoration:none; border-radius:8px; font-weight:bold; letter-spacing:2px;">DISCOVER PRODUCTS</a>
            </div>
        @endif
    </div>
</section>
@endsection
