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
                            red: '#59d2e7',
                            redDark: '#44bee4',
                            coral: '#5f9ae7',
                            dark: '#111111',
                            grayBg: '#F8FAFC'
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
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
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

    <!-- 1. Top Navbar (ដូចក្នុងរូបភាព) -->
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-gray-100 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-2.5 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 md:h-20 gap-1 sm:gap-2">
                
                <!-- Left: Hamburger & Navigation Links -->
                <div class="flex items-center space-x-2 sm:space-x-4 lg:space-x-8 shrink-0">
                    <button id="mobileMenuBtn" type="button" class="lg:hidden text-gray-700 hover:text-brand-blue p-1.5 sm:p-2 rounded-lg hover:bg-gray-100 transition" aria-label="Toggle navigation menu">
                        <i class="fa-solid fa-bars text-lg sm:text-xl"></i>
                    </button>
                    
                    <nav class="hidden lg:flex items-center space-x-6 text-sm font-semibold text-gray-700">
                        <a href="{{ route('home') }}" class="hover:text-brand-blue transition flex items-center gap-1 group">Home</a>
                        
                        <a href="{{ route('summer.drop') }}" class="text-brand-blue font-bold transition">
                            <span>Summer Drop</span>
                            
                        </a>
                        <a href="{{ route('shop') }}" class="hover:text-brand-blue transition flex items-center gap-1 group">
                            <span>Shop</span>
                            
                        <a href="{{ route('collections') }}" class="hover:text-brand-blue transition flex items-center gap-1 group">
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

                <!-- Right: Account / Login-Signup & Action Icons -->
                <div class="flex items-center space-x-1 sm:space-x-3 shrink-0">
                    <div class="flex items-center gap-1 sm:gap-2 border-r border-gray-200 pr-2 sm:pr-4 mr-0.5 sm:mr-1">
                        @if($isAuthenticated)
                            <a href="{{ route('account') }}" title="My Account - កែប្រែព័ត៌មានផ្ទាល់ខ្លួន"
                               class="flex items-center gap-1.5 bg-sky-50 hover:bg-sky-100 border border-sky-200 px-2 sm:px-3 py-1 sm:py-1.5 rounded-full transition">
                                @if($userAvatarUrl)
                                    <img src="{{ $userAvatarUrl }}" alt="{{ $displayName }}" class="w-5 h-5 sm:w-6 sm:h-6 rounded-full object-cover border border-brand-blue bg-white">
                                @else
                                    <span class="w-5 h-5 sm:w-6 sm:h-6 rounded-full bg-brand-blue text-white text-[10px] sm:text-xs font-bold flex items-center justify-center uppercase">
                                        {{ $userInitial }}
                                    </span>
                                @endif
                                <span class="hidden sm:inline text-xs font-bold text-gray-900 max-w-[120px] truncate">
                                    {{ $displayName }}
                                </span>
                            </a>

                            <form action="{{ route('logout') }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="text-[10px] sm:text-xs font-semibold text-gray-500 hover:text-red-500 px-1.5 sm:px-2.5 py-1 sm:py-1.5 rounded-lg hover:bg-red-50 transition">
                                    Logout
                                </button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="text-xs font-bold text-gray-700 hover:text-brand-blue px-2 sm:px-3 py-2 rounded-lg hover:bg-gray-100 transition whitespace-nowrap">
                                Sign In
                            </a>
                            <a href="{{ route('signup') }}" class="text-xs font-bold bg-[#0284C7] text-white px-4 py-2 rounded-full hover:bg-sky-600 transition shadow-sm whitespace-nowrap">
                                Sign Up
                            </a>
                        @endif
                    </div>

                    <button id="searchToggle" type="button" class="text-gray-700 hover:text-brand-blue p-1.5 sm:p-2 rounded-full hover:bg-sky-50 transition relative" aria-label="Search">
                        <i class="fa-solid fa-magnifying-glass text-base sm:text-xl"></i>
                    </button>

                    <button id="wishlistBtn" type="button" class="text-gray-700 hover:text-red-500 p-1.5 sm:p-2 rounded-full hover:bg-red-50 transition relative" aria-label="Wishlist">
                        <i class="fa-regular fa-heart text-base sm:text-xl"></i>
                        <span id="wishlistCount" class="absolute -top-0.5 -right-0.5 bg-[#EF4444] text-white text-[10px] font-bold w-4 h-4 rounded-full flex items-center justify-center shadow-xs">0</span>
                    </button>

                    <a href="{{ route('home') }}" id="cartBtn" class="text-gray-700 hover:text-brand-blue p-1.5 sm:p-2 rounded-full hover:bg-sky-50 transition relative" aria-label="Cart">
                        <i class="fa-solid fa-bag-shopping text-base sm:text-xl"></i>
                        <span id="cartCount" class="absolute -top-0.5 -right-0.5 bg-[#EF4444] text-white text-[10px] font-extrabold w-4 h-4 sm:w-4 sm:h-4 rounded-full flex items-center justify-center shadow-xs">0</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Hidden Mobile Navigation Drawer -->
        <div id="mobileMenu" class="hidden lg:hidden bg-white border-b border-gray-200 px-4 pt-2 pb-6 space-y-3 shadow-xl transition-all">
            <a href="{{ route('home') }}" class="block py-2 text-base font-semibold text-gray-800 hover:text-brand-blue border-b border-gray-100">Home</a>
            <a href="{{ route('summer.drop') }}" class="block py-2 text-base font-semibold text-gray-800 hover:text-brand-blue border-b border-gray-100">Summer Drop</a>
            <a href="{{ route('shop') }}" class="block py-2 text-base font-bold text-brand-blue border-b border-gray-100">Shop</a>
            <a href="{{ route('home') }}#categories" class="block py-2 text-base font-semibold text-gray-800 hover:text-brand-blue border-b border-gray-100">Collections</a>
            <a href="{{ route('contact') }}" class="block py-2 text-base font-semibold text-gray-800 hover:text-brand-blue border-b border-gray-100">Contact</a>
            <a href="{{ route('about') }}" class="block py-2 text-base font-semibold text-gray-800 hover:text-brand-blue border-b border-gray-100">About</a>
        </div>

        <!-- Search Overlay Input Form -->
        <div id="searchBar" class="hidden border-t border-gray-100 bg-sky-50 px-4 py-3 transition-all">
            <div class="max-w-3xl mx-auto">
                <form id="searchForm" action="{{ route('shop') }}" method="GET" class="flex items-center bg-white rounded-full px-4 py-2 shadow-inner border border-gray-200">
                    <i class="fa-solid fa-magnifying-glass text-gray-400 mr-3"></i>
                    <input id="searchInput" type="text" name="search" autocomplete="off" placeholder="Search summer dresses, hats, sunglasses..." class="w-full text-sm outline-none bg-transparent text-gray-800 placeholder-gray-400">
                    <button id="clearSearchBtn" type="button" class="hidden text-gray-400 hover:text-gray-600 px-2 text-xs" title="Clear">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                    <button type="submit" class="text-xs bg-brand-blue text-white font-bold px-4 py-1.5 rounded-full hover:bg-sky-600 transition">Search</button>
                </form>
            </div>
        </div>
    </header>

    <!-- Summer Drop Hero Banner Section -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8">
        <div class="relative rounded-3xl bg-gradient-to-r from-amber-500 via-orange-500 to-rose-500 p-8 sm:p-14 text-white overflow-hidden shadow-xl border border-orange-200">
            <div class="absolute -right-10 -bottom-10 w-96 h-96 bg-white/10 rounded-full blur-2xl"></div>
            <div class="absolute left-1/3 -top-10 w-64 h-64 bg-yellow-300/20 rounded-full blur-3xl"></div>

            <div class="relative z-10 max-w-2xl space-y-4">
                <h1 class="text-4xl sm:text-6xl font-serif italic font-extrabold tracking-tight leading-tight drop-shadow-md">
    Fresh Styles <span class="text-yellow-300 not-italic font-sans font-black ">For The Sunshine Season</span>
</h1>
            </div>
        </div>
    </section>

    <!-- Product Grid Section (រចនាបថដូច welcome.blade.php) -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex-1 w-full">
        <div class="flex flex-wrap items-end justify-between gap-4 mb-8">
            <h2 class="text-3xl sm:text-4xl font-serif italic font-extrabold text-gray-900">Trending Summer Items</h2>
        </div>

        <div id="summerProductsGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6"></div>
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
                        <button type="submit" class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-2 rounded-full text-xs font-bold transition">→</button>
                    </form>
                </div>
            </div>
            <div class="pt-6 flex flex-col sm:flex-row items-center justify-between text-xs text-gray-500">
                <p>© 2026 CollectionTrend. All rights reserved.</p>
                <div class="flex space-x-6 mt-4 sm:mt-0">
                    <a href="#" class="hover:underline">Privacy Policy</a>
                    <a href="#" class="hover:underline">Terms & Conditions</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- WISHLIST DRAWER (ដូច welcome.blade.php) -->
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

    <!-- Scripts -->
    <script>
        const SUMMER_PRODUCTS = [
            {
                id: 101,
                name: "Yellow Summer Dress",
                category: "dresses",
                price: 49.99,
                oldPrice: 69.99,
                badge: "HOT DROP",
                badgeBg: "bg-pink-500",
                rating: 5,
                reviews: 142,
                image: "https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?w=400",
                colors: [
                    { name: "Yellow", hex: "#FACC15", ring: "ring-yellow-400" },
                    { name: "Coral", hex: "#FB7185", ring: "ring-rose-400" },
                    { name: "White", hex: "#FFFFFF", ring: "ring-gray-300", border: "border border-gray-300" }
                ]
            },
            {
                id: 102,
                name: "Classic Straw Sun Hat",
                category: "hats",
                price: 24.99,
                oldPrice: null,
                badge: "SUMMER SPECIAL",
                badgeBg: "bg-amber-500",
                rating: 4.5,
                reviews: 96,
                image: "https://i.pinimg.com/736x/5d/68/df/5d68df8292e769e09293ef0fcfb12df8.jpg",
                colors: [
                    { name: "Natural", hex: "#D6C5A9", ring: "ring-amber-300" },
                    { name: "Cream", hex: "#FEF3C7", ring: "ring-yellow-200" },
                    { name: "Brown", hex: "#78350F", ring: "ring-amber-900" }
                ]
            },
            {
                id: 103,
                name: "Retro Aviator Sunglasses",
                category: "accessories",
                price: 39.99,
                oldPrice: 55.00,
                badge: "LIMITED",
                badgeBg: "bg-gray-900",
                rating: 5,
                reviews: 210,
                image: "https://images.unsplash.com/photo-1572635196237-14b3f281503f?w=400",
                colors: [
                    { name: "Black", hex: "#171717", ring: "ring-neutral-900" },
                    { name: "Gold", hex: "#D97706", ring: "ring-amber-500" },
                    { name: "Tortoise", hex: "#7C2D12", ring: "ring-orange-900" }
                ]
            },
            {
                id: 104,
                name: "Breezy Linen Shorts",
                category: "shorts",
                price: 29.99,
                oldPrice: 42.99,
                badge: "-30%",
                badgeBg: "bg-pink-500",
                rating: 4,
                reviews: 64,
                image: "https://i.pinimg.com/736x/45/31/d9/4531d9ab5537cb330a8ce4c2b2dadee5.jpg",
                colors: [
                    { name: "Sky", hex: "#38BDF8", ring: "ring-sky-400" },
                    { name: "Beige", hex: "#E7E5E4", ring: "ring-stone-300" },
                    { name: "Navy", hex: "#1E3A8A", ring: "ring-blue-900" }
                ]
            }
        ];

        // Persistent State (ភ្ជាប់ជាមួយ welcome.blade.php)
        let wishlist = JSON.parse(localStorage.getItem('ct_wishlist') || '[]');
        let cart = JSON.parse(localStorage.getItem('ct_cart') || '[]');
        let userRatings = JSON.parse(localStorage.getItem('ct_ratings') || '{}');
        let selectedColors = JSON.parse(localStorage.getItem('ct_colors') || '{}');

        function saveState() {
            localStorage.setItem('ct_wishlist', JSON.stringify(wishlist));
            localStorage.setItem('ct_cart', JSON.stringify(cart));
            localStorage.setItem('ct_ratings', JSON.stringify(userRatings));
            localStorage.setItem('ct_colors', JSON.stringify(selectedColors));
        }

        function showToast(message) {
            const toast = document.getElementById('toast');
            document.getElementById('toastMsg').textContent = message;
            toast.classList.remove('hidden');
            clearTimeout(window.__toastTimer);
            window.__toastTimer = setTimeout(() => toast.classList.add('hidden'), 3000);
        }

        function updateHeaderCounts() {
            const wishlistEl = document.getElementById('wishlistCount');
            const cartEl = document.getElementById('cartCount');
            if (wishlistEl) wishlistEl.textContent = wishlist.length;
            if (cartEl) {
                const totalQty = cart.reduce((sum, item) => sum + item.qty, 0);
                cartEl.textContent = totalQty;
            }
        }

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
            renderSummerProducts();
            const product = SUMMER_PRODUCTS.find(p => p.id === productId);
            showToast(`Rated "${product.name}" ${stars}/5 stars!`);
        }

        function selectColor(productId, colorName) {
            selectedColors[productId] = colorName;
            saveState();
            renderSummerProducts();
            const product = SUMMER_PRODUCTS.find(p => p.id === productId);
            showToast(`${product.name}: Selected ${colorName}`);
        }

        function toggleWishlist(productId) {
            const idx = wishlist.indexOf(productId);
            const product = SUMMER_PRODUCTS.find(p => p.id === productId);
            if (idx > -1) {
                wishlist.splice(idx, 1);
                if (product) showToast(`Removed "${product.name}" from Favorites`);
            } else {
                wishlist.push(productId);
                if (product) showToast(`Added "${product.name}" to Favorites`);
            }
            saveState();
            updateHeaderCounts();
            renderSummerProducts();
            renderWishlistDrawer();
        }

        function addToCart(productId) {
            const product = SUMMER_PRODUCTS.find(p => p.id === productId);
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
            updateHeaderCounts();
            showToast(`Added "${product.name}" (${color}) to Cart`);
        }

        function renderSummerProducts() {
            const grid = document.getElementById('summerProductsGrid');
            grid.innerHTML = SUMMER_PRODUCTS.map(product => {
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
                            ${product.badge ? `<span class="absolute top-3 left-3 ${product.badgeBg} text-white text-[10px] font-black uppercase px-2.5 py-1 rounded-full z-10">${product.badge}</span>` : ''}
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

        // Wishlist Drawer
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
            const favProducts = SUMMER_PRODUCTS.filter(p => wishlist.includes(p.id));
            if (!favProducts.length) {
                container.innerHTML = `<div class="text-center py-12 text-gray-400 text-sm">No favorite items in Summer Drop yet.</div>`;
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

        // Mobile Menu & Search Bar
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const mobileMenu = document.getElementById('mobileMenu');
        if (mobileMenuBtn && mobileMenu) {
            mobileMenuBtn.addEventListener('click', () => mobileMenu.classList.toggle('hidden'));
        }

        const searchToggle = document.getElementById('searchToggle');
        const searchBar = document.getElementById('searchBar');
        const searchInput = document.getElementById('searchInput');
        const clearSearchBtn = document.getElementById('clearSearchBtn');

        if (searchToggle && searchBar) {
            searchToggle.addEventListener('click', () => {
                searchBar.classList.toggle('hidden');
                if (!searchBar.classList.contains('hidden') && searchInput) {
                    setTimeout(() => searchInput.focus(), 50);
                }
            });
        }

        if (searchInput && clearSearchBtn) {
            searchInput.addEventListener('input', () => {
                clearSearchBtn.classList.toggle('hidden', searchInput.value.trim().length === 0);
            });
            clearSearchBtn.addEventListener('click', () => {
                searchInput.value = '';
                clearSearchBtn.classList.add('hidden');
                searchInput.focus();
            });
        }

        // Init
        updateHeaderCounts();
        renderSummerProducts();
    </script>
</body>
</html>
```[cite: 14, 15]