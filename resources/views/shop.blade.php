<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Collection Trend - Shop & Discover Products You'll Love</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@1,600;1,800;1,900&family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400;1,600&display=swap" rel="stylesheet">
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
                            red: '#EF4444',
                            redDark: '#DC2626',
                            yellow: '#FACC15',
                            orange: '#FF5722',
                            dark: '#111111',
                            grayBg: '#38BDF8'
                        }
                    },
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                        serif: ['Playfair Display', 'serif'],
                    }
                }
            }
        }
    </script>
    <style>
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="bg-brand-grayBg text-gray-900 antialiased flex flex-col min-h-screen overflow-x-clip">

    @php
        $isAuthenticatedUser = \Illuminate\Support\Facades\Auth::check()
            || session()->has('user_id')
            || session()->has('user_email')
            || session()->has('user_name');
        $currentUserName = auth()->user()->name ?? session('user_name') ?? null;
    @endphp

    <!-- 1. Top Navbar -->
    <header class="sticky top-0 z-50 bg-white/95 backdrop-blur-md border-b border-gray-100 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 md:h-20">
                <div class="flex items-center space-x-4 lg:space-x-8">
                    <button id="mobileMenuBtn" type="button" class="lg:hidden text-gray-700 hover:text-brand-blue p-2 rounded-lg hover:bg-gray-100 transition" aria-label="Toggle navigation menu">
                        <i class="fa-solid fa-bars text-xl"></i>
                    </button>

                    <nav class="hidden lg:flex items-center space-x-6 text-sm font-semibold text-gray-700">
                        <a href="{{ route('home') }}" class="hover:text-brand-blue transition">Home</a>
                        <a href="{{ route('summer.drop') }}#new-in" class="hover:text-brand-blue transition relative py-1">
                            <span>Summer Drop</span>
                            <span class="absolute top-0 -right-2 flex h-2 w-2">
                              <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-brand-red opacity-75"></span>
                              <span class="relative inline-flex rounded-full h-2 w-2 bg-brand-red"></span>
                            </span>
                        </a>
                        <a href="{{ route('shop') }}" class="text-brand-blue font-bold transition flex items-center gap-1 group">
                            <span>Shop</span>
                            <i class="fa-solid fa-chevron-down text-[10px] text-brand-blue transition-transform group-hover:rotate-180"></i>
                        </a>
                        <a href="{{ route('collections') }}#collections" class="hover:text-brand-blue transition">Collections</a>
                        <a href="{{ route('contact') }}#inspiration" class="hover:text-brand-blue transition">Contact</a>
                        <a href="{{ route('about') }}" class="hover:text-brand-blue transition">About</a>
                    </nav>
                </div>

                <div class="flex-1 flex justify-center lg:flex-none">
                    <a href="{{ route('home') }}" class="text-2xl sm:text-3xl font-serif italic font-extrabold tracking-tight text-gray-900 group flex items-center gap-1.5">
                        <span class="text-brand-blue group-hover:text-brand-sky transition">Collection</span>
                        <span class="text-gray-800 font-sans font-black tracking-widest text-xs uppercase bg-yellow-300 px-1.5 py-0.5 rounded shadow-sm">TREND</span>
                    </a>
                </div>

                <div class="flex items-center space-x-2 sm:space-x-4">
                    <div class="hidden md:flex items-center space-x-2 border-r border-gray-200 pr-3 mr-1">
                        @if($isAuthenticatedUser && $currentUserName)
                            <a href="{{ route('account') }}" class="text-xs font-bold text-brand-blue hover:underline px-2 py-1.5 transition">
                                Hi, {{ $currentUserName }}
                            </a>
                            <form method="POST" action="{{ route('logout') }}" class="inline">
                                @csrf
                                <button type="submit" class="text-xs font-bold text-gray-600 hover:text-brand-red px-2.5 py-1.5 rounded-lg hover:bg-red-50 transition">
                                    Logout
                                </button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="text-xs font-bold text-gray-700 hover:text-brand-blue px-3 py-2 rounded-lg hover:bg-gray-100 transition">Sign In</a>
                            <a href="{{ route('signup') }}" class="text-xs font-bold bg-brand-blue text-white px-4 py-2 rounded-full hover:bg-sky-600 transition shadow-sm">Sign Up</a>
                        @endif
                    </div>

                    <button id="searchToggle" type="button" class="text-gray-700 hover:text-brand-blue p-2 rounded-full hover:bg-sky-50 transition relative" aria-label="Search">
                        <i class="fa-solid fa-magnifying-glass text-lg sm:text-xl"></i>
                    </button>

                    <button id="wishlistBtn" type="button" class="text-gray-700 hover:text-brand-red p-2 rounded-full hover:bg-red-50 transition relative" aria-label="Wishlist">
                        <i class="fa-regular fa-heart text-lg sm:text-xl"></i>
                        <span id="wishlistCount" class="absolute top-1 right-1 bg-brand-red text-white text-[10px] font-bold w-4 h-4 rounded-full flex items-center justify-center">0</span>
                    </button>

                    <button id="cartBtn" type="button" class="text-gray-700 hover:text-brand-blue p-2 rounded-full hover:bg-sky-50 transition relative" aria-label="Cart">
                        <i class="fa-solid fa-bag-shopping text-lg sm:text-xl"></i>
                        <span id="cartCount" class="absolute top-0 right-0 bg-brand-red text-white text-[11px] font-extrabold w-5 h-5 rounded-full flex items-center justify-center shadow-md">0</span>
                    </button>
                </div>
            </div>
        </div>

        <div id="mobileMenu" class="hidden lg:hidden bg-white border-b border-gray-200 px-4 pt-2 pb-6 space-y-3 shadow-xl transition-all">
            <a href="{{ route('home') }}" class="block py-2 text-base font-semibold text-gray-800 hover:text-brand-blue border-b border-gray-100">Home</a>
            <a href="{{ route('summer.drop') }}#new-in" class="block py-2 text-base font-semibold text-gray-800 hover:text-brand-blue border-b border-gray-100">Summer Drop</a>
            <a href="{{ route('shop') }}" class="block py-2 text-base font-semibold text-brand-blue border-b border-gray-100">Shop</a>
            <a href="{{ route('collections') }}#collections" class="block py-2 text-base font-semibold text-gray-800 hover:text-brand-blue border-b border-gray-100">Collections</a>
            <a href="{{ route('contact') }}" class="block py-2 text-base font-semibold text-gray-800 hover:text-brand-blue border-b border-gray-100">Contact</a>
            <a href="{{ route('about') }}" class="block py-2 text-base font-semibold text-gray-800 hover:text-brand-blue border-b border-gray-100">About</a>
            <div class="pt-2 flex items-center justify-between text-sm text-gray-600 border-t border-gray-100">
                <span>Account Access:</span>
                <div class="space-x-2">
                    @if($isAuthenticatedUser && $currentUserName)
                        <a href="{{ route('account') }}" class="text-xs font-bold text-brand-blue px-2 py-1">{{ $currentUserName }}</a>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded-full text-xs font-bold">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-xs font-bold text-gray-700 hover:text-brand-blue px-3 py-2 rounded-lg hover:bg-gray-100 transition">Sign In</a>
                        <a href="{{ route('signup') }}" class="bg-brand-blue text-white px-3 py-1 rounded-full text-xs font-bold">Sign Up</a>
                    @endif
                </div>
            </div>
        </div>

        <div id="searchBar" class="hidden border-t border-gray-100 bg-sky-50 px-4 py-3 transition-all">
            <div class="max-w-3xl mx-auto flex items-center gap-2 bg-white rounded-full px-4 py-2 shadow-inner border border-gray-200">
                <i class="fa-solid fa-magnifying-glass text-gray-400 mr-1"></i>
                <input id="shopSearchInput" type="text" placeholder="Search summer dresses, shoes, accessories..." class="w-full text-sm outline-none bg-transparent text-gray-800 placeholder-gray-400">
                <button id="clearSearchBtn" type="button" class="hidden text-xs text-gray-400 hover:text-gray-700 px-2" title="Clear search">
                    <i class="fa-solid fa-xmark"></i>
                </button>
                <button id="searchSubmitBtn" type="button" class="text-xs bg-brand-blue text-white font-bold px-4 py-1.5 rounded-full hover:bg-sky-600 transition shrink-0">Search</button>
            </div>
        </div>
    </header>

    <!-- 2. Hero Banner Section -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">
        <div class="relative rounded-3xl bg-gradient-to-br from-orange-500/10 via-orange-500/5 to-white p-6 sm:p-12 overflow-hidden border border-orange-100 shadow-sm">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-7 space-y-6 z-10">
                    <h1 class="text-4xl sm:text-6xl font-black text-gray-900 tracking-tight leading-[1.1]">Discover Products <br>You’ll Love</h1>
                    <p class="text-gray-600 text-base max-w-lg font-medium">Shop the latest trending products curated for modern lifestyles with premium quality.</p>
                    <div class="flex flex-wrap items-center gap-4 pt-2">
                        <a href="#all-products" class="bg-brand-dark text-white font-bold text-sm px-8 py-4 rounded-full hover:bg-orange-600 transition shadow-lg flex items-center gap-2">
                            <span>Shop Now</span>
                            <i class="fa-solid fa-arrow-right text-xs"></i>
                        </a>
                        <a href="#new-arrivals" class="bg-white border border-gray-300 text-gray-800 font-bold text-sm px-8 py-4 rounded-full hover:bg-gray-50 transition shadow-sm">New Arrivals</a>
                    </div>
                    <div class="flex items-center gap-3 pt-4">
                        <div class="flex -space-x-2 overflow-hidden">
                            <img class="inline-block h-8 w-8 rounded-full ring-2 ring-white object-cover" src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=100" alt="">
                            <img class="inline-block h-8 w-8 rounded-full ring-2 ring-white object-cover" src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=100" alt="">
                            <img class="inline-block h-8 w-8 rounded-full ring-2 ring-white object-cover" src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=100" alt="">
                        </div>
                        <p class="text-xs font-bold text-gray-700">Loved by 50,000+ customers worldwide</p>
                    </div>
                </div>

                <div class="lg:col-span-5 relative flex justify-center items-center">
                    <div class="relative w-full max-w-sm h-[400px] flex items-center justify-center">
                        <div class="absolute w-72 h-72 bg-orange-400/20 rounded-full blur-3xl"></div>
                        <img src="https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=600&q=80" alt="Model" class="w-full h-full object-cover rounded-3xl shadow-2xl">
                        <div class="absolute -top-4 -left-4 bg-white p-3 rounded-2xl shadow-xl border border-gray-100 flex items-center gap-3">
                            <img src="https://i.pinimg.com/736x/b3/42/a9/b342a9d2c39db0faea93598cc2a0d33d.jpg" class="w-12 h-12 object-cover rounded-xl bg-gray-50" alt="">
                            <div><p class="text-xs font-bold text-gray-900">Running Shoes</p><p class="text-xs font-black text-orange-500">$129.99</p></div>
                        </div>
                        <div class="absolute top-8 -right-4 bg-white p-3 rounded-2xl shadow-xl border border-gray-100 flex items-center gap-3">
                            <img src="https://i.pinimg.com/736x/87/4d/4a/874d4aa78601ae9c357ec4d1fef111f3.jpg" class="w-12 h-12 object-cover rounded-xl bg-gray-50" alt="">
                            <div><p class="text-xs font-bold text-gray-900">dress summer</p><p class="text-xs font-black text-orange-500">$199.99</p></div>
                        </div>
                        <div class="absolute bottom-12 -left-6 bg-white p-3 rounded-2xl shadow-xl border border-gray-100 flex items-center gap-3">
                            <img src="https://i.pinimg.com/736x/86/6b/f3/866bf30a165cc48791b9dc75e8af3e15.jpg" class="w-12 h-12 object-cover rounded-xl bg-gray-50" alt="">
                            <div><p class="text-xs font-bold text-gray-900">Sunglasses</p><p class="text-xs font-black text-orange-500">$99.99</p></div>
                        </div>
                        <div class="absolute -bottom-4 right-4 bg-white p-3 rounded-2xl shadow-xl border border-gray-100 flex items-center gap-3">
                            <img src="https://i.pinimg.com/736x/44/bc/58/44bc5819f0bff3ca431ef2a8665ae7ef.jpg" class="w-12 h-12 object-cover rounded-xl bg-gray-50" alt="">
                            <div><p class="text-xs font-bold text-gray-900">Hats</p><p class="text-xs font-black text-orange-500">$24.99</p></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. Value Proposition Bar -->
    <section class="border-y border-gray-200 bg-white py-6 my-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 rounded-full bg-orange-50 text-orange-500 flex items-center justify-center text-xl shrink-0"><i class="fa-solid fa-truck-fast"></i></div>
                    <div><h4 class="font-bold text-sm text-gray-900">Free Shipping</h4><p class="text-xs text-gray-500">On orders over $50</p></div>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 rounded-full bg-orange-50 text-orange-500 flex items-center justify-center text-xl shrink-0"><i class="fa-solid fa-shield-halved"></i></div>
                    <div><h4 class="font-bold text-sm text-gray-900">Secure Payments</h4><p class="text-xs text-gray-500">100% secure checkout</p></div>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 rounded-full bg-orange-50 text-orange-500 flex items-center justify-center text-xl shrink-0"><i class="fa-solid fa-rotate-left"></i></div>
                    <div><h4 class="font-bold text-sm text-gray-900">Easy Returns</h4><p class="text-xs text-gray-500">30-day return policy</p></div>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 rounded-full bg-orange-50 text-orange-500 flex items-center justify-center text-xl shrink-0"><i class="fa-solid fa-headset"></i></div>
                    <div><h4 class="font-bold text-sm text-gray-900">24/7 Support</h4><p class="text-xs text-gray-500">Always here to help</p></div>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. New Arrivals -->
    @php
        $serverNewArrivals = !empty($newArrivals) ? $newArrivals : (!empty($apiProducts) ? $apiProducts : []);
    @endphp
    <section id="new-arrivals" class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-2xl font-black text-gray-900">New Arrivals</h2>
            </div>
        </div>

        <div class="relative w-full">
            <button id="prevArrival" type="button" class="flex absolute left-2 sm:left-3 top-32 sm:top-40 -translate-y-1/2 w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-white/95 hover:bg-white text-gray-900 items-center justify-center shadow-lg border border-gray-200 z-30 transition" aria-label="Previous arrival">
                <i class="fa-solid fa-chevron-left text-xs"></i>
            </button>

            <div id="arrivalSlider" class="flex gap-3 sm:gap-6 overflow-x-auto no-scrollbar scroll-smooth pb-4">
                <div class="w-full bg-white rounded-3xl p-6 text-center text-xs text-gray-600 shadow-sm">
                    Loading new arrivals...
                </div>
            </div>

            <button id="nextArrival" type="button" class="flex absolute right-2 sm:right-3 top-32 sm:top-40 -translate-y-1/2 w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-white/95 hover:bg-white text-gray-900 items-center justify-center shadow-lg border border-gray-200 z-30 transition" aria-label="Next arrival">
                <i class="fa-solid fa-chevron-right text-xs"></i>
            </button>
        </div>
    </section>

    <!-- 7. All Products Grid Section -->
    @php
        $serverAllProducts = !empty($allProducts) ? $allProducts : [];
    @endphp
    <section id="all-products" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
            <div>
                <h2 class="text-2xl font-black text-gray-900">All Products</h2>
                <p id="activeFilterSummary" class="text-xs text-gray-700 font-medium mt-1"></p>
            </div>

            <div class="flex flex-col sm:flex-row sm:items-center gap-3">
                <div id="allProductsFilter" class="flex flex-wrap items-center gap-2">
                    <button type="button" data-filter="all" class="filter-btn bg-brand-dark text-white text-xs font-bold px-4 py-2 rounded-full transition shadow-sm">All</button>
                    <button type="button" data-filter="fashion" class="filter-btn bg-white text-gray-800 hover:bg-orange-500 hover:text-white text-xs font-bold px-4 py-2 rounded-full transition shadow-sm">Fashion</button>
                    <button type="button" data-filter="dress" class="filter-btn bg-white text-gray-800 hover:bg-orange-500 hover:text-white text-xs font-bold px-4 py-2 rounded-full transition shadow-sm">Dress</button>
                    <button type="button" data-filter="hats" class="filter-btn bg-white text-gray-800 hover:bg-orange-500 hover:text-white text-xs font-bold px-4 py-2 rounded-full transition shadow-sm">Hats</button>
                    <button type="button" data-filter="t-shirts" class="filter-btn bg-white text-gray-800 hover:bg-orange-500 hover:text-white text-xs font-bold px-4 py-2 rounded-full transition shadow-sm">T-shirts</button>
                    <button type="button" data-filter="shoes" class="filter-btn bg-white text-gray-800 hover:bg-orange-500 hover:text-white text-xs font-bold px-4 py-2 rounded-full transition shadow-sm">Shoes</button>
                    <button type="button" data-filter="accessories" class="filter-btn bg-white text-gray-800 hover:bg-orange-500 hover:text-white text-xs font-bold px-4 py-2 rounded-full transition shadow-sm">Accessories</button>
                </div>
            </div>
        </div>

        <div id="allProductsGrid" class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-6">
            <div class="col-span-full bg-white rounded-3xl p-8 text-center text-sm text-gray-600 shadow-sm">
                Loading all products...
            </div>
        </div>
    </section>

    <!-- 8. Promotional Banners Section -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <div class="lg:col-span-7 bg-gradient-to-r from-orange-600 via-orange-500 to-amber-500 rounded-3xl p-8 sm:p-10 text-white relative overflow-hidden flex flex-col sm:flex-row items-center justify-between shadow-lg">
                <div class="space-y-4 z-10 max-w-sm mb-6 sm:mb-0">
                    <span class="bg-black/20 text-white text-xs font-bold uppercase px-3 py-1 rounded-full">Flash Sale</span>
                    <h3 class="text-3xl sm:text-4xl font-black tracking-tight">Up To 70% Off</h3>
                    <p class="text-xs text-orange-100 font-medium">Made with the finest materials and latest styles.</p>
                    <div class="flex items-center gap-2 pt-2">
                        <div class="bg-white/20 backdrop-blur-md px-3 py-2 rounded-xl text-center"><span class="block font-black text-lg">02</span><span class="text-[9px] uppercase tracking-wider">Days</span></div>
                        <span class="font-black">:</span>
                        <div class="bg-white/20 backdrop-blur-md px-3 py-2 rounded-xl text-center"><span class="block font-black text-lg">15</span><span class="text-[9px] uppercase tracking-wider">Hours</span></div>
                        <span class="font-black">:</span>
                        <div class="bg-white/20 backdrop-blur-md px-3 py-2 rounded-xl text-center"><span class="block font-black text-lg">45</span><span class="text-[9px] uppercase tracking-wider">Mins</span></div>
                        <span class="font-black">:</span>
                        <div class="bg-white/20 backdrop-blur-md px-3 py-2 rounded-xl text-center"><span class="block font-black text-lg">30</span><span class="text-[9px] uppercase tracking-wider">Secs</span></div>
                    </div>
                    <div class="pt-2">
                        <a href="#all-products" class="inline-block bg-white text-gray-900 font-extrabold text-xs uppercase tracking-wider px-6 py-3 rounded-full shadow hover:bg-gray-100 transition">Shop Sale Now</a>
                    </div>
                </div>
                <div class="relative z-10">
                    <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=400" alt="Flash Sale Shoe" class="w-64 sm:w-72 object-contain transform -rotate-12 drop-shadow-2xl">
                </div>
            </div>

            <div class="lg:col-span-5 bg-brand-dark rounded-3xl p-8 sm:p-10 text-white relative overflow-hidden flex flex-col justify-between shadow-lg">
                <div class="space-y-3 z-10">
                    <span class="text-xs font-bold text-orange-400 uppercase tracking-widest">New Collection</span>
                    <h3 class="text-3xl font-black tracking-tight">Summer 2026</h3>
                    <p class="text-xs text-gray-400">Discover the latest trends and fresh styles designed for your wardrobe.</p>
                </div>
                <div class="relative z-10 mt-6">
                    <a href="#all-products" class="inline-block bg-white text-gray-900 font-extrabold text-xs uppercase tracking-wider px-6 py-3 rounded-full hover:bg-orange-500 hover:text-white transition shadow">Shop Collection</a>
                </div>
                <div class="absolute inset-y-0 right-0 w-1/2 opacity-70">
                    <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=400" class="w-full h-full object-cover" alt="">
                </div>
            </div>
        </div>
    </section>

    <!-- 9. Footer -->
    <footer class="bg-brand-dark text-white mt-12 border-t border-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 pb-10 border-b border-gray-800">
                <div class="space-y-3">
                    <div class="text-2xl font-black">CollectionTrend</div>
                    <p class="text-xs text-gray-400">Latest Fashion & Lifestyle for your modern vibe.</p>
                </div>
                <div>
                    <h4 class="font-bold text-xs uppercase tracking-wider mb-4 text-orange-400">Quick Links</h4>
                    <ul class="space-y-2 text-xs text-gray-400">
                        <li><a href="{{ route('home') }}" class="hover:text-white transition">Home</a></li>
                        <li><a href="{{ route('shop') }}" class="hover:text-white transition">Shop</a></li>
                        <li><a href="{{ route('about') }}" class="hover:text-white transition">About Us</a></li>
                        <li><a href="{{ route('contact') }}" class="hover:text-white transition">Contact</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold text-xs uppercase tracking-wider mb-4 text-orange-400">Categories</h4>
                    <ul class="space-y-2 text-xs text-gray-400">
                        <li><a href="#all-products" class="hover:text-white transition">Fashion</a></li>
                        <li><a href="#all-products" class="hover:text-white transition">Dress</a></li>
                        <li><a href="#all-products" class="hover:text-white transition">Shoes</a></li>
                        <li><a href="#all-products" class="hover:text-white transition">Accessories</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold text-xs uppercase tracking-wider mb-3 text-orange-400">Newsletter</h4>
                    <p class="text-xs text-gray-400 mb-3">Get the latest updates, offers and style tips.</p>
                    <form id="newsletterForm" class="flex items-center bg-gray-900 rounded-full border border-gray-800 p-1">
                        <input id="newsletterEmail" type="email" placeholder="Your email address" class="w-full bg-transparent text-xs text-white px-3 outline-none">
                        <button type="submit" class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-2 rounded-full text-xs font-bold transition">&rarr;</button>
                    </form>
                </div>
            </div>
            <div class="pt-6 flex flex-col sm:flex-row items-center justify-between text-xs text-gray-500">
                <p>&copy; 2026 CollectionTrend. All rights reserved.</p>
                <div class="flex space-x-6 mt-4 sm:mt-0">
                    <a href="#" class="hover:underline">Privacy Policy</a>
                    <a href="#" class="hover:underline">Terms & Conditions</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Cart / Checkout / Order Confirmation / Order History Modal -->
    <div id="checkoutFlowModal" class="fixed inset-0 z-50 hidden items-center justify-center p-3 sm:p-6">
        <div id="checkoutFlowBackdrop" class="fixed inset-0 bg-black/50 backdrop-blur-xs"></div>
        <div class="relative bg-[#F8FAFC] rounded-3xl max-w-5xl w-full max-h-[90vh] flex flex-col shadow-2xl z-10 overflow-hidden border border-gray-100">
            <div class="bg-white px-5 sm:px-8 py-4 border-b border-gray-200/80 flex flex-wrap items-center justify-between gap-3">
                <button id="backToShopBtn" type="button" class="text-xs sm:text-sm font-semibold text-gray-700 hover:text-gray-900 flex items-center gap-2 transition">
                    <i class="fa-solid fa-arrow-left text-xs"></i>
                    <span>Back to Home</span>
                </button>

                <div class="flex flex-wrap items-center gap-2 sm:gap-3 text-xs font-bold">
                    <button type="button" data-step="cart" class="flow-step-btn px-4 py-2 rounded-full bg-[#0284C7] text-white shadow-xs transition">Shopping Cart</button>
                    <span class="text-gray-300 hidden sm:inline">&rarr;</span>
                    <button type="button" data-step="checkout" class="flow-step-btn px-4 py-2 rounded-full bg-gray-100 text-gray-600 hover:bg-gray-200 transition">Checkout</button>
                    <span class="text-gray-300 hidden sm:inline">&rarr;</span>
                    <button type="button" data-step="confirm" class="flow-step-btn px-4 py-2 rounded-full bg-gray-100 text-gray-600 hover:bg-gray-200 transition">Order Confirmation</button>
                    <button type="button" data-step="history" class="flow-step-btn px-4 py-2 rounded-full bg-[#FEF3C7] text-[#B45309] hover:bg-[#FDE68A] transition inline-flex items-center gap-1.5">
                        <i class="fa-solid fa-clock-rotate-left text-[11px]"></i>
                        <span>Order History (<span id="flowHistoryCount">0</span>)</span>
                    </button>
                </div>
            </div>

            <div class="flex-1 overflow-y-auto p-5 sm:p-8">
                <div id="stepPanelCart" class="space-y-6">
                    <div>
                        <h2 class="text-3xl sm:text-4xl font-serif italic font-black text-gray-900">Shopping Cart</h2>
                        <p class="text-xs sm:text-sm text-gray-500 mt-1">Review your items, update quantities, or remove items before checkout.</p>
                    </div>
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                        <div id="cartItemsContainer" class="lg:col-span-8 space-y-4"></div>
                        <div class="lg:col-span-4 bg-white rounded-3xl p-6 border border-gray-100 shadow-xs space-y-4">
                            <h3 class="text-xl font-black text-gray-900 pb-3 border-b border-gray-100">Cart Totals</h3>
                            <div class="flex items-center justify-between text-sm">
                                <span class="text-gray-500 font-medium">Subtotal</span>
                                <span id="cartRawSubtotal" class="font-bold text-gray-900">$0.00</span>
                            </div>
                            <div id="cartDiscountRow" class="hidden items-center justify-between text-xs text-emerald-600 font-bold">
                                <span>Promo Discount (20%)</span>
                                <span id="cartDiscountAmount">-$0.00</span>
                            </div>
                            <div class="pt-3 border-t border-gray-100 flex items-center justify-between">
                                <span class="text-base font-extrabold text-gray-900">Grand Total</span>
                                <span id="cartGrandTotal" class="text-2xl font-black text-[#0284C7]">$0.00</span>
                            </div>
                            <button id="proceedToCheckoutBtn" type="button" class="w-full py-3.5 rounded-2xl bg-[#0284C7] hover:bg-[#0369A1] text-white font-extrabold text-xs uppercase tracking-wider shadow-md transition flex items-center justify-center gap-2 mt-2">
                                <span>PROCEED TO CHECKOUT</span>
                                <i class="fa-solid fa-arrow-right text-xs"></i>
                            </button>
                            <button id="clearCartBtn" type="button" class="w-full py-2 rounded-xl text-xs font-bold text-gray-400 hover:text-red-500 transition">Clear Cart</button>
                        </div>
                    </div>
                </div>

                <div id="stepPanelCheckout" class="hidden space-y-6">
                    <div>
                        <h2 class="text-3xl sm:text-4xl font-serif italic font-black text-gray-900">Checkout</h2>
                        <p class="text-xs sm:text-sm text-gray-500 mt-1">Enter your shipping details and apply promo code if available.</p>
                    </div>
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                        <form id="checkoutForm" class="lg:col-span-7 bg-white rounded-3xl p-6 border border-gray-100 shadow-xs space-y-4" novalidate>
                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1">Full Name *</label>
                                <input id="custName" type="text" placeholder="Your full name" value="{{ $currentUserName ?? '' }}" class="w-full text-sm border border-gray-200 rounded-xl px-4 py-2.5 outline-none focus:border-[#0284C7]">
                                <p id="errName" class="hidden text-xs text-red-500 font-semibold mt-1">Please enter your full name.</p>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1">Phone Number *</label>
                                <input id="custPhone" type="tel" placeholder="012 345 678" class="w-full text-sm border border-gray-200 rounded-xl px-4 py-2.5 outline-none focus:border-[#0284C7]">
                                <p id="errPhone" class="hidden text-xs text-red-500 font-semibold mt-1">Please enter a valid phone number.</p>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1">Delivery Address *</label>
                                <input id="custAddress" type="text" placeholder="Street, City, Country" class="w-full text-sm border border-gray-200 rounded-xl px-4 py-2.5 outline-none focus:border-[#0284C7]">
                                <p id="errAddress" class="hidden text-xs text-red-500 font-semibold mt-1">Please enter your delivery address.</p>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1">Promo Code (Optional)</label>
                                <div class="flex gap-2">
                                    <input id="promoInput" type="text" placeholder="SUMMER2026" class="flex-1 text-sm border border-gray-200 rounded-xl px-4 py-2.5 outline-none focus:border-[#0284C7] uppercase">
                                    <button id="applyPromoBtn" type="button" class="px-4 py-2.5 rounded-xl bg-sky-50 text-[#0284C7] font-bold text-xs hover:bg-sky-100 transition">Apply</button>
                                </div>
                                <p id="promoMsg" class="hidden text-xs font-bold mt-1"></p>
                            </div>
                        </form>

                        <div class="lg:col-span-5 bg-white rounded-3xl p-6 border border-gray-100 shadow-xs space-y-4">
                            <h3 class="text-lg font-black text-gray-900 pb-3 border-b border-gray-100">Order Summary</h3>
                            <div id="checkoutSummaryItems" class="space-y-2 max-h-48 overflow-y-auto text-xs"></div>
                            <div class="pt-3 border-t border-gray-100 flex items-center justify-between">
                                <span class="text-sm font-bold text-gray-700">Total to Pay</span>
                                <span id="checkoutTotalDisplay" class="text-xl font-black text-[#0284C7]">$0.00</span>
                            </div>
                            <button id="placeOrderBtn" type="button" class="w-full py-3.5 rounded-2xl bg-[#0284C7] hover:bg-[#0369A1] text-white font-extrabold text-xs uppercase tracking-wider shadow-md transition">Confirm Order</button>
                        </div>
                    </div>
                </div>

                <div id="stepPanelConfirm" class="hidden">
                    <div id="orderConfirmContent" class="bg-white rounded-3xl p-6 sm:p-8 border border-gray-100 shadow-xs max-w-2xl mx-auto text-center space-y-4">
                        <p class="text-xs text-gray-500">No recent order confirmation yet.</p>
                    </div>
                </div>

                <div id="stepPanelHistory" class="hidden space-y-5">
                    <div class="flex items-center justify-between">
                        <div>
                            <h2 class="text-3xl sm:text-4xl font-serif italic font-black text-gray-900">Order History</h2>
                            <p class="text-xs sm:text-sm text-gray-500 mt-1">All confirmed orders stored in your browser.</p>
                        </div>
                    </div>
                    <div id="ordersListContainer" class="space-y-3"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Wishlist Modal -->
    <div id="wishlistModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4">
        <div id="wishlistBackdrop" class="fixed inset-0 bg-black/50 backdrop-blur-xs"></div>
        <div class="relative bg-white rounded-3xl max-w-lg w-full max-h-[80vh] flex flex-col shadow-2xl z-10 overflow-hidden">
            <div class="p-5 border-b border-gray-100 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-heart text-brand-red text-lg"></i>
                    <h3 class="font-black text-base text-gray-900">Favorite / Wishlist</h3>
                </div>
                <button id="closeWishlistBtn" type="button" class="w-8 h-8 rounded-full bg-gray-100 hover:bg-gray-200 flex items-center justify-center text-gray-700" aria-label="Close wishlist">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <div id="wishlistItemsContainer" class="flex-1 overflow-y-auto p-5 space-y-3"></div>
        </div>
    </div>

    <!-- Toast Notification -->
    <div id="toastNotice" class="fixed bottom-5 right-5 z-50 hidden bg-brand-dark text-white text-xs font-bold px-4 py-3 rounded-2xl shadow-xl items-center gap-2">
        <i class="fa-solid fa-circle-check text-emerald-400 text-sm"></i>
        <span id="toastText">Updated!</span>
    </div>

    <script>
        const IS_LOGGED_IN = @json($isAuthenticatedUser);
        const LOGIN_URL = "{{ route('login') }}";
        const CHECKOUT_API_URL = "{{ route('checkout.store') }}";
        const CSRF_TOKEN = "{{ csrf_token() }}";

        const STORAGE_KEYS = {
            cart: 'ct_shop_cart_v1',
            wishlist: 'ct_shop_wishlist_v1',
            ratings: 'ct_shop_ratings_v1',
            swatches: 'ct_shop_swatches_v1',
            orders: 'ct_shop_orders_v1',
        };

        const COLOR_OPTIONS = [
            { hex: '#111111', name: 'Black' },
            { hex: '#0284C7', name: 'Navy' },
            { hex: '#EF4444', name: 'Red' },
            { hex: '#F59E0B', name: 'Amber' },
            { hex: '#10B981', name: 'Emerald' },
        ];

        const INITIAL_NEW_ARRIVALS = @json($serverNewArrivals);
        const INITIAL_ALL_PRODUCTS = @json($serverAllProducts);

        const serverNewArrivalsList = Array.isArray(INITIAL_NEW_ARRIVALS) ? INITIAL_NEW_ARRIVALS : [];
        const serverAllProductsList = Array.isArray(INITIAL_ALL_PRODUCTS) ? INITIAL_ALL_PRODUCTS : [];
        const productsMap = new Map();

        let selectedCategory = 'all';
        let selectedColorFilter = 'all';
        let searchQuery = '';
        let promoDiscountRate = 0;
        let currentFlowStep = 'cart';
        let lastConfirmedOrder = null;

        let cart = loadJson(STORAGE_KEYS.cart, []);
        let wishlist = loadJson(STORAGE_KEYS.wishlist, []);
        let ratings = loadJson(STORAGE_KEYS.ratings, {});
        let swatches = loadJson(STORAGE_KEYS.swatches, {});
        let orders = loadJson(STORAGE_KEYS.orders, []);

        function loadJson(key, fallback) {
            try {
                const raw = localStorage.getItem(key);
                return raw ? JSON.parse(raw) : fallback;
            } catch {
                return fallback;
            }
        }

        function saveJson(key, value) {
            try {
                localStorage.setItem(key, JSON.stringify(value));
            } catch {}
        }

        function showToast(message) {
            const toast = document.getElementById('toastNotice');
            const text = document.getElementById('toastText');
            if (!toast || !text) return;
            text.textContent = message;
            toast.classList.remove('hidden');
            toast.classList.add('flex');
            clearTimeout(window.__toastTimer);
            window.__toastTimer = setTimeout(() => {
                toast.classList.add('hidden');
                toast.classList.remove('flex');
            }, 2400);
        }

        function requireAuthForPurchase(actionText = 'make a purchase') {
            showToast(`Please Sign In or Sign Up first to ${actionText}.`);
            setTimeout(() => {
                window.location.href = LOGIN_URL;
            }, 900);
        }

        function colorNameFromHex(hex) {
            const found = COLOR_OPTIONS.find((c) => c.hex.toLowerCase() === String(hex).toLowerCase());
            return found ? found.name : 'Navy';
        }

        function normalizeProduct(raw, prefix = 'item') {
            const id = String(raw.id ?? raw.uid ?? `${prefix}_${Math.random().toString(36).slice(2, 8)}`);
            const uid = `${prefix}_${id}`;
            const name = raw.name || raw.title || 'Trending Product';
            const priceNum = Number(raw.price);
            const price = Number.isFinite(priceNum) ? priceNum : 0;

            const oldPriceNum = Number(raw.old_price ?? raw.oldPrice);
            const oldPrice = (Number.isFinite(oldPriceNum) && oldPriceNum > price) ? oldPriceNum : null;

            const rawImg = String(raw.image || '');
            const image = (rawImg.startsWith('http') || rawImg.startsWith('data:image') || rawImg.startsWith('/') || rawImg.startsWith('storage'))
                ? (rawImg.startsWith('storage') ? `/${rawImg}` : rawImg)
                : 'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?w=300';

            const badge = raw.badge || (prefix === 'new' ? 'New' : 'In Stock');
            const category = raw.category || 'fashion';
            const categoryLower = String(category).toLowerCase().trim();
            const baseRating = Math.max(1, Math.min(5, Math.round(Number(raw.rating) || 5)));
            const reviews = Number(raw.reviews ?? raw.reviews_count) || 100;

            return {
                uid,
                id,
                name,
                price,
                oldPrice,
                image,
                badge,
                category,
                categoryLower,
                baseRating,
                reviews,
            };
        }

        function registerProducts(list, prefix) {
            return list.map((item) => {
                const prod = normalizeProduct(item, prefix);
                productsMap.set(prod.uid, prod);
                return prod;
            });
        }

        function getEffectiveRating(prod) {
            const custom = Number(ratings[prod.uid]);
            if (Number.isFinite(custom) && custom >= 1 && custom <= 5) return custom;
            return prod.baseRating;
        }

        function getSelectedColor(uid) {
            return swatches[uid] || COLOR_OPTIONS[1].hex;
        }

        function renderStarsHtml(uid, currentRating) {
            let html = '';
            for (let star = 1; star <= 5; star++) {
                const active = star <= currentRating;
                html += `
                    <button type="button"
                        class="rating-star text-amber-400 hover:scale-125 transition focus:outline-none"
                        data-uid="${uid}"
                        data-star="${star}"
                        aria-label="Rate ${star} out of 5 stars"
                        title="Rate ${star} stars">
                        <i class="${active ? 'fa-solid' : 'fa-regular'} fa-star"></i>
                    </button>
                `;
            }
            return html;
        }

        function renderSwatchesHtml(uid) {
            const activeColor = getSelectedColor(uid);
            return `
                <div class="flex items-center gap-1.5 mb-2.5">
                    ${COLOR_OPTIONS.map((opt) => {
                        const selected = opt.hex.toLowerCase() === activeColor.toLowerCase();
                        return `
                            <button type="button"
                                class="color-swatch w-3.5 h-3.5 rounded-full transition ${selected ? 'ring-2 ring-offset-1 ring-brand-dark scale-110' : 'opacity-80 hover:opacity-100'}"
                                style="background-color: ${opt.hex}"
                                data-uid="${uid}"
                                data-color="${opt.hex}"
                                aria-label="Select color ${opt.name}"
                                title="${opt.name}">
                            </button>
                        `;
                    }).join('')}
                </div>
            `;
        }

        function isFavorite(uid) {
            return wishlist.some((w) => w.uid === uid);
        }

        function renderProductCard(prod, isSlider = false) {
            const fav = isFavorite(prod.uid);
            const currentRating = getEffectiveRating(prod);
            const isCustomRated = Boolean(ratings[prod.uid]);
            const displayReviews = prod.reviews + (isCustomRated ? 1 : 0);

            const cardClass = isSlider
                ? 'w-[175px] sm:w-[245px] bg-white rounded-3xl p-3 sm:p-4 shadow-sm border border-gray-100 flex flex-col justify-between group/card shrink-0'
                : 'all-product-card bg-white rounded-3xl p-3 sm:p-4 shadow-sm border border-gray-100 flex flex-col justify-between group/card hover:shadow-md transition';

            const btnClass = isSlider
                ? 'add-to-cart-btn w-full py-2 bg-brand-dark text-white rounded-xl text-xs font-bold hover:bg-orange-500 transition flex items-center justify-center gap-1.5 shadow'
                : 'add-to-cart-btn w-full py-2.5 bg-brand-dark text-white rounded-xl text-xs font-bold hover:bg-orange-500 transition flex items-center justify-center gap-1.5 shadow';

            return `
                <div class="${cardClass}" data-uid="${prod.uid}" data-category="${prod.categoryLower}">
                    <div class="relative overflow-hidden rounded-2xl bg-gray-100 mb-3 h-44 sm:h-56 w-full">
                        <span class="absolute top-3 left-3 bg-brand-dark text-white text-[10px] font-black uppercase px-2.5 py-1 rounded-full z-10 max-w-[110px] truncate">
                            ${prod.badge}
                        </span>
                        <button type="button"
                            class="wishlist-toggle-btn absolute top-3 right-3 w-8 h-8 bg-white/90 hover:bg-white rounded-full flex items-center justify-center ${fav ? 'text-red-500' : 'text-gray-600 hover:text-red-500'} shadow transition z-10"
                            data-uid="${prod.uid}"
                            aria-label="Toggle favorite">
                            <i class="${fav ? 'fa-solid' : 'fa-regular'} fa-heart"></i>
                        </button>
                        <img src="${prod.image}" alt="${prod.name}" class="w-full h-full object-cover group-hover/card:scale-105 transition duration-500">
                    </div>

                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-wider text-orange-500 mb-0.5 truncate">${prod.category}</p>
                        <h3 class="font-bold text-xs ${!isSlider ? 'sm:text-sm' : ''} text-gray-800 mb-1 truncate">${prod.name}</h3>

                        ${prod.oldPrice
                            ? `<div class="flex items-center gap-2 mb-2">
                                   <span class="font-black text-gray-900 text-sm">$${prod.price.toFixed(2)}</span>
                                   <span class="text-[10px] text-gray-400 line-through">$${prod.oldPrice.toFixed(2)}</span>
                               </div>`
                            : `<p class="font-black text-gray-900 text-sm mb-2">$${prod.price.toFixed(2)}</p>`
                        }

                        ${renderSwatchesHtml(prod.uid)}

                        <div class="flex items-center gap-0.5 text-[11px] mb-3">
                            ${renderStarsHtml(prod.uid, currentRating)}
                            <span class="text-gray-500 font-bold ml-1 text-[10px]">(${displayReviews})</span>
                        </div>
                    </div>

                    <button type="button" class="${btnClass}" data-uid="${prod.uid}">
                        <i class="fa-solid fa-cart-shopping"></i>
                        <span>${isSlider ? 'Add' : 'Add to Cart'}</span>
                    </button>
                </div>
            `;
        }

        function matchesFilter(prod) {
            const catOk = selectedCategory === 'all' || prod.categoryLower.includes(selectedCategory);
            if (!catOk) return false;

            const colorOk = selectedColorFilter === 'all' || getSelectedColor(prod.uid).toLowerCase() === selectedColorFilter.toLowerCase();
            if (!colorOk) return false;

            const q = searchQuery.trim().toLowerCase();
            if (!q) return true;

            const haystack = `${prod.name} ${prod.category} ${prod.badge}`.toLowerCase();
            return haystack.includes(q);
        }

        function renderNewArrivals() {
            const slider = document.getElementById('arrivalSlider');
            if (!slider) return;

            const normalized = registerProducts(serverNewArrivalsList, 'new');
            const filtered = searchQuery.trim()
                ? normalized.filter((p) => `${p.name} ${p.category} ${p.badge}`.toLowerCase().includes(searchQuery.trim().toLowerCase()))
                : normalized;

            if (!filtered.length) {
                slider.innerHTML = `<div class="w-full bg-white rounded-3xl p-6 text-center text-xs text-gray-600 shadow-sm">No new arrivals available.</div>`;
                return;
            }
            slider.innerHTML = filtered.map((p) => renderProductCard(p, true)).join('');
        }

        function renderAllProducts() {
            const grid = document.getElementById('allProductsGrid');
            const summary = document.getElementById('activeFilterSummary');
            if (!grid) return;

            const normalized = registerProducts(serverAllProductsList, 'all');
            const filtered = normalized.filter(matchesFilter);

            if (summary) {
                const parts = [];
                if (selectedCategory !== 'all') parts.push(`Category: ${selectedCategory}`);
                if (selectedColorFilter !== 'all') parts.push(`Color: ${colorNameFromHex(selectedColorFilter)}`);
                if (searchQuery.trim()) parts.push(`Search: "${searchQuery.trim()}"`);
                summary.textContent = parts.length
                    ? `Showing ${filtered.length} item(s) • ${parts.join(' • ')}`
                    : `Showing ${filtered.length} product(s) from database`;
            }

            if (!filtered.length) {
                grid.innerHTML = `
                    <div class="col-span-full bg-white rounded-3xl p-8 text-center text-sm text-gray-600 shadow-sm space-y-3">
                        <p>No products found matching your filter or search.</p>
                        <button id="resetFiltersBtn" type="button" class="px-4 py-2 rounded-full bg-brand-dark text-white text-xs font-bold hover:bg-orange-500 transition">
                            Reset Filters
                        </button>
                    </div>
                `;
                document.getElementById('resetFiltersBtn')?.addEventListener('click', () => {
                    selectedCategory = 'all';
                    selectedColorFilter = 'all';
                    searchQuery = '';
                    const input = document.getElementById('shopSearchInput');
                    if (input) input.value = '';
                    syncFilterButtons();
                    syncColorFilterButtons();
                    syncSearchClearButton();
                    renderAllProducts();
                    renderNewArrivals();
                });
                return;
            }

            grid.innerHTML = filtered.map((p) => renderProductCard(p, false)).join('');
        }

        function syncFilterButtons() {
            document.querySelectorAll('#allProductsFilter .filter-btn').forEach((btn) => {
                const filter = btn.getAttribute('data-filter');
                if (filter === selectedCategory) {
                    btn.classList.remove('bg-white', 'text-gray-800');
                    btn.classList.add('bg-brand-dark', 'text-white');
                } else {
                    btn.classList.remove('bg-brand-dark', 'text-white');
                    btn.classList.add('bg-white', 'text-gray-800');
                }
            });
        }

        function syncColorFilterButtons() {
            document.querySelectorAll('#colorFilterBar .color-filter-btn').forEach((btn) => {
                const val = btn.getAttribute('data-color-filter');
                if (val === 'all') {
                    const active = selectedColorFilter === 'all';
                    btn.classList.toggle('bg-brand-dark', active);
                    btn.classList.toggle('text-white', active);
                    btn.classList.toggle('bg-gray-100', !active);
                    btn.classList.toggle('text-gray-700', !active);
                } else {
                    const active = val.toLowerCase() === selectedColorFilter.toLowerCase();
                    btn.classList.toggle('ring-2', active);
                    btn.classList.toggle('ring-offset-1', active);
                    btn.classList.toggle('ring-brand-dark', active);
                    btn.classList.toggle('scale-110', active);
                }
            });
        }

        function syncSearchClearButton() {
            const clearBtn = document.getElementById('clearSearchBtn');
            if (!clearBtn) return;
            clearBtn.classList.toggle('hidden', searchQuery.trim().length === 0);
        }

        function setFlowStep(step) {
            if (!IS_LOGGED_IN) {
                requireAuthForPurchase('access cart and checkout');
                return;
            }

            currentFlowStep = step;
            const panels = {
                cart: document.getElementById('stepPanelCart'),
                checkout: document.getElementById('stepPanelCheckout'),
                confirm: document.getElementById('stepPanelConfirm'),
                history: document.getElementById('stepPanelHistory'),
            };
            Object.entries(panels).forEach(([key, el]) => {
                if (!el) return;
                el.classList.toggle('hidden', key !== step);
            });
            document.querySelectorAll('.flow-step-btn').forEach((btn) => {
                const s = btn.getAttribute('data-step');
                if (s === 'history') {
                    btn.classList.toggle('ring-2', s === step);
                    btn.classList.toggle('ring-[#B45309]', s === step);
                    return;
                }
                const active = s === step;
                btn.classList.toggle('bg-[#0284C7]', active);
                btn.classList.toggle('text-white', active);
                btn.classList.toggle('shadow-xs', active);
                btn.classList.toggle('bg-gray-100', !active);
                btn.classList.toggle('text-gray-600', !active);
            });
            if (step === 'cart') renderCartView();
            if (step === 'checkout') renderCheckoutView();
            if (step === 'confirm') renderOrderConfirmationView();
            if (step === 'history') renderOrderHistoryView();
        }

        function openCheckoutFlow(step = 'cart') {
            if (!IS_LOGGED_IN) {
                requireAuthForPurchase('view cart or make a purchase');
                return;
            }

            const modal = document.getElementById('checkoutFlowModal');
            modal?.classList.remove('hidden');
            modal?.classList.add('flex');
            setFlowStep(step);
        }

        function closeCheckoutFlow() {
            const modal = document.getElementById('checkoutFlowModal');
            modal?.classList.add('hidden');
            modal?.classList.remove('flex');
        }

        function updateCartBadges() {
            const countEl = document.getElementById('cartCount');
            const totalQty = IS_LOGGED_IN ? cart.reduce((sum, item) => sum + (Number(item.qty) || 1), 0) : 0;
            if (countEl) countEl.textContent = String(totalQty);
        }

        function getCartTotals() {
            const rawSubtotal = cart.reduce((sum, item) => sum + item.price * item.qty, 0);
            const discountAmount = rawSubtotal * promoDiscountRate;
            const grandTotal = Math.max(0, rawSubtotal - discountAmount);
            return { rawSubtotal, discountAmount, grandTotal };
        }

        function renderCartView() {
            const container = document.getElementById('cartItemsContainer');
            const rawSubEl = document.getElementById('cartRawSubtotal');
            const discRowEl = document.getElementById('cartDiscountRow');
            const discAmtEl = document.getElementById('cartDiscountAmount');
            const grandEl = document.getElementById('cartGrandTotal');
            updateCartBadges();
            if (!container || !rawSubEl || !grandEl) return;

            if (!cart.length) {
                container.innerHTML = `<div class="bg-white rounded-3xl p-10 text-center border border-gray-100 shadow-xs space-y-2"><i class="fa-solid fa-bag-shopping text-3xl text-gray-300"></i><p class="font-bold text-gray-800 text-sm">Your shopping cart is empty</p><p class="text-xs text-gray-500">Add items from New Arrivals or All Products to proceed.</p></div>`;
                rawSubEl.textContent = '$0.00';
                grandEl.textContent = '$0.00';
                discRowEl?.classList.add('hidden');
                discRowEl?.classList.remove('flex');
                return;
            }

            container.innerHTML = cart.map((item) => {
                const colorHex = item.color || '#0284C7';
                const colorName = colorNameFromHex(colorHex);
                return `<div class="bg-white rounded-3xl p-4 sm:p-5 border border-gray-100 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4"><div class="flex items-center gap-4 min-w-0"><img src="${item.image}" alt="${item.name}" class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl object-cover bg-gray-100 shrink-0"><div class="min-w-0"><h4 class="font-extrabold text-sm sm:text-base text-gray-900 truncate">${item.name}</h4><p class="text-xs text-gray-500 mt-0.5">Color: <span class="font-semibold text-gray-700">${colorName}</span> • Unit: $${item.price.toFixed(2)}</p><p class="font-black text-base text-[#0284C7] mt-1">$${(item.price * item.qty).toFixed(2)}</p></div></div><div class="flex items-center justify-end gap-2.5 shrink-0"><div class="inline-flex items-center border border-gray-200 rounded-xl bg-white overflow-hidden"><button type="button" class="cart-qty-btn w-8 h-8 hover:bg-gray-100 text-gray-700 text-xs font-bold flex items-center justify-center" data-uid="${item.uid}" data-color="${colorHex}" data-delta="-1" aria-label="Decrease quantity">-</button><span class="w-8 text-center text-xs font-extrabold text-gray-900">${item.qty}</span><button type="button" class="cart-qty-btn w-8 h-8 hover:bg-gray-100 text-gray-700 text-xs font-bold flex items-center justify-center" data-uid="${item.uid}" data-color="${colorHex}" data-delta="1" aria-label="Increase quantity">+</button></div><button type="button" class="cart-remove-btn w-9 h-9 rounded-xl bg-red-50 hover:bg-red-100 text-red-500 flex items-center justify-center transition" data-uid="${item.uid}" data-color="${colorHex}" aria-label="Remove item"><i class="fa-solid fa-trash-can text-xs"></i></button></div></div>`;
            }).join('');

            const { rawSubtotal, discountAmount, grandTotal } = getCartTotals();
            rawSubEl.textContent = `$${rawSubtotal.toFixed(2)}`;
            grandEl.textContent = `$${grandTotal.toFixed(2)}`;
            if (discountAmount > 0 && discRowEl && discAmtEl) {
                discRowEl.classList.remove('hidden');
                discRowEl.classList.add('flex');
                discAmtEl.textContent = `-$${discountAmount.toFixed(2)}`;
            } else {
                discRowEl?.classList.add('hidden');
                discRowEl?.classList.remove('flex');
            }
        }

        function renderCheckoutView() {
            const summaryItems = document.getElementById('checkoutSummaryItems');
            const totalDisp = document.getElementById('checkoutTotalDisplay');
            if (!summaryItems || !totalDisp) return;
            if (!cart.length) {
                summaryItems.innerHTML = `<p class="text-gray-400">No items in cart.</p>`;
                totalDisp.textContent = '$0.00';
                return;
            }
            summaryItems.innerHTML = cart.map((item) => `<div class="flex items-center justify-between text-gray-700 py-1 border-b border-gray-50"><span class="truncate pr-2">${item.name} <strong class="text-gray-900">x${item.qty}</strong></span><span class="font-bold text-gray-900 shrink-0">$${(item.price * item.qty).toFixed(2)}</span></div>`).join('');
            const { grandTotal } = getCartTotals();
            totalDisp.textContent = `$${grandTotal.toFixed(2)}`;
        }

        function addToCart(uid) {
            if (!IS_LOGGED_IN) {
                requireAuthForPurchase('add items to cart');
                return;
            }

            const prod = productsMap.get(uid);
            if (!prod) return;
            const color = getSelectedColor(uid);
            const existing = cart.find((c) => c.uid === uid && (c.color || '#0284C7') === color);
            if (existing) existing.qty += 1;
            else cart.push({ uid: prod.uid, name: prod.name, price: prod.price, image: prod.image, color, qty: 1 });
            saveJson(STORAGE_KEYS.cart, cart);
            updateCartBadges();
            showToast(`Added "${prod.name}" to cart`);
        }

        function updateOrdersBadge() {
            const el = document.getElementById('flowHistoryCount');
            if (el) el.textContent = String(orders.length);
        }

        function formatOrderCode(index) {
            return `ORD-${String(index + 1).padStart(4, '0')}`;
        }

        function renderOrderConfirmationView() {
            const box = document.getElementById('orderConfirmContent');
            if (!box) return;
            if (!lastConfirmedOrder) {
                box.innerHTML = `<p class="text-xs text-gray-500 py-6">No order has been confirmed in this session yet. Complete Checkout to see confirmation details.</p>`;
                return;
            }
            const ord = lastConfirmedOrder;
            box.innerHTML = `<div class="w-14 h-14 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center text-2xl mx-auto"><i class="fa-solid fa-check"></i></div><div><span class="inline-block bg-sky-50 text-[#0284C7] font-black text-xs px-3 py-1 rounded-full mb-1">${ord.code}</span><h3 class="text-2xl font-black text-gray-900">Order Confirmed!</h3><p class="text-xs text-gray-500 mt-1">Thank you for your purchase. Your order has been saved to Order History.</p></div><div class="bg-[#F8FAFC] rounded-2xl p-4 text-left text-xs space-y-2 border border-gray-100"><div class="flex justify-between"><span class="text-gray-500">Customer:</span><span class="font-bold text-gray-900">${ord.customerName}</span></div><div class="flex justify-between"><span class="text-gray-500">Phone:</span><span class="font-bold text-gray-900">${ord.customerPhone}</span></div><div class="flex justify-between"><span class="text-gray-500">Address:</span><span class="font-bold text-gray-900">${ord.customerAddress}</span></div><div class="flex justify-between"><span class="text-gray-500">Items:</span><span class="font-bold text-gray-900">${ord.itemsCount}</span></div><div class="flex justify-between border-t border-gray-200 pt-2"><span class="font-bold text-gray-800">Grand Total:</span><span class="font-black text-[#0284C7] text-sm">$${Number(ord.total).toFixed(2)}</span></div></div><div class="flex flex-wrap justify-center gap-3 pt-2"><button id="goToHistoryBtn" type="button" class="px-5 py-2.5 rounded-xl bg-[#FEF3C7] text-[#B45309] font-extrabold text-xs hover:bg-[#FDE68A] transition">View Order History (${orders.length})</button><button id="continueShoppingFromConfirmBtn" type="button" class="px-5 py-2.5 rounded-xl bg-gray-900 text-white font-bold text-xs hover:bg-gray-800 transition">Continue Shopping</button></div>`;
            document.getElementById('goToHistoryBtn')?.addEventListener('click', () => setFlowStep('history'));
            document.getElementById('continueShoppingFromConfirmBtn')?.addEventListener('click', closeCheckoutFlow);
        }

        function renderOrderHistoryView() {
            const container = document.getElementById('ordersListContainer');
            updateOrdersBadge();
            if (!container) return;
            if (!orders.length) {
                container.innerHTML = `<div class="bg-white rounded-3xl p-10 text-center text-gray-500 text-xs space-y-2 border border-gray-100 shadow-xs"><i class="fa-solid fa-clock-rotate-left text-3xl text-gray-300"></i><p class="font-bold text-gray-700">No orders yet</p><p>Complete checkout to record orders here.</p></div>`;
                return;
            }
            container.innerHTML = [...orders].reverse().map((ord) => `<div class="bg-white border border-gray-100 rounded-3xl p-4 sm:p-5 shadow-xs space-y-2"><div class="flex items-center justify-between"><span class="font-black text-xs text-[#0284C7] bg-sky-50 px-3 py-1 rounded-full">${ord.code}</span><span class="text-[11px] font-bold text-emerald-700 bg-emerald-50 px-3 py-0.5 rounded-full">Confirmed • ${ord.date}</span></div><div class="text-xs text-gray-700"><span class="font-bold">${ord.customerName}</span> • ${ord.customerPhone}</div><p class="text-xs text-gray-500">${ord.customerAddress}</p><div class="border-t border-gray-100 pt-2 flex items-center justify-between text-xs"><span class="text-gray-600">${ord.itemsCount} item(s)</span><span class="font-black text-gray-900 text-sm">$${Number(ord.total).toFixed(2)}</span></div></div>`).join('');
        }

        async function validateAndPlaceOrder() {
            if (!IS_LOGGED_IN) {
                requireAuthForPurchase('place an order');
                return;
            }

            if (!cart.length) { showToast('Your cart is empty'); return; }
            const nameEl = document.getElementById('custName');
            const phoneEl = document.getElementById('custPhone');
            const addrEl = document.getElementById('custAddress');
            const errName = document.getElementById('errName');
            const errPhone = document.getElementById('errPhone');
            const errAddress = document.getElementById('errAddress');
            const nameVal = (nameEl?.value || '').trim();
            const phoneVal = (phoneEl?.value || '').trim();
            const addrVal = (addrEl?.value || '').trim();
            let valid = true;
            if (!nameVal) { errName?.classList.remove('hidden'); valid = false; } else { errName?.classList.add('hidden'); }
            if (phoneVal.length < 6) { errPhone?.classList.remove('hidden'); valid = false; } else { errPhone?.classList.add('hidden'); }
            if (addrVal.length < 4) { errAddress?.classList.remove('hidden'); valid = false; } else { errAddress?.classList.add('hidden'); }
            if (!valid) { showToast('Please fill all required shipping fields'); return; }

            const { grandTotal } = getCartTotals();
            const itemsCount = cart.reduce((s, i) => s + i.qty, 0);

            try {
                const response = await fetch(CHECKOUT_API_URL, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': CSRF_TOKEN,
                    },
                    body: JSON.stringify({
                        customer_name: nameVal,
                        customer_phone: phoneVal,
                        customer_address: addrVal,
                        items_count: itemsCount,
                        total: Number(grandTotal.toFixed(2)),
                    }),
                });

                if (response.status === 401 || response.status === 419) {
                    requireAuthForPurchase('place an order');
                    return;
                }
            } catch {}

            const code = formatOrderCode(orders.length);
            const newOrder = {
                code, customerName: nameVal, customerPhone: phoneVal, customerAddress: addrVal,
                itemsCount, total: Number(grandTotal.toFixed(2)), date: new Date().toLocaleDateString('en-CA'),
            };
            orders.push(newOrder);
            saveJson(STORAGE_KEYS.orders, orders);
            lastConfirmedOrder = newOrder;
            cart = [];
            promoDiscountRate = 0;
            const promoInput = document.getElementById('promoInput');
            const promoMsg = document.getElementById('promoMsg');
            if (promoInput) promoInput.value = '';
            if (promoMsg) promoMsg.classList.add('hidden');
            saveJson(STORAGE_KEYS.cart, cart);
            updateCartBadges();
            updateOrdersBadge();
            setFlowStep('confirm');
            showToast(`Order ${code} confirmed!`);
        }

        function updateWishlistBadge() {
            const el = document.getElementById('wishlistCount');
            if (el) el.textContent = String(wishlist.length);
        }

        function renderWishlistModal() {
            const container = document.getElementById('wishlistItemsContainer');
            updateWishlistBadge();
            if (!container) return;
            if (!wishlist.length) {
                container.innerHTML = `<div class="text-center py-10 text-gray-500 text-xs space-y-2"><i class="fa-regular fa-heart text-3xl text-gray-300"></i><p class="font-bold text-gray-700">No favorite items yet</p><p>Tap the heart icon on any product to save it here.</p></div>`;
                return;
            }
            container.innerHTML = wishlist.map((item) => `<div class="flex items-center gap-3 bg-gray-50 rounded-2xl p-3 border border-gray-100"><img src="${item.image}" alt="${item.name}" class="w-14 h-14 rounded-xl object-cover shrink-0"><div class="flex-1 min-w-0"><h4 class="text-xs font-bold text-gray-900 truncate">${item.name}</h4><p class="text-xs font-black text-orange-500">$${Number(item.price).toFixed(2)}</p></div><button type="button" class="wishlist-move-cart-btn px-3 py-1.5 rounded-xl bg-brand-dark text-white text-[11px] font-bold hover:bg-orange-500 transition" data-uid="${item.uid}">Add Cart</button><button type="button" class="wishlist-remove-btn text-gray-400 hover:text-red-500 p-1.5" data-uid="${item.uid}" aria-label="Remove favorite"><i class="fa-solid fa-xmark"></i></button></div>`).join('');
        }

        function toggleWishlist(uid) {
            const prod = productsMap.get(uid);
            if (!prod) return;
            const idx = wishlist.findIndex((w) => w.uid === uid);
            if (idx >= 0) { wishlist.splice(idx, 1); showToast(`Removed "${prod.name}" from favorites`); }
            else { wishlist.push({ uid: prod.uid, name: prod.name, price: prod.price, image: prod.image }); showToast(`Saved "${prod.name}" to favorites`); }
            saveJson(STORAGE_KEYS.wishlist, wishlist);
            updateWishlistBadge();
            renderNewArrivals();
            renderAllProducts();
            renderWishlistModal();
        }

        function setProductRating(uid, star) {
            ratings[uid] = Math.max(1, Math.min(5, Number(star) || 5));
            saveJson(STORAGE_KEYS.ratings, ratings);
            renderNewArrivals();
            renderAllProducts();
            showToast(`Rated ${ratings[uid]} star${ratings[uid] > 1 ? 's' : ''}`);
        }

        function setProductSwatch(uid, color) {
            swatches[uid] = color;
            saveJson(STORAGE_KEYS.swatches, swatches);
            renderNewArrivals();
            renderAllProducts();
        }

        document.getElementById('mobileMenuBtn')?.addEventListener('click', () => document.getElementById('mobileMenu')?.classList.toggle('hidden'));
        document.getElementById('searchToggle')?.addEventListener('click', () => {
            const bar = document.getElementById('searchBar');
            bar?.classList.toggle('hidden');
            if (bar && !bar.classList.contains('hidden')) document.getElementById('shopSearchInput')?.focus();
        });

        const searchInput = document.getElementById('shopSearchInput');
        searchInput?.addEventListener('input', (e) => {
            searchQuery = e.target.value || '';
            syncSearchClearButton();
            renderNewArrivals();
            renderAllProducts();
        });

        document.getElementById('searchSubmitBtn')?.addEventListener('click', () => {
            searchQuery = searchInput?.value || '';
            syncSearchClearButton();
            renderNewArrivals();
            renderAllProducts();
            document.getElementById('all-products')?.scrollIntoView({ behavior: 'smooth' });
        });

        document.getElementById('clearSearchBtn')?.addEventListener('click', () => {
            if (searchInput) searchInput.value = '';
            searchQuery = '';
            syncSearchClearButton();
            renderNewArrivals();
            renderAllProducts();
        });

        document.querySelectorAll('#allProductsFilter .filter-btn').forEach((btn) => {
            btn.addEventListener('click', () => {
                selectedCategory = btn.getAttribute('data-filter') || 'all';
                syncFilterButtons();
                renderAllProducts();
            });
        });

        document.querySelectorAll('#colorFilterBar .color-filter-btn').forEach((btn) => {
            btn.addEventListener('click', () => {
                selectedColorFilter = btn.getAttribute('data-color-filter') || 'all';
                syncColorFilterButtons();
                renderAllProducts();
            });
        });

        const arrivalSlider = document.getElementById('arrivalSlider');
        const scrollArrival = (dir) => {
            const cardWidth = arrivalSlider?.querySelector('div')?.clientWidth || 175;
            arrivalSlider?.scrollBy({ left: dir * (cardWidth + 16), behavior: 'smooth' });
        };

        document.getElementById('nextArrival')?.addEventListener('click', () => scrollArrival(1));
        document.getElementById('prevArrival')?.addEventListener('click', () => scrollArrival(-1));

        document.addEventListener('click', (e) => {
            const addBtn = e.target.closest('.add-to-cart-btn');
            if (addBtn) { const uid = addBtn.getAttribute('data-uid'); if (uid) addToCart(uid); return; }
            const wishBtn = e.target.closest('.wishlist-toggle-btn');
            if (wishBtn) { const uid = wishBtn.getAttribute('data-uid'); if (uid) toggleWishlist(uid); return; }
            const starBtn = e.target.closest('.rating-star');
            if (starBtn) { const uid = starBtn.getAttribute('data-uid'); const star = starBtn.getAttribute('data-star'); if (uid && star) setProductRating(uid, star); return; }
            const swatchBtn = e.target.closest('.color-swatch');
            if (swatchBtn) { const uid = swatchBtn.getAttribute('data-uid'); const color = swatchBtn.getAttribute('data-color'); if (uid && color) setProductSwatch(uid, color); }
        });

        document.getElementById('applyPromoBtn')?.addEventListener('click', () => {
            const code = (document.getElementById('promoInput')?.value || '').trim().toUpperCase();
            const msgEl = document.getElementById('promoMsg');
            if (code === 'SUMMER2026') {
                promoDiscountRate = 0.20;
                if (msgEl) { msgEl.textContent = '20% SUMMER2026 discount applied!'; msgEl.classList.remove('hidden', 'text-red-500'); msgEl.classList.add('text-emerald-600'); }
                showToast('20% discount applied!');
            } else {
                promoDiscountRate = 0;
                if (msgEl) { msgEl.textContent = 'Invalid code. Try SUMMER2026 for 20% off.'; msgEl.classList.remove('hidden', 'text-emerald-600'); msgEl.classList.add('text-red-500'); }
            }
            renderCheckoutView();
        });

        document.getElementById('cartBtn')?.addEventListener('click', () => openCheckoutFlow('cart'));
        document.getElementById('backToShopBtn')?.addEventListener('click', closeCheckoutFlow);
        document.getElementById('checkoutFlowBackdrop')?.addEventListener('click', closeCheckoutFlow);

        document.querySelectorAll('.flow-step-btn').forEach((btn) => {
            btn.addEventListener('click', () => { const step = btn.getAttribute('data-step'); if (step) setFlowStep(step); });
        });

        document.getElementById('proceedToCheckoutBtn')?.addEventListener('click', () => {
            if (!IS_LOGGED_IN) { requireAuthForPurchase('proceed to checkout'); return; }
            if (!cart.length) { showToast('Your cart is empty'); return; }
            setFlowStep('checkout');
        });

        document.getElementById('cartItemsContainer')?.addEventListener('click', (e) => {
            const qtyBtn = e.target.closest('.cart-qty-btn');
            if (qtyBtn) {
                const uid = qtyBtn.getAttribute('data-uid');
                const color = qtyBtn.getAttribute('data-color') || '#0284C7';
                const delta = Number(qtyBtn.getAttribute('data-delta')) || 0;
                const item = cart.find((c) => c.uid === uid && (c.color || '#0284C7') === color);
                if (item) {
                    item.qty += delta;
                    if (item.qty <= 0) cart = cart.filter((c) => !(c.uid === uid && (c.color || '#0284C7') === color));
                    saveJson(STORAGE_KEYS.cart, cart);
                    renderCartView();
                }
                return;
            }
            const remBtn = e.target.closest('.cart-remove-btn');
            if (remBtn) {
                const uid = remBtn.getAttribute('data-uid');
                const color = remBtn.getAttribute('data-color') || '#0284C7';
                cart = cart.filter((c) => !(c.uid === uid && (c.color || '#0284C7') === color));
                saveJson(STORAGE_KEYS.cart, cart);
                renderCartView();
            }
        });

        document.getElementById('clearCartBtn')?.addEventListener('click', () => {
            cart = []; promoDiscountRate = 0; saveJson(STORAGE_KEYS.cart, cart); renderCartView(); showToast('Cart cleared');
        });

        document.getElementById('placeOrderBtn')?.addEventListener('click', validateAndPlaceOrder);

        const wishlistModal = document.getElementById('wishlistModal');
        document.getElementById('wishlistBtn')?.addEventListener('click', () => { renderWishlistModal(); wishlistModal?.classList.remove('hidden'); wishlistModal?.classList.add('flex'); });
        document.getElementById('closeWishlistBtn')?.addEventListener('click', () => { wishlistModal?.classList.add('hidden'); wishlistModal?.classList.remove('flex'); });
        document.getElementById('wishlistBackdrop')?.addEventListener('click', () => { wishlistModal?.classList.add('hidden'); wishlistModal?.classList.remove('flex'); });

        document.getElementById('wishlistItemsContainer')?.addEventListener('click', (e) => {
            const moveBtn = e.target.closest('.wishlist-move-cart-btn');
            if (moveBtn) {
                if (!IS_LOGGED_IN) { requireAuthForPurchase('add items to cart'); return; }
                const uid = moveBtn.getAttribute('data-uid');
                if (uid) addToCart(uid);
                return;
            }
            const remBtn = e.target.closest('.wishlist-remove-btn');
            if (remBtn) {
                const uid = remBtn.getAttribute('data-uid');
                wishlist = wishlist.filter((w) => w.uid !== uid);
                saveJson(STORAGE_KEYS.wishlist, wishlist);
                updateWishlistBadge();
                renderNewArrivals();
                renderAllProducts();
                renderWishlistModal();
            }
        });

        document.getElementById('newsletterForm')?.addEventListener('submit', (e) => {
            e.preventDefault();
            const emailInput = document.getElementById('newsletterEmail');
            const val = (emailInput?.value || '').trim();
            if (!val || !val.includes('@')) { showToast('Please enter a valid email address'); return; }
            if (emailInput) emailInput.value = '';
            showToast('Subscribed to CollectionTrend newsletter!');
        });

        updateCartBadges();
        updateWishlistBadge();
        updateOrdersBadge();
        renderNewArrivals();
        renderAllProducts();
    </script>
</body>
</html>
