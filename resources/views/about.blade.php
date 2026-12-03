<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Collection Trend</title>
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
</head>
<body class="bg-gray-50 text-gray-800 antialiased selection:bg-brand-sky selection:text-white flex flex-col min-h-screen">

    @php
        $isAuthenticatedUser = \Illuminate\Support\Facades\Auth::check()
            || session()->has('user_id')
            || session()->has('user_email')
            || session()->has('user_name');
        $currentUserName = auth()->user()->name ?? session('user_name') ?? null;
    @endphp

    <!-- 1. Top Navbar (Matching welcome.blade.php) -->
    <header class="sticky top-0 z-50 bg-white/95 backdrop-blur-md border-b border-gray-100 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-2.5 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 md:h-20 gap-1 sm:gap-2">
                
                <!-- Left: Hamburger & Navigation Links -->
                <div class="flex items-center space-x-2 sm:space-x-4 lg:space-x-8 shrink-0">
                    <button id="mobileMenuBtn" type="button" class="lg:hidden text-gray-700 hover:text-brand-blue p-1.5 sm:p-2 rounded-lg hover:bg-gray-100 transition" aria-label="Toggle navigation menu">
                        <i class="fa-solid fa-bars text-lg sm:text-xl"></i>
                    </button>
                    
                    <nav class="hidden lg:flex items-center space-x-6 text-sm font-semibold text-gray-700">
                        <a href="{{ route('home') }}" class="hover:text-brand-blue transition flex items-center gap-1 group">
                            <span>Home</span>
                            
                        </a>
                        
                        <a href="{{ route('summer.drop') }}" class="hover:text-brand-blue transition flex items-center gap-1 group">
                            <span>Summer Drop</span>
                            
                        </a>
                        <a href="{{ route('shop') }}" class="hover:text-brand-blue transition flex items-center gap-1 group">
                            <span>Shop</span>
                            
                        </a>
                        <a href="{{ route('collections') }}" class="hover:text-brand-blue transition flex items-center gap-1 group">
                            <span>Collections</span>
                            
                        </a>
                        <a href="{{ route('contact') }}" class="hover:text-brand-blue transition flex items-center gap-1 group">
                            <span>Contact</span>
                            
                        </a>
                        <a href="{{ route('about') }}" class="text-brand-blue font-bold transition">
                            <span>About</span>
                            
                        </a>
                    </nav>
                </div>
                <!-- Center: Brand Logo -->
                <div class="flex-1 flex justify-center lg:flex-none min-w-0">
                    <a href="{{ route('home') }}" class="text-base sm:text-2xl lg:text-3xl font-serif italic font-extrabold tracking-tight text-gray-900 group flex items-center gap-1 truncate">
                        <span class="text-brand-blue group-hover:text-brand-sky transition truncate">Collection</span>
                        <span class="hidden sm:inline-block text-gray-800 font-sans font-black tracking-widest text-xs uppercase bg-yellow-300 px-1.5 py-0.5 rounded shadow-sm">Trend</span>
                    </a>
                </div>

                <!-- Right: Login/Signup & Action Icons -->
                <div class="flex items-center space-x-1 sm:space-x-4 shrink-0">
                    <div class="flex items-center space-x-1 sm:space-x-2 border-r border-gray-200 pr-1.5 sm:pr-3 mr-0.5 sm:mr-1">
                        @if($isAuthenticatedUser && $currentUserName)
                            <a href="{{ route('account') }}" class="text-[10px] sm:text-xs font-bold text-brand-blue hover:underline px-1.5 sm:px-2 py-1 sm:py-1.5 transition max-w-[90px] sm:max-w-[120px] truncate">
                                Hi, {{ $currentUserName }}
                            </a>
                            <form method="POST" action="{{ route('logout') }}" class="inline">
                                @csrf
                                <button type="submit" class="text-[10px] sm:text-xs font-bold text-gray-600 hover:text-brand-red px-1.5 sm:px-2.5 py-1 sm:py-1.5 rounded-lg hover:bg-red-50 transition">
                                    Logout
                                </button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="text-[10px] sm:text-xs font-bold text-gray-700 hover:text-brand-blue px-1.5 sm:px-3 py-1 sm:py-2 rounded-lg hover:bg-gray-100 transition whitespace-nowrap">
                                Sign In
                            </a>
                            <!-- ដាក់ជា Link ទៅកាន់ទំព័រ Signup -->
                            <a href="{{ route('signup') }}" class="text-[10px] sm:text-xs font-bold bg-brand-blue text-white px-2 sm:px-4 py-1 sm:py-2 rounded-full hover:bg-sky-600 transition shadow-sm whitespace-nowrap">
                                Sign Up
                            </a>
                        @endif
                    </div>

                    <button id="searchToggle" type="button" class="text-gray-700 hover:text-brand-blue p-1.5 sm:p-2 rounded-full hover:bg-sky-50 transition relative" aria-label="Search">
                        <i class="fa-solid fa-magnifying-glass text-base sm:text-xl"></i>
                    </button>

                    <a href="#wishlist" class="text-gray-700 hover:text-brand-red p-1.5 sm:p-2 rounded-full hover:bg-red-50 transition relative hidden sm:block" aria-label="Wishlist">
                        <i class="fa-regular fa-heart text-base sm:text-xl"></i>
                        <span id="wishlistCount" class="absolute top-1 right-1 bg-brand-red text-white text-[10px] font-bold w-4 h-4 rounded-full flex items-center justify-center">0</span>
                    </a>

                    <a href="{{ route('shop') }}" id="cartBtn" class="text-gray-700 hover:text-brand-blue p-1.5 sm:p-2 rounded-full hover:bg-sky-50 transition relative" aria-label="Cart">
                        <i class="fa-solid fa-bag-shopping text-base sm:text-xl"></i>
                        <span id="cartCount" class="absolute top-0 right-0 bg-brand-red text-white text-[10px] sm:text-[11px] font-extrabold w-4 h-4 sm:w-5 sm:h-5 rounded-full flex items-center justify-center shadow-md">2</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Hidden Mobile Navigation Drawer -->
        <div id="mobileMenu" class="hidden lg:hidden bg-white border-b border-gray-200 px-4 pt-2 pb-6 space-y-3 shadow-xl transition-all">
            <a href="{{ route('home') }}" class="block py-2 text-base font-semibold text-gray-800 hover:text-brand-blue border-b border-gray-100">Home</a>
            <a href="{{ route('shop') }}" class="block py-2 text-base font-semibold text-gray-800 hover:text-brand-blue border-b border-gray-100">Shop</a>
            <a href="{{ route('summer.drop') }}" class="block py-2 text-base font-semibold text-gray-800 hover:text-brand-blue border-b border-gray-100">Summer Drop</a>
            <a href="{{ route('collections') }}" class="block py-2 text-base font-semibold text-gray-800 hover:text-brand-blue border-b border-gray-100">Collections</a>
            <a href="{{ route('contact') }}" class="block py-2 text-base font-semibold text-gray-800 hover:text-brand-blue border-b border-gray-100">Contact</a>
            <a href="{{ route('about') }}" class="block py-2 text-base font-bold text-brand-blue border-b border-gray-100">About</a>
        </div>

        <!-- Search Overlay Input -->
        <div id="searchBar" class="hidden border-t border-gray-100 bg-sky-50 px-4 py-3 transition-all">
            <div class="max-w-3xl mx-auto">
                <form action="{{ route('shop') }}" method="GET" class="flex items-center bg-white rounded-full px-4 py-2 shadow-inner border border-gray-200">
                    <i class="fa-solid fa-magnifying-glass text-gray-400 mr-3"></i>
                    <input type="text" name="search" autocomplete="off" placeholder="Search summer dresses, beach wear, accessories..." class="w-full text-sm outline-none bg-transparent text-gray-800 placeholder-gray-400">
                    <button type="submit" class="text-xs bg-brand-blue text-white font-bold px-4 py-1.5 rounded-full hover:bg-sky-600 transition">Search</button>
                </form>
            </div>
        </div>
    </header>

    <!-- 2. Hero Section -->
    <section class="relative bg-gradient-to-br from-sky-400 via-brand-sky to-brand-blue text-white py-16 sm:py-24 overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center max-w-3xl">
            
            <h1 class="text-4xl sm:text-6xl font-serif italic font-extrabold leading-tight mb-6 drop-shadow-sm">
                Redefining Modern <span class="text-yellow-300 not-italic font-sans font-black">Summer Fashion</span>
            </h1>
            <p class="text-sky-100 text-base sm:text-lg font-medium leading-relaxed">
                Born in Phnom Penh, Collection Trend brings effortless style, breathable fabrics, and bold confidence to every wardrobe across Cambodia and beyond.
            </p>
        </div>
        <!-- Decorative blobs -->
        <div class="absolute -bottom-24 -left-24 w-72 h-72 bg-yellow-300/20 rounded-full blur-3xl"></div>
        <div class="absolute -top-24 -right-24 w-72 h-72 bg-white/10 rounded-full blur-3xl"></div>
    </section>

    <!-- 3. Brand Story Split Section -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-20">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            
            <!-- Left Image Grid -->
            <div class="lg:col-span-6 grid grid-cols-2 gap-4">
                <div class="space-y-4">
                    <img src="https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=600&q=80" alt="Fashion Studio" class="w-full h-64 sm:h-72 object-cover rounded-3xl shadow-lg">
                    <div class="bg-brand-yellow p-6 rounded-3xl text-gray-900 shadow-md">
                        <p class="text-3xl font-black mb-1">50K+</p>
                        <p class="text-xs font-bold uppercase tracking-wider text-gray-800">Happy Customers</p>
                    </div>
                </div>
                <div class="space-y-4 pt-8">
                    <div class="bg-brand-blue p-6 rounded-3xl text-white shadow-md">
                        <p class="text-3xl font-black mb-1">100%</p>
                        <p class="text-xs font-bold uppercase tracking-wider text-sky-100">Curated Quality</p>
                    </div>
                    <img src="https://images.unsplash.com/photo-1490481651871-ab68de25d43d?auto=format&fit=crop&w=600&q=80" alt="Summer Collection" class="w-full h-64 sm:h-72 object-cover rounded-3xl shadow-lg">
                </div>
            </div>

            <!-- Right Text Content -->
            <div class="lg:col-span-6 space-y-6">
                <p class="text-xs font-extrabold uppercase tracking-widest text-brand-blue">Who We Are</p>
                <h2 class="text-3xl sm:text-4xl font-serif italic font-extrabold text-gray-900 leading-tight">
                    Crafted for Sunny Days & Everyday Confidence
                </h2>
                <p class="text-gray-600 text-sm sm:text-base leading-relaxed">
                    Founded with a simple mission—to make high-street fashion accessible, comfortable, and expressive—Collection Trend has grown from a small local boutique into a vibrant online fashion destination.
                </p>
                <p class="text-gray-600 text-sm sm:text-base leading-relaxed">
                    Whether you're heading to the coast, exploring the city, or dressing up for a casual weekend, every piece in our collection is thoughtfully selected for tropical comfort and timeless appeal.
                </p>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                    <div class="flex items-start gap-3 bg-white p-4 rounded-2xl border border-gray-100 shadow-sm">
                        <div class="w-10 h-10 rounded-xl bg-sky-100 text-brand-blue flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-leaf"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-sm text-gray-900">Breathable Fabrics</h4>
                            <p class="text-xs text-gray-500 mt-0.5">Designed specifically for warm tropical weather.</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3 bg-white p-4 rounded-2xl border border-gray-100 shadow-sm">
                        <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-sparkles"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-sm text-gray-900">Fresh Drops Weekly</h4>
                            <p class="text-xs text-gray-500 mt-0.5">Always ahead of the latest seasonal trends.</p>
                        </div>
                    </div>
                </div>

                <div class="pt-4">
                    <a href="{{ route('shop') }}" class="inline-flex items-center gap-2 bg-gray-900 text-white font-extrabold text-xs uppercase tracking-wider px-7 py-4 rounded-full hover:bg-brand-blue transition shadow-lg">
                        <span>Explore Our Shop</span>
                        <i class="fa-solid fa-arrow-right text-xs"></i>
                    </a>
                </div>
            </div>

        </div>
    </section>

    <!-- 4. Core Values Section -->
    <section class="bg-white border-y border-gray-100 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <span class="text-xs font-extrabold uppercase tracking-widest text-brand-blue">Why Choose Us</span>
                <h2 class="text-3xl sm:text-4xl font-serif italic font-extrabold text-gray-900 mt-2">Our Core Values</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Value 1 -->
                <div class="bg-gray-50 p-8 rounded-3xl border border-gray-100 hover:shadow-md transition">
                    <div class="w-14 h-14 bg-sky-100 text-brand-blue rounded-2xl flex items-center justify-center text-2xl mb-6">
                        <i class="fa-solid fa-gem"></i>
                    </div>
                    <h3 class="text-xl font-black text-gray-900 mb-3">Uncompromised Quality</h3>
                    <p class="text-sm text-gray-600 leading-relaxed">
                        Every stitch, button, and fabric is inspected before reaching your doorstep to ensure long-lasting comfort and fit.
                    </p>
                </div>

                <!-- Value 2 -->
                <div class="bg-gray-50 p-8 rounded-3xl border border-gray-100 hover:shadow-md transition">
                    <div class="w-14 h-14 bg-red-100 text-brand-red rounded-2xl flex items-center justify-center text-2xl mb-6">
                        <i class="fa-solid fa-heart"></i>
                    </div>
                    <h3 class="text-xl font-black text-gray-900 mb-3">Customer First</h3>
                    <p class="text-sm text-gray-600 leading-relaxed">
                        From fast delivery across Cambodia to easy exchanges and responsive 24/7 support, your satisfaction drives everything we do.
                    </p>
                </div>

                <!-- Value 3 -->
                <div class="bg-gray-50 p-8 rounded-3xl border border-gray-100 hover:shadow-md transition">
                    <div class="w-14 h-14 bg-yellow-100 text-amber-600 rounded-2xl flex items-center justify-center text-2xl mb-6">
                        <i class="fa-solid fa-tags"></i>
                    </div>
                    <h3 class="text-xl font-black text-gray-900 mb-3">Accessible Style</h3>
                    <p class="text-sm text-gray-600 leading-relaxed">
                        Looking great shouldn't break the bank. We offer fair, transparent pricing with regular seasonal drops and member perks.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. CTA Banner -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="bg-gradient-to-r from-brand-blue to-sky-500 rounded-3xl p-8 sm:p-14 text-white text-center shadow-xl relative overflow-hidden">
            <div class="relative z-10 max-w-2xl mx-auto space-y-5">
                <h2 class="text-3xl sm:text-4xl font-serif italic font-extrabold">Ready to Refresh Your Wardrobe?</h2>
                <p class="text-sky-100 text-sm sm:text-base font-medium">
                    Discover our latest Summer 2026 pieces and get 20% off your first order with code <strong>SUMMER2026</strong>.
                </p>
                <div class="flex flex-wrap justify-center gap-4 pt-2">
                    <a href="{{ route('collections') }}" class="bg-white text-gray-900 font-extrabold text-xs uppercase tracking-wider px-7 py-3.5 rounded-full hover:bg-yellow-300 transition shadow-lg">
                        Browse Collections
                    </a>
                    <a href="{{ route('contact') }}" class="bg-white/20 backdrop-blur-md text-white border border-white/40 font-extrabold text-xs uppercase tracking-wider px-7 py-3.5 rounded-full hover:bg-white/30 transition">
                        Contact Us
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- 6. Footer (Matching welcome.blade.php) -->
    <footer class="bg-gradient-to-b from-purple-800 to-indigo-900 text-white mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-14 pb-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 pb-10 border-b border-white/20">
                <div class="space-y-4">
                    <div class="text-2xl font-serif italic font-extrabold flex items-center gap-2">
                        <span>Collection Trend</span>
                    </div>
                    <p class="text-xs text-indigo-200">Latest Fashion for your vibe.</p>
                    <div class="flex space-x-3 text-lg">
                        <a href="#" class="w-8 h-8 rounded-full bg-white/10 hover:bg-white hover:text-indigo-900 flex items-center justify-center transition"><i class="fa-brands fa-instagram"></i></a>
                        <a href="#" class="w-8 h-8 rounded-full bg-white/10 hover:bg-white hover:text-indigo-900 flex items-center justify-center transition"><i class="fa-brands fa-facebook-f"></i></a>
                        <a href="#" class="w-8 h-8 rounded-full bg-white/10 hover:bg-white hover:text-indigo-900 flex items-center justify-center transition"><i class="fa-brands fa-tiktok"></i></a>
                    </div>
                </div>

                <div>
                    <h4 class="font-bold text-sm uppercase tracking-wider mb-4 text-indigo-200">Quick Links</h4>
                    <ul class="space-y-2 text-xs">
                        <li><a href="{{ route('home') }}" class="hover:underline">Home</a></li>
                        <li><a href="{{ route('shop') }}" class="hover:underline">Shop</a></li>
                        <li><a href="{{ route('contact') }}" class="hover:underline">Contact</a></li>
                        <li><a href="{{ route('about') }}" class="hover:underline">About</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-bold text-sm uppercase tracking-wider mb-4 text-indigo-200">Categories</h4>
                    <ul class="space-y-2 text-xs">
                        <li><a href="{{ route('collections') }}" class="hover:underline">Women Fashion</a></li>
                        <li><a href="{{ route('collections') }}" class="hover:underline">Men Fashion</a></li>
                        <li><a href="{{ route('collections') }}" class="hover:underline">Dresses</a></li>
                        <li><a href="{{ route('collections') }}" class="hover:underline">Accessories</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-bold text-sm uppercase tracking-wider mb-2 text-indigo-200">Subscribe to our newsletter</h4>
                    <p class="text-xs text-indigo-200 mb-4">Get the latest updates, offers and style tips.</p>
                    <form class="flex items-center bg-white/10 p-1 rounded-full border border-white/20">
                        @csrf
                        <input type="email" required placeholder="Your email address" class="w-full bg-transparent text-white placeholder-indigo-300 text-xs px-4 py-2 outline-none">
                        <button type="submit" class="bg-pink-500 hover:bg-pink-600 text-white px-5 py-2 rounded-full text-xs font-bold transition">→</button>
                    </form>
                </div>
            </div>

            <div class="pt-6 flex flex-col sm:flex-row items-center justify-between text-xs text-indigo-300">
                <p>© 2026 Collection Trend. All rights reserved.</p>
                <div class="flex space-x-6 mt-4 sm:mt-0">
                    <a href="#" class="hover:underline">Privacy Policy</a>
                    <a href="#" class="hover:underline">Terms & Conditions</a>
                </div>
            </div>
        </div>
    </footer>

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
```[cite: 13]