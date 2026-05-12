@extends('layouts.app')

@section('content')

<section style="padding:80px 0; background:#faf7f5;">

    <!-- PAGE TITLE -->
    <h1 style="
        text-align:center;
        font-size:36px;
        letter-spacing:4px;
        margin-bottom:60px;
        font-family:serif;
    ">
        PRODUCTS
    </h1>

    <h2 style="
        text-align:center;
        font-size:28px;
        letter-spacing:3px;
        margin-bottom:60px;
        font-family:serif;
    ">
        WALK
    </h2>

    <!-- PRODUCTS GRID -->
    <div style="
        max-width:1200px;
        margin:auto;
        display:grid;
        grid-template-columns:repeat(auto-fit, minmax(320px, 1fr));
        gap:40px;
        padding:0 20px;
    ">

        <!-- PRODUCT 1 -->
        <div style="
            background:white;
            border-radius:24px;
            padding:24px;
            box-shadow:0 10px 30px rgba(0,0,0,0.06);
        ">
            <div style="position:relative;">
                <img onclick="goToProductDetails(this)" src="/images/walk1.png"
                 style="cursor:pointer; width:100%; height:260px; object-fit:cover; border-radius:16px;">
                <button style="position:absolute; top:12px; right:12px; background:white; border:none; border-radius:50%; width:36px; height:36px; display:flex; align-items:center; justify-content:center; box-shadow:0 4px 10px rgba(0,0,0,0.1); cursor:pointer; color:#999; transition:0.2s;" onclick="addToFavorites(this)" onmouseover="this.style.color='#ef4444'" onmouseout="this.style.color='#999'">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                </button>
            </div>

            <h3 onclick="goToProductDetails(this)" style="cursor:pointer; font-size:22px; margin:20px 0 10px; font-family:serif;">
                Trailblazer Collar
            </h3>

            <div style="border:1px solid #eee; padding:14px; border-radius:12px; width:120px;">
                £21.00
            </div>

           

        </div>

        <!-- PRODUCT 2 -->
        <div style="
            background:white;
            border-radius:24px;
            padding:24px;
            box-shadow:0 10px 30px rgba(0,0,0,0.06);
        ">
            <div style="position:relative;">
                <img onclick="goToProductDetails(this)" src="/images/walk2.png"
                 style="cursor:pointer; width:100%; height:260px; object-fit:cover; border-radius:16px;">
                <button style="position:absolute; top:12px; right:12px; background:white; border:none; border-radius:50%; width:36px; height:36px; display:flex; align-items:center; justify-content:center; box-shadow:0 4px 10px rgba(0,0,0,0.1); cursor:pointer; color:#999; transition:0.2s;" onclick="addToFavorites(this)" onmouseover="this.style.color='#ef4444'" onmouseout="this.style.color='#999'">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                </button>
            </div>

            <h3 onclick="goToProductDetails(this)" style="cursor:pointer; font-size:22px; margin:20px 0 10px; font-family:serif;">
                Bow Suspender Harness
            </h3>

            <div style="border:1px solid #eee; padding:14px; border-radius:12px; width:120px;">
                £58.00
            </div>

                    </div>

        <!-- PRODUCT 3 -->
        <div style="
            background:white;
            border-radius:24px;
            padding:24px;
            box-shadow:0 10px 30px rgba(0,0,0,0.06);
        ">
            <div style="position:relative;">
                <img onclick="goToProductDetails(this)" src="/images/walk3.png"
                 style="cursor:pointer; width:100%; height:260px; object-fit:cover; border-radius:16px;">
                <button style="position:absolute; top:12px; right:12px; background:white; border:none; border-radius:50%; width:36px; height:36px; display:flex; align-items:center; justify-content:center; box-shadow:0 4px 10px rgba(0,0,0,0.1); cursor:pointer; color:#999; transition:0.2s;" onclick="addToFavorites(this)" onmouseover="this.style.color='#ef4444'" onmouseout="this.style.color='#999'">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                </button>
            </div>

            <h3 onclick="goToProductDetails(this)" style="cursor:pointer; font-size:22px; margin:20px 0 10px; font-family:serif;">
                Comfort Recovery Harness
            </h3>

            <div style="border:1px solid #eee; padding:14px; border-radius:12px; width:120px;">
                £40.00
            </div>

                    </div>

         <!-- PRODUCT 4 -->
        <div style="
            background:white;
            border-radius:24px;
            padding:24px;
            box-shadow:0 10px 30px rgba(0,0,0,0.06);
        ">
            <div style="position:relative;">
                <img onclick="goToProductDetails(this)" src="/images/walk4.png"
                 style="cursor:pointer; width:100%; height:260px; object-fit:cover; border-radius:16px;">
                <button style="position:absolute; top:12px; right:12px; background:white; border:none; border-radius:50%; width:36px; height:36px; display:flex; align-items:center; justify-content:center; box-shadow:0 4px 10px rgba(0,0,0,0.1); cursor:pointer; color:#999; transition:0.2s;" onclick="addToFavorites(this)" onmouseover="this.style.color='#ef4444'" onmouseout="this.style.color='#999'">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                </button>
            </div>

            <h3 onclick="goToProductDetails(this)" style="cursor:pointer; font-size:22px; margin:20px 0 10px; font-family:serif;">
               Lilco Braided-Leash Moonbeam
            </h3>

            <div style="border:1px solid #eee; padding:14px; border-radius:12px; width:120px;">
                £58.00
            </div>

                    </div>

         <!-- PRODUCT 5 -->
        <div style="
            background:white;
            border-radius:24px;
            padding:24px;
            box-shadow:0 10px 30px rgba(0,0,0,0.06);
        ">
            <div style="position:relative;">
                <img onclick="goToProductDetails(this)" src="/images/walk5.png"
                 style="cursor:pointer; width:100%; height:260px; object-fit:cover; border-radius:16px;">
                <button style="position:absolute; top:12px; right:12px; background:white; border:none; border-radius:50%; width:36px; height:36px; display:flex; align-items:center; justify-content:center; box-shadow:0 4px 10px rgba(0,0,0,0.1); cursor:pointer; color:#999; transition:0.2s;" onclick="addToFavorites(this)" onmouseover="this.style.color='#ef4444'" onmouseout="this.style.color='#999'">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                </button>
            </div>

            <h3 onclick="goToProductDetails(this)" style="cursor:pointer; font-size:22px; margin:20px 0 10px; font-family:serif;">
                Reflective Safety Leash
            </h3>

            <div style="border:1px solid #eee; padding:14px; border-radius:12px; width:120px;">
                £58.00
            </div>

                   </div>

         <!-- PRODUCT 6 -->
        <div style="
            background:white;
            border-radius:24px;
            padding:24px;
            box-shadow:0 10px 30px rgba(0,0,0,0.06);
        ">
            <div style="position:relative;">
                <img onclick="goToProductDetails(this)" src="/images/walk6.png"
                 style="cursor:pointer; width:100%; height:260px; object-fit:cover; border-radius:16px;">
                <button style="position:absolute; top:12px; right:12px; background:white; border:none; border-radius:50%; width:36px; height:36px; display:flex; align-items:center; justify-content:center; box-shadow:0 4px 10px rgba(0,0,0,0.1); cursor:pointer; color:#999; transition:0.2s;" onclick="addToFavorites(this)" onmouseover="this.style.color='#ef4444'" onmouseout="this.style.color='#999'">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                </button>
            </div>

            <h3 onclick="goToProductDetails(this)" style="cursor:pointer; font-size:22px; margin:20px 0 10px; font-family:serif;">
                Adventure Dog Harness
            </h3>

            <div style="border:1px solid #eee; padding:14px; border-radius:12px; width:120px;">
                £58.00
            </div>

                   </div>

        <!-- PRODUCT 2 -->
        <div style="
            background:white;
            border-radius:24px;
            padding:24px;
            box-shadow:0 10px 30px rgba(0,0,0,0.06);
        ">
            <div style="position:relative;">
                <img onclick="goToProductDetails(this)" src="/images/walk7.jpg"
                 style="cursor:pointer; width:100%; height:260px; object-fit:cover; border-radius:16px;">
                <button style="position:absolute; top:12px; right:12px; background:white; border:none; border-radius:50%; width:36px; height:36px; display:flex; align-items:center; justify-content:center; box-shadow:0 4px 10px rgba(0,0,0,0.1); cursor:pointer; color:#999; transition:0.2s;" onclick="addToFavorites(this)" onmouseover="this.style.color='#ef4444'" onmouseout="this.style.color='#999'">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                </button>
            </div>

            <h3 onclick="goToProductDetails(this)" style="cursor:pointer; font-size:22px; margin:20px 0 10px; font-family:serif;">
                Bow Suspender Harness
            </h3>

            <div style="border:1px solid #eee; padding:14px; border-radius:12px; width:120px;">
                £58.00
            </div>

                    </div>

        <!-- PRODUCT 2 -->
        <div style="
            background:white;
            border-radius:24px;
            padding:24px;
            box-shadow:0 10px 30px rgba(0,0,0,0.06);
        ">
            <div style="position:relative;">
                <img onclick="goToProductDetails(this)" src="/images/walk8.jpg"
                 style="cursor:pointer; width:100%; height:260px; object-fit:cover; border-radius:16px;">
                <button style="position:absolute; top:12px; right:12px; background:white; border:none; border-radius:50%; width:36px; height:36px; display:flex; align-items:center; justify-content:center; box-shadow:0 4px 10px rgba(0,0,0,0.1); cursor:pointer; color:#999; transition:0.2s;" onclick="addToFavorites(this)" onmouseover="this.style.color='#ef4444'" onmouseout="this.style.color='#999'">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                </button>
            </div>

            <h3 onclick="goToProductDetails(this)" style="cursor:pointer; font-size:22px; margin:20px 0 10px; font-family:serif;">
                Bow Suspender Harness
            </h3>

            <div style="border:1px solid #eee; padding:14px; border-radius:12px; width:120px;">
                £58.00
            </div>

                    </div>

    </div>
</section>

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

        <!-- SHOP -->
        <div>
            <h4 style="color:white; margin-bottom:20px;">Shop</h4>
            <p><a href="/home" style="color:#ccc; text-decoration:none;">Home</a></p>
            <p><a href="/shop" style="color:#ccc; text-decoration:none;">Shop Now</a></p>
            <p><a href="/shop" style="color:#ccc; text-decoration:none;">Shop All</a></p>
            <p><a href="#" style="color:#ccc; text-decoration:none;">Shop Brands</a></p>
            <p><a href="#" style="color:#ccc; text-decoration:none;">Pawelier Bakery</a></p>
        </div>

        <!-- SUPPORT -->
        <div>
            <h4 style="color:white; margin-bottom:20px;">Support</h4>
            <p><a href="#" style="color:#ccc; text-decoration:none;">Track Your Order</a></p>
            <p><a href="#" style="color:#ccc; text-decoration:none;">Shipping Policy</a></p>
            <p><a href="#" style="color:#ccc; text-decoration:none;">Returns & Refunds</a></p>
            <p><a href="#" style="color:#ccc; text-decoration:none;">FAQs</a></p>
            <p><a href="#" style="color:#ccc; text-decoration:none;">Contact Us</a></p>
        </div>

        <!-- ABOUT -->
        <div>
            <h4 style="color:white; margin-bottom:20px;">About</h4>
            <p><a href="#" style="color:#ccc; text-decoration:none;">Our Story</a></p>
            <p><a href="#" style="color:#ccc; text-decoration:none;">Careers</a></p>
            <p><a href="#" style="color:#ccc; text-decoration:none;">Sustainability</a></p>
            <p><a href="#" style="color:#ccc; text-decoration:none;">Press</a></p>
        </div>

        <!-- SOCIAL -->
        <div>
            <h4 style="color:white; margin-bottom:20px;">Follow Us</h4>
            <div style="display:flex; gap:16px; font-size:20px;">
                <a href="#" style="color:white; text-decoration:none;">📷</a>
                <a href="#" style="color:white; text-decoration:none;">📘</a>
                <a href="#" style="color:white; text-decoration:none;">📌</a>
                <a href="#" style="color:white; text-decoration:none;">🐦</a>
            </div>
        </div>

    </div>

    <!-- BOTTOM BAR -->
    <div style="
        max-width:1200px;
        margin:40px auto 0;
        padding:20px 40px 0;
        border-top:1px solid #222;
        display:flex;
        justify-content:space-between;
        align-items:center;
        flex-wrap:wrap;
        color:#888;
        font-size:14px;
    ">
        <p>© 2025 Pawelier. All rights reserved.</p>

        <div style="display:flex; gap:20px; color:white;">
            <span>Visa</span>
            <span>Mastercard</span>
            <span>American Express</span>
            <span>PayPal</span>
        </div>
    </div>
</footer>


<script>
function addToFavorites(btn) {
    var card = btn.parentElement.parentElement;
    var img = card.querySelector('img').getAttribute('src');
    var name = card.querySelector('h3').innerText.trim();
    var priceElement = card.querySelector('h3').nextElementSibling;
    var price = priceElement ? priceElement.innerText.trim().replace(/[^0-9.]/g, '') : '0';
    
    // Create form to submit
    var form = document.createElement('form');
    form.method = 'GET';
    form.action = '{{ route("favorites.add") }}';
    
    var inputName = document.createElement('input');
    inputName.type = 'hidden';
    inputName.name = 'name';
    inputName.value = name;
    form.appendChild(inputName);
    
    var inputPrice = document.createElement('input');
    inputPrice.type = 'hidden';
    inputPrice.name = 'price';
    inputPrice.value = price;
    form.appendChild(inputPrice);
    
    var inputImage = document.createElement('input');
    inputImage.type = 'hidden';
    inputImage.name = 'image';
    inputImage.value = img;
    form.appendChild(inputImage);
    
    document.body.appendChild(form);
    form.submit();
}
</script>


<script>
function goToProductDetails(element) {
    var card = element;
    while(card && !card.querySelector('h3')) {
        card = card.parentElement;
    }
    var img = card.querySelector('img').getAttribute('src');
    var name = card.querySelector('h3').innerText.trim();
    var priceElement = card.querySelector('h3').nextElementSibling;
    var priceText = priceElement ? priceElement.innerText.trim() : '0';
    
    var price = priceText.replace(/[^0-9.]/g, '');
    var currency = priceText.replace(/[0-9.\s]/g, '').trim();
    if(!currency) currency = 'Rs.'; // fallback
    
    var url = '{{ route("product.details") }}' + '?name=' + encodeURIComponent(name) + '&price=' + encodeURIComponent(price) + '&currency=' + encodeURIComponent(currency) + '&image=' + encodeURIComponent(img);
    window.location.href = url;
}
</script>

@endsection
