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

    

    <!-- 1. Top Navbar -->
    <header class="sticky top-0 z-50 bg-white/95 backdrop-blur-md border-b border-gray-100 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 md:h-20">
                
                <!-- Left: Navigation Links -->
                <div class="flex items-center space-x-4 lg:space-x-8">
                    <button id="mobileMenuBtn" class="lg:hidden text-gray-700 hover:text-brand-blue p-2 rounded-lg hover:bg-gray-100 transition" aria-label="Toggle navigation menu">
                        <i class="fa-solid fa-bars text-xl"></i>
                    </button>
                    
                    <nav class="hidden lg:flex items-center space-x-6 text-sm font-semibold text-gray-700">
                        <a href="{{ route('home') }}" class="hover:text-brand-blue transition">Home</a>
                        
                        <a href="{{ route('summer.drop') }}" class="hover:text-brand-blue transition">Summer Drop</a>
                        <a href="{{ route('shop') }}" class="hover:text-brand-blue transition">Shop</a>
                        <a href="{{ route('collections') }}" class="text-brand-blue font-bold transition flex items-center gap-1 group">
                            <span>Collections</span>
                        </a>
                        <a href="{{ route('contact') }}#inspiration" class="hover:text-brand-blue transition">Contact</a>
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

                <!-- Right: Actions -->
                <div class="flex items-center space-x-2 sm:space-x-4">
                    <!-- <button id="cartBtn" class="text-gray-700 hover:text-brand-blue p-2 rounded-full hover:bg-sky-50 transition relative" aria-label="Cart">
                        <i class="fa-solid fa-bag-shopping text-lg sm:text-xl"></i>
                        <span class="absolute top-0 right-0 bg-brand-red text-white text-[11px] font-extrabold w-5 h-5 rounded-full flex items-center justify-center shadow-md">2</span>
                    </button> -->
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

                    <button id="searchToggle" class="text-gray-700 hover:text-brand-blue p-2 rounded-full hover:bg-sky-50 transition relative" aria-label="Search">
                        <i class="fa-solid fa-magnifying-glass text-lg sm:text-xl"></i>
                    </button>

                    <a href="#wishlist" class="text-gray-700 hover:text-brand-red p-2 rounded-full hover:bg-red-50 transition relative hidden sm:block" aria-label="Wishlist">
                        <i class="fa-regular fa-heart text-lg sm:text-xl"></i>
                        <span id="wishlistCount" class="absolute top-1 right-1 bg-brand-red text-white text-[10px] font-bold w-4 h-4 rounded-full flex items-center justify-center">0</span>
                    </a>

                    <button id="cartBtn" class="text-gray-700 hover:text-brand-blue p-2 rounded-full hover:bg-sky-50 transition relative" aria-label="Cart">
                        <i class="fa-solid fa-bag-shopping text-lg sm:text-xl"></i>
                        <span id="cartCount" class="absolute top-0 right-0 bg-brand-red text-white text-[11px] font-extrabold w-5 h-5 rounded-full flex items-center justify-center shadow-md">2</span>
                    </button>
                </div>
                </div>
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
                <a href="#" class="group relative h-80 rounded-3xl overflow-hidden shadow-md flex flex-col justify-end p-6 border border-gray-100 transition transform hover:-translate-y-1">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent z-10"></div>
                    <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=600" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition duration-500" alt="Women Fashion">
                    <div class="relative z-20 flex items-center justify-between">
                        <div>
                            <h3 class="text-xl font-black text-white mb-1">Women Fashion</h3>
                            <p class="text-xs text-gray-200">សម្លៀកបំពាក់នារី</p>
                        </div>
                        <div class="w-10 h-10 rounded-full bg-white/20 backdrop-blur-md flex items-center justify-center text-white group-hover:bg-brand-blue transition">
                            <i class="fa-solid fa-arrow-right text-xs"></i>
                        </div>
                    </div>
                </a>

                <!-- 2. Men Fashion -->
                <a href="#" class="group relative h-80 rounded-3xl overflow-hidden shadow-md flex flex-col justify-end p-6 border border-gray-100 transition transform hover:-translate-y-1">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent z-10"></div>
                    <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=600" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition duration-500" alt="Men Fashion">
                    <div class="relative z-20 flex items-center justify-between">
                        <div>
                            <h3 class="text-xl font-black text-white mb-1">Men Fashion</h3>
                            <p class="text-xs text-gray-200">សម្លៀកបំពាក់បុរស</p>
                        </div>
                        <div class="w-10 h-10 rounded-full bg-white/20 backdrop-blur-md flex items-center justify-center text-white group-hover:bg-brand-blue transition">
                            <i class="fa-solid fa-arrow-right text-xs"></i>
                        </div>
                    </div>
                </a>

                <!-- 3. Dresses -->
                <a href="#" class="group relative h-80 rounded-3xl overflow-hidden shadow-md flex flex-col justify-end p-6 border border-gray-100 transition transform hover:-translate-y-1">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent z-10"></div>
                    <img src="https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?w=600" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition duration-500" alt="Dresses">
                    <div class="relative z-20 flex items-center justify-between">
                        <div>
                            <h3 class="text-xl font-black text-white mb-1">Dresses</h3>
                            <p class="text-xs text-gray-200">រ៉ូបទាន់សម័យ</p>
                        </div>
                        <div class="w-10 h-10 rounded-full bg-white/20 backdrop-blur-md flex items-center justify-center text-white group-hover:bg-brand-blue transition">
                            <i class="fa-solid fa-arrow-right text-xs"></i>
                        </div>
                    </div>
                </a>

                <!-- 4. Accessories -->
                <a href="#" class="group relative h-80 rounded-3xl overflow-hidden shadow-md flex flex-col justify-end p-6 border border-gray-100 transition transform hover:-translate-y-1">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent z-10"></div>
                    <img src="https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=600" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition duration-500" alt="Accessories">
                    <div class="relative z-20 flex items-center justify-between">
                        <div>
                            <h3 class="text-xl font-black text-white mb-1">Accessories</h3>
                            <p class="text-xs text-gray-200">គ្រឿងតុបតែង</p>
                        </div>
                        <div class="w-10 h-10 rounded-full bg-white/20 backdrop-blur-md flex items-center justify-center text-white group-hover:bg-brand-blue transition">
                            <i class="fa-solid fa-arrow-right text-xs"></i>
                        </div>
                    </div>
                </a>

                <!-- 5. Summer Collection -->
                <a href="#" class="group relative h-80 rounded-3xl overflow-hidden shadow-md flex flex-col justify-end p-6 border border-gray-100 transition transform hover:-translate-y-1">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent z-10"></div>
                    <img src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=600" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition duration-500" alt="Summer Collection">
                    <div class="relative z-20 flex items-center justify-between">
                        <div>
                            <h3 class="text-xl font-black text-white mb-1">Summer Collection</h3>
                            <p class="text-xs text-gray-200">ផលិតផលរដូវក្តៅ</p>
                        </div>
                        <div class="w-10 h-10 rounded-full bg-white/20 backdrop-blur-md flex items-center justify-center text-white group-hover:bg-brand-blue transition">
                            <i class="fa-solid fa-arrow-right text-xs"></i>
                        </div>
                    </div>
                </a>

                <!-- 6. Kids Collection -->
                <a href="#" class="group relative h-80 rounded-3xl overflow-hidden shadow-md flex flex-col justify-end p-6 border border-gray-100 transition transform hover:-translate-y-1">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent z-10"></div>
                    <img src="https://images.unsplash.com/photo-1519238263530-99bdd11df2ea?w=600" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition duration-500" alt="Kids Collection">
                    <div class="relative z-20 flex items-center justify-between">
                        <div>
                            <h3 class="text-xl font-black text-white mb-1">Kids Collection</h3>
                            <p class="text-xs text-gray-200">សម្លៀកបំពាក់កុមារ</p>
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
            <p>&copy; 2026 CollectionTrend. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>