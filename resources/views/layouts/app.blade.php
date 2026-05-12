<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Pawelier</title>
    @livewireStyles


    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body style="margin:0; background:#fff;">

    <!-- Pawelier Navbar -->
    <nav x-data="{ mobileMenuOpen: false }" style="background: white; border-bottom: 1px solid #eee; position: sticky; top: 0; z-index: 50; font-family: sans-serif;">
        <div style="max-width: 1400px; margin: 0 auto; padding: 0 20px;">
            <div style="display: flex; justify-content: space-between; align-items: center; height: 80px; position: relative;">
                
                <!-- Mobile Toggle (Only visible via CSS media query below) -->
                <div class="show-mobile-flex" style="align-items: center; width: 50px;">
                    <button @click="mobileMenuOpen = !mobileMenuOpen" style="background:none; border:none; cursor:pointer; font-size:24px; color:#333;">
                        <i class="fa" :class="mobileMenuOpen ? 'fa-times' : 'fa-bars'"></i>
                    </button>
                </div>

                <!-- Left Menu (Desktop) -->
                <div class="hidden-mobile-flex" style="display: flex; align-items: center; gap: 20px;">
                    <a href="/" style="text-decoration:none; color:black; font-size:11px; font-weight:bold; letter-spacing:2px; white-space:nowrap;">HOME</a>
                    <a href="/shop-all" style="text-decoration:none; color:black; font-size:11px; font-weight:bold; letter-spacing:2px; white-space:nowrap;">SHOP</a>
                    <a href="{{ route('pages.blog') }}" style="text-decoration:none; color:black; font-size:11px; font-weight:bold; letter-spacing:2px; white-space:nowrap;">BLOG</a>
                    <a href="{{ route('pages.store-locator') }}" style="text-decoration:none; color:black; font-size:11px; font-weight:bold; letter-spacing:2px; white-space:nowrap;">STORES</a>
                    <a href="{{ route('pages.faq') }}" style="text-decoration:none; color:black; font-size:11px; font-weight:bold; letter-spacing:2px; white-space:nowrap;">FAQ</a>
                    <a href="{{ route('pages.contact') }}" style="text-decoration:none; color:black; font-size:11px; font-weight:bold; letter-spacing:2px; white-space:nowrap;">CONTACT</a>
                    <a href="{{ route('pages.size-guide') }}" style="text-decoration:none; color:black; font-size:11px; font-weight:bold; letter-spacing:2px; white-space:nowrap;">SIZE GUIDE</a>
                    <a href="{{ route('pages.track-order') }}" style="text-decoration:none; color:black; font-size:11px; font-weight:bold; letter-spacing:2px; white-space:nowrap;">TRACKING</a>
                    @auth
                        @if(auth()->user()->role === 'admin')
                            <a href="{{ route('dashboard') }}" style="text-decoration:none; color:#ff784f; font-size:11px; font-weight:bold; letter-spacing:2px; white-space:nowrap;">ADMIN</a>
                        @endif
                    @endauth
                </div>

                <!-- Logo (Center) -->
                <div style="flex: 1; text-align: center;">
                    <a href="/" style="text-decoration:none; color:black; font-size:26px; font-weight:900; letter-spacing:-1px;">
                        PAWELIER<span style="color:#ff784f;">.</span>
                    </a>
                </div>

                <!-- Right Menu (Icons) -->
                <div style="display: flex; align-items: center; gap: 25px;">
                    <a href="{{ route('favorites') }}" title="Favorites" style="color:black; font-size: 20px;"><i class="fa fa-heart"></i></a>
                    <a href="/cart" title="Cart" style="color:black; font-size: 20px;"><i class="fa fa-shopping-cart"></i></a>
                    
                    @guest
                        <a href="/login" title="Login" style="color:black; font-size: 20px;"><i class="fa fa-sign-in-alt"></i></a>
                        <a href="/register" title="Register" style="color:black; font-size: 20px;"><i class="fa fa-user-plus"></i></a>
                    @endguest

                    @auth
                        <a href="/user/profile" title="Profile" style="color:black; font-size: 20px;"><i class="fa fa-user-circle"></i></a>
                        <form method="POST" action="{{ route('logout') }}" style="margin:0; display:inline;">
                            @csrf
                            <button type="submit" title="Logout" style="background:none; border:none; cursor:pointer; font-size:20px; color:black;">
                                <i class="fa fa-sign-out-alt"></i>
                            </button>
                        </form>
                    @endauth
                </div>
            </div>
        </div>

        <!-- Mobile Menu (Dropdown) -->
        <div x-show="mobileMenuOpen" 
             style="display:none; background:white; border-top:1px solid #eee; padding:20px; box-shadow:0 10px 15px rgba(0,0,0,0.05);"
             :style="mobileMenuOpen ? 'display:block' : 'display:none'">
            <div style="display:flex; flex-direction:column; gap:15px;">
                <a href="/" style="text-decoration:none; color:black; font-weight:bold; font-size:14px; letter-spacing:2px;">HOME</a>
                <a href="/shop-all" style="text-decoration:none; color:black; font-weight:bold; font-size:14px; letter-spacing:2px;">SHOP</a>
                <a href="{{ route('pages.blog') }}" style="text-decoration:none; color:black; font-weight:bold; font-size:14px; letter-spacing:2px;">BLOG</a>
                <a href="{{ route('pages.store-locator') }}" style="text-decoration:none; color:black; font-weight:bold; font-size:14px; letter-spacing:2px;">STORES</a>
                <a href="{{ route('pages.faq') }}" style="text-decoration:none; color:black; font-weight:bold; font-size:14px; letter-spacing:2px;">FAQ</a>
                <a href="{{ route('pages.contact') }}" style="text-decoration:none; color:black; font-weight:bold; font-size:14px; letter-spacing:2px;">CONTACT</a>
                <a href="{{ route('pages.size-guide') }}" style="text-decoration:none; color:black; font-weight:bold; font-size:14px; letter-spacing:2px;">SIZE GUIDE</a>
                <a href="{{ route('pages.track-order') }}" style="text-decoration:none; color:black; font-weight:bold; font-size:14px; letter-spacing:2px;">TRACKING</a>
                @auth
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('dashboard') }}" style="text-decoration:none; color:#ff784f; font-weight:bold; font-size:14px; letter-spacing:2px;">ADMIN DASHBOARD</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                        @csrf
                        <button type="submit" style="background:none; border:none; cursor:pointer; color:black; font-weight:bold; font-size:14px; letter-spacing:2px; padding:0; text-align:left;">LOGOUT</button>
                    </form>
                @endauth
            </div>
        </div>
    </nav>

    <style>
        .hidden-mobile-flex { display: flex !important; }
        .show-mobile-flex { display: none !important; }
        
        @media (max-width: 1024px) {
            .hidden-mobile-flex { display: none !important; }
            .show-mobile-flex { display: flex !important; }
        }
    </style>

    <!-- Page Content -->
    <main style="width:100%;">
         {{ $slot ?? '' }}
        @yield('content')
    </main>
@livewireScripts

</body>
</html>
