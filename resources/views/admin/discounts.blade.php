<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Discounts & Coupons — Collection Trend</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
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

                <!-- Active Link: Discounts -->
                <a href="{{ \Illuminate\Support\Facades\Route::has('admin.discounts') ? route('admin.discounts') : url('/admin/discounts') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl bg-white text-indigo-950 font-bold text-sm shadow-md transition">
                    <span class="w-7 h-7 rounded-xl bg-indigo-100 text-indigo-700 flex items-center justify-center text-xs">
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
                    <h1 class="text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight">Discounts & Coupons</h1>
                    <p class="text-[11px] text-slate-500 hidden sm:block">Create & oversee promotional discount vouchers</p>
                </div>
            </div>

            <!-- Search Input -->
            <div class="flex-1 max-w-md hidden md:block">
                <div class="relative group">
                    <i class="fa-solid fa-magnifying-glass text-slate-400 group-focus-within:text-indigo-600 text-xs absolute left-4 top-1/2 -translate-y-1/2 transition"></i>
                    <input id="discountSearchInput" type="text" placeholder="Search discount codes or titles..."
                           class="w-full bg-slate-100/80 hover:bg-slate-100 focus:bg-white border border-transparent focus:border-indigo-300 rounded-2xl pl-10 pr-4 py-2 text-xs text-slate-800 placeholder-slate-400 outline-none transition">
                </div>
            </div>

            <!-- Right Controls -->
            <div class="flex items-center gap-2.5 sm:gap-3">
                <button onclick="openDiscountModal()" type="button"
                   class="hidden sm:inline-flex items-center gap-2 px-4 py-2 rounded-2xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold shadow-sm shadow-indigo-600/20 transition">
                    <i class="fa-solid fa-plus text-[11px]"></i>
                    <span>Create Code</span>
                </button>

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
        <main class="p-4 sm:p-8 space-y-6 max-w-[1440px] w-full mx-auto pb-12">

            <!-- Toast Alert -->
            <div id="toastNotification" class="hidden bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-2xl text-xs font-bold flex items-center justify-between gap-2 shadow-xs">
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-circle-check text-emerald-600"></i>
                    <span id="toastMessage">Discount saved successfully!</span>
                </div>
                <button type="button" onclick="this.parentElement.classList.add('hidden')" class="text-emerald-600 hover:text-emerald-800">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <!-- Hero Banner -->
            <section class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-[#0F172A] via-[#1E1B4B] to-[#3730A3] text-white p-6 sm:p-8 shadow-soft">
                <div class="absolute -right-16 -top-16 w-64 h-64 rounded-full bg-indigo-500/20 blur-3xl pointer-events-none"></div>
                <div class="absolute right-24 -bottom-20 w-56 h-56 rounded-full bg-amber-400/15 blur-3xl pointer-events-none"></div>

                <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                    <div class="space-y-2.5 max-w-2xl">
                        <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight leading-snug">
                            <span class="text-amber-300">Manage Discount Codes</span>
                        </h2>
                        <div class="flex flex-wrap items-center gap-3 pt-2">
                            <button onclick="openDiscountModal()" type="button"
                               class="inline-flex items-center gap-2 px-5 py-2.5 rounded-2xl bg-amber-400 hover:bg-amber-300 text-slate-950 font-extrabold text-xs shadow-lg transition">
                                <i class="fa-solid fa-plus"></i>
                                <span>Create Discount Code</span>
                            </button>
                            <a href="{{ \Illuminate\Support\Facades\Route::has('admin.marketing') ? route('admin.marketing') : url('/admin/marketing') }}"
                               class="inline-flex items-center gap-2 px-5 py-2.5 rounded-2xl bg-white/10 hover:bg-white/15 border border-white/15 text-white font-bold text-xs transition">
                                <i class="fa-solid fa-bullhorn"></i>
                                <span>View Campaigns</span>
                            </a>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Discounts Table Card -->
            <section class="bg-white rounded-3xl border border-slate-100 shadow-card overflow-hidden">
                <div class="p-6 border-b border-slate-100 flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <h3 class="text-base font-extrabold text-slate-900">Active & Scheduled Coupons</h3>
                        <p class="text-xs text-slate-400">Create and oversee promotional discount coupons for store customers.</p>
                    </div>
                    <span id="activeVouchersCountBadge" class="text-xs font-bold text-indigo-600 bg-indigo-50 px-3 py-1.5 rounded-xl">
                        2 Active Vouchers
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50/90 border-b border-slate-100 text-[11px] font-extrabold text-slate-400 uppercase tracking-wider">
                                <th class="py-4 px-6">Discount Title</th>
                                <th class="py-4 px-6">Coupon Code</th>
                                <th class="py-4 px-6">Value</th>
                                <th class="py-4 px-6">Usage Limit</th>
                                <th class="py-4 px-6">Status</th>
                                <th class="py-4 px-6 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="discountsTableBody" class="divide-y divide-slate-100 text-xs font-medium text-slate-700">
                            <!-- Rendered dynamically by JS -->
                        </tbody>
                    </table>
                </div>

                <!-- Pagination Footer -->
                <div class="p-4 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3 text-xs text-slate-500 font-semibold">
                    <span id="discountsPaginationSummary">Showing 1 to 2 of 2 results</span>
                    <div class="flex items-center gap-1.5">
                        <button type="button" class="px-3 py-1.5 rounded-xl border border-slate-200 hover:bg-slate-50 transition">Previous</button>
                        <button type="button" class="px-3 py-1.5 rounded-xl bg-indigo-600 text-white font-bold shadow-sm">1</button>
                        <button type="button" class="px-3 py-1.5 rounded-xl border border-slate-200 hover:bg-slate-50 transition">Next</button>
                    </div>
                </div>
            </section>

        </main>
    </div>

    <!-- Create / Edit Discount Modal -->
    <div id="discountModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4">
        <div id="discountModalBackdrop" class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs"></div>
        <div class="relative bg-white rounded-3xl max-w-lg w-full p-6 shadow-2xl z-10 space-y-5 border border-slate-100">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3.5">
                <div class="flex items-center gap-2.5">
                    <span class="w-9 h-9 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-sm">
                        <i class="fa-solid fa-tags"></i>
                    </span>
                    <div>
                        <h3 id="discountModalTitle" class="text-base font-extrabold text-slate-900">Create Discount Code</h3>
                        <p class="text-[11px] text-slate-400">Set up a new coupon code for your customers</p>
                    </div>
                </div>
                <button id="closeDiscountModalBtn" type="button" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 flex items-center justify-center text-slate-600">
                    <i class="fa-solid fa-xmark text-xs"></i>
                </button>
            </div>

            <form id="discountForm" class="space-y-4">
                <input type="hidden" id="discountId" value="">

                <div>
                    <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1.5">Discount Title</label>
                    <input id="discountTitle" type="text" required placeholder="e.g., Khmer New Year Sale"
                           class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-4 py-2.5 text-xs text-slate-800 outline-none focus:bg-white focus:border-indigo-400 focus:ring-2 focus:ring-indigo-500/20 transition">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1.5">Coupon Code</label>
                        <div class="relative">
                            <input id="discountCode" type="text" required placeholder="e.g., KNY2026"
                                   class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-4 py-2.5 pr-16 font-mono font-bold uppercase text-xs text-indigo-700 outline-none focus:bg-white focus:border-indigo-400 focus:ring-2 focus:ring-indigo-500/20 transition">
                            <button type="button" onclick="generateRandomCode()" class="absolute right-2 top-1/2 -translate-y-1/2 px-2 py-1 rounded-lg bg-indigo-100 hover:bg-indigo-200 text-indigo-700 text-[10px] font-extrabold transition">
                                Auto
                            </button>
                        </div>
                    </div>

                    <div>
                        <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1.5">Discount Type</label>
                        <select id="discountType" class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-4 py-2.5 text-xs text-slate-800 outline-none focus:bg-white focus:border-indigo-400 focus:ring-2 focus:ring-indigo-500/20 transition">
                            <option value="percent">Percentage (% OFF)</option>
                            <option value="fixed">Fixed Amount ($ OFF)</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1.5">Discount Value</label>
                        <input id="discountValue" type="number" step="0.01" min="1" required placeholder="e.g., 20"
                               class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-4 py-2.5 text-xs text-slate-800 outline-none focus:bg-white focus:border-indigo-400 focus:ring-2 focus:ring-indigo-500/20 transition">
                    </div>

                    <div>
                        <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1.5">Usage Limit</label>
                        <input id="discountLimit" type="number" min="1" required value="500"
                               class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-4 py-2.5 text-xs text-slate-800 outline-none focus:bg-white focus:border-indigo-400 focus:ring-2 focus:ring-indigo-500/20 transition">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1.5">Expiry Date</label>
                        <input id="discountExpiry" type="date" required
                               class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-4 py-2.5 text-xs text-slate-800 outline-none focus:bg-white focus:border-indigo-400 focus:ring-2 focus:ring-indigo-500/20 transition">
                    </div>

                    <div>
                        <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1.5">Status</label>
                        <select id="discountStatus" class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-4 py-2.5 text-xs text-slate-800 outline-none focus:bg-white focus:border-indigo-400 focus:ring-2 focus:ring-indigo-500/20 transition">
                            <option value="Active">Active</option>
                            <option value="Scheduled">Scheduled</option>
                            <option value="Expired">Expired</option>
                        </select>
                    </div>
                </div>

                <div class="pt-3 flex justify-end gap-2 border-t border-slate-100">
                    <button id="cancelDiscountModalBtn" type="button" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-2xl transition">
                        Cancel
                    </button>
                    <button type="submit" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-extrabold rounded-2xl shadow-md shadow-indigo-600/20 transition flex items-center gap-2">
                        <i class="fa-solid fa-check"></i>
                        <span id="discountSubmitBtnText">Save Discount</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Sidebar mobile drawer
        const sidebarDrawer = document.getElementById('sidebarDrawer');
        const mobileSidebarBackdrop = document.getElementById('mobileSidebarBackdrop');
        document.getElementById('openSidebarBtn')?.addEventListener('click', () => {
            sidebarDrawer?.classList.remove('-translate-x-full');
            mobileSidebarBackdrop?.classList.remove('hidden');
        });
        document.getElementById('closeSidebarBtn')?.addEventListener('click', () => {
            sidebarDrawer?.classList.add('-translate-x-full');
            mobileSidebarBackdrop?.classList.add('hidden');
        });
        mobileSidebarBackdrop?.addEventListener('click', () => {
            sidebarDrawer?.classList.add('-translate-x-full');
            mobileSidebarBackdrop?.classList.add('hidden');
        });

        // Default discounts data + LocalStorage persistence
        const STORAGE_KEY = 'ct_admin_discounts_v1';
        const defaultDiscounts = [
            {
                id: 1,
                title: 'Summer 2026 Promo',
                code: 'SUMMER2026',
                type: 'percent',
                value: 20,
                used: 142,
                limit: 500,
                expiry: '2026-08-31',
                status: 'Active'
            },
            {
                id: 2,
                title: 'Welcome Voucher',
                code: 'WELCOME10',
                type: 'fixed',
                value: 10,
                used: 85,
                limit: 1000,
                expiry: '2026-12-31',
                status: 'Active'
            }
        ];

        function loadDiscounts() {
            try {
                const raw = localStorage.getItem(STORAGE_KEY);
                if (!raw) {
                    localStorage.setItem(STORAGE_KEY, JSON.stringify(defaultDiscounts));
                    return [...defaultDiscounts];
                }
                const parsed = JSON.parse(raw);
                return Array.isArray(parsed) ? parsed : [...defaultDiscounts];
            } catch {
                return [...defaultDiscounts];
            }
        }

        function saveDiscounts(list) {
            localStorage.setItem(STORAGE_KEY, JSON.stringify(list));
        }

        let discounts = loadDiscounts();
        let searchQuery = '';

        function formatDisplayDate(dateStr) {
            if (!dateStr) return 'No expiry';
            const d = new Date(dateStr + 'T00:00:00');
            if (isNaN(d.getTime())) return dateStr;
            return d.toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric' });
        }

        function formatDiscountValue(type, value) {
            const num = Number(value) || 0;
            return type === 'fixed' ? `$${num.toFixed(2).replace(/\.00$/, '')} OFF` : `${num}% OFF`;
        }

        function getStatusBadge(status) {
            switch (status) {
                case 'Active':
                    return 'bg-emerald-50 text-emerald-700 border-emerald-200';
                case 'Scheduled':
                    return 'bg-amber-50 text-amber-700 border-amber-200';
                default:
                    return 'bg-rose-50 text-rose-700 border-rose-200';
            }
        }

        function showToast(msg) {
            const toast = document.getElementById('toastNotification');
            const toastMsg = document.getElementById('toastMessage');
            if (toast && toastMsg) {
                toastMsg.textContent = msg;
                toast.classList.remove('hidden');
                setTimeout(() => toast.classList.add('hidden'), 3500);
            }
        }

        function renderDiscounts() {
            const tbody = document.getElementById('discountsTableBody');
            const summary = document.getElementById('discountsPaginationSummary');
            const badge = document.getElementById('activeVouchersCountBadge');
            if (!tbody) return;

            const activeCount = discounts.filter(d => d.status === 'Active').length;
            if (badge) badge.textContent = `${activeCount} Active Voucher${activeCount === 1 ? '' : 's'}`;

            const q = searchQuery.trim().toLowerCase();
            const filtered = q
                ? discounts.filter(d =>
                    d.title.toLowerCase().includes(q) ||
                    d.code.toLowerCase().includes(q) ||
                    d.status.toLowerCase().includes(q)
                )
                : discounts;

            if (summary) {
                summary.textContent = filtered.length > 0
                    ? `Showing 1 to ${filtered.length} of ${discounts.length} results`
                    : `Showing 0 of ${discounts.length} results`;
            }

            if (!filtered.length) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="6" class="py-10 px-6 text-center text-slate-400 font-semibold">
                            No discount codes found. Click "Create Discount Code" to add one.
                        </td>
                    </tr>
                `;
                return;
            }

            tbody.innerHTML = filtered.map(item => `
                <tr class="hover:bg-slate-50/70 transition">
                    <td class="py-4 px-6">
                        <p class="font-extrabold text-slate-900">${item.title}</p>
                        <p class="text-[11px] text-slate-400">Expires: ${formatDisplayDate(item.expiry)}</p>
                    </td>
                    <td class="py-4 px-6">
                        <button type="button" onclick="copyCouponCode('${item.code}')" title="Click to copy code"
                                class="font-mono font-extrabold text-indigo-600 bg-indigo-50 hover:bg-indigo-100 px-2.5 py-1 rounded-lg transition inline-flex items-center gap-1.5">
                            <span>${item.code}</span>
                            <i class="fa-regular fa-copy text-[10px] opacity-70"></i>
                        </button>
                    </td>
                    <td class="py-4 px-6 font-extrabold text-slate-900">${formatDiscountValue(item.type, item.value)}</td>
                    <td class="py-4 px-6 font-semibold text-slate-600">${item.used || 0} / ${item.limit} used</td>
                    <td class="py-4 px-6">
                        <span class="${getStatusBadge(item.status)} border font-extrabold text-[10px] px-3 py-1 rounded-full">${item.status}</span>
                    </td>
                    <td class="py-4 px-6 text-right space-x-2 whitespace-nowrap">
                        <button type="button" onclick="editDiscount(${item.id})" title="Edit"
                                class="w-9 h-9 rounded-xl bg-indigo-50 text-indigo-600 hover:bg-indigo-100 transition inline-flex items-center justify-center">
                            <i class="fa-solid fa-pen text-xs"></i>
                        </button>
                        <button type="button" onclick="deleteDiscount(${item.id})" title="Delete"
                                class="w-9 h-9 rounded-xl bg-rose-50 text-rose-600 hover:bg-rose-100 transition inline-flex items-center justify-center">
                            <i class="fa-solid fa-trash text-xs"></i>
                        </button>
                    </td>
                </tr>
            `).join('');
        }

        // Modal controls
        const discountModal = document.getElementById('discountModal');
        const discountForm = document.getElementById('discountForm');

        function openDiscountModal(item = null) {
            if (item) {
                document.getElementById('discountModalTitle').textContent = 'Edit Discount Code';
                document.getElementById('discountSubmitBtnText').textContent = 'Update Discount';
                document.getElementById('discountId').value = item.id;
                document.getElementById('discountTitle').value = item.title;
                document.getElementById('discountCode').value = item.code;
                document.getElementById('discountType').value = item.type;
                document.getElementById('discountValue').value = item.value;
                document.getElementById('discountLimit').value = item.limit;
                document.getElementById('discountExpiry').value = item.expiry;
                document.getElementById('discountStatus').value = item.status;
            } else {
                discountForm?.reset();
                document.getElementById('discountModalTitle').textContent = 'Create Discount Code';
                document.getElementById('discountSubmitBtnText').textContent = 'Save Discount';
                document.getElementById('discountId').value = '';
                document.getElementById('discountLimit').value = '500';
                document.getElementById('discountStatus').value = 'Active';
                // Default expiry 30 days from today
                const future = new Date();
                future.setDate(future.getDate() + 30);
                document.getElementById('discountExpiry').value = future.toISOString().split('T')[0];
            }

            discountModal?.classList.remove('hidden');
            discountModal?.classList.add('flex');
        }

        function closeDiscountModal() {
            discountModal?.classList.add('hidden');
            discountModal?.classList.remove('flex');
        }

        function generateRandomCode() {
            const chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
            let code = 'CT-';
            for (let i = 0; i < 6; i++) {
                code += chars.charAt(Math.floor(Math.random() * chars.length));
            }
            document.getElementById('discountCode').value = code;
        }

        function copyCouponCode(code) {
            navigator.clipboard?.writeText(code);
            showToast(`Copied coupon code "${code}" to clipboard!`);
        }

        function editDiscount(id) {
            const found = discounts.find(d => d.id === id);
            if (found) openDiscountModal(found);
        }

        function deleteDiscount(id) {
            if (!confirm('Are you sure you want to delete this discount code?')) return;
            discounts = discounts.filter(d => d.id !== id);
            saveDiscounts(discounts);
            renderDiscounts();
            showToast('Discount code deleted successfully.');
        }

        discountForm?.addEventListener('submit', (e) => {
            e.preventDefault();
            const idVal = document.getElementById('discountId').value;
            const title = document.getElementById('discountTitle').value.trim();
            const code = document.getElementById('discountCode').value.trim().toUpperCase();
            const type = document.getElementById('discountType').value;
            const value = parseFloat(document.getElementById('discountValue').value) || 0;
            const limit = parseInt(document.getElementById('discountLimit').value, 10) || 100;
            const expiry = document.getElementById('discountExpiry').value;
            const status = document.getElementById('discountStatus').value;

            if (idVal) {
                const idx = discounts.findIndex(d => d.id === Number(idVal));
                if (idx !== -1) {
                    discounts[idx] = { ...discounts[idx], title, code, type, value, limit, expiry, status };
                    showToast(`Updated discount "${code}" successfully!`);
                }
            } else {
                const newItem = {
                    id: Date.now(),
                    title,
                    code,
                    type,
                    value,
                    used: 0,
                    limit,
                    expiry,
                    status
                };
                discounts.unshift(newItem);
                showToast(`Created new discount code "${code}"!`);
            }

            saveDiscounts(discounts);
            renderDiscounts();
            closeDiscountModal();
        });

        document.getElementById('closeDiscountModalBtn')?.addEventListener('click', closeDiscountModal);
        document.getElementById('cancelDiscountModalBtn')?.addEventListener('click', closeDiscountModal);
        document.getElementById('discountModalBackdrop')?.addEventListener('click', closeDiscountModal);

        document.getElementById('discountSearchInput')?.addEventListener('input', (e) => {
            searchQuery = e.target.value || '';
            renderDiscounts();
        });

        renderDiscounts();
    </script>
</body>
</html>