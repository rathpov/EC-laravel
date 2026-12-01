<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard — Collection Trend</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'Inter', 'sans-serif'],
                    },
                    boxShadow: {
                        'soft': '0 10px 30px -10px rgba(79, 70, 229, 0.08)',
                        'card': '0 4px 20px -2px rgba(15, 23, 42, 0.04)',
                    }
                }
            }
        }
    </script>
    <style>
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 9999px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
    </style>
</head>
<body class="bg-[#F4F6FB] text-slate-800 antialiased flex h-screen overflow-hidden">

    @php
        $products = $products ?? (class_exists(\App\Models\Product::class) ? \App\Models\Product::orderByDesc('id')->get() : collect());
        $totalProductsCount = is_countable($products) ? count($products) : 0;
        $adminGreetingName = auth()->user()->name ?? session('user_name') ?? 'Admin';
        $adminAvatar = session('user_avatar') ?: 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=120';

        $dbOrdersCount = (\Illuminate\Support\Facades\Schema::hasTable('orders') && class_exists(\App\Models\Order::class))
            ? \App\Models\Order::count()
            : 12;

        $dbOrdersTotalRevenue = (\Illuminate\Support\Facades\Schema::hasTable('orders') && class_exists(\App\Models\Order::class))
            ? (float) \App\Models\Order::sum('total')
            : 0;

        $displaySales = $dbOrdersTotalRevenue > 0
            ? '$' . number_format($dbOrdersTotalRevenue + 52480, 0)
            : '$52,480';

        $recentDbOrders = (\Illuminate\Support\Facades\Schema::hasTable('orders') && class_exists(\App\Models\Order::class))
            ? \App\Models\Order::orderByDesc('id')->take(4)->get()
            : collect();

        $topProducts = is_countable($products) && count($products) > 0
            ? collect($products)->take(4)
            : collect();
    @endphp

    <!-- Mobile Sidebar Backdrop -->
    <div id="mobileSidebarBackdrop" class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs z-40 hidden lg:hidden"></div>

    <!-- 1. Sidebar Navigation -->
    <aside id="sidebarDrawer" class="fixed lg:static inset-y-0 left-0 z-50 w-72 bg-gradient-to-b from-[#1E1B4B] via-[#312E81] to-[#4338CA] text-white flex flex-col justify-between p-5 shadow-2xl transform -translate-x-full lg:translate-x-0 transition-transform duration-300 shrink-0">
        <div class="space-y-7 overflow-y-auto pr-1">
            <!-- Brand Header -->
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    
                    <div>
                        <div class="flex items-center gap-1.5">
                            <span class="font-extrabold text-base tracking-tight text-white">CollectionTrend</span>
                           
                        </div>
                        
                    </div>
                </div>
                <button id="closeSidebarBtn" type="button" class="lg:hidden w-8 h-8 rounded-xl bg-white/10 hover:bg-white/20 flex items-center justify-center text-white" aria-label="Close sidebar">
                    <i class="fa-solid fa-xmark text-sm"></i>
                </button>
            </div>

            <!-- Menu Section -->
            <div class="space-y-1.5">
                <p class="px-3 text-[10px] font-bold uppercase tracking-widest text-indigo-300/80 mb-2">Main Menu</p>

                <a href="{{ \Illuminate\Support\Facades\Route::has('admin.dashboard') ? route('admin.dashboard') : url('/admin/dashboard') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl bg-white text-indigo-950 font-bold text-sm shadow-md transition">
                    <span class="w-7 h-7 rounded-xl bg-indigo-100 text-indigo-700 flex items-center justify-center text-xs">
                        <i class="fa-solid fa-chart-pie"></i>
                    </span>
                    <span>Dashboard</span>
                </a>

                <a href="{{ \Illuminate\Support\Facades\Route::has('admin.products') ? route('admin.products') : url('/admin/products') }}"
                   class="flex items-center justify-between px-3.5 py-2.5 rounded-2xl text-indigo-100 hover:bg-white/10 hover:text-white font-medium text-sm transition">
                    <div class="flex items-center gap-3">
                        <span class="w-7 h-7 rounded-xl bg-white/10 flex items-center justify-center text-xs">
                            <i class="fa-solid fa-box-open"></i>
                        </span>
                        <span>Products</span>
                    </div>
                    <span class="bg-white/15 text-white text-[11px] font-bold px-2.5 py-0.5 rounded-full">{{ $totalProductsCount }}</span>
                </a>

                <a href="{{ \Illuminate\Support\Facades\Route::has('admin.orders') ? route('admin.orders') : url('/admin/orders') }}"
                   class="flex items-center justify-between px-3.5 py-2.5 rounded-2xl text-indigo-100 hover:bg-white/10 hover:text-white font-medium text-sm transition">
                    <div class="flex items-center gap-3">
                        <span class="w-7 h-7 rounded-xl bg-white/10 flex items-center justify-center text-xs">
                            <i class="fa-solid fa-bag-shopping"></i>
                        </span>
                        <span>Orders</span>
                    </div>
                    <span class="bg-rose-500 text-white text-[11px] font-extrabold px-2.5 py-0.5 rounded-full shadow-sm">{{ $dbOrdersCount }}</span>
                </a>

                <a href="{{ \Illuminate\Support\Facades\Route::has('admin.customers') ? route('admin.customers') : url('/admin/customers') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl text-indigo-100 hover:bg-white/10 hover:text-white font-medium text-sm transition">
                    <span class="w-7 h-7 rounded-xl bg-white/10 flex items-center justify-center text-xs">
                        <i class="fa-solid fa-users"></i>
                    </span>
                    <span>Customers</span>
                </a>

                <a href="{{ \Illuminate\Support\Facades\Route::has('admin.analytics') ? route('admin.analytics') : url('/admin/analytics') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl text-indigo-100 hover:bg-white/10 hover:text-white font-medium text-sm transition">
                    <span class="w-7 h-7 rounded-xl bg-white/10 flex items-center justify-center text-xs">
                        <i class="fa-solid fa-arrow-trend-up"></i>
                    </span>
                    <span>Analytics</span>
                </a>
            </div>

            <div class="space-y-1.5">
                <p class="px-3 text-[10px] font-bold uppercase tracking-widest text-indigo-300/80 mb-2">Growth & Store</p>

                <a href="{{ \Illuminate\Support\Facades\Route::has('admin.marketing') ? route('admin.marketing') : url('/admin/marketing') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl text-indigo-100 hover:bg-white/10 hover:text-white font-medium text-sm transition">
                    <span class="w-7 h-7 rounded-xl bg-white/10 flex items-center justify-center text-xs">
                        <i class="fa-solid fa-bullhorn"></i>
                    </span>
                    <span>Marketing</span>
                </a>

                <a href="{{ \Illuminate\Support\Facades\Route::has('admin.discounts') ? route('admin.discounts') : url('/admin/discounts') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl text-indigo-100 hover:bg-white/10 hover:text-white font-medium text-sm transition">
                    <span class="w-7 h-7 rounded-xl bg-white/10 flex items-center justify-center text-xs">
                        <i class="fa-solid fa-tags"></i>
                    </span>
                    <span>Discounts</span>
                </a>

                <a href="{{ \Illuminate\Support\Facades\Route::has('admin.settings') ? route('admin.settings') : url('/admin/settings') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl text-indigo-100 hover:bg-white/10 hover:text-white font-medium text-sm transition">
                    <span class="w-7 h-7 rounded-xl bg-white/10 flex items-center justify-center text-xs">
                        <i class="fa-solid fa-sliders"></i>
                    </span>
                    <span>Settings</span>
                </a>

                <a href="{{ \Illuminate\Support\Facades\Route::has('shop') ? route('shop') : url('/shop') }}"
                   class="flex items-center justify-between px-3.5 py-2.5 rounded-2xl bg-white/10 hover:bg-white/15 text-white font-semibold text-sm transition border border-white/10 mt-2">
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-store text-amber-300 text-xs"></i>
                        <span>Live Storefront</span>
                    </div>
                    <i class="fa-solid fa-arrow-up-right-from-square text-[11px] text-indigo-200"></i>
                </a>
            </div>
        </div>

        <!-- Upgrade Card -->
        <div class="mt-4 bg-white/10 backdrop-blur-md border border-white/15 rounded-3xl p-4 relative overflow-hidden">
            <div class="flex items-center gap-2 text-amber-300 text-xs font-extrabold uppercase tracking-wider mb-1">
                <i class="fa-solid fa-sparkles"></i>
                <span>Enterprise Suite</span>
            </div>
            <p class="text-[11px] text-indigo-100/90 leading-relaxed mb-3">
                Automate inventory alerts, flash sales, and multi-channel analytics.
            </p>
            <button type="button" class="w-full py-2 rounded-xl bg-amber-400 hover:bg-amber-300 text-slate-950 font-extrabold text-xs transition shadow-md">
                Upgrade Plan
            </button>
        </div>
    </aside>

    <!-- 2. Main Content Area -->
    <div class="flex-1 flex flex-col h-screen overflow-y-auto">

        <!-- Top Navbar -->
        <header class="sticky top-0 z-30 bg-white/85 backdrop-blur-xl border-b border-slate-200/70 px-4 sm:px-8 py-3.5 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <button id="openSidebarBtn" type="button" class="lg:hidden w-10 h-10 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-700 flex items-center justify-center transition" aria-label="Open menu">
                    <i class="fa-solid fa-bars text-sm"></i>
                </button>
                <div>
                    <h1 class="text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight">Executive Overview</h1>
                    <p class="text-[11px] text-slate-500 hidden sm:block">Real-time store performance & catalog insights</p>
                </div>
            </div>

            <!-- Search Input -->
            <div class="flex-1 max-w-md hidden md:block">
                <div class="relative group">
                    <i class="fa-solid fa-magnifying-glass text-slate-400 group-focus-within:text-indigo-600 text-xs absolute left-4 top-1/2 -translate-y-1/2 transition"></i>
                    <input id="dashboardSearchInput" type="text" placeholder="Quick filter recent orders or items..."
                           class="w-full bg-slate-100/80 hover:bg-slate-100 focus:bg-white border border-transparent focus:border-indigo-300 rounded-2xl pl-10 pr-4 py-2 text-xs text-slate-800 placeholder-slate-400 outline-none transition">
                </div>
            </div>

            <!-- Right Controls -->
            <div class="flex items-center gap-2.5 sm:gap-3">
                <a href="{{ \Illuminate\Support\Facades\Route::has('admin.products.create') ? route('admin.products.create') : url('/admin/products/create') }}"
                   class="hidden sm:inline-flex items-center gap-2 px-4 py-2 rounded-2xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold shadow-sm shadow-indigo-600/20 transition">
                    <i class="fa-solid fa-plus text-[11px]"></i>
                    <span>Add Product</span>
                </a>

                <button type="button" class="w-10 h-10 rounded-2xl bg-slate-100 hover:bg-indigo-50 text-slate-600 hover:text-indigo-600 flex items-center justify-center relative transition" aria-label="Notifications">
                    <i class="fa-regular fa-bell text-sm"></i>
                    <span class="absolute top-2.5 right-2.5 w-2 h-2 rounded-full bg-rose-500 ring-2 ring-white"></span>
                </button>

                <div class="flex items-center gap-2.5 pl-2 border-l border-slate-200">
                    <img src="{{ $adminAvatar }}" alt="{{ $adminGreetingName }}" class="w-10 h-10 rounded-2xl object-cover ring-2 ring-indigo-100">
                    <div class="hidden xl:block text-left leading-tight">
                        <p class="text-xs font-bold text-slate-900">{{ $adminGreetingName }}</p>
                        <p class="text-[10px] text-slate-400 font-medium">Store Administrator</p>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Body -->
        <main class="p-4 sm:p-8 space-y-6 max-w-[1440px] w-full mx-auto">

            <!-- Hero Welcome Banner -->
            <section class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-[#0F172A] via-[#1E1B4B] to-[#3730A3] text-white p-6 sm:p-8 shadow-soft">
                <div class="absolute -right-16 -top-16 w-64 h-64 rounded-full bg-indigo-500/20 blur-3xl pointer-events-none"></div>
                <div class="absolute right-24 -bottom-20 w-56 h-56 rounded-full bg-amber-400/15 blur-3xl pointer-events-none"></div>

                <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                    <div class="space-y-2.5 max-w-2xl">
                        
                        <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight leading-snug">
                             <span class="text-amber-300">Collection Trend Dashboard</span>
                        </h2>
                        <!-- <p class="text-xs sm:text-sm text-indigo-100/85 max-w-xl leading-relaxed">
                            Manage your database catalog, monitor customer orders in real time, and track weekly revenue performance from one unified workspace.
                        </p> -->
                        <div class="flex flex-wrap items-center gap-3 pt-2">
                            <a href="{{ \Illuminate\Support\Facades\Route::has('admin.products.create') ? route('admin.products.create') : url('/admin/products/create') }}"
                               class="inline-flex items-center gap-2 px-5 py-2.5 rounded-2xl bg-amber-400 hover:bg-amber-300 text-slate-950 font-extrabold text-xs shadow-lg transition">
                                <i class="fa-solid fa-plus"></i>
                                <span>Create New Product</span>
                            </a>
                            <a href="{{ \Illuminate\Support\Facades\Route::has('admin.orders') ? route('admin.orders') : url('/admin/orders') }}"
                               class="inline-flex items-center gap-2 px-5 py-2.5 rounded-2xl bg-white/10 hover:bg-white/15 border border-white/15 text-white font-bold text-xs transition">
                                <i class="fa-solid fa-receipt"></i>
                                <span>Manage Orders</span>
                            </a>
                        </div>
                    </div>

                    <!-- Mini Live Summary Pill Box -->
                    
                </div>
            </section>

            <!-- KPI Metric Cards -->
            <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
                <div class="bg-white rounded-3xl p-5 border border-slate-100 shadow-card hover:shadow-soft transition">
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Revenue</span>
                        <span class="w-10 h-10 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-sm">
                            <i class="fa-solid fa-dollar-sign"></i>
                        </span>
                    </div>
                    <div class="flex items-baseline justify-between">
                        <h3 class="text-2xl font-extrabold text-slate-900">{{ $displaySales }}</h3>
                        <span class="inline-flex items-center gap-1 text-[11px] font-bold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-full">
                            <i class="fa-solid fa-arrow-trend-up text-[10px]"></i> +18.2%
                        </span>
                    </div>
                    <p class="text-[11px] text-slate-400 mt-2">Compared to last 7 days</p>
                </div>

                <div class="bg-white rounded-3xl p-5 border border-slate-100 shadow-card hover:shadow-soft transition">
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Orders</span>
                        <span class="w-10 h-10 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center text-sm">
                            <i class="fa-solid fa-bag-shopping"></i>
                        </span>
                    </div>
                    <div class="flex items-baseline justify-between">
                        <h3 class="text-2xl font-extrabold text-slate-900">{{ $dbOrdersCount }}</h3>
                        <span class="inline-flex items-center gap-1 text-[11px] font-bold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-full">
                            <i class="fa-solid fa-arrow-trend-up text-[10px]"></i> +12.5%
                        </span>
                    </div>
                    <p class="text-[11px] text-slate-400 mt-2">Active & completed checkouts</p>
                </div>

                <div class="bg-white rounded-3xl p-5 border border-slate-100 shadow-card hover:shadow-soft transition">
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Active Customers</span>
                        <span class="w-10 h-10 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-sm">
                            <i class="fa-solid fa-user-group"></i>
                        </span>
                    </div>
                    <div class="flex items-baseline justify-between">
                        <h3 class="text-2xl font-extrabold text-slate-900">1,248</h3>
                        <span class="inline-flex items-center gap-1 text-[11px] font-bold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-full">
                            <i class="fa-solid fa-arrow-trend-up text-[10px]"></i> +24.0%
                        </span>
                    </div>
                    <p class="text-[11px] text-slate-400 mt-2">Registered & repeat buyers</p>
                </div>

                <div class="bg-white rounded-3xl p-5 border border-slate-100 shadow-card hover:shadow-soft transition">
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Database Products</span>
                        <span class="w-10 h-10 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-sm">
                            <i class="fa-solid fa-database"></i>
                        </span>
                    </div>
                    <div class="flex items-baseline justify-between">
                        <h3 class="text-2xl font-extrabold text-slate-900">{{ $totalProductsCount }}</h3>
                        <span class="inline-flex items-center gap-1 text-[11px] font-bold text-indigo-700 bg-indigo-50 px-2.5 py-1 rounded-full">
                            <i class="fa-solid fa-check text-[10px]"></i> Synced
                        </span>
                    </div>
                    <p class="text-[11px] text-slate-400 mt-2">Published to shop & arrivals</p>
                </div>
            </section>

            <!-- Revenue Chart & Category Breakdown -->
            <section class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <!-- Weekly Revenue Chart -->
                <div class="lg:col-span-8 bg-white rounded-3xl p-6 border border-slate-100 shadow-card flex flex-col justify-between">
                    <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
                        <div>
                            <h3 class="text-base font-extrabold text-slate-900">Weekly Revenue Analytics</h3>
                            <p class="text-xs text-slate-400">Hover any day bar to inspect daily sales figures</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <span id="chartHoverReadout" class="text-xs font-bold text-indigo-600 bg-indigo-50 px-3 py-1.5 rounded-xl">
                                Thu: $11,420
                            </span>
                        </div>
                    </div>

                    <div id="weeklyChartBars" class="h-52 grid grid-cols-7 gap-2 sm:gap-4 items-end pt-4 px-1 sm:px-2 border-b border-slate-100 pb-3">
                        <div class="h-full flex flex-col justify-end items-center group cursor-pointer" data-label="Mon: $6,240">
                            <div class="w-full max-w-[42px] h-[45%] rounded-t-2xl bg-indigo-100 group-hover:bg-indigo-600 transition-all duration-300"></div>
                        </div>
                        <div class="h-full flex flex-col justify-end items-center group cursor-pointer" data-label="Tue: $9,180">
                            <div class="w-full max-w-[42px] h-[70%] rounded-t-2xl bg-indigo-100 group-hover:bg-indigo-600 transition-all duration-300"></div>
                        </div>
                        <div class="h-full flex flex-col justify-end items-center group cursor-pointer" data-label="Wed: $7,650">
                            <div class="w-full max-w-[42px] h-[55%] rounded-t-2xl bg-indigo-100 group-hover:bg-indigo-600 transition-all duration-300"></div>
                        </div>
                        <div class="h-full flex flex-col justify-end items-center group cursor-pointer" data-label="Thu: $11,420">
                            <div class="w-full max-w-[42px] h-[92%] rounded-t-2xl bg-indigo-600 group-hover:bg-indigo-700 transition-all duration-300 shadow-md shadow-indigo-600/20"></div>
                        </div>
                        <div class="h-full flex flex-col justify-end items-center group cursor-pointer" data-label="Fri: $8,310">
                            <div class="w-full max-w-[42px] h-[62%] rounded-t-2xl bg-indigo-100 group-hover:bg-indigo-600 transition-all duration-300"></div>
                        </div>
                        <div class="h-full flex flex-col justify-end items-center group cursor-pointer" data-label="Sat: $10,290">
                            <div class="w-full max-w-[42px] h-[80%] rounded-t-2xl bg-indigo-100 group-hover:bg-indigo-600 transition-all duration-300"></div>
                        </div>
                        <div class="h-full flex flex-col justify-end items-center group cursor-pointer" data-label="Sun: $8,940">
                            <div class="w-full max-w-[42px] h-[68%] rounded-t-2xl bg-indigo-100 group-hover:bg-indigo-600 transition-all duration-300"></div>
                        </div>
                    </div>

                    <div class="grid grid-cols-7 gap-2 sm:gap-4 text-center text-[11px] font-bold text-slate-400 pt-3">
                        <span>Mon</span><span>Tue</span><span>Wed</span><span class="text-indigo-600">Thu</span><span>Fri</span><span>Sat</span><span>Sun</span>
                    </div>
                </div>

                <!-- Category Share -->
                <div class="lg:col-span-4 bg-white rounded-3xl p-6 border border-slate-100 shadow-card flex flex-col justify-between">
                    <div class="flex items-center justify-between mb-5">
                        <div>
                            <h3 class="text-base font-extrabold text-slate-900">Top Categories</h3>
                            <p class="text-xs text-slate-400">Share of total store volume</p>
                        </div>
                        <a href="{{ \Illuminate\Support\Facades\Route::has('admin.products') ? route('admin.products') : url('/admin/products') }}" class="text-xs font-bold text-indigo-600 hover:text-indigo-800">
                            View All
                        </a>
                    </div>

                    <div class="space-y-4 text-xs font-semibold">
                        <div>
                            <div class="flex justify-between mb-1.5">
                                <span class="text-slate-700">Fashion </span>
                                <span class="font-bold text-slate-900">35%</span>
                            </div>
                            <div class="w-full h-2.5 bg-slate-100 rounded-full overflow-hidden">
                                <div class="h-full w-[35%] rounded-full bg-indigo-600"></div>
                            </div>
                        </div>

                        <div>
                            <div class="flex justify-between mb-1.5">
                                <span class="text-slate-700">Summer Dress</span>
                                <span class="font-bold text-slate-900">22%</span>
                            </div>
                            <div class="w-full h-2.5 bg-slate-100 rounded-full overflow-hidden">
                                <div class="h-full w-[22%] rounded-full bg-amber-400"></div>
                            </div>
                        </div>

                        <div>
                            <div class="flex justify-between mb-1.5">
                                <span class="text-slate-700"> Shoes</span>
                                <span class="font-bold text-slate-900">18%</span>
                            </div>
                            <div class="w-full h-2.5 bg-slate-100 rounded-full overflow-hidden">
                                <div class="h-full w-[18%] rounded-full bg-emerald-500"></div>
                            </div>
                        </div>
                        <div>
                            <div class="flex justify-between mb-1.5">
                                <span class="text-slate-700">T-shirts</span>
                                <span class="font-bold text-slate-900">18%</span>
                            </div>
                            <div class="w-full h-2.5 bg-slate-100 rounded-full overflow-hidden">
                                <div class="h-full w-[18%] rounded-full bg-emerald-500"></div>
                            </div>
                        </div>

                        <div>
                            <div class="flex justify-between mb-1.5">
                                <span class="text-slate-700"> Hats</span>
                                <span class="font-bold text-slate-900">15%</span>
                            </div>
                            <div class="w-full h-2.5 bg-slate-100 rounded-full overflow-hidden">
                                <div class="h-full w-[15%] rounded-full bg-sky-500"></div>
                            </div>
                        </div>

                        <div>
                            <div class="flex justify-between mb-1.5">
                                <span class="text-slate-700">Accessories</span>
                                <span class="font-bold text-slate-900">10%</span>
                            </div>
                            <div class="w-full h-2.5 bg-slate-100 rounded-full overflow-hidden">
                                <div class="h-full w-[10%] rounded-full bg-rose-500"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Recent Orders & Catalog Highlights -->
            <section class="grid grid-cols-1 lg:grid-cols-12 gap-6 pb-8">
                <!-- Recent Orders -->
                <div class="lg:col-span-7 bg-white rounded-3xl p-6 border border-slate-100 shadow-card space-y-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-base font-extrabold text-slate-900">Recent Orders</h3>
                            <p class="text-xs text-slate-400">Latest customer transactions</p>
                        </div>
                        <a href="{{ \Illuminate\Support\Facades\Route::has('admin.orders') ? route('admin.orders') : url('/admin/orders') }}" class="text-xs font-bold text-indigo-600 hover:text-indigo-800">
                            All Orders &rarr;
                        </a>
                    </div>

                    <div id="dashboardRecentOrdersList" class="space-y-3">
                        @if(count($recentDbOrders) > 0)
                            @foreach($recentDbOrders as $ord)
                                @php
                                    $badgeStyle = match($ord->status) {
                                        'Delivered' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                        'Shipped'   => 'bg-sky-50 text-sky-700 border-sky-200',
                                        'Pending'   => 'bg-rose-50 text-rose-700 border-rose-200',
                                        default     => 'bg-amber-50 text-amber-700 border-amber-200',
                                    };
                                @endphp
                                <div class="searchable-row flex items-center justify-between p-3.5 rounded-2xl bg-slate-50/80 hover:bg-slate-100/70 border border-slate-100 transition">
                                    <div class="flex items-center gap-3.5 min-w-0">
                                        <div class="w-10 h-10 rounded-2xl bg-white border border-slate-200/70 flex items-center justify-center text-indigo-600 font-bold text-xs shrink-0">
                                            <i class="fa-solid fa-box"></i>
                                        </div>
                                        <div class="min-w-0">
                                            <h4 class="text-xs font-extrabold text-slate-900 truncate">{{ $ord->customer_name }} — {{ $ord->items_summary ?: ($ord->items_count . ' item(s)') }}</h4>
                                            <p class="text-[11px] text-slate-400 truncate">{{ $ord->order_code }} • ${{ number_format((float)$ord->total, 2) }}</p>
                                        </div>
                                    </div>
                                    <span class="text-[10px] font-extrabold px-3 py-1 rounded-full border shrink-0 {{ $badgeStyle }}">
                                        {{ $ord->status ?: 'Processing' }}
                                    </span>
                                </div>
                            @endforeach
                        @else
                            <div class="searchable-row flex items-center justify-between p-3.5 rounded-2xl bg-slate-50/80 border border-slate-100">
                                <div class="flex items-center gap-3.5 min-w-0">
                                    <div class="w-10 h-10 rounded-2xl bg-white border border-slate-200/70 flex items-center justify-center text-indigo-600 text-xs shrink-0">
                                        <i class="fa-solid fa-bag-shopping"></i>
                                    </div>
                                    <div class="min-w-0">
                                        <h4 class="text-xs font-extrabold text-slate-900 truncate">Pov Ratha — Summer Collection</h4>
                                        <p class="text-[11px] text-slate-400 truncate">#ORD1243 • $68.00</p>
                                    </div>
                                </div>
                                <span class="text-[10px] font-extrabold px-3 py-1 rounded-full border bg-emerald-50 text-emerald-700 border-emerald-200 shrink-0">Delivered</span>
                            </div>

                            <div class="searchable-row flex items-center justify-between p-3.5 rounded-2xl bg-slate-50/80 border border-slate-100">
                                <div class="flex items-center gap-3.5 min-w-0">
                                    <div class="w-10 h-10 rounded-2xl bg-white border border-slate-200/70 flex items-center justify-center text-indigo-600 text-xs shrink-0">
                                        <i class="fa-solid fa-bag-shopping"></i>
                                    </div>
                                    <div class="min-w-0">
                                        <h4 class="text-xs font-extrabold text-slate-900 truncate">Srey Leap — Minimal Tote Bag</h4>
                                        <p class="text-[11px] text-slate-400 truncate">#ORD1242 • $45.50</p>
                                    </div>
                                </div>
                                <span class="text-[10px] font-extrabold px-3 py-1 rounded-full border bg-amber-50 text-amber-700 border-amber-200 shrink-0">Processing</span>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Catalog Products Preview -->
                <div class="lg:col-span-5 bg-white rounded-3xl p-6 border border-slate-100 shadow-card space-y-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-base font-extrabold text-slate-900">Catalog Products</h3>
                            <p class="text-xs text-slate-400">Recently added database items</p>
                        </div>
                        <a href="{{ \Illuminate\Support\Facades\Route::has('admin.products') ? route('admin.products') : url('/admin/products') }}" class="text-xs font-bold text-indigo-600 hover:text-indigo-800">
                            Catalog &rarr;
                        </a>
                    </div>

                    <div id="dashboardProductsList" class="space-y-3">
                        @if(count($topProducts) > 0)
                            @foreach($topProducts as $idx => $item)
                                @php
                                    $pImg = $item->image ?: 'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?w=120';
                                    if (!str_starts_with($pImg, 'http://') && !str_starts_with($pImg, 'https://') && !str_starts_with($pImg, 'data:image') && !str_starts_with($pImg, '/storage')) {
                                        $pImg = asset('storage/' . ltrim($pImg, '/'));
                                    }
                                @endphp
                                <div class="searchable-row flex items-center justify-between p-3 rounded-2xl bg-slate-50/80 hover:bg-slate-100/70 border border-slate-100 transition">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <span class="w-5 text-xs font-extrabold text-indigo-600 shrink-0">#{{ $idx + 1 }}</span>
                                        <img src="{{ $pImg }}" alt="{{ $item->name }}" class="w-10 h-10 rounded-xl object-cover bg-slate-200 shrink-0">
                                        <div class="min-w-0">
                                            <h4 class="text-xs font-bold text-slate-900 truncate">{{ $item->name }}</h4>
                                            <p class="text-[11px] text-slate-400 truncate">{{ ucfirst($item->category ?? 'Fashion') }} • Stock: {{ $item->stock ?? 0 }}</p>
                                        </div>
                                    </div>
                                    <span class="text-xs font-extrabold text-slate-900 shrink-0">${{ number_format((float)($item->price ?? 0), 2) }}</span>
                                </div>
                            @endforeach
                        @else
                            <div class="text-center py-8 text-xs text-slate-400">
                                No products found in database yet.
                            </div>
                        @endif
                    </div>
                </div>
            </section>

        </main>
    </div>

    <script>
        const sidebarDrawer = document.getElementById('sidebarDrawer');
        const mobileSidebarBackdrop = document.getElementById('mobileSidebarBackdrop');
        const openSidebarBtn = document.getElementById('openSidebarBtn');
        const closeSidebarBtn = document.getElementById('closeSidebarBtn');

        function openSidebar() {
            sidebarDrawer?.classList.remove('-translate-x-full');
            mobileSidebarBackdrop?.classList.remove('hidden');
        }

        function closeSidebar() {
            sidebarDrawer?.classList.add('-translate-x-full');
            mobileSidebarBackdrop?.classList.add('hidden');
        }

        openSidebarBtn?.addEventListener('click', openSidebar);
        closeSidebarBtn?.addEventListener('click', closeSidebar);
        mobileSidebarBackdrop?.addEventListener('click', closeSidebar);

        // Chart hover readout
        const readout = document.getElementById('chartHoverReadout');
        document.querySelectorAll('#weeklyChartBars > div').forEach((bar) => {
            bar.addEventListener('mouseenter', () => {
                const label = bar.getAttribute('data-label');
                if (readout && label) readout.textContent = label;
            });
        });

        // Quick search filter across cards
        document.getElementById('dashboardSearchInput')?.addEventListener('input', (e) => {
            const q = (e.target.value || '').trim().toLowerCase();
            document.querySelectorAll('.searchable-row').forEach((row) => {
                const match = !q || row.textContent.toLowerCase().includes(q);
                row.classList.toggle('hidden', !match);
            });
        });
    </script>
</body>
</html>