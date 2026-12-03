<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Collections - Collection Trend</title>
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
                            
                        </a>
                        <a href="{{ route('shop') }}" class="hover:text-brand-blue transition flex items-center gap-1 group">
                            <span>Shop</span>
                            
                        </a>
                        <a href="{{ route('collections') }}" class="text-brand-blue font-bold transition">
                            <span>Collections</span>
                            
                        </a>
                        <a href="{{ route('contact') }}" class="hover:text-brand-blue transition flex items-center gap-1 group">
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
            <a href="{{ route('collections') }}" class="block py-2 text-base font-semibold text-brand-blue border-b border-gray-100">Collections</a>
            <a href="{{ route('contact') }}#inspiration" class="block py-2 text-base font-semibold text-gray-800 hover:text-brand-blue border-b border-gray-100">Contact</a>
            <a href="{{ route('about') }}" class="block py-2 text-base font-semibold text-gray-800 hover:text-brand-blue border-b border-gray-100">About</a>
        </div>

        <!-- Search Bar -->
        <div id="searchBar" class="hidden border-t border-gray-100 bg-sky-50 px-4 py-3 transition-all">
            <div class="max-w-3xl mx-auto">
                <form action="{{ route('shop') }}" method="GET" class="flex items-center bg-white rounded-full px-4 py-2 shadow-inner border border-gray-200">
                    <i class="fa-solid fa-magnifying-glass text-gray-400 mr-3"></i>
                    <input id="searchInput" type="text" name="search" autocomplete="off" placeholder="Search collections, dresses, hats, shoes..." class="w-full text-sm outline-none bg-transparent text-gray-800 placeholder-gray-400">
                    <button type="submit" class="text-xs bg-brand-blue text-white font-bold px-4 py-1.5 rounded-full hover:bg-sky-600 transition">Search</button>
                </form>
            </div>
        </div>
    </header>

    <!-- 2. Collections Main Container Section -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12 flex-1 w-full">
        <div class="bg-white rounded-[2.5rem] p-6 sm:p-10 shadow-xl border border-gray-100 space-y-8">
            
            <!-- Hero Top Banner Inside Collections -->
            <div class="relative rounded-3xl bg-gradient-to-r from-sky-100 via-sky-50 to-white p-6 sm:p-10 overflow-hidden border border-sky-100 flex flex-col md:flex-row items-center justify-between gap-6 shadow-sm">
                <div class="space-y-4 z-10 max-w-lg">
                    <h1 class="text-4xl sm:text-5xl font-serif italic font-extrabold text-gray-900 leading-tight">
                        Our <span class="text-brand-blue">Collections</span>
                    </h1>
                    <p class="text-gray-600 text-sm font-medium">
                        Discover your style from our carefully curated lineups designed for every occasion and season.
                    </p>
                    <div>
                        <a href="#collection-grid" class="inline-flex items-center gap-2 bg-brand-blue text-white font-bold text-xs uppercase tracking-wider px-6 py-3 rounded-full hover:bg-sky-600 transition shadow-md">
                            <span>Explore All</span>
                            <i class="fa-solid fa-arrow-right text-xs"></i>
                        </a>
                    </div>
                </div>
                <div class="relative z-10 w-full md:w-1/2 h-48 sm:h-60 rounded-2xl overflow-hidden shadow-inner">
                    <img src="https://images.unsplash.com/photo-1490481651871-ab68de25d43d?w=800" alt="Collections Hero" class="w-full h-full object-cover">
                </div>
            </div>

            <!-- Collections Grid Cards (ទាំង ៦ ប្រភេទ) -->
            <div id="collection-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                
                <!-- 1. Women Fashion -->
                <a href="{{ route('shop') }}" class="group relative h-80 rounded-3xl overflow-hidden shadow-md flex flex-col justify-end p-6 border border-gray-100 transition transform hover:-translate-y-1">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent z-10"></div>
                    <img src="https://i.pinimg.com/1200x/27/cf/f5/27cff559eb7271fae86f7ffb7daf79c9.jpg" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition duration-500" alt="Women Fashion">
                    <div class="relative z-20 flex items-center justify-between">
                        <div>
                            <h3 class="text-xl font-black text-white mb-1">Women Fashion</h3>
                        </div>
                        <div class="w-10 h-10 rounded-full bg-white/20 backdrop-blur-md flex items-center justify-center text-white group-hover:bg-brand-blue transition">
                            <i class="fa-solid fa-arrow-right text-xs"></i>
                        </div>
                    </div>
                </a>

                <!-- 2. Hats summer -->
                <a href="{{ route('shop') }}" class="group relative h-80 rounded-3xl overflow-hidden shadow-md flex flex-col justify-end p-6 border border-gray-100 transition transform hover:-translate-y-1">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent z-10"></div>
                    <img src="https://i.pinimg.com/1200x/be/a1/b6/bea1b60fa477938390a5c574b75bf424.jpg" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition duration-500" alt="Hats summer">
                    <div class="relative z-20 flex items-center justify-between">
                        <div>
                            <h3 class="text-xl font-black text-white mb-1">Hats summer</h3>
                        </div>
                        <div class="w-10 h-10 rounded-full bg-white/20 backdrop-blur-md flex items-center justify-center text-white group-hover:bg-brand-blue transition">
                            <i class="fa-solid fa-arrow-right text-xs"></i>
                        </div>
                    </div>
                </a>

                <!-- 3. Dresses -->
                <a href="{{ route('shop') }}" class="group relative h-80 rounded-3xl overflow-hidden shadow-md flex flex-col justify-end p-6 border border-gray-100 transition transform hover:-translate-y-1">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent z-10"></div>
                    <img src="https://i.pinimg.com/736x/92/d9/96/92d996832824566993c008be9d0f25a9.jpg" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition duration-500" alt="Dresses">
                    <div class="relative z-20 flex items-center justify-between">
                        <div>
                            <h3 class="text-xl font-black text-white mb-1">Dresses</h3>
                        </div>
                        <div class="w-10 h-10 rounded-full bg-white/20 backdrop-blur-md flex items-center justify-center text-white group-hover:bg-brand-blue transition">
                            <i class="fa-solid fa-arrow-right text-xs"></i>
                        </div>
                    </div>
                </a>

                <!-- 4. Accessories -->
                <a href="{{ route('shop') }}" class="group relative h-80 rounded-3xl overflow-hidden shadow-md flex flex-col justify-end p-6 border border-gray-100 transition transform hover:-translate-y-1">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent z-10"></div>
                    <img src="https://i.pinimg.com/1200x/f4/65/e9/f465e9777cfaad49e479739aee3f1ce0.jpg" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition duration-500" alt="Accessories">
                    <div class="relative z-20 flex items-center justify-between">
                        <div>
                            <h3 class="text-xl font-black text-white mb-1">Accessories</h3>
                        </div>
                        <div class="w-10 h-10 rounded-full bg-white/20 backdrop-blur-md flex items-center justify-center text-white group-hover:bg-brand-blue transition">
                            <i class="fa-solid fa-arrow-right text-xs"></i>
                        </div>
                    </div>
                </a>

                <!-- 5. shoes summer -->
                <a href="{{ route('shop') }}" class="group relative h-80 rounded-3xl overflow-hidden shadow-md flex flex-col justify-end p-6 border border-gray-100 transition transform hover:-translate-y-1">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent z-10"></div>
                    <img src="https://i.pinimg.com/736x/2e/1f/68/2e1f688a9b0f2cc732cfbe88eddf83a4.jpg" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition duration-500" alt="shoes summer">
                    <div class="relative z-20 flex items-center justify-between">
                        <div>
                            <h3 class="text-xl font-black text-white mb-1">shoes summer</h3>
                        </div>
                        <div class="w-10 h-10 rounded-full bg-white/20 backdrop-blur-md flex items-center justify-center text-white group-hover:bg-brand-blue transition">
                            <i class="fa-solid fa-arrow-right text-xs"></i>
                        </div>
                    </div>
                </a>

                <!-- 6. T-shirt summer -->
                <a href="{{ route('shop') }}" class="group relative h-80 rounded-3xl overflow-hidden shadow-md flex flex-col justify-end p-6 border border-gray-100 transition transform hover:-translate-y-1">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent z-10"></div>
                    <img src="https://i.pinimg.com/1200x/6b/af/68/6baf68dc86413f395f1e40bb43dbfea7.jpg" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition duration-500" alt="T-shirt summer">
                    <div class="relative z-20 flex items-center justify-between">
                        <div>
                            <h3 class="text-xl font-black text-white mb-1">T-shirt summer</h3>
                        </div>
                        <div class="w-10 h-10 rounded-full bg-white/20 backdrop-blur-md flex items-center justify-center text-white group-hover:bg-brand-blue transition">
                            <i class="fa-solid fa-arrow-right text-xs"></i>
                        </div>
                    </div>
                </a>

            </div>

        </div>
    </main>

    <!-- 3. Footer -->
    <footer class="bg-brand-dark text-white mt-12 border-t border-gray-800">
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
