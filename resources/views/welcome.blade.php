<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Collection Trend - Summer Collection</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@1,600;1,800;1,900&family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,600;1,700&family=Caveat:wght@700&display=swap" rel="stylesheet">
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            blue: '#0284C7',
                            sky: '#38BDF8',
                            skyLight: '#E0F2FE',
                            yellow: '#FACC15',
                            red: '#EF4444',
                            redDark: '#DC2626',
                            coral: '#FF4D4D',
                        }
                    },
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                        serif: ['Playfair Display', 'serif'],
                        handwritten: ['Caveat', 'cursive'],
                    }
                }
            }
        }
    </script>
    <style>
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 9999px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
        .wave-top {
            clip-path: ellipse(150% 100% at 50% 0%);
        }
        @keyframes subtle-bounce {
            0%, 100% { transform: translateY(0) rotate(-1deg); }
            50% { transform: translateY(-4px) rotate(-1deg); }
        }
        .animate-subtle-bounce {
            animation: subtle-bounce 3s infinite ease-in-out;
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 antialiased selection:bg-brand-sky selection:text-white flex flex-col min-h-screen">

    @php
        $currentUser = Auth::user();
        $displayName = $currentUser->name ?? session('user_name');
        $isAuthenticated = Auth::check() || !empty($displayName);
        $userAvatarUrl = (!empty($currentUser?->avatar))
            ? asset('storage/' . $currentUser->avatar)
            : session('user_avatar');
        $userInitial = mb_substr($displayName ?: 'U', 0, 1);
    @endphp

    <!-- 1. Top Navbar -->
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-gray-100 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 md:h-20">
                
                <!-- Left: Hamburger & Navigation Links -->
                <div class="flex items-center space-x-4 lg:space-x-8">
                    <button id="mobileMenuBtn" type="button" class="lg:hidden text-gray-700 hover:text-brand-blue p-2 rounded-lg hover:bg-gray-100 transition" aria-label="Toggle navigation menu">
                        <i class="fa-solid fa-bars text-xl"></i>
                    </button>
                    
                    <nav class="hidden lg:flex items-center space-x-6 text-sm font-semibold text-gray-700">
                        <a href="#" onclick="showHomeView(event)" class="text-brand-blue font-bold transition">Home</a>
                        
                        <a href="{{ route('summer.drop') }}" class="hover:text-brand-blue transition relative py-1">
                            <span>Summer Drop</span>
                            <span class="absolute top-0 -right-2 flex h-2 w-2">
                              <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-brand-red opacity-75"></span>
                              <span class="relative inline-flex rounded-full h-2 w-2 bg-brand-red"></span>
                            </span>
                        </a>
                        <a href="{{ route('shop') }}" class="hover:text-brand-blue transition flex items-center gap-1 group">
                            <span>Shop</span>
                            <i class="fa-solid fa-chevron-down text-[10px] text-gray-400 group-hover:text-brand-blue transition-transform group-hover:rotate-180"></i>
                        </a>
                        <a href="#categories" onclick="showHomeView(null, '#categories')" class="hover:text-brand-blue transition">Collections</a>
                        <a href="{{ route('contact') }}" class="hover:text-brand-blue transition">Contact</a>
                        <a href="{{ route('about') }}" class="hover:text-brand-blue transition">About</a>
                    </nav>
                </div>

                <!-- Center: Brand Logo -->
                <div class="flex-1 flex justify-center lg:flex-none">
                    <a href="#" onclick="showHomeView(event)" class="text-2xl sm:text-3xl font-serif italic font-extrabold tracking-tight text-gray-900 group flex items-center gap-1.5">
                        <span class="text-brand-blue group-hover:text-brand-sky transition">Collection</span>
                        <span class="text-gray-800 font-sans font-black tracking-widest text-xs uppercase bg-yellow-300 px-1.5 py-0.5 rounded shadow-sm">Trend</span>
                    </a>
                </div>

                <!-- Right: Account / Login-Signup & Action Icons -->
                <div class="flex items-center space-x-2 sm:space-x-3">
                    <div class="hidden md:flex items-center gap-2.5 border-r border-gray-200 pr-3 mr-1">
                        @if($isAuthenticated)
                            <a href="{{ route('account') }}" title="My Account - កែប្រែព័ត៌មានផ្ទាល់ខ្លួន"
                               class="flex items-center gap-2 bg-sky-50 hover:bg-sky-100 border border-sky-200 px-3 py-1.5 rounded-full transition">
                                @if($userAvatarUrl)
                                    <img src="{{ $userAvatarUrl }}" alt="{{ $displayName }}" class="w-6 h-6 rounded-full object-cover border border-brand-blue bg-white">
                                @else
                                    <span class="w-6 h-6 rounded-full bg-brand-blue text-white text-xs font-bold flex items-center justify-center uppercase">
                                        {{ $userInitial }}
                                    </span>
                                @endif
                                <span class="text-xs font-bold text-gray-900 max-w-[120px] truncate">
                                    {{ $displayName }}
                                </span>
                            </a>

                            <form action="{{ route('logout') }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="text-xs font-semibold text-gray-500 hover:text-brand-red px-2.5 py-1.5 rounded-lg hover:bg-red-50 transition">
                                    Logout
                                </button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="text-xs font-bold text-gray-700 hover:text-brand-blue px-3 py-2 rounded-lg hover:bg-gray-100 transition">
                                Sign In
                            </a>
                            <a href="{{ route('signup') }}" class="text-xs font-bold bg-brand-blue text-white px-4 py-2 rounded-full hover:bg-sky-600 transition shadow-sm">
                                Sign Up
                            </a>
                        @endif
                    </div>

                    <button id="searchToggle" type="button" class="text-gray-700 hover:text-brand-blue p-2 rounded-full hover:bg-sky-50 transition relative" aria-label="Search">
                        <i class="fa-solid fa-magnifying-glass text-lg sm:text-xl"></i>
                    </button>

                    <button id="wishlistBtn" type="button" class="text-gray-700 hover:text-brand-red p-2 rounded-full hover:bg-red-50 transition relative" aria-label="Wishlist">
                        <i class="fa-regular fa-heart text-lg sm:text-xl"></i>
                        <span id="wishlistCount" class="absolute top-0.5 right-0.5 bg-brand-red text-white text-[10px] font-bold w-4 h-4 rounded-full flex items-center justify-center">0</span>
                    </button>

                    <button id="cartBtn" type="button" onclick="openCartSection()" class="text-gray-700 hover:text-brand-blue p-2 rounded-full hover:bg-sky-50 transition relative" aria-label="Cart">
                        <i class="fa-solid fa-bag-shopping text-lg sm:text-xl"></i>
                        <span id="cartCount" class="absolute top-0 right-0 bg-brand-red text-white text-[11px] font-extrabold w-5 h-5 rounded-full flex items-center justify-center shadow-md">0</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Hidden Mobile Navigation Drawer -->
        <div id="mobileMenu" class="hidden lg:hidden bg-white border-b border-gray-200 px-4 pt-2 pb-6 space-y-3 shadow-xl transition-all">
            <a href="#" onclick="showHomeView(event)" class="block py-2 text-base font-semibold text-gray-800 hover:text-brand-blue border-b border-gray-100">Home</a>
            <a href="{{ route('shop') }}" class="block py-2 text-base font-semibold text-gray-800 hover:text-brand-blue border-b border-gray-100">Shop</a>
            <a href="#categories" onclick="showHomeView(null, '#categories')" class="block py-2 text-base font-semibold text-gray-800 hover:text-brand-blue border-b border-gray-100">Categories</a>
            <a href="#" onclick="openCartSection(); event.preventDefault();" class="block py-2 text-base font-semibold text-brand-blue border-b border-gray-100">Shopping Cart (<span id="mobileCartCount">0</span>)</a>
            <a href="#" onclick="openOrderHistory(); event.preventDefault();" class="block py-2 text-base font-semibold text-amber-700 border-b border-gray-100">Order History (<span id="mobileHistoryCount">0</span>)</a>
            <div class="pt-3 flex items-center justify-between text-sm text-gray-600 border-t border-gray-100">
                @if($isAuthenticated)
                    <a href="{{ route('account') }}" class="flex items-center gap-2">
                        @if($userAvatarUrl)
                            <img src="{{ $userAvatarUrl }}" alt="{{ $displayName }}" class="w-7 h-7 rounded-full object-cover border border-brand-blue bg-white">
                        @else
                            <span class="w-7 h-7 rounded-full bg-brand-blue text-white text-xs font-bold flex items-center justify-center uppercase">
                                {{ $userInitial }}
                            </span>
                        @endif
                        <span class="font-bold text-gray-900 underline">{{ $displayName }}</span>
                    </a>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="text-xs font-bold text-brand-red hover:underline">Logout</button>
                    </form>
                @else
                    <span>Account Access:</span>
                    <div class="space-x-2">
                        <a href="{{ route('login') }}" class="text-brand-blue font-bold">Sign In</a>
                        <a href="{{ route('signup') }}" class="bg-brand-blue text-white px-3 py-1 rounded-full text-xs font-bold">Sign Up</a>
                    </div>
                @endif
            </div>
        </div>

        <!-- Search Overlay Input Form + Live Search Results -->
        <div id="searchBar" class="hidden border-t border-gray-100 bg-sky-50 px-4 py-3 transition-all">
            <div class="max-w-3xl mx-auto">
                <form id="searchForm" action="{{ route('shop') }}" method="GET" class="flex items-center bg-white rounded-full px-4 py-2 shadow-inner border border-gray-200">
                    <i class="fa-solid fa-magnifying-glass text-gray-400 mr-3"></i>
                    <input id="searchInput" type="text" name="search" autocomplete="off" placeholder="Search summer dresses, shoes, fashion, accessories..." class="w-full text-sm outline-none bg-transparent text-gray-800 placeholder-gray-400">
                    <button id="clearSearchBtn" type="button" class="hidden text-gray-400 hover:text-gray-600 px-2 text-xs" title="Clear">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                    <button type="submit" class="text-xs bg-brand-blue text-white font-bold px-4 py-1.5 rounded-full hover:bg-sky-600 transition">Search</button>
                </form>

                <div id="searchResultsBox" class="hidden mt-2 bg-white rounded-2xl shadow-xl border border-gray-100 p-3 max-h-80 overflow-y-auto">
                    <div class="flex items-center justify-between px-2 pb-2 border-b border-gray-100 text-xs text-gray-500">
                        <span class="font-bold">Matching Products</span>
                        <a id="searchShopAllLink" href="{{ route('shop') }}" class="text-brand-blue font-bold hover:underline">View all in Shop &rarr;</a>
                    </div>
                    <div id="searchResultsList" class="divide-y divide-gray-100 mt-1"></div>
                </div>
            </div>
        </div>
    </header>

    <!-- ========================================================= -->
    <!-- MAIN HOME VIEW (welcome.blade.php default content)        -->
    <!-- ========================================================= -->
    <div id="homeView">
        <!-- 2. Hero Section with Slideshow -->
        <section class="relative bg-gradient-to-br from-sky-400 via-brand-sky to-brand-blue overflow-hidden text-white pt-8 pb-16 md:pt-14 md:pb-28">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
                    
                    <div class="lg:col-span-7 space-y-6 text-center lg:text-left">
                        <h1 class="text-4xl sm:text-6xl md:text-7xl font-serif italic font-extrabold leading-[1.1] text-white tracking-tight drop-shadow-md">
                            Summer <br class="hidden sm:inline">
                            <span class="text-yellow-300 not-italic font-sans font-black tracking-normal underline decoration-yellow-400/60 decoration-wavy">Collection 2026</span>
                        </h1>

                        <p class="text-sky-100 text-base sm:text-lg max-w-xl mx-auto lg:mx-0 font-medium leading-relaxed">
                            Explore breathable fabrics, vibrant resort wear, and trendy accessories designed for your ultimate summer getaway.
                        </p>

                        <div class="flex flex-wrap items-center justify-center lg:justify-start gap-4 pt-2">
                            <a href="{{ route('shop') }}" class="group bg-white text-gray-900 font-extrabold text-xs sm:text-sm uppercase tracking-wider px-7 py-3.5 rounded-full shadow-xl hover:bg-yellow-300 transition-all duration-300 flex items-center gap-2">
                                <span>SHOP SUMMER</span>
                                <i class="fa-solid fa-arrow-right text-xs group-hover:translate-x-1 transition-transform"></i>
                            </a>
                            <button type="button" onclick="openCartSection()" class="bg-brand-yellow text-gray-900 font-extrabold text-xs sm:text-sm uppercase tracking-wider px-6 py-3.5 rounded-full shadow-xl hover:bg-yellow-400 transition-all duration-300 flex items-center gap-2">
                                <i class="fa-solid fa-bag-shopping"></i>
                                <span>SHOPPING CART</span>
                            </button>
                        </div>
                    </div>

                    <!-- Hero Image Right (Slideshow) -->
                    <div class="lg:col-span-5 flex justify-center relative">
                        <div class="relative w-full max-w-md">
                            <div class="absolute -inset-2 bg-yellow-300 rounded-3xl transform rotate-3 shadow-2xl transition duration-500 hover:rotate-1"></div>
                            
                            <div class="relative bg-white p-3 rounded-2xl shadow-xl overflow-hidden group">
                                <div id="heroSlideshow" class="relative h-[380px] sm:h-[460px] rounded-xl overflow-hidden">
                                    <div class="hero-slide absolute inset-0 opacity-100 transition-opacity duration-700 ease-in-out">
                                        <img src="https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=800&q=80" alt="Summer Look 1" class="w-full h-full object-cover rounded-xl">
                                        <div class="absolute bottom-6 left-6 bg-white/90 backdrop-blur-md px-4 py-2.5 rounded-xl shadow-lg border border-white/50 flex items-center gap-3">
                                            <div class="w-3 h-3 rounded-full bg-emerald-500 animate-pulse"></div>
                                            <div>
                                                <p class="text-[10px] uppercase tracking-wider text-gray-500 font-bold">Featured Outfit</p>
                                                <p class="text-xs font-bold text-gray-900">Azure Resort Ensemble</p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="hero-slide absolute inset-0 opacity-0 transition-opacity duration-700 ease-in-out">
                                        <img src="https://images.unsplash.com/photo-1496747611176-843222e1e57c?auto=format&fit=crop&w=800&q=80" alt="Summer Look 2" class="w-full h-full object-cover rounded-xl">
                                        <div class="absolute bottom-6 left-6 bg-white/90 backdrop-blur-md px-4 py-2.5 rounded-xl shadow-lg border border-white/50 flex items-center gap-3">
                                            <div class="w-3 h-3 rounded-full bg-yellow-500 animate-pulse"></div>
                                            <div>
                                                <p class="text-[10px] uppercase tracking-wider text-gray-500 font-bold">Featured Outfit</p>
                                                <p class="text-xs font-bold text-gray-900">Sunny Beach Lookbook</p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="hero-slide absolute inset-0 opacity-0 transition-opacity duration-700 ease-in-out">
                                        <img src="https://images.unsplash.com/photo-1509631179647-0177331693ae?auto=format&fit=crop&w=800&q=80" alt="Summer Look 3" class="w-full h-full object-cover rounded-xl">
                                        <div class="absolute bottom-6 left-6 bg-white/90 backdrop-blur-md px-4 py-2.5 rounded-xl shadow-lg border border-white/50 flex items-center gap-3">
                                            <div class="w-3 h-3 rounded-full bg-red-500 animate-pulse"></div>
                                            <div>
                                                <p class="text-[10px] uppercase tracking-wider text-gray-500 font-bold">Featured Outfit</p>
                                                <p class="text-xs font-bold text-gray-900">Tropical Vibe Set</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <button id="heroPrevBtn" type="button" class="absolute left-5 top-1/2 -translate-y-1/2 w-9 h-9 rounded-full bg-white/80 hover:bg-white text-gray-800 flex items-center justify-center shadow-lg transition opacity-0 group-hover:opacity-100 z-20">
                                    <i class="fa-solid fa-chevron-left text-xs"></i>
                                </button>
                                <button id="heroNextBtn" type="button" class="absolute right-5 top-1/2 -translate-y-1/2 w-9 h-9 rounded-full bg-white/80 hover:bg-white text-gray-800 flex items-center justify-center shadow-lg transition opacity-0 group-hover:opacity-100 z-20">
                                    <i class="fa-solid fa-chevron-right text-xs"></i>
                                </button>

                                <div class="absolute bottom-3 left-1/2 -translate-x-1/2 flex space-x-2 z-20">
                                    <button type="button" class="hero-dot w-6 h-2.5 rounded-full bg-white transition-all shadow" onclick="goToSlide(0)"></button>
                                    <button type="button" class="hero-dot w-2.5 h-2.5 rounded-full bg-white/50 transition-all shadow" onclick="goToSlide(1)"></button>
                                    <button type="button" class="hero-dot w-2.5 h-2.5 rounded-full bg-white/50 transition-all shadow" onclick="goToSlide(2)"></button>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
            <div class="absolute bottom-0 inset-x-0 h-8 sm:h-12 bg-gray-50 wave-top"></div>
        </section>

        <!-- 4. Featured Collection: Best Sellers -->
        <section id="best-sellers-section" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="flex flex-wrap items-end justify-between gap-4 mb-8">
                <div>
                    <div class="flex items-center gap-3">
                        <h2 id="productsSectionTitle" class="text-3xl sm:text-4xl font-serif italic font-extrabold text-gray-900">Best Sellers</h2>
                        <button id="resetFilterBtn" type="button" class="hidden text-xs font-bold bg-gray-200 hover:bg-gray-300 text-gray-800 px-3 py-1 rounded-full transition">
                            Show All &times;
                        </button>
                    </div>
                </div>
            </div>

            <div id="productsGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6"></div>
        </section>

        <!-- 5. Promotional Banner: Up to 50% Off -->
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="relative rounded-3xl overflow-hidden bg-gradient-to-r from-purple-200 via-pink-200 to-orange-100 p-8 sm:p-12 shadow-lg flex flex-col md:flex-row items-center justify-between">
                <div class="space-y-4 z-10 max-w-lg text-center md:text-left mb-6 md:mb-0">
                    <span class="text-xs font-serif italic text-purple-700 font-bold bg-white/60 px-3 py-1 rounded-full">Limited Time</span>
                    <h3 class="text-4xl sm:text-5xl font-serif italic font-extrabold text-gray-900 leading-tight">Up to 50% Off</h3>
                    <p class="text-sm text-gray-700 font-medium">On Selected Items. Grab your favorite summer styles before they run out.</p>
                    <a href="{{ route('shop') }}?sale=50" class="inline-block bg-gray-900 text-white font-extrabold text-xs uppercase tracking-wider px-7 py-3.5 rounded-full shadow-lg hover:bg-brand-blue transition">
                        Shop Sale &rarr;
                    </a>
                </div>
                <div class="relative z-10">
                    <img src="https://images.unsplash.com/photo-1529139574466-a303027c1d8b?auto=format&fit=crop&w=600&q=80" alt="Sale Banner Model" class="w-72 sm:w-80 h-56 object-cover rounded-2xl shadow-xl transform rotate-2">
                </div>
            </div>
        </section>

        <!-- 6. Value Proposition Bar -->
        <section class="border-y border-gray-200 bg-white py-10 my-6">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-6 text-center">
                    <div class="flex items-center justify-center space-x-4 p-2">
                        <div class="w-12 h-12 rounded-full bg-sky-100 text-brand-blue flex items-center justify-center text-xl shrink-0"><i class="fa-solid fa-truck-fast"></i></div>
                        <div class="text-left">
                            <h4 class="font-extrabold text-xs sm:text-sm uppercase text-gray-900">Free Shipping</h4>
                            <p class="text-xs text-gray-500 font-medium">On orders over $50</p>
                        </div>
                    </div>
                    <div class="flex items-center justify-center space-x-4 p-2">
                        <div class="w-12 h-12 rounded-full bg-sky-100 text-brand-blue flex items-center justify-center text-xl shrink-0"><i class="fa-solid fa-shield-halved"></i></div>
                        <div class="text-left">
                            <h4 class="font-extrabold text-xs sm:text-sm uppercase text-gray-900">Secure Payment</h4>
                            <p class="text-xs text-gray-500 font-medium">100% secure checkout</p>
                        </div>
                    </div>
                    <div class="flex items-center justify-center space-x-4 p-2">
                        <div class="w-12 h-12 rounded-full bg-sky-100 text-brand-blue flex items-center justify-center text-xl shrink-0"><i class="fa-solid fa-rotate-left"></i></div>
                        <div class="text-left">
                            <h4 class="font-extrabold text-xs sm:text-sm uppercase text-gray-900">Easy Returns</h4>
                            <p class="text-xs text-gray-500 font-medium">30-day returns policy</p>
                        </div>
                    </div>
                    <div class="flex items-center justify-center space-x-4 p-2">
                        <div class="w-12 h-12 rounded-full bg-sky-100 text-brand-blue flex items-center justify-center text-xl shrink-0"><i class="fa-solid fa-headset"></i></div>
                        <div class="text-left">
                            <h4 class="font-extrabold text-xs sm:text-sm uppercase text-gray-900">24/7 Support</h4>
                            <p class="text-xs text-gray-500 font-medium">We're here to help</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- ========================================================= -->
    <!-- CONNECTED SHOPPING CART, CHECKOUT, CONFIRMATION & HISTORY -->
    <!-- ========================================================= -->
    <div id="orderFlowView" class="hidden max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-10 flex-1">
        <!-- Top Step Bar -->
        <div class="flex flex-wrap items-center justify-between gap-4 mb-8 pb-4 border-b border-gray-200">
            <button type="button" onclick="showHomeView(event)" class="text-xs font-extrabold text-gray-700 hover:text-brand-blue flex items-center gap-2">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Back to Home</span>
            </button>

            <div class="flex flex-wrap items-center gap-2 text-xs font-extrabold">
                <button type="button" id="tab-cart" onclick="switchOrderTab('cart')" class="px-4 py-2 rounded-full bg-brand-blue text-white transition">
                    Shopping Cart
                </button>
                <span class="text-gray-300">&rarr;</span>
                <button type="button" id="tab-checkout" onclick="switchOrderTab('checkout')" class="px-4 py-2 rounded-full bg-gray-100 text-gray-600 hover:bg-gray-200 transition">
                    Checkout
                </button>
                <span class="text-gray-300">&rarr;</span>
                <span id="tab-confirmation" class="px-4 py-2 rounded-full bg-gray-100 text-gray-400">
                    Order Confirmation
                </span>
                <button type="button" id="tab-history" onclick="switchOrderTab('history')" class="px-4 py-2 rounded-full bg-amber-100 text-amber-800 hover:bg-amber-200 transition flex items-center gap-1.5">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                    <span>Order History (<span id="orderHistoryCount">0</span>)</span>
                </button>
            </div>
        </div>

        <!-- SUB-VIEW 1: SHOPPING CART -->
        <section id="subview-cart" class="space-y-6">
            <div>
                <h2 class="text-3xl font-serif italic font-extrabold text-gray-900">Shopping Cart</h2>
                <p class="text-xs text-gray-500 mt-1">Review your items, update quantities, or remove items before checkout.</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <div class="lg:col-span-8 bg-white rounded-3xl p-6 shadow-sm border border-gray-100">
                    <div id="cartPageList" class="divide-y divide-gray-100"></div>
                </div>

                <div class="lg:col-span-4 bg-white rounded-3xl p-6 shadow-sm border border-gray-100 space-y-4">
                    <h3 class="font-extrabold text-lg text-gray-900 border-b border-gray-100 pb-3">Cart Totals</h3>

                    <div class="space-y-2.5 text-sm">
                        <div class="flex justify-between text-gray-600">
                            <span>Subtotal</span>
                            <span id="cartPageSubtotal" class="font-bold text-gray-900">$0.00</span>
                        </div>
                        <div class="flex justify-between text-gray-600">
                            <span>Grand Total</span>
                            <span id="cartPageGrandTotal" class="font-black text-xl text-brand-blue">$0.00</span>
                        </div>
                    </div>

                    <button type="button" id="proceedToCheckoutBtn" onclick="proceedToCheckout()" class="w-full py-3.5 bg-brand-blue hover:bg-sky-600 text-white font-extrabold text-xs uppercase tracking-wider rounded-xl shadow-lg transition flex items-center justify-center gap-2">
                        <span>Proceed to Checkout</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </button>
                </div>
            </div>
        </section>

        <!-- SUB-VIEW 2: CHECKOUT FORM -->
        <section id="subview-checkout" class="hidden space-y-6">
            <div>
                <h2 class="text-3xl font-serif italic font-extrabold text-gray-900">Checkout</h2>
                <p class="text-xs text-gray-500 mt-1">Enter your customer details and choose a shipping method.</p>
            </div>

            <form id="checkoutForm" novalidate class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <div class="lg:col-span-7 bg-white rounded-3xl p-6 sm:p-8 shadow-sm border border-gray-100 space-y-6">
                    <h3 class="font-extrabold text-lg text-gray-900 border-b border-gray-100 pb-3">Customer Information</h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="firstName" class="block text-xs font-bold text-gray-700 uppercase mb-1">
                                First Name <span class="text-brand-red">*</span>
                            </label>
                            <input type="text" id="firstName" value="{{ $displayName ?? '' }}" placeholder="Ratha" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-brand-blue outline-none">
                            <p id="err-firstName" class="hidden text-xs text-brand-red font-semibold mt-1">First name is required.</p>
                        </div>

                        <div>
                            <label for="lastName" class="block text-xs font-bold text-gray-700 uppercase mb-1">
                                Last Name <span class="text-brand-red">*</span>
                            </label>
                            <input type="text" id="lastName" placeholder="Pov" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-brand-blue outline-none">
                            <p id="err-lastName" class="hidden text-xs text-brand-red font-semibold mt-1">Last name is required.</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="email" class="block text-xs font-bold text-gray-700 uppercase mb-1">
                                Email <span class="text-brand-red">*</span>
                            </label>
                            <input type="email" id="email" value="{{ session('user_email') ?? ($currentUser->email ?? '') }}" placeholder="ratha@example.com" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-brand-blue outline-none">
                            <p id="err-email" class="hidden text-xs text-brand-red font-semibold mt-1">Valid email is required.</p>
                        </div>

                        <div>
                            <label for="phone" class="block text-xs font-bold text-gray-700 uppercase mb-1">
                                Phone Number <span class="text-brand-red">*</span>
                            </label>
                            <input type="tel" id="phone" placeholder="012 345 678" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-brand-blue outline-none">
                            <p id="err-phone" class="hidden text-xs text-brand-red font-semibold mt-1">Phone number is required.</p>
                        </div>
                    </div>

                    <div>
                        <label for="address" class="block text-xs font-bold text-gray-700 uppercase mb-1">
                            Address <span class="text-brand-red">*</span>
                        </label>
                        <textarea id="address" rows="3" placeholder="Street, Sangkat, Khan, City..." class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-brand-blue outline-none"></textarea>
                        <p id="err-address" class="hidden text-xs text-brand-red font-semibold mt-1">Address is required.</p>
                    </div>

                    <div class="space-y-3 pt-2">
                        <label class="block text-xs font-bold text-gray-700 uppercase">Shipping Method</label>

                        <label class="flex items-center justify-between p-4 rounded-2xl border border-gray-200 bg-gray-50 cursor-pointer hover:border-brand-blue transition">
                            <div class="flex items-center gap-3">
                                <input type="radio" name="shipping_method" value="0" data-label="Standard Shipping" checked onchange="renderCheckoutSummary()" class="accent-brand-blue w-4 h-4">
                                <div>
                                    <p class="text-sm font-bold text-gray-900">Standard Shipping</p>
                                    <p class="text-xs text-gray-500">2 - 3 Business Days</p>
                                </div>
                            </div>
                            <span class="text-xs font-extrabold text-emerald-600 uppercase">Free</span>
                        </label>

                        <label class="flex items-center justify-between p-4 rounded-2xl border border-gray-200 bg-gray-50 cursor-pointer hover:border-brand-blue transition">
                            <div class="flex items-center gap-3">
                                <input type="radio" name="shipping_method" value="5" data-label="Express Shipping" onchange="renderCheckoutSummary()" class="accent-brand-blue w-4 h-4">
                                <div>
                                    <p class="text-sm font-bold text-gray-900">Express Shipping</p>
                                    <p class="text-xs text-gray-500">Next Day Delivery</p>
                                </div>
                            </div>
                            <span class="text-xs font-extrabold text-gray-900">$5.00</span>
                        </label>

                        <label class="flex items-center justify-between p-4 rounded-2xl border border-gray-200 bg-gray-50 cursor-pointer hover:border-brand-blue transition">
                            <div class="flex items-center gap-3">
                                <input type="radio" name="shipping_method" value="10" data-label="Same-Day Delivery" onchange="renderCheckoutSummary()" class="accent-brand-blue w-4 h-4">
                                <div>
                                    <p class="text-sm font-bold text-gray-900">Same-Day Delivery</p>
                                    <p class="text-xs text-gray-500">Delivered within hours</p>
                                </div>
                            </div>
                            <span class="text-xs font-extrabold text-gray-900">$10.00</span>
                        </label>
                    </div>
                </div>

                <div class="lg:col-span-5 bg-white rounded-3xl p-6 sm:p-8 shadow-sm border border-gray-100 space-y-5">
                    <h3 class="font-extrabold text-lg text-gray-900 border-b border-gray-100 pb-3">Order Summary</h3>
                    <div id="checkoutOrderItems" class="space-y-3 max-h-64 overflow-y-auto pr-1"></div>

                    <div class="border-t border-gray-100 pt-4 space-y-2.5 text-sm">
                        <div class="flex justify-between text-gray-600">
                            <span>Subtotal</span>
                            <span id="checkoutSubtotal" class="font-bold text-gray-900">$0.00</span>
                        </div>
                        <div class="flex justify-between text-gray-600">
                            <span>Shipping</span>
                            <span id="checkoutShipping" class="font-bold text-gray-900">$0.00</span>
                        </div>
                        <div class="border-t border-gray-100 pt-3 flex justify-between items-center">
                            <span class="font-extrabold text-base text-gray-900">Grand Total</span>
                            <span id="checkoutGrandTotal" class="font-black text-2xl text-brand-blue">$0.00</span>
                        </div>
                    </div>

                    <button type="submit" class="w-full py-4 bg-gray-900 hover:bg-brand-blue text-white font-extrabold text-xs uppercase tracking-wider rounded-xl shadow-lg transition flex items-center justify-center gap-2">
                        <i class="fa-solid fa-check-circle"></i>
                        <span>Place Order</span>
                    </button>
                </div>
            </form>
        </section>

        <!-- SUB-VIEW 3: ORDER CONFIRMATION -->
        <section id="subview-confirmation" class="hidden max-w-2xl mx-auto">
            <div class="bg-white rounded-3xl p-6 sm:p-10 shadow-lg border border-gray-100 space-y-6">
                <div class="text-center space-y-2 pb-4 border-b border-gray-100">
                    <div class="w-16 h-16 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center text-3xl mx-auto mb-3">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-emerald-600">Order Placed Successfully!</h2>
                    <p class="text-xs text-gray-500">Thank you for your order with Collection Trend.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 bg-gray-50 p-5 rounded-2xl border border-gray-100 text-sm">
                    <div>
                        <p class="text-xs text-gray-400 font-bold uppercase">Order ID</p>
                        <p id="confOrderId" class="font-black text-gray-900 text-base mt-0.5">ORD-0001</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400 font-bold uppercase">Order Status</p>
                        <span id="confOrderStatus" class="inline-block mt-1 px-3 py-0.5 rounded-full text-xs font-extrabold bg-amber-100 text-amber-700">
                            Pending
                        </span>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400 font-bold uppercase">Customer Name</p>
                        <p id="confCustomerName" class="font-bold text-gray-900 mt-0.5">-</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400 font-bold uppercase">Order Date</p>
                        <p id="confOrderDate" class="font-bold text-gray-900 mt-0.5">-</p>
                    </div>
                    <div class="sm:col-span-2">
                        <p class="text-xs text-gray-400 font-bold uppercase">Delivery Details</p>
                        <p id="confDeliveryDetails" class="text-xs text-gray-700 font-medium mt-0.5">-</p>
                    </div>
                </div>

                <div class="space-y-3">
                    <h3 class="text-xs font-extrabold uppercase tracking-wider text-gray-500">Ordered Products</h3>
                    <div id="confOrderedProducts" class="divide-y divide-gray-100 border border-gray-100 rounded-2xl px-4"></div>
                </div>

                <div class="flex items-center justify-between bg-sky-50 px-5 py-4 rounded-2xl border border-sky-100">
                    <span class="font-extrabold text-sm text-gray-900 uppercase">Total Amount</span>
                    <span id="confTotalAmount" class="font-black text-2xl text-brand-blue">$0.00</span>
                </div>

                <div class="pt-2 flex flex-wrap gap-3 justify-center">
                    <button type="button" onclick="switchOrderTab('history')" class="px-6 py-3 bg-amber-100 hover:bg-amber-200 text-amber-900 font-extrabold text-xs uppercase tracking-wider rounded-full transition">
                        View Order History
                    </button>
                    <button type="button" onclick="showHomeView(event)" class="px-7 py-3 bg-brand-blue hover:bg-sky-600 text-white font-extrabold text-xs uppercase tracking-wider rounded-full shadow transition">
                        Continue Shopping on Home
                    </button>
                </div>
            </div>
        </section>

        <!-- SUB-VIEW 4: ORDER HISTORY -->
        <section id="subview-history" class="hidden space-y-6">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h2 class="text-3xl font-serif italic font-extrabold text-gray-900">Order History</h2>
                    <p class="text-xs text-gray-500 mt-1">Only orders belonging to your signed-in account are shown here.</p>
                </div>
                <button type="button" onclick="clearOrderHistory()" class="px-4 py-2 rounded-xl bg-red-50 text-brand-red hover:bg-brand-red hover:text-white transition text-xs font-bold">
                    <i class="fa-solid fa-trash mr-1"></i> Clear History
                </button>
            </div>

            <div id="orderHistoryList" class="space-y-4"></div>
        </section>
    </div>

    <!-- 7. Footer -->
    <footer class="bg-gradient-to-b from-purple-800 to-indigo-900 text-white mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-14 pb-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 pb-10 border-b border-white/20">
                <div class="space-y-4">
                    <div class="text-2xl font-serif italic font-extrabold flex items-center gap-2">
                        <span>Lunara</span>
                    </div>
                    <p class="text-xs text-indigo-200">Latest Fashion for your vibe.</p>
                    <div class="flex space-x-3 text-lg">
                        <a href="#" class="w-8 h-8 rounded-full bg-white/10 hover:bg-white hover:text-indigo-900 flex items-center justify-center transition"><i class="fa-brands fa-instagram"></i></a>
                        <a href="#" class="w-8 h-8 rounded-full bg-white/10 hover:bg-white hover:text-indigo-900 flex items-center justify-center transition"><i class="fa-brands fa-facebook-f"></i></a>
                        <a href="#" class="w-8 h-8 rounded-full bg-white/10 hover:bg-white hover:text-indigo-900 flex items-center justify-center transition"><i class="fa-brands fa-pinterest"></i></a>
                        <a href="#" class="w-8 h-8 rounded-full bg-white/10 hover:bg-white hover:text-indigo-900 flex items-center justify-center transition"><i class="fa-brands fa-tiktok"></i></a>
                        <a href="#" class="w-8 h-8 rounded-full bg-white/10 hover:bg-white hover:text-indigo-900 flex items-center justify-center transition"><i class="fa-brands fa-youtube"></i></a>
                    </div>
                </div>

                <div>
                    <h4 class="font-bold text-sm uppercase tracking-wider mb-4 text-indigo-200">Quick Links</h4>
                    <ul class="space-y-2 text-xs">
                        <li><a href="#" onclick="showHomeView(event)" class="hover:underline">Home</a></li>
                        <li><a href="{{ route('shop') }}" class="hover:underline">Shop</a></li>
                        <li><a href="{{ route('about') }}" class="hover:underline">About</a></li>
                        <li><a href="{{ route('contact') }}" class="hover:underline">Contact</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-bold text-sm uppercase tracking-wider mb-4 text-indigo-200">Categories</h4>
                    <ul class="space-y-2 text-xs">
                        <li><a href="{{ route('shop') }}?category=fashion" class="hover:underline">Fashion</a></li>
                        <li><a href="{{ route('shop') }}?category=dresses" class="hover:underline">Dresses</a></li>
                        <li><a href="{{ route('shop') }}?category=hats" class="hover:underline">Hats</a></li>
                        <li><a href="{{ route('shop') }}?category=t-shirts" class="hover:underline">T-shirts</a></li>
                        <li><a href="{{ route('shop') }}?category=shorts" class="hover:underline">Shorts</a></li>
                        <li><a href="{{ route('shop') }}?category=accessories" class="hover:underline">Accessories</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-bold text-sm uppercase tracking-wider mb-2 text-indigo-200">Subscribe to our newsletter</h4>
                    <p class="text-xs text-indigo-200 mb-4">Get the latest updates, offers and style tips.</p>
                    <form id="newsletterForm" class="flex items-center bg-white/10 p-1 rounded-full border border-white/20">
                        <input type="email" id="newsletterEmail" required placeholder="Your email address" class="w-full bg-transparent text-white placeholder-indigo-300 text-xs px-4 py-2 outline-none">
                        <button type="submit" class="bg-pink-500 hover:bg-pink-600 text-white px-5 py-2 rounded-full text-xs font-bold transition">&rarr;</button>
                    </form>
                    <p id="subscribeMsg" class="hidden text-xs text-yellow-300 mt-2 font-bold">Thank you for subscribing!</p>
                </div>
            </div>

            <div class="pt-6 flex flex-col sm:flex-row items-center justify-between text-xs text-indigo-300">
                <p>&copy; 2026 Lunara. All rights reserved.</p>
                <div class="flex space-x-6 mt-4 sm:mt-0">
                    <a href="#" class="hover:underline">Privacy Policy</a>
                    <a href="#" class="hover:underline">Terms & Conditions</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- WISHLIST DRAWER -->
    <div id="wishlistDrawer" class="fixed inset-0 z-50 hidden">
        <div onclick="closeDrawers()" class="fixed inset-0 bg-black/50 backdrop-blur-xs"></div>
        <aside class="fixed right-0 top-0 h-full w-full max-w-md bg-white shadow-2xl z-10 flex flex-col">
            <div class="p-5 border-b border-gray-100 flex items-center justify-between">
                <h3 class="font-extrabold text-lg text-gray-900 flex items-center gap-2">
                    <i class="fa-solid fa-heart text-brand-red"></i>
                    <span>My Favorites</span>
                </h3>
                <button type="button" onclick="closeDrawers()" class="w-8 h-8 rounded-full bg-gray-100 hover:bg-gray-200 flex items-center justify-center text-gray-600">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <div id="wishlistItemsContainer" class="flex-1 overflow-y-auto p-5 space-y-4"></div>
        </aside>
    </div>

    <!-- Notification Toast Box -->
    <div id="toast" class="fixed bottom-5 right-5 bg-gray-900 text-white px-5 py-3 rounded-xl shadow-2xl z-50 hidden flex items-center gap-3 border border-gray-700">
        <i class="fa-solid fa-circle-check text-emerald-400 text-lg"></i>
        <span id="toastMsg" class="text-xs font-bold">Action completed successfully!</span>
    </div>

    <script>
        const SHOP_BASE_URL = "{{ route('shop') }}";
        const SIGNUP_URL = "{{ route('signup') }}";
        const IS_LOGGED_IN = {{ $isAuthenticated ? 'true' : 'false' }};

        const CURRENT_USER_EMAIL = @json(strtolower(trim(session('user_email') ?? ($currentUser->email ?? ''))));
        const CURRENT_USER_ID = @json((string) (session('user_id') ?? ($currentUser->id ?? '')));
        const USER_ACCOUNT_KEY = CURRENT_USER_EMAIL
            ? `email_${encodeURIComponent(CURRENT_USER_EMAIL)}`
            : (CURRENT_USER_ID ? `id_${encodeURIComponent(CURRENT_USER_ID)}` : null);

        const ORDER_HISTORY_STORAGE_KEY = USER_ACCOUNT_KEY ? `ct_order_history_${USER_ACCOUNT_KEY}` : null;
        const ORDER_SEQ_STORAGE_KEY = USER_ACCOUNT_KEY ? `ct_order_seq_${USER_ACCOUNT_KEY}` : null;

        function requireAuthForOrder() {
            if (!IS_LOGGED_IN) {
                showToast('សូម Sign Up ជាមុនសិន ទើបអាចទិញផលិតផលបាន!');
                setTimeout(() => {
                    window.location.href = SIGNUP_URL;
                }, 700);
                return false;
            }
            return true;
        }

        function loadAccountOrders() {
            if (!IS_LOGGED_IN || !ORDER_HISTORY_STORAGE_KEY) {
                return [];
            }
            try {
                const parsed = JSON.parse(localStorage.getItem(ORDER_HISTORY_STORAGE_KEY) || '[]');
                return Array.isArray(parsed) ? parsed : [];
            } catch (e) {
                return [];
            }
        }

        const PRODUCTS = [
            {
                id: 1,
                name: "Floral Maxi Dress",
                category: "fashion",
                categories: ["fashion", "dresses"],
                price: 39.99,
                oldPrice: 49.99,
                badge: "-20%",
                rating: 4.5,
                reviews: 124,
                image: "https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=400&q=80",
                colors: [
                    { name: "Purple", hex: "#C084FC", ring: "ring-purple-400" },
                    { name: "Pink", hex: "#F9A8D4", ring: "ring-pink-300" },
                    { name: "Neutral", hex: "#D4D4D4", ring: "ring-neutral-300" }
                ]
            },
            {
                id: 2,
                name: "Basic White Top",
                category: "fashion",
                categories: ["fashion", "t-shirts"],
                price: 22.99,
                oldPrice: null,
                badge: null,
                rating: 4,
                reviews: 96,
                image: "https://images.unsplash.com/photo-1596755094514-f87e34085b2c?auto=format&fit=crop&w=400&q=80",
                colors: [
                    { name: "White", hex: "#FFFFFF", ring: "ring-gray-300", border: "border border-gray-300" },
                    { name: "Navy", hex: "#1E3A8A", ring: "ring-blue-900" },
                    { name: "Plum", hex: "#581C87", ring: "ring-purple-900" }
                ]
            },
            {
                id: 3,
                name: "Tailored Blazer",
                category: "fashion",
                categories: ["fashion"],
                price: 79.99,
                oldPrice: null,
                badge: null,
                rating: 4.5,
                reviews: 76,
                image: "https://images.unsplash.com/photo-1509631179647-0177331693ae?auto=format&fit=crop&w=400&q=80",
                colors: [
                    { name: "Black", hex: "#171717", ring: "ring-neutral-900" },
                    { name: "Stone", hex: "#A8A29E", ring: "ring-stone-400" },
                    { name: "Amber", hex: "#B45309", ring: "ring-amber-700" }
                ]
            },
            {
                id: 4,
                name: "Wide Leg Pants",
                category: "fashion",
                categories: ["fashion", "shorts"],
                price: 44.99,
                oldPrice: null,
                badge: null,
                rating: 4,
                reviews: 62,
                image: "https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=400&q=80",
                colors: [
                    { name: "Emerald", hex: "#064E3B", ring: "ring-emerald-900" },
                    { name: "Charcoal", hex: "#44403C", ring: "ring-stone-700" },
                    { name: "Lavender", hex: "#C084FC", ring: "ring-purple-400" }
                ]
            }
        ];

        // Persistent State
        let wishlist = JSON.parse(localStorage.getItem('ct_wishlist') || '[]');
        let cart = JSON.parse(localStorage.getItem('ct_cart') || '[]');
        let userRatings = JSON.parse(localStorage.getItem('ct_ratings') || '{}');
        let selectedColors = JSON.parse(localStorage.getItem('ct_colors') || '{}');
        let orderHistory = loadAccountOrders();
        let activeCategoryFilter = null;

        function saveState() {
            localStorage.setItem('ct_wishlist', JSON.stringify(wishlist));
            localStorage.setItem('ct_cart', JSON.stringify(cart));
            localStorage.setItem('ct_ratings', JSON.stringify(userRatings));
            localStorage.setItem('ct_colors', JSON.stringify(selectedColors));

            if (IS_LOGGED_IN && ORDER_HISTORY_STORAGE_KEY) {
                localStorage.setItem(ORDER_HISTORY_STORAGE_KEY, JSON.stringify(orderHistory));
            }
        }

        function showToast(message) {
            const toast = document.getElementById('toast');
            document.getElementById('toastMsg').textContent = message;
            toast.classList.remove('hidden');
            clearTimeout(window.__toastTimer);
            window.__toastTimer = setTimeout(() => toast.classList.add('hidden'), 3000);
        }

        function updateCounts() {
            document.getElementById('wishlistCount').textContent = wishlist.length;
            const totalQty = cart.reduce((sum, item) => sum + item.qty, 0);
            document.getElementById('cartCount').textContent = totalQty;

            const mobileCart = document.getElementById('mobileCartCount');
            if (mobileCart) mobileCart.textContent = totalQty;

            const histCount = IS_LOGGED_IN ? orderHistory.length : 0;
            ['orderHistoryCount', 'homeHistoryCount', 'mobileHistoryCount'].forEach(id => {
                const el = document.getElementById(id);
                if (el) el.textContent = histCount;
            });
        }

        // View & Tab Navigation
        function showHomeView(e, anchor = null) {
            if (e) e.preventDefault();
            document.getElementById('orderFlowView').classList.add('hidden');
            document.getElementById('homeView').classList.remove('hidden');
            if (anchor) {
                const target = document.querySelector(anchor);
                if (target) target.scrollIntoView({ behavior: 'smooth' });
            } else {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }
        }

        function openCartSection() {
            document.getElementById('homeView').classList.add('hidden');
            document.getElementById('orderFlowView').classList.remove('hidden');
            switchOrderTab('cart');
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function openOrderHistory() {
            if (!requireAuthForOrder()) {
                return;
            }
            document.getElementById('homeView').classList.add('hidden');
            document.getElementById('orderFlowView').classList.remove('hidden');
            switchOrderTab('history');
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function switchOrderTab(tab) {
            if ((tab === 'checkout' || tab === 'history' || tab === 'confirmation') && !requireAuthForOrder()) {
                return;
            }

            ['cart', 'checkout', 'confirmation', 'history'].forEach(t => {
                document.getElementById(`subview-${t}`).classList.add('hidden');
                const tabEl = document.getElementById(`tab-${t}`);
                if (tabEl && t !== 'history') {
                    tabEl.classList.remove('bg-brand-blue', 'text-white');
                    tabEl.classList.add('bg-gray-100', 'text-gray-600');
                }
            });

            document.getElementById(`subview-${tab}`).classList.remove('hidden');
            const activeTab = document.getElementById(`tab-${tab}`);
            if (activeTab && tab !== 'history') {
                activeTab.classList.remove('bg-gray-100', 'text-gray-600');
                activeTab.classList.add('bg-brand-blue', 'text-white');
            }

            if (tab === 'cart') renderCartPage();
            if (tab === 'checkout') renderCheckoutSummary();
            if (tab === 'history') renderOrderHistory();
        }

        function buildShopUrl(paramsObj) {
            const url = new URL(SHOP_BASE_URL, window.location.origin);
            Object.entries(paramsObj).forEach(([k, v]) => {
                if (v) url.searchParams.set(k, v);
            });
            return url.toString();
        }

        document.querySelectorAll('[data-category-link]').forEach(link => {
            link.href = buildShopUrl({ category: link.getAttribute('data-category-link') });
        });

        function renderStars(productId, currentRating) {
            let html = '';
            for (let star = 1; star <= 5; star++) {
                const isFull = currentRating >= star;
                const isHalf = !isFull && currentRating >= star - 0.5;
                const iconClass = isFull
                    ? 'fa-solid fa-star text-amber-400'
                    : (isHalf ? 'fa-solid fa-star-half-stroke text-amber-400' : 'fa-regular fa-star text-amber-400');

                html += `
                    <button type="button"
                        onclick="setRating(${productId}, ${star})"
                        class="hover:scale-125 transition-transform focus:outline-none"
                        title="Rate ${star} out of 5 stars">
                        <i class="${iconClass}"></i>
                    </button>
                `;
            }
            return html;
        }

        function setRating(productId, stars) {
            userRatings[productId] = stars;
            saveState();
            renderProducts();
            const product = PRODUCTS.find(p => p.id === productId);
            showToast(`Rated "${product.name}" ${stars}/5 stars!`);
        }

        function selectColor(productId, colorName) {
            selectedColors[productId] = colorName;
            saveState();
            renderProducts();
            const product = PRODUCTS.find(p => p.id === productId);
            showToast(`${product.name}: Selected ${colorName}`);
        }

        function toggleWishlist(productId) {
            const idx = wishlist.indexOf(productId);
            const product = PRODUCTS.find(p => p.id === productId);
            if (idx > -1) {
                wishlist.splice(idx, 1);
                showToast(`Removed "${product.name}" from Favorites`);
            } else {
                wishlist.push(productId);
                showToast(`Added "${product.name}" to Favorites`);
            }
            saveState();
            updateCounts();
            renderProducts();
            renderWishlistDrawer();
        }

        function addToCart(productId) {
            const product = PRODUCTS.find(p => p.id === productId);
            if (!product) return;
            const color = selectedColors[productId] || (product.colors[0]?.name ?? 'Default');
            const existing = cart.find(item => item.id === productId && item.color === color);

            if (existing) {
                existing.qty += 1;
            } else {
                cart.push({
                    id: product.id,
                    name: product.name,
                    price: product.price,
                    image: product.image,
                    color,
                    qty: 1
                });
            }
            saveState();
            updateCounts();
            showToast(`Added "${product.name}" (${color}) to Cart`);
        }

        function renderProducts() {
            const grid = document.getElementById('productsGrid');
            const list = activeCategoryFilter
                ? PRODUCTS.filter(p => p.category === activeCategoryFilter || p.categories.includes(activeCategoryFilter))
                : PRODUCTS;

            grid.innerHTML = list.map(product => {
                const isFav = wishlist.includes(product.id);
                const activeColor = selectedColors[product.id] || product.colors[0].name;
                const ratingVal = userRatings[product.id] ?? product.rating;
                const reviewCount = product.reviews + (userRatings[product.id] ? 1 : 0);

                const swatchesHtml = product.colors.map(c => {
                    const isSelected = c.name === activeColor;
                    const ringCls = isSelected ? `ring-2 ring-offset-1 ${c.ring}` : 'opacity-80 hover:opacity-100';
                    const borderCls = c.border || '';
                    return `
                        <button type="button"
                            onclick="selectColor(${product.id}, '${c.name}')"
                            style="background-color: ${c.hex}"
                            class="w-4 h-4 rounded-full cursor-pointer transition ${ringCls} ${borderCls}"
                            title="Color: ${c.name}">
                        </button>
                    `;
                }).join('');

                return `
                    <div class="bg-white rounded-3xl p-4 shadow-sm border border-gray-100 flex flex-col justify-between group hover:shadow-md transition">
                        <div class="relative overflow-hidden rounded-2xl bg-gray-100 mb-4 h-72">
                            ${product.badge ? `<span class="absolute top-3 left-3 bg-pink-500 text-white text-[10px] font-black uppercase px-2.5 py-1 rounded-full z-10">${product.badge}</span>` : ''}
                            <button type="button"
                                onclick="toggleWishlist(${product.id})"
                                class="absolute top-3 right-3 w-8 h-8 bg-white/90 hover:bg-white rounded-full flex items-center justify-center ${isFav ? 'text-brand-red' : 'text-gray-600 hover:text-brand-red'} shadow transition z-10"
                                aria-label="Toggle Favorite">
                                <i class="${isFav ? 'fa-solid' : 'fa-regular'} fa-heart"></i>
                            </button>
                            <img src="${product.image}" alt="${product.name}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        </div>

                        <div>
                            <div class="flex items-center justify-between gap-2 mb-1">
                                <h3 class="font-bold text-sm text-gray-800 truncate">${product.name}</h3>
                                <span class="text-[10px] font-bold uppercase px-2 py-0.5 rounded bg-sky-50 text-brand-blue shrink-0">${product.category}</span>
                            </div>

                            <div class="flex items-center gap-2 mb-2">
                                <span class="font-black text-brand-blue text-base">$${product.price.toFixed(2)}</span>
                                ${product.oldPrice ? `<span class="text-xs text-gray-400 line-through">$${product.oldPrice.toFixed(2)}</span>` : ''}
                            </div>

                            <div class="flex items-center text-xs gap-0.5 mb-3">
                                ${renderStars(product.id, ratingVal)}
                                <span class="text-gray-600 font-bold ml-1.5">(${reviewCount})</span>
                            </div>

                            <div class="flex items-center justify-between gap-2 pt-1">
                                <div class="flex items-center gap-2">
                                    ${swatchesHtml}
                                    <span class="text-[11px] font-semibold text-gray-500">${activeColor}</span>
                                </div>
                                <button type="button"
                                    onclick="addToCart(${product.id})"
                                    class="text-xs font-bold bg-gray-900 hover:bg-brand-blue text-white px-3 py-1.5 rounded-xl transition flex items-center gap-1.5">
                                    <i class="fa-solid fa-cart-plus text-[11px]"></i>
                                    <span>Add to Cart</span>
                                </button>
                            </div>
                        </div>
                    </div>
                `;
            }).join('');
        }

        function renderCartPage() {
            const listEl = document.getElementById('cartPageList');
            const subtotalEl = document.getElementById('cartPageSubtotal');
            const grandTotalEl = document.getElementById('cartPageGrandTotal');
            const proceedBtn = document.getElementById('proceedToCheckoutBtn');

            if (!cart.length) {
                listEl.innerHTML = `
                    <div class="text-center py-12 space-y-3">
                        <i class="fa-solid fa-bag-shopping text-4xl text-gray-300"></i>
                        <p class="text-sm font-bold text-gray-500">Your Shopping Cart is empty.</p>
                        <button type="button" onclick="showHomeView(event)" class="px-5 py-2.5 bg-brand-blue text-white text-xs font-bold rounded-full">
                            Back to Home & Add Items
                        </button>
                    </div>
                `;
                subtotalEl.textContent = '$0.00';
                grandTotalEl.textContent = '$0.00';
                proceedBtn.disabled = true;
                proceedBtn.classList.add('opacity-50', 'cursor-not-allowed');
                return;
            }

            proceedBtn.disabled = false;
            proceedBtn.classList.remove('opacity-50', 'cursor-not-allowed');

            let subtotal = 0;
            listEl.innerHTML = cart.map((item, idx) => {
                const lineTotal = item.price * item.qty;
                subtotal += lineTotal;
                return `
                    <div class="py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="flex items-center gap-4">
                            <img src="${item.image}" alt="${item.name}" class="w-20 h-20 rounded-2xl object-cover border border-gray-100">
                            <div>
                                <h4 class="font-bold text-sm sm:text-base text-gray-900">${item.name}</h4>
                                <p class="text-xs text-gray-500">Color: <span class="font-semibold text-gray-700">${item.color}</span> &bull; Unit: $${item.price.toFixed(2)}</p>
                                <p class="text-sm font-black text-brand-blue mt-1">$${lineTotal.toFixed(2)}</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-3 self-end sm:self-center">
                            <div class="flex items-center border border-gray-200 rounded-xl overflow-hidden">
                                <button type="button" onclick="updateCartQty(${idx}, -1)" class="px-3 py-1.5 bg-gray-50 hover:bg-gray-100 font-bold text-sm">-</button>
                                <span class="px-3.5 py-1.5 text-sm font-extrabold">${item.qty}</span>
                                <button type="button" onclick="updateCartQty(${idx}, 1)" class="px-3 py-1.5 bg-gray-50 hover:bg-gray-100 font-bold text-sm">+</button>
                            </div>

                            <button type="button" onclick="removeCartItem(${idx})" title="Remove Item"
                                class="w-9 h-9 rounded-xl bg-red-50 text-brand-red hover:bg-brand-red hover:text-white transition flex items-center justify-center">
                                <i class="fa-solid fa-trash text-xs"></i>
                            </button>
                        </div>
                    </div>
                `;
            }).join('');

            subtotalEl.textContent = `$${subtotal.toFixed(2)}`;
            grandTotalEl.textContent = `$${subtotal.toFixed(2)}`;
        }

        function updateCartQty(idx, delta) {
            if (!cart[idx]) return;
            cart[idx].qty += delta;
            if (cart[idx].qty <= 0) cart.splice(idx, 1);
            saveState();
            updateCounts();
            renderCartPage();
        }

        function removeCartItem(idx) {
            cart.splice(idx, 1);
            saveState();
            updateCounts();
            renderCartPage();
            showToast('Removed item from cart.');
        }

        function proceedToCheckout() {
            if (!requireAuthForOrder()) {
                return;
            }
            if (!cart.length) {
                showToast('Please add items to your cart first.');
                return;
            }
            switchOrderTab('checkout');
        }

        function getSelectedShipping() {
            const checked = document.querySelector('input[name="shipping_method"]:checked');
            return {
                fee: checked ? parseFloat(checked.value) : 0,
                label: checked ? checked.getAttribute('data-label') : 'Standard Shipping'
            };
        }

        function renderCheckoutSummary() {
            const container = document.getElementById('checkoutOrderItems');
            const subtotalEl = document.getElementById('checkoutSubtotal');
            const shippingEl = document.getElementById('checkoutShipping');
            const grandTotalEl = document.getElementById('checkoutGrandTotal');

            let subtotal = 0;
            container.innerHTML = cart.map(item => {
                const lineTotal = item.price * item.qty;
                subtotal += lineTotal;
                return `
                    <div class="flex items-center justify-between gap-3 text-sm bg-gray-50 p-3 rounded-xl">
                        <div class="flex items-center gap-3 min-w-0">
                            <img src="${item.image}" alt="${item.name}" class="w-12 h-12 rounded-lg object-cover">
                            <div class="truncate">
                                <p class="font-bold text-gray-900 truncate">${item.name}</p>
                                <p class="text-xs text-gray-500">${item.color} &bull; Qty: ${item.qty}</p>
                            </div>
                        </div>
                        <span class="font-extrabold text-gray-900 shrink-0">$${lineTotal.toFixed(2)}</span>
                    </div>
                `;
            }).join('');

            const shipping = getSelectedShipping();
            const grandTotal = subtotal + shipping.fee;

            subtotalEl.textContent = `$${subtotal.toFixed(2)}`;
            shippingEl.textContent = shipping.fee === 0 ? 'Free ($0.00)' : `$${shipping.fee.toFixed(2)}`;
            grandTotalEl.textContent = `$${grandTotal.toFixed(2)}`;
        }

        function populateConfirmationReceipt(order) {
            document.getElementById('confOrderId').textContent = order.orderId;
            document.getElementById('confCustomerName').textContent = order.customerName;
            document.getElementById('confOrderDate').textContent = order.orderDate;
            document.getElementById('confOrderStatus').textContent = order.status;
            document.getElementById('confDeliveryDetails').textContent = `${order.phone} | ${order.email} | ${order.address} (${order.shippingLabel})`;
            document.getElementById('confTotalAmount').textContent = `$${Number(order.totalAmount).toFixed(2)}`;

            document.getElementById('confOrderedProducts').innerHTML = order.items.map(item => `
                <div class="py-3 flex items-center justify-between text-sm">
                    <div>
                        <p class="font-bold text-gray-900">${item.name} <span class="text-xs text-gray-400">(${item.color})</span></p>
                        <p class="text-xs text-gray-500">Qty: ${item.qty} &times; $${Number(item.price).toFixed(2)}</p>
                    </div>
                    <span class="font-extrabold text-gray-900">$${(item.price * item.qty).toFixed(2)}</span>
                </div>
            `).join('') + `
                <div class="py-3 flex items-center justify-between text-xs text-gray-600">
                    <span>Shipping (${order.shippingLabel})</span>
                    <span class="font-bold text-gray-900">${order.shippingFee === 0 ? 'Free' : '$' + Number(order.shippingFee).toFixed(2)}</span>
                </div>
            `;
        }

        document.getElementById('checkoutForm').addEventListener('submit', function(e) {
            e.preventDefault();

            if (!requireAuthForOrder()) {
                return;
            }

            if (!cart.length) {
                showToast('Your cart is empty!');
                switchOrderTab('cart');
                return;
            }

            const firstName = document.getElementById('firstName').value.trim();
            const lastName = document.getElementById('lastName').value.trim();
            const email = document.getElementById('email').value.trim();
            const phone = document.getElementById('phone').value.trim();
            const address = document.getElementById('address').value.trim();

            const validations = [
                { id: 'firstName', ok: firstName.length > 0 },
                { id: 'lastName', ok: lastName.length > 0 },
                { id: 'email', ok: /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email) },
                { id: 'phone', ok: phone.length >= 6 },
                { id: 'address', ok: address.length > 0 },
            ];

            let valid = true;
            validations.forEach(v => {
                const el = document.getElementById(v.id);
                const err = document.getElementById(`err-${v.id}`);
                if (!v.ok) {
                    valid = false;
                    el.classList.add('border-brand-red', 'bg-red-50/40');
                    err.classList.remove('hidden');
                } else {
                    el.classList.remove('border-brand-red', 'bg-red-50/40');
                    err.classList.add('hidden');
                }
            });

            if (!valid) {
                showToast('Please complete all required fields.');
                return;
            }

            const seqKey = ORDER_SEQ_STORAGE_KEY || 'ct_order_seq_guest';
            const seq = parseInt(localStorage.getItem(seqKey) || '0', 10) + 1;
            localStorage.setItem(seqKey, String(seq));
            const orderId = `ORD-${String(seq).padStart(4, '0')}`;

            const shipping = getSelectedShipping();
            const subtotal = cart.reduce((sum, item) => sum + item.price * item.qty, 0);
            const totalAmount = subtotal + shipping.fee;

            const orderDate = new Date().toLocaleDateString('en-US', {
                year: 'numeric',
                month: 'long',
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            });

            const newOrder = {
                orderId,
                ownerEmail: CURRENT_USER_EMAIL || email.toLowerCase(),
                ownerId: CURRENT_USER_ID || null,
                customerName: `${firstName} ${lastName}`,
                email,
                phone,
                address,
                shippingLabel: shipping.label,
                shippingFee: shipping.fee,
                totalAmount,
                orderDate,
                status: 'Pending',
                items: cart.map(item => ({ ...item }))
            };

            orderHistory.unshift(newOrder);
            cart = [];
            saveState();
            updateCounts();
            this.reset();

            populateConfirmationReceipt(newOrder);
            switchOrderTab('confirmation');
            showToast(`Order ${orderId} placed successfully!`);
        });

        function renderOrderHistory() {
            const container = document.getElementById('orderHistoryList');
            if (!container) return;

            if (!IS_LOGGED_IN) {
                container.innerHTML = `
                    <div class="bg-white rounded-3xl p-12 text-center border border-gray-100 space-y-3">
                        <i class="fa-solid fa-lock text-4xl text-gray-300"></i>
                        <p class="text-sm font-bold text-gray-500">Please sign in to view your own purchase history.</p>
                        <a href="${SIGNUP_URL}" class="inline-block px-5 py-2.5 bg-brand-blue text-white text-xs font-bold rounded-full">
                            Sign Up / Sign In
                        </a>
                    </div>
                `;
                return;
            }

            const ownedOrders = orderHistory.filter(ord => {
                if (CURRENT_USER_EMAIL && ord.ownerEmail) {
                    return ord.ownerEmail.toLowerCase() === CURRENT_USER_EMAIL;
                }
                if (CURRENT_USER_ID && ord.ownerId) {
                    return String(ord.ownerId) === String(CURRENT_USER_ID);
                }
                return true;
            });

            if (!ownedOrders.length) {
                container.innerHTML = `
                    <div class="bg-white rounded-3xl p-12 text-center border border-gray-100 space-y-3">
                        <i class="fa-solid fa-receipt text-4xl text-gray-300"></i>
                        <p class="text-sm font-bold text-gray-500">No purchase history yet for this account.</p>
                        <button type="button" onclick="showHomeView(event)" class="px-5 py-2.5 bg-brand-blue text-white text-xs font-bold rounded-full">
                            Shop Now
                        </button>
                    </div>
                `;
                return;
            }

            container.innerHTML = ownedOrders.map((ord, idx) => `
                <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100 space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-gray-100 pb-3">
                        <div>
                            <span class="text-xs font-bold text-gray-400 uppercase">Order ID:</span>
                            <span class="text-base font-black text-gray-900 ml-1">${ord.orderId}</span>
                            <span class="ml-3 px-3 py-0.5 rounded-full text-xs font-extrabold bg-amber-100 text-amber-700">${ord.status}</span>
                        </div>
                        <div class="text-xs text-gray-500 font-semibold">
                            <i class="fa-regular fa-calendar mr-1"></i> ${ord.orderDate}
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-4 text-sm">
                        <div>
                            <p class="text-xs text-gray-400 font-bold uppercase">Customer</p>
                            <p class="font-bold text-gray-900">${ord.customerName} <span class="text-xs font-normal text-gray-500">(${ord.phone})</span></p>
                            <p class="text-xs text-gray-500 mt-0.5">${ord.address}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-xs text-gray-400 font-bold uppercase">Total Amount</p>
                            <p class="text-xl font-black text-brand-blue">$${Number(ord.totalAmount).toFixed(2)}</p>
                        </div>
                    </div>

                    <div class="bg-gray-50 rounded-2xl p-3.5 space-y-1.5 text-xs">
                        ${ord.items.map(item => `
                            <div class="flex justify-between text-gray-700">
                                <span><strong>${item.name}</strong> (${item.color}) &times; ${item.qty}</span>
                                <span class="font-bold">$${(item.price * item.qty).toFixed(2)}</span>
                            </div>
                        `).join('')}
                    </div>

                    <div class="flex justify-end">
                        <button type="button" onclick="viewPastOrderReceipt(${idx})" class="text-xs font-extrabold text-brand-blue hover:underline">
                            View Order Confirmation &rarr;
                        </button>
                    </div>
                </div>
            `).join('');
        }

        function viewPastOrderReceipt(index) {
            if (!requireAuthForOrder()) return;
            const ord = orderHistory[index];
            if (!ord) return;
            populateConfirmationReceipt(ord);
            switchOrderTab('confirmation');
        }

        function clearOrderHistory() {
            if (!requireAuthForOrder()) return;
            orderHistory = [];
            if (ORDER_HISTORY_STORAGE_KEY) {
                localStorage.removeItem(ORDER_HISTORY_STORAGE_KEY);
            }
            saveState();
            updateCounts();
            renderOrderHistory();
            showToast('Your account order history cleared.');
        }

        // Navbar & Search & Hero & Newsletter
        document.getElementById('mobileMenuBtn').addEventListener('click', () => {
            document.getElementById('mobileMenu').classList.toggle('hidden');
        });

        const searchToggle = document.getElementById('searchToggle');
        const searchBar = document.getElementById('searchBar');
        const searchInput = document.getElementById('searchInput');
        const clearSearchBtn = document.getElementById('clearSearchBtn');
        const searchResultsBox = document.getElementById('searchResultsBox');
        const searchResultsList = document.getElementById('searchResultsList');
        const searchShopAllLink = document.getElementById('searchShopAllLink');

        searchToggle.addEventListener('click', () => {
            searchBar.classList.toggle('hidden');
            if (!searchBar.classList.contains('hidden')) setTimeout(() => searchInput.focus(), 50);
        });

        searchInput.addEventListener('input', () => {
            const q = searchInput.value.trim().toLowerCase();
            clearSearchBtn.classList.toggle('hidden', q.length === 0);
            searchShopAllLink.href = buildShopUrl({ search: q });

            if (!q) {
                searchResultsBox.classList.add('hidden');
                return;
            }

            const matches = PRODUCTS.filter(p =>
                p.name.toLowerCase().includes(q) ||
                p.category.toLowerCase().includes(q) ||
                p.categories.some(c => c.toLowerCase().includes(q))
            );

            searchResultsBox.classList.remove('hidden');
            if (!matches.length) {
                searchResultsList.innerHTML = `<p class="py-4 text-center text-xs text-gray-500">No items found for "<strong>${q}</strong>".</p>`;
                return;
            }

            searchResultsList.innerHTML = matches.map(item => `
                <div class="py-2.5 px-2 flex items-center justify-between gap-3 hover:bg-gray-50 rounded-xl transition">
                    <div class="flex items-center gap-3 min-w-0">
                        <img src="${item.image}" alt="${item.name}" class="w-11 h-11 rounded-lg object-cover shrink-0">
                        <div class="truncate">
                            <p class="text-xs font-bold text-gray-900 truncate">${item.name}</p>
                            <p class="text-[11px] text-gray-500 capitalize">${item.category} &bull; <span class="text-brand-blue font-bold">$${item.price.toFixed(2)}</span></p>
                        </div>
                    </div>
                    <button type="button" onclick="addToCart(${item.id})" class="shrink-0 text-[11px] font-bold bg-brand-blue text-white px-3 py-1.5 rounded-full hover:bg-sky-600 transition">
                        Add to Cart
                    </button>
                </div>
            `).join('');
        });

        clearSearchBtn.addEventListener('click', () => {
            searchInput.value = '';
            clearSearchBtn.classList.add('hidden');
            searchResultsBox.classList.add('hidden');
            searchShopAllLink.href = SHOP_BASE_URL;
        });

        const wishlistDrawer = document.getElementById('wishlistDrawer');
        document.getElementById('wishlistBtn').addEventListener('click', () => {
            renderWishlistDrawer();
            wishlistDrawer.classList.remove('hidden');
        });

        function closeDrawers() {
            wishlistDrawer.classList.add('hidden');
        }

        function renderWishlistDrawer() {
            const container = document.getElementById('wishlistItemsContainer');
            const favProducts = PRODUCTS.filter(p => wishlist.includes(p.id));
            if (!favProducts.length) {
                container.innerHTML = `<div class="text-center py-12 text-gray-400 text-sm">No favorite items yet.</div>`;
                return;
            }
            container.innerHTML = favProducts.map(item => `
                <div class="flex items-center gap-3 bg-gray-50 p-3 rounded-2xl border border-gray-100">
                    <img src="${item.image}" alt="${item.name}" class="w-16 h-16 rounded-xl object-cover">
                    <div class="flex-1 min-w-0">
                        <h4 class="text-sm font-bold text-gray-900 truncate">${item.name}</h4>
                        <p class="text-xs font-black text-brand-blue mt-0.5">$${item.price.toFixed(2)}</p>
                        <div class="flex items-center gap-2 mt-2">
                            <button type="button" onclick="addToCart(${item.id}); closeDrawers();" class="text-[11px] font-bold bg-brand-blue text-white px-3 py-1 rounded-lg hover:bg-sky-600 transition">
                                Add to Cart
                            </button>
                            <button type="button" onclick="toggleWishlist(${item.id})" class="text-[11px] font-bold text-red-500 hover:underline">
                                Remove
                            </button>
                        </div>
                    </div>
                </div>
            `).join('');
        }

        const slides = document.querySelectorAll('.hero-slide');
        const dots = document.querySelectorAll('.hero-dot');
        let currentSlide = 0;
        let slideInterval;

        function showSlide(index) {
            slides.forEach((slide, i) => {
                slide.classList.toggle('opacity-100', i === index);
                slide.classList.toggle('opacity-0', i !== index);
                slide.classList.toggle('pointer-events-none', i !== index);
            });
            dots.forEach((dot, i) => {
                dot.classList.toggle('bg-white', i === index);
                dot.classList.toggle('w-6', i === index);
                dot.classList.toggle('bg-white/50', i !== index);
                dot.classList.toggle('w-2.5', i !== index);
            });
            currentSlide = index;
        }

        function nextSlide() { showSlide((currentSlide + 1) % slides.length); }
        function prevSlide() { showSlide((currentSlide - 1 + slides.length) % slides.length); }
        function goToSlide(index) { showSlide(index); resetInterval(); }

        document.getElementById('heroNextBtn').addEventListener('click', () => { nextSlide(); resetInterval(); });
        document.getElementById('heroPrevBtn').addEventListener('click', () => { prevSlide(); resetInterval(); });
        function startInterval() { slideInterval = setInterval(nextSlide, 4000); }
        function resetInterval() { clearInterval(slideInterval); startInterval(); }
        startInterval();

        const newsletterForm = document.getElementById('newsletterForm');
        const subscribeMsg = document.getElementById('subscribeMsg');
        newsletterForm.addEventListener('submit', (e) => {
            e.preventDefault();
            subscribeMsg.classList.remove('hidden');
            newsletterForm.reset();
            setTimeout(() => subscribeMsg.classList.add('hidden'), 5000);
        });

        // Init
        updateCounts();
        renderProducts();
    </script>
</body>
</html>