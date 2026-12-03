<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Collection Trend</title>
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
                            yellow: '#FACC15',
                            orange: '#FF5722',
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
</head>
<body class="bg-brand-grayBg text-gray-900 antialiased flex flex-col min-h-screen">

    @php
        $isAuthenticatedUser = \Illuminate\Support\Facades\Auth::check()
            || session()->has('user_id')
            || session()->has('user_email')
            || session()->has('user_name');
        $currentUserName = auth()->user()->name ?? session('user_name') ?? null;
    @endphp

    <!-- 1. Top Navbar -->
    <header class="sticky top-0 z-50 bg-white/95 backdrop-blur-md border-b border-gray-100 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-2.5 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 md:h-20 gap-1 sm:gap-2">
                
                <!-- Left: Navigation Links -->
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
                            
                        <a href="{{ route('shop') }}" class="hover:text-brand-blue transition flex items-center gap-1 group">
                            <span>Shop</span>
                            
                        </a>
                        <a href="{{ route('collections') }}" class="hover:text-brand-blue transition flex items-center gap-1 group">
                            <span>Collections</span>
                            
                        <a href="{{ route('contact') }}" class="text-brand-blue font-bold transition">
                            <span>Contact</span>
                            
                        </a>
                        <a href="{{ route('about') }}" class="hover:text-brand-blue transition flex items-center gap-1 group">
                            <span>About</span>
                            
                        </a>
                    </nav>
                </div>


                <!-- Center: Brand Logo -->
                <div class="flex-1 flex justify-center lg:flex-none min-w-0">
                    <a href="{{ route('home') }}" class="text-base sm:text-2xl lg:text-3xl font-serif italic font-extrabold tracking-tight text-gray-900 group flex items-center gap-1 truncate">
                        <span class="text-brand-blue group-hover:text-brand-sky transition truncate">Collection</span>
                        <span class="hidden sm:inline-block text-gray-800 font-sans font-black tracking-widest text-xs uppercase bg-yellow-300 px-1.5 py-0.5 rounded shadow-sm">TREND</span>
                    </a>
                </div>

                <!-- Right: Actions -->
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

        <!-- Mobile Menu -->
        <div id="mobileMenu" class="hidden lg:hidden bg-white border-b border-gray-200 px-4 pt-2 pb-6 space-y-3 shadow-xl transition-all">
            <a href="{{ route('home') }}" class="block py-2 text-base font-semibold text-gray-800 hover:text-brand-blue border-b border-gray-100">Home</a>
            <a href="{{ route('summer.drop') }}" class="block py-2 text-base font-semibold text-gray-800 hover:text-brand-blue border-b border-gray-100">Summer Drop</a>
            <a href="{{ route('shop') }}" class="block py-2 text-base font-semibold text-gray-800 hover:text-brand-blue border-b border-gray-100">Shop</a>
            <a href="{{ route('collections') }}" class="block py-2 text-base font-semibold text-gray-800 hover:text-brand-blue border-b border-gray-100">Collections</a>
            <a href="{{ route('contact') }}" class="block py-2 text-base font-semibold text-brand-blue border-b border-gray-100">Contact</a>
            <a href="{{ route('about') }}" class="block py-2 text-base font-semibold text-gray-800 hover:text-brand-blue border-b border-gray-100">About</a>
        </div>

        <!-- Search Bar -->
        <div id="searchBar" class="hidden border-t border-gray-100 bg-sky-50 px-4 py-3 transition-all">
            <div class="max-w-3xl mx-auto">
                <form action="{{ route('shop') }}" method="GET" class="flex items-center bg-white rounded-full px-4 py-2 shadow-inner border border-gray-200">
                    <i class="fa-solid fa-magnifying-glass text-gray-400 mr-3"></i>
                    <input id="searchInput" type="text" name="search" autocomplete="off" placeholder="Search products, dresses, hats, shoes..." class="w-full text-sm outline-none bg-transparent text-gray-800 placeholder-gray-400">
                    <button type="submit" class="text-xs bg-brand-blue text-white font-bold px-4 py-1.5 rounded-full hover:bg-sky-600 transition">Search</button>
                </form>
            </div>
        </div>
    </header>

    <!-- 2. Contact Main Section -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-16 flex-1 w-full">
        <div class="bg-white rounded-[2.5rem] p-8 sm:p-12 shadow-xl border border-gray-100">
            
            <div class="text-center max-w-2xl mx-auto mb-12">
                <span class="text-xs font-extrabold uppercase tracking-widest bg-sky-100 text-brand-blue px-3.5 py-1.5 rounded-full">Get In Touch</span>
                <h1 class="text-3xl sm:text-5xl font-serif italic font-extrabold text-gray-900 mt-3 mb-4">We'd Love To Hear From You</h1>
                <p class="text-gray-600 text-sm font-medium">Have questions about our collections, orders, or shipping? Reach out to our support team anytime.</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
                
                <!-- Left Info Cards -->
                <div class="lg:col-span-5 space-y-6">
                    
                    <div class="bg-gray-50 p-6 rounded-3xl border border-gray-100 flex items-start gap-4">
                        <div class="w-12 h-12 bg-sky-100 text-brand-blue rounded-2xl flex items-center justify-center shrink-0 text-lg">
                            <i class="fa-solid fa-location-dot"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-sm text-gray-900 mb-1">Our Location</h3>
                            <p class="text-xs text-gray-600 leading-relaxed">St 271, Sangkat Boeung Tumpun, Khan Meanchey, Phnom Penh, Cambodia</p>
                        </div>
                    </div>

                    <div class="bg-gray-50 p-6 rounded-3xl border border-gray-100 flex items-start gap-4">
                        <div class="w-12 h-12 bg-sky-100 text-brand-blue rounded-2xl flex items-center justify-center shrink-0 text-lg">
                            <i class="fa-solid fa-envelope"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-sm text-gray-900 mb-1">Email Support</h3>
                            <p class="text-xs text-gray-600">support@collectiontrend.com</p>
                            <p class="text-xs text-gray-600">info@collectiontrend.com</p>
                        </div>
                    </div>

                    <div class="bg-gray-50 p-6 rounded-3xl border border-gray-100 flex items-start gap-4">
                        <div class="w-12 h-12 bg-sky-100 text-brand-blue rounded-2xl flex items-center justify-center shrink-0 text-lg">
                            <i class="fa-solid fa-phone"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-sm text-gray-900 mb-1">Phone Number</h3>
                            <p class="text-xs text-gray-600">+855 12 345 678</p>
                            <p class="text-xs text-gray-600">+855 10 987 654</p>
                        </div>
                    </div>

                </div>

                <!-- Right Form Box -->
                <div class="lg:col-span-7 bg-gray-50 p-8 sm:p-10 rounded-3xl border border-gray-100 shadow-sm">
                    <h3 class="text-xl font-black text-gray-900 mb-6">Send Us A Message</h3>
                    
                    <form action="#" method="POST" class="space-y-4">
                        @csrf
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-gray-700 uppercase mb-1.5">Your Name</label>
                                <input type="text" placeholder="Pov Ratha" value="{{ $currentUserName ?? '' }}" class="w-full px-4 py-3 bg-white border border-gray-200 rounded-2xl text-xs outline-none focus:ring-2 focus:ring-brand-blue">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-700 uppercase mb-1.5">Your Email</label>
                                <input type="email" placeholder="name@example.com" class="w-full px-4 py-3 bg-white border border-gray-200 rounded-2xl text-xs outline-none focus:ring-2 focus:ring-brand-blue">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase mb-1.5">Subject</label>
                            <input type="text" placeholder="Order Inquiry / Feedback" class="w-full px-4 py-3 bg-white border border-gray-200 rounded-2xl text-xs outline-none focus:ring-2 focus:ring-brand-blue">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase mb-1.5">Message</label>
                            <textarea rows="4" placeholder="Write your message here..." class="w-full px-4 py-3 bg-white border border-gray-200 rounded-2xl text-xs outline-none focus:ring-2 focus:ring-brand-blue resize-none"></textarea>
                        </div>

                        <button type="submit" class="w-full py-4 bg-brand-dark hover:bg-brand-blue text-white text-xs font-extrabold uppercase tracking-wider rounded-2xl shadow-lg transition duration-300">
                            Send Message →
                        </button>
                    </form>
                </div>

            </div>

        </div>
    </main>

    <!-- 3. Footer -->
    <footer class="bg-brand-dark text-white mt-auto border-t border-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 text-center text-xs text-gray-500">
            <p>© 2026 CollectionTrend. All rights reserved.</p>
        </div>
    </footer>

    <script>
        document.getElementById('mobileMenuBtn')?.addEventListener('click', () => {
            document.getElementById('mobileMenu')?.classList.toggle('hidden');
        });
        document.getElementById('searchToggle')?.addEventListener('click', () => {
            const bar = document.getElementById('searchBar');
            bar?.classList.toggle('hidden');
            if (bar && !bar.classList.contains('hidden')) {
                document.getElementById('searchInput')?.focus();
            }
        });
    </script>
</body>
</html>
```[cite: 12]