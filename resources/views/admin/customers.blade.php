<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customers Management — Collection Trend</title>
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
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl text-indigo-100 hover:bg-white/10 hover:text-white font-medium text-sm transition">
                    <span class="w-7 h-7 rounded-xl bg-white/10 flex items-center justify-center text-xs">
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

                <!-- Active Link: Customers -->
                <a href="{{ \Illuminate\Support\Facades\Route::has('admin.customers') ? route('admin.customers') : url('/admin/customers') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl bg-white text-indigo-950 font-bold text-sm shadow-md transition">
                    <span class="w-7 h-7 rounded-xl bg-indigo-100 text-indigo-700 flex items-center justify-center text-xs">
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
                    <h1 class="text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight">Customers Management</h1>
                    <p class="text-[11px] text-slate-500 hidden sm:block">Directory, loyalty insights & order history</p>
                </div>
            </div>

            <!-- Search Input -->
            <div class="flex-1 max-w-md hidden md:block">
                <div class="relative group">
                    <i class="fa-solid fa-magnifying-glass text-slate-400 group-focus-within:text-indigo-600 text-xs absolute left-4 top-1/2 -translate-y-1/2 transition"></i>
                    <input id="customerSearchInput" type="text" placeholder="Search customers by name, email, or ID..."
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

            <!-- Hero Banner -->
            <section class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-[#0F172A] via-[#1E1B4B] to-[#3730A3] text-white p-6 sm:p-8 shadow-soft">
                <div class="absolute -right-16 -top-16 w-64 h-64 rounded-full bg-indigo-500/20 blur-3xl pointer-events-none"></div>
                <div class="absolute right-24 -bottom-20 w-56 h-56 rounded-full bg-amber-400/15 blur-3xl pointer-events-none"></div>

                <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                    <div class="space-y-2.5 max-w-2xl">
                        <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight leading-snug">
                            <span class="text-amber-300">Customer Directory & Insights</span>
                        </h2>
                        <div class="flex flex-wrap items-center gap-3 pt-2">
                            <button type="button" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-2xl bg-amber-400 hover:bg-amber-300 text-slate-950 font-extrabold text-xs shadow-lg transition">
                                <i class="fa-solid fa-file-export"></i>
                                <span>Export Customer CSV</span>
                            </button>
                            <a href="{{ \Illuminate\Support\Facades\Route::has('admin.orders') ? route('admin.orders') : url('/admin/orders') }}"
                               class="inline-flex items-center gap-2 px-5 py-2.5 rounded-2xl bg-white/10 hover:bg-white/15 border border-white/15 text-white font-bold text-xs transition">
                                <i class="fa-solid fa-receipt"></i>
                                <span>View All Orders</span>
                            </a>
                        </div>
                    </div>
                </div>
            </section>

            <!-- KPI Metric Cards -->
            <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
                <div class="bg-white rounded-3xl p-5 border border-slate-100 shadow-card hover:shadow-soft transition">
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Customers</span>
                        <span class="w-10 h-10 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-sm">
                            <i class="fa-solid fa-users"></i>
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
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Active This Week</span>
                        <span class="w-10 h-10 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-sm">
                            <i class="fa-solid fa-user-check"></i>
                        </span>
                    </div>
                    <div class="flex items-baseline justify-between">
                        <h3 class="text-2xl font-extrabold text-slate-900">342</h3>
                        <span class="inline-flex items-center gap-1 text-[11px] font-bold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-full">
                            <i class="fa-solid fa-arrow-trend-up text-[10px]"></i> +14.2%
                        </span>
                    </div>
                    <p class="text-[11px] text-slate-400 mt-2">Logged in or placed orders</p>
                </div>

                <div class="bg-white rounded-3xl p-5 border border-slate-100 shadow-card hover:shadow-soft transition">
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Repeat Rate</span>
                        <span class="w-10 h-10 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-sm">
                            <i class="fa-solid fa-repeat"></i>
                        </span>
                    </div>
                    <div class="flex items-baseline justify-between">
                        <h3 class="text-2xl font-extrabold text-slate-900">68.4%</h3>
                        <span class="inline-flex items-center gap-1 text-[11px] font-bold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-full">
                            <i class="fa-solid fa-arrow-trend-up text-[10px]"></i> +5.1%
                        </span>
                    </div>
                    <p class="text-[11px] text-slate-400 mt-2">Returning customer ratio</p>
                </div>

                <div class="bg-white rounded-3xl p-5 border border-slate-100 shadow-card hover:shadow-soft transition">
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-400">New Signups</span>
                        <span class="w-10 h-10 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center text-sm">
                            <i class="fa-solid fa-user-plus"></i>
                        </span>
                    </div>
                    <div class="flex items-baseline justify-between">
                        <h3 class="text-2xl font-extrabold text-slate-900">89</h3>
                        <span class="inline-flex items-center gap-1 text-[11px] font-bold text-indigo-700 bg-indigo-50 px-2.5 py-1 rounded-full">
                            <i class="fa-solid fa-check text-[10px]"></i> Verified
                        </span>
                    </div>
                    <p class="text-[11px] text-slate-400 mt-2">Joined in the last 30 days</p>
                </div>
            </section>

            <!-- Customers Table Card -->
            <section class="bg-white rounded-3xl border border-slate-100 shadow-card overflow-hidden mb-8">
                <div class="p-6 border-b border-slate-100 flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <h3 class="text-base font-extrabold text-slate-900">Registered Customers</h3>
                        <p class="text-xs text-slate-400">View profile information and purchase history of members.</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-xs font-bold text-indigo-600 bg-indigo-50 px-3 py-1.5 rounded-xl">
                            1,248 Members
                        </span>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50/80 border-b border-slate-100 text-[11px] font-extrabold text-slate-400 uppercase tracking-wider">
                                <th class="py-4 px-6">Customer Name</th>
                                <th class="py-4 px-6">Email Address</th>
                                <th class="py-4 px-6">Total Orders</th>
                                <th class="py-4 px-6">Joined Date</th>
                                <th class="py-4 px-6 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="customersTableBody" class="divide-y divide-slate-100 text-xs font-medium text-slate-700">
                            <!-- Customer Row 1 -->
                            <tr class="searchable-row hover:bg-slate-50/80 transition">
                                <td class="py-4 px-6 flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-2xl bg-indigo-50 border border-indigo-100 text-indigo-700 font-extrabold flex items-center justify-center text-xs shrink-0">
                                        PR
                                    </div>
                                    <div>
                                        <p class="font-extrabold text-slate-900">Pov Ratha</p>
                                        <p class="text-[11px] text-slate-400">ID: #CUS-001</p>
                                    </div>
                                </td>
                                <td class="py-4 px-6 text-slate-600">povmeala3@gmail.com</td>
                                <td class="py-4 px-6">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        5 Orders
                                    </span>
                                </td>
                                <td class="py-4 px-6 text-slate-500">Jan 12, 2026</td>
                                <td class="py-4 px-6 text-right space-x-2">
                                    <button type="button" class="px-3.5 py-1.5 rounded-xl bg-indigo-50 text-indigo-600 font-bold hover:bg-indigo-100 transition">View</button>
                                </td>
                            </tr>

                            <!-- Customer Row 2 -->
                            <tr class="searchable-row hover:bg-slate-50/80 transition">
                                <td class="py-4 px-6 flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-2xl bg-rose-50 border border-rose-100 text-rose-700 font-extrabold flex items-center justify-center text-xs shrink-0">
                                        SL
                                    </div>
                                    <div>
                                        <p class="font-extrabold text-slate-900">Srey Leap</p>
                                        <p class="text-[11px] text-slate-400">ID: #CUS-002</p>
                                    </div>
                                </td>
                                <td class="py-4 px-6 text-slate-600">sreyleap@gmail.com</td>
                                <td class="py-4 px-6">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                        2 Orders
                                    </span>
                                </td>
                                <td class="py-4 px-6 text-slate-500">Feb 03, 2026</td>
                                <td class="py-4 px-6 text-right space-x-2">
                                    <button type="button" class="px-3.5 py-1.5 rounded-xl bg-indigo-50 text-indigo-600 font-bold hover:bg-indigo-100 transition">View</button>
                                </td>
                            </tr>

                            <!-- Customer Row 3 -->
                            <tr class="searchable-row hover:bg-slate-50/80 transition">
                                <td class="py-4 px-6 flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-2xl bg-amber-50 border border-amber-100 text-amber-700 font-extrabold flex items-center justify-center text-xs shrink-0">
                                        DS
                                    </div>
                                    <div>
                                        <p class="font-extrabold text-slate-900">Dara Smith</p>
                                        <p class="text-[11px] text-slate-400">ID: #CUS-003</p>
                                    </div>
                                </td>
                                <td class="py-4 px-6 text-slate-600">dara.smith@gmail.com</td>
                                <td class="py-4 px-6">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        8 Orders
                                    </span>
                                </td>
                                <td class="py-4 px-6 text-slate-500">Nov 20, 2025</td>
                                <td class="py-4 px-6 text-right space-x-2">
                                    <button type="button" class="px-3.5 py-1.5 rounded-xl bg-indigo-50 text-indigo-600 font-bold hover:bg-indigo-100 transition">View</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination Footer -->
                <div class="p-4 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3 text-xs text-slate-500 font-semibold">
                    <span>Showing 1 to 3 of 1,248 results</span>
                    <div class="flex items-center gap-1.5">
                        <button type="button" class="px-3 py-1.5 rounded-xl border border-slate-200 hover:bg-slate-50 transition">Previous</button>
                        <button type="button" class="px-3 py-1.5 rounded-xl bg-indigo-600 text-white font-bold shadow-sm">1</button>
                        <button type="button" class="px-3 py-1.5 rounded-xl border border-slate-200 hover:bg-slate-50 transition">2</button>
                        <button type="button" class="px-3 py-1.5 rounded-xl border border-slate-200 hover:bg-slate-50 transition">Next</button>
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

        // Quick search filter across customer rows
        document.getElementById('customerSearchInput')?.addEventListener('input', (e) => {
            const q = (e.target.value || '').trim().toLowerCase();
            document.querySelectorAll('.searchable-row').forEach((row) => {
                const match = !q || row.textContent.toLowerCase().includes(q);
                row.classList.toggle('hidden', !match);
            });
        });
    </script>
</body>
</html>