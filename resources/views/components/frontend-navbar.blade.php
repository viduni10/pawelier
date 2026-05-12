<nav x-data="{ mobileMenuOpen: false, scrolled: false }" 
     @scroll.window="scrolled = (window.pageYOffset > 20)"
     :class="{'bg-white/95 backdrop-blur-md shadow-sm': scrolled, 'bg-transparent text-white': !scrolled}"
     class="fixed w-full z-50 transition-all duration-300 top-0">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20">
            <!-- Left Menu -->
            <div class="hidden md:flex space-x-8 items-center w-1/3">
                <a href="{{ url('/') }}" :class="{'text-gray-900': scrolled, 'text-white': !scrolled}" class="text-xs font-bold uppercase tracking-widest hover:text-gray-500 transition-colors">Home</a>
                <a href="{{ url('/products') }}" :class="{'text-gray-900': scrolled, 'text-white': !scrolled}" class="text-xs font-bold uppercase tracking-widest hover:text-gray-500 transition-colors">Shop</a>
                <a href="#" :class="{'text-gray-900': scrolled, 'text-white': !scrolled}" class="text-xs font-bold uppercase tracking-widest hover:text-gray-500 transition-colors">Categories</a>
                <a href="#" :class="{'text-gray-900': scrolled, 'text-white': !scrolled}" class="text-xs font-bold uppercase tracking-widest hover:text-gray-500 transition-colors">About</a>
            </div>

            <!-- Center Logo -->
            <div class="flex-shrink-0 flex items-center justify-center w-1/3">
                <a href="{{ url('/') }}" :class="{'text-black': scrolled, 'text-white': !scrolled}" class="font-serif text-3xl font-bold tracking-tight" style="font-family: 'Times New Roman', Times, serif;">
                    Pawelier
                </a>
            </div>

            <!-- Right Menu -->
            <div class="hidden md:flex items-center justify-end space-x-6 w-1/3">
                <a href="{{ route('favorites') }}" :class="{'text-gray-900': scrolled, 'text-white': !scrolled}" class="hover:text-gray-500 transition-colors" title="Favorites">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                </a>

                @auth
                    <span :class="{'text-gray-900': scrolled, 'text-white': !scrolled}" class="text-xs font-bold uppercase tracking-widest">{{ Auth::user()->name }}</span>
                    <a href="{{ route('dashboard') }}" :class="{'text-gray-900': scrolled, 'text-white': !scrolled}" class="hover:text-gray-500 transition-colors" title="Dashboard">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" :class="{'text-gray-900': scrolled, 'text-white': !scrolled}" class="hover:text-gray-500 transition-colors" title="Logout">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" :class="{'text-gray-900': scrolled, 'text-white': !scrolled}" class="text-xs font-bold uppercase tracking-widest hover:text-gray-500 transition-colors">Login</a>
                    <a href="{{ route('register') }}" :class="{'text-gray-900': scrolled, 'text-white': !scrolled}" class="text-xs font-bold uppercase tracking-widest hover:text-gray-500 transition-colors">Register</a>
                @endauth
                
                <a href="/cart" :class="{'text-gray-900': scrolled, 'text-white': !scrolled}" class="hover:text-gray-500 transition-colors" title="Cart">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                </a>
            </div>

            <!-- Mobile menu button -->
            <div class="md:hidden flex items-center justify-end w-1/3">
                <button @click="mobileMenuOpen = !mobileMenuOpen" :class="{'text-black': scrolled, 'text-white': !scrolled}" class="focus:outline-none">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path x-show="!mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        <path x-show="mobileMenuOpen" style="display: none;" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div x-show="mobileMenuOpen" style="display: none;" class="md:hidden bg-white shadow-xl absolute w-full border-t border-gray-100">
        <div class="px-4 py-4 space-y-2">
            <a href="{{ url('/') }}" class="block px-3 py-2 text-sm font-bold text-gray-900 uppercase tracking-widest">Home</a>
            <a href="{{ url('/products') }}" class="block px-3 py-2 text-sm font-bold text-gray-900 uppercase tracking-widest">Shop</a>
            <a href="{{ route('favorites') }}" class="block px-3 py-2 text-sm font-bold text-gray-900 uppercase tracking-widest">Favorites</a>
            <a href="#" class="block px-3 py-2 text-sm font-bold text-gray-900 uppercase tracking-widest">Categories</a>
            <a href="#" class="block px-3 py-2 text-sm font-bold text-gray-900 uppercase tracking-widest">About</a>
            <div class="border-t border-gray-100 pt-2 mt-2">
                @auth
                    <span class="block px-3 py-2 text-sm font-bold text-gray-900 uppercase tracking-widest">Hi, {{ Auth::user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="block w-full text-left px-3 py-2 text-sm font-bold text-red-600 uppercase tracking-widest">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="block px-3 py-2 text-sm font-bold text-gray-900 uppercase tracking-widest">Login</a>
                    <a href="{{ route('register') }}" class="block px-3 py-2 text-sm font-bold text-gray-900 uppercase tracking-widest">Register</a>
                @endauth
            </div>
        </div>
    </div>
</nav>
