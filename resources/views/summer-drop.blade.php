<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Summer Drop Collection 2026 - Collection Trend</title>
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
                            red: '#84afcc',
                            yellow: '#83cee0',
                            orange: '#64b5eb',
                            dark: '#111111',
                            grayBg: '#F8FAFC'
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
<body class="bg-brand-grayBg text-gray-900 antialiased flex flex-col min-h-screen">

    

    <!-- Top Navbar -->
    <header class="sticky top-0 z-50 bg-white/95 backdrop-blur-md border-b border-gray-100 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 md:h-20">
                
                <!-- Left: Navigation Links -->
                <div class="flex items-center space-x-4 lg:space-x-8">
                    <button id="mobileMenuBtn" class="lg:hidden text-gray-700 hover:text-brand-blue p-2 rounded-lg hover:bg-gray-100 transition">
                        <i class="fa-solid fa-bars text-xl"></i>
                    </button>
                    
                    <nav class="hidden lg:flex items-center space-x-6 text-sm font-semibold text-gray-700">
                        <a href="{{ route('home') }}" class="hover:text-brand-blue transition">Home</a>
                        
                        <a href="{{ route('summer.drop') }}" class="text-brand-blue font-bold transition relative py-1 flex items-center gap-1">
                            <span>Summer Drop</span>
                            <span class="flex h-2 w-2">
                              <span class="animate-ping absolute inline-flex h-2 w-2 rounded-full bg-brand-red opacity-75"></span>
                              <span class="relative inline-flex rounded-full h-2 w-2 bg-brand-red"></span>
                            </span>
                        </a>
                        <a href="{{ route('shop') }}" class="hover:text-brand-blue transition">Shop</a>
                        <a href="{{ route('collections') }}#collections" class="hover:text-brand-blue transition">Collections</a>
                        <a href="{{ route('contact') }}#sale" class="hover:text-brand-blue transition">Sale</a>
                        <a href="{{ route('about') }}" class="hover:text-brand-blue transition">About</a>
                    </nav>
                </div>

                <!-- Center: Brand Logo -->
                <div class="flex-1 flex justify-center lg:flex-none">
                    <a href="{{ route('home') }}" class="text-2xl sm:text-3xl font-serif italic font-extrabold tracking-tight text-gray-900 group flex items-center gap-1.5">
                        <span class="text-brand-blue group-hover:text-brand-sky transition">Collection</span>
                        <span class="text-gray-800 font-sans font-black tracking-widest text-xs uppercase bg-yellow-300 px-1.5 py-0.5 rounded shadow-sm">TREND</span>
                    </a>
                </div>

                <!-- Right: Action Icons -->
                <div class="flex items-center space-x-2 sm:space-x-4">
                    <div class="hidden md:flex items-center space-x-2 border-r border-gray-200 pr-3 mr-1">
                       
                        <a href="{{ route('login') }}" class="text-xs font-bold text-gray-700 hover:text-brand-blue px-3 py-2 rounded-lg hover:bg-gray-100 transition">
                            Sign In
                        </a>
                        <!-- ដាក់ជា Link ទៅកាន់ទំព័រ Signup -->
                        <a href="{{ route('signup') }}" class="text-xs font-bold bg-brand-blue text-white px-4 py-2 rounded-full hover:bg-sky-600 transition shadow-sm">
                            Sign Up
                        </a>
                    </div>
                    </div>

                    <button id="searchToggle" class="text-gray-700 hover:text-brand-blue p-2 rounded-full hover:bg-sky-50 transition relative">
                        <i class="fa-solid fa-magnifying-glass text-lg sm:text-xl"></i>
                    </button>

                    <a href="#wishlist" class="text-gray-700 hover:text-brand-red p-2 rounded-full hover:bg-red-50 transition relative hidden sm:block">
                        <i class="fa-regular fa-heart text-lg sm:text-xl"></i>
                        <span class="absolute top-1 right-1 bg-brand-red text-white text-[10px] font-bold w-4 h-4 rounded-full flex items-center justify-center">0</span>
                    </a>

                    <button id="cartBtn" class="text-gray-700 hover:text-brand-blue p-2 rounded-full hover:bg-sky-50 transition relative">
                        <i class="fa-solid fa-bag-shopping text-lg sm:text-xl"></i>
                        <span class="absolute top-0 right-0 bg-brand-red text-white text-[11px] font-extrabold w-5 h-5 rounded-full flex items-center justify-center shadow-md">2</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Navigation Menu -->
        <div id="mobileMenu" class="hidden lg:hidden bg-white border-b border-gray-200 px-4 pt-2 pb-6 space-y-3 shadow-xl">
            <a href="{{ route('home') }}" class="block py-2 text-base font-semibold text-gray-800 border-b border-gray-100">Home</a>
            <a href="{{ route('shop') }}" class="block py-2 text-base font-semibold text-gray-800 border-b border-gray-100">Shop</a>
            <a href="{{ route('summer.drop') }}" class="block py-2 text-base font-semibold text-brand-blue border-b border-gray-100">Summer Drop 🔥</a>
            <a href="{{ route('home') }}#collections" class="block py-2 text-base font-semibold text-gray-800 border-b border-gray-100">Collections</a>
            <a href="{{ route('home') }}#sale" class="block py-2 text-base font-semibold text-brand-red">Sale</a>
        </div>

        <!-- Search Bar Overlay -->
        <div id="searchBar" class="hidden border-t border-gray-100 bg-sky-50 px-4 py-3">
            <div class="max-w-3xl mx-auto flex items-center bg-white rounded-full px-4 py-2 shadow-inner border border-gray-200">
                <i class="fa-solid fa-magnifying-glass text-gray-400 mr-3"></i>
                <input type="text" placeholder="Search summer dresses, hats, sunglasses..." class="w-full text-sm outline-none bg-transparent text-gray-800">
                <button class="text-xs bg-brand-blue text-white font-bold px-4 py-1.5 rounded-full hover:bg-sky-600 transition">Search</button>
            </div>
        </div>
    </header>

    <!-- Summer Drop Hero Banner Section -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8">
        <div class="relative rounded-3xl bg-gradient-to-r from-amber-500 via-orange-500 to-rose-500 p-8 sm:p-14 text-white overflow-hidden shadow-xl border border-orange-200">
            <div class="absolute -right-10 -bottom-10 w-96 h-96 bg-white/10 rounded-full blur-2xl"></div>
            <div class="absolute left-1/3 -top-10 w-64 h-64 bg-yellow-300/20 rounded-full blur-3xl"></div>

            <div class="relative z-10 max-w-2xl space-y-4">
                <div class="inline-flex items-center gap-2 bg-black/20 backdrop-blur-md text-yellow-300 text-xs font-black uppercase px-4 py-1.5 rounded-full border border-white/10 tracking-widest">
                    <i class="fa-solid fa-fire text-amber-400"></i> Summer Drop 2026 Collection
                </div>
                <h1 class="text-4xl sm:text-6xl font-black tracking-tight leading-none">
                    Fresh Styles For The Sunshine Season
                </h1>
                <p class="text-orange-50 text-sm sm:text-base font-medium max-w-lg">
                    Discover our exclusive range of vibrant summer outfits, breathable fabrics, and high-fashion accessories built for sunny days.
                </p>

                <!-- Countdown Timer -->
                <div class="pt-4 flex items-center gap-3 flex-wrap">
                    <span class="text-xs font-bold uppercase tracking-wider text-orange-100">Drop Ends In:</span>
                    <div class="flex items-center gap-2 text-gray-900">
                        <div class="bg-white/90 backdrop-blur px-3 py-1.5 rounded-xl text-center shadow-sm"><span class="block font-black text-sm">04</span><span class="text-[8px] uppercase tracking-wider text-gray-500">Days</span></div>
                        <span class="font-black text-white">:</span>
                        <div class="bg-white/90 backdrop-blur px-3 py-1.5 rounded-xl text-center shadow-sm"><span class="block font-black text-sm">18</span><span class="text-[8px] uppercase tracking-wider text-gray-500">Hours</span></div>
                        <span class="font-black text-white">:</span>
                        <div class="bg-white/90 backdrop-blur px-3 py-1.5 rounded-xl text-center shadow-sm"><span class="block font-black text-sm">42</span><span class="text-[8px] uppercase tracking-wider text-gray-500">Mins</span></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Filter Bar -->
    <!-- <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-2">
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100 flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-2 sm:gap-3 overflow-x-auto no-scrollbar w-full sm:w-auto">
                <button class="bg-brand-dark text-white text-xs font-bold px-4 py-2 rounded-xl shrink-0 shadow-sm">All Summer Items</button>
                <button class="bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold px-4 py-2 rounded-xl shrink-0 transition">Swimwear & Dresses</button>
                <button class="bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold px-4 py-2 rounded-xl shrink-0 transition">Summer Hats & Caps</button>
                <button class="bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold px-4 py-2 rounded-xl shrink-0 transition">Sunglasses</button>
            </div>

            <div class="flex items-center gap-2 ml-auto">
                <span class="text-xs text-gray-500 font-bold hidden sm:inline">Sort By:</span>
                <select class="bg-gray-50 border border-gray-200 text-xs font-bold text-gray-800 rounded-xl px-3 py-2 outline-none focus:border-brand-blue">
                    <option value="featured">Featured Drop</option>
                    <option value="newest">Newest Arrivals</option>
                    <option value="price-low">Price: Low to High</option>
                </select>
            </div>
        </div>
    </section> -->

    <!-- Product Grid Section -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex-1 w-full">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-black text-gray-900">Trending Summer Items</h2>
            <span class="text-xs font-bold text-gray-500">Showing 4 exclusive items</span>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-6">
            
            <!-- Product 1 -->
            <div class="bg-white rounded-3xl p-3 sm:p-4 shadow-sm border border-gray-100 flex flex-col justify-between group hover:shadow-md transition">
                <div class="relative overflow-hidden rounded-2xl bg-gray-100 mb-3 h-48 sm:h-64">
                    <span class="absolute top-3 left-3 bg-rose-500 text-white text-[10px] font-black uppercase px-2.5 py-1 rounded-full z-10 shadow">HOT DROP</span>
                    <button class="absolute top-3 right-3 w-8 h-8 bg-white/80 hover:bg-white rounded-full flex items-center justify-center text-gray-600 hover:text-red-500 shadow transition z-10"><i class="fa-regular fa-heart"></i></button>
                    <img src="https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?w=400" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                </div>
                <div>
                    <h3 class="font-bold text-xs sm:text-sm text-gray-800 mb-1">Yellow Summer Dress</h3>
                    <div class="flex items-center gap-2 mb-2">
                        <span class="font-black text-gray-900 text-sm sm:text-base">$49.99</span>
                        <span class="text-xs text-gray-400 line-through">$69.99</span>
                    </div>
                    <div class="flex items-center text-amber-400 gap-0.5 text-[10px] mb-3">
                        <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                        <span class="text-gray-500 font-bold ml-1">(142)</span>
                    </div>
                </div>
                <button class="w-full py-2.5 bg-brand-dark text-white rounded-xl text-xs font-bold hover:bg-orange-500 transition flex items-center justify-center gap-1.5 shadow">
                    <i class="fa-solid fa-cart-shopping"></i> <span>Add to Cart</span>
                </button>
            </div>

            <!-- Product 2 -->
            <div class="bg-white rounded-3xl p-3 sm:p-4 shadow-sm border border-gray-100 flex flex-col justify-between group hover:shadow-md transition">
                <div class="relative overflow-hidden rounded-2xl bg-gray-100 mb-3 h-48 sm:h-64">
                    <span class="absolute top-3 left-3 bg-amber-500 text-white text-[10px] font-black uppercase px-2.5 py-1 rounded-full z-10 shadow">SUMMER SPECIAL</span>
                    <button class="absolute top-3 right-3 w-8 h-8 bg-white/80 hover:bg-white rounded-full flex items-center justify-center text-gray-600 hover:text-red-500 shadow transition z-10"><i class="fa-regular fa-heart"></i></button>
                    <img src="https://i.pinimg.com/736x/5d/68/df/5d68df8292e769e09293ef0fcfb12df8.jpg" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                </div>
                <div>
                    <h3 class="font-bold text-xs sm:text-sm text-gray-800 mb-1">Classic Straw Sun Hat</h3>
                    <div class="flex items-center gap-2 mb-2">
                        <span class="font-black text-gray-900 text-sm sm:text-base">$24.99</span>
                    </div>
                    <div class="flex items-center text-amber-400 gap-0.5 text-[10px] mb-3">
                        <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star-half-stroke"></i>
                        <span class="text-gray-500 font-bold ml-1">(96)</span>
                    </div>
                </div>
                <button class="w-full py-2.5 bg-brand-dark text-white rounded-xl text-xs font-bold hover:bg-orange-500 transition flex items-center justify-center gap-1.5 shadow">
                    <i class="fa-solid fa-cart-shopping"></i> <span>Add to Cart</span>
                </button>
            </div>

            <!-- Product 3 -->
            <div class="bg-white rounded-3xl p-3 sm:p-4 shadow-sm border border-gray-100 flex flex-col justify-between group hover:shadow-md transition">
                <div class="relative overflow-hidden rounded-2xl bg-gray-100 mb-3 h-48 sm:h-64">
                    <span class="absolute top-3 left-3 bg-brand-dark text-white text-[10px] font-black uppercase px-2.5 py-1 rounded-full z-10 shadow">LIMITED</span>
                    <button class="absolute top-3 right-3 w-8 h-8 bg-white/80 hover:bg-white rounded-full flex items-center justify-center text-gray-600 hover:text-red-500 shadow transition z-10"><i class="fa-regular fa-heart"></i></button>
                    <img src="https://images.unsplash.com/photo-1572635196237-14b3f281503f?w=400" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                </div>
                <div>
                    <h3 class="font-bold text-xs sm:text-sm text-gray-800 mb-1">Retro Aviator Sunglasses</h3>
                    <div class="flex items-center gap-2 mb-2">
                        <span class="font-black text-gray-900 text-sm sm:text-base">$39.99</span>
                        <span class="text-xs text-gray-400 line-through">$55.00</span>
                    </div>
                    <div class="flex items-center text-amber-400 gap-0.5 text-[10px] mb-3">
                        <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                        <span class="text-gray-500 font-bold ml-1">(210)</span>
                    </div>
                </div>
                <button class="w-full py-2.5 bg-brand-dark text-white rounded-xl text-xs font-bold hover:bg-orange-500 transition flex items-center justify-center gap-1.5 shadow">
                    <i class="fa-solid fa-cart-shopping"></i> <span>Add to Cart</span>
                </button>
            </div>

            <!-- Product 4 -->
            <div class="bg-white rounded-3xl p-3 sm:p-4 shadow-sm border border-gray-100 flex flex-col justify-between group hover:shadow-md transition">
                <div class="relative overflow-hidden rounded-2xl bg-gray-100 mb-3 h-48 sm:h-64">
                    <span class="absolute top-3 left-3 bg-orange-500 text-white text-[10px] font-black uppercase px-2.5 py-1 rounded-full z-10 shadow">-30%</span>
                    <button class="absolute top-3 right-3 w-8 h-8 bg-white/80 hover:bg-white rounded-full flex items-center justify-center text-gray-600 hover:text-red-500 shadow transition z-10"><i class="fa-regular fa-heart"></i></button>
                    <img src="https://i.pinimg.com/736x/45/31/d9/4531d9ab5537cb330a8ce4c2b2dadee5.jpg" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                </div>
                <div>
                    <h3 class="font-bold text-xs sm:text-sm text-gray-800 mb-1">Breezy Linen Shorts</h3>
                    <div class="flex items-center gap-2 mb-2">
                        <span class="font-black text-gray-900 text-sm sm:text-base">$29.99</span>
                        <span class="text-xs text-gray-400 line-through">$42.99</span>
                    </div>
                    <div class="flex items-center text-amber-400 gap-0.5 text-[10px] mb-3">
                        <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-regular fa-star"></i>
                        <span class="text-gray-500 font-bold ml-1">(64)</span>
                    </div>
                </div>
                <button class="w-full py-2.5 bg-brand-dark text-white rounded-xl text-xs font-bold hover:bg-orange-500 transition flex items-center justify-center gap-1.5 shadow">
                    <i class="fa-solid fa-cart-shopping"></i> <span>Add to Cart</span>
                </button>
            </div>

        </div>
    </section>

    <!-- Footer -->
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
                        <li><a href="{{ route('summer.drop') }}" class="hover:text-white transition">Summer Drop</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold text-xs uppercase tracking-wider mb-4 text-orange-400">Categories</h4>
                    <ul class="space-y-2 text-xs text-gray-400">
                        <li><a href="#" class="hover:text-white transition">Fashion</a></li>
                        <li><a href="#" class="hover:text-white transition">Dresses</a></li>
                        <li><a href="#" class="hover:text-white transition">Summer Caps</a></li>
                        <li><a href="#" class="hover:text-white transition">Accessories</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold text-xs uppercase tracking-wider mb-3 text-orange-400">Newsletter</h4>
                    <p class="text-xs text-gray-400 mb-3">Get the latest updates, offers and style tips.</p>
                    <form class="flex items-center bg-gray-900 rounded-full border border-gray-800 p-1">
                        <input type="email" placeholder="Your email address" class="w-full bg-transparent text-xs text-white px-3 outline-none">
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

    <!-- Scripts -->
    <script>
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const mobileMenu = document.getElementById('mobileMenu');
        if (mobileMenuBtn && mobileMenu) {
            mobileMenuBtn.addEventListener('click', () => mobileMenu.classList.toggle('hidden'));
        }

        const searchToggle = document.getElementById('searchToggle');
        const searchBar = document.getElementById('searchBar');
        if (searchToggle && searchBar) {
            searchToggle.addEventListener('click', () => searchBar.classList.toggle('hidden'));
        }
    </script>
</body>
</html>