@extends('layouts.app')

@section('content')

<!-- HERO VIDEO -->
<section class="relative w-full min-h-screen overflow-hidden">

    <!-- VIDEO -->
    <video autoplay muted loop playsinline
        class="absolute top-0 left-0 w-full h-full object-cover">
        <source src="/videos/dog-video2.mp4" type="video/mp4">
    </video>

    <!-- OVERLAY -->
    <div class="absolute inset-0 bg-black/40"></div>

    <!-- TEXT -->
    <div style="
        position:absolute;
        top:50%;
        left:50%;
        transform:translate(-50%,-50%);
        text-align:center;
        color:white;
        z-index:10;
    ">
        <p style="font-size:14px; letter-spacing:3px; font-weight:700; margin-bottom:12px;">
            EXPLORE OUR LATEST COLLECTION
        </p>

        <h1 style="font-size:56px; font-weight:800; letter-spacing:2px; margin-bottom:18px;">
            TRAVEL WITH TIMELESS STYLE
        </h1>

        <p style="font-size:18px; font-weight:600; margin-bottom:30px;">
            Luxurious essentials for your beloved companions
        </p>

        <a href="/products" style="
            display:inline-block;
            padding:14px 36px;
            background:black;
            color:white;
            font-size:14px;
            letter-spacing:3px;
            border-radius:8px;
            text-decoration:none;
            font-weight:700;
        ">
            SHOP NOW
        </a>
    </div>

</section>


<!-- FEATURED CATEGORIES -->
<section style="padding:80px 0; background:#f9fafb;">
    <div style="max-width:1100px; margin:auto; background:white; border-radius:24px; padding:40px; box-shadow:0 10px 30px rgba(0,0,0,0.08);">

        <h2 style="text-align:center; font-size:28px; margin-bottom:40px;">
            Featured Categories
        </h2>

        <div style="display:flex; gap:20px; justify-content:center; flex-wrap:wrap;">

            <!-- CARD -->
            <a href="/shop/wear"
               style="width:220px; height:140px; position:relative; overflow:hidden; border-radius:14px; display:block;">
                <img src="/images/dog-wear.jpg"
                     style="width:100%; height:100%; object-fit:cover; display:block;">
                <div style="position:absolute; inset:0; display:flex; align-items:center; justify-content:center;">
                    <span style="background:rgba(255,255,255,0.8); padding:6px 18px; letter-spacing:3px;">
                        WEAR
                    </span>
                </div>
            </a>

            <a href="/shop/walk"
               style="width:220px; height:140px; position:relative; overflow:hidden; border-radius:14px; display:block;">
                <img src="/images/dog-walk.jpg"
                     style="width:100%; height:100%; object-fit:cover; display:block;">
                <div style="position:absolute; inset:0; display:flex; align-items:center; justify-content:center;">
                    <span style="background:rgba(255,255,255,0.8); padding:6px 18px; letter-spacing:3px;">
                        WALK
                    </span>
                </div>
            </a>

            <a href="/shop/living"
               style="width:220px; height:140px; position:relative; overflow:hidden; border-radius:14px; display:block;">
                <img src="/images/dog-living.jpg"
                     style="width:100%; height:100%; object-fit:cover; display:block;">
                <div style="position:absolute; inset:0; display:flex; align-items:center; justify-content:center;">
                    <span style="background:rgba(255,255,255,0.8); padding:6px 18px; letter-spacing:3px;">
                        LIVING
                    </span>
                </div>
            </a>

            <a href="/shop/travel"
               style="width:220px; height:140px; position:relative; overflow:hidden; border-radius:14px; display:block;">
                <img src="/images/dog-travel.jpg"
                     style="width:100%; height:100%; object-fit:cover; display:block;">
                <div style="position:absolute; inset:0; display:flex; align-items:center; justify-content:center;">
                    <span style="background:rgba(255,255,255,0.8); padding:6px 18px; letter-spacing:3px;">
                        TRAVEL
                    </span>
                </div>
            </a>

        </div>
    </div>
</section>

<section style="padding:80px 0; background:#f7f3f5;">
    <div style="
        max-width:1200px;
        margin:auto;
        background:#fff6f8;
        border-radius:28px;
        padding:50px;
        box-shadow:0 12px 35px rgba(0,0,0,0.08);
        text-align:center;
    ">

        <h2 style="font-size:32px; margin-bottom:10px;">
            Follow us on Instagram
        </h2>

        <p style="color:#666; margin-bottom:40px;">
            Join our community for daily inspiration and a closer look at our creations
        </p>

        <div style="
            display:flex;
            gap:18px;
            justify-content:center;
            flex-wrap:wrap;
            margin-bottom:40px;
        ">

            <!-- CARD 1 (IMAGE) -->
            <a href="https://www.instagram.com/" target="_blank"
               style="width:180px; height:260px; border-radius:16px; overflow:hidden; display:block;">
                <video autoplay muted loop playsinline
                       style="width:100%; height:100%; object-fit:cover;">
                    <source src="/videos/inster1.mp4" type="video/mp4">
                </video>
            </a>

            <!-- CARD 2 (VIDEO) -->
            <a href="https://www.instagram.com/" target="_blank"
               style="width:180px; height:260px; border-radius:16px; overflow:hidden; display:block;">
                <video autoplay muted loop playsinline
                       style="width:100%; height:100%; object-fit:cover;">
                    <source src="/videos/inster2.mp4" type="video/mp4">
                </video>
            </a>

            <!-- CARD 3 -->
            <a href="https://www.instagram.com/" target="_blank"
               style="width:180px; height:260px; border-radius:16px; overflow:hidden; display:block;">
                <video autoplay muted loop playsinline
                       style="width:100%; height:100%; object-fit:cover;">
                    <source src="/videos/inster3.mp4" type="video/mp4">
                </video>
            </a>

            <!-- CARD 4 -->
            <a href="https://www.instagram.com/" target="_blank"
               style="width:180px; height:260px; border-radius:16px; overflow:hidden; display:block;">
                <video autoplay muted loop playsinline
                       style="width:100%; height:100%; object-fit:cover;">
                    <source src="/videos/inster4.mp4" type="video/mp4">
                </video>
            </a>

            <!-- CARD 5 -->
            <a href="https://www.instagram.com/" target="_blank"
               style="width:180px; height:260px; border-radius:16px; overflow:hidden; display:block;">
                <video autoplay muted loop playsinline
                       style="width:100%; height:100%; object-fit:cover;">
                    <source src="/videos/inster5.mp4" type="video/mp4">
                </video>
            </a>

        </div>

        <!-- BUTTON -->
        <a href="https://www.instagram.com/" target="_blank"
           style="
            display:inline-block;
            background:black;
            color:white;
            padding:14px 34px;
            border-radius:10px;
            text-decoration:none;
            font-size:16px;
           ">
            Visit Instagram
        </a>

    </div>
</section>

<!-- FOOTER -->
<footer style="background:#0b0b0b; color:#ddd; padding:80px 0 30px;">
    <div style="
        max-width:1200px;
        margin:auto;
        display:flex;
        justify-content:space-between;
        flex-wrap:wrap;
        gap:40px;
        padding:0 40px;
    ">

        <div>
            <h4 style="color:white; margin-bottom:20px;">Shop</h4>
            <p><a href="/" style="color:#ccc;">Home</a></p>
            <p><a href="#" style="color:#ccc;">Shop</a></p>
        </div>

        <div>
            <h4 style="color:white; margin-bottom:20px;">Support</h4>
            <p><a href="#" style="color:#ccc;">FAQs</a></p>
        </div>

        <div>
            <h4 style="color:white; margin-bottom:20px;">About</h4>
            <p><a href="#" style="color:#ccc;">Our Story</a></p>
        </div>

        <div>
            <h4 style="color:white; margin-bottom:20px;">Follow Us</h4>
            <div style="display:flex; gap:10px;">
                <span>📷</span>
                <span>📘</span>
                <span>🐦</span>
            </div>
        </div>

    </div>

    <div style="
        max-width:1200px;
        margin:40px auto 0;
        padding:20px 40px 0;
        border-top:1px solid #222;
        text-align:center;
        color:#888;
    ">
        © 2025 Pawelier. All rights reserved.
    </div>
</footer>

@endsection