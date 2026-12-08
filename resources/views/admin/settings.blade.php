<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Store Settings — Collection Trend</title>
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
        $adminGreetingName = session('user_name') ?? 'Admin';
        $adminAvatar = session('user_avatar') ?: 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=120';

        $productsList = [];
        $ordersList = [];

        try {
            if (app()->bound(\Kreait\Firebase\Contract\Database::class)) {
                $fbDb = app(\Kreait\Firebase\Contract\Database::class);
                $rawProducts = $fbDb->getReference('products')->getValue();
                $rawOrders = $fbDb->getReference('orders')->getValue();

                if (is_array($rawProducts)) {
                    foreach ($rawProducts as $key => $p) {
                        if (is_array($p)) {
                            $p['id'] = $p['id'] ?? $key;
                            $productsList[] = (object) $p;
                        }
                    }
                    $productsList = array_reverse($productsList);
                }

                if (is_array($rawOrders)) {
                    foreach ($rawOrders as $key => $o) {
                        if (is_array($o)) {
                            $o['id'] = $o['id'] ?? $key;
                            $ordersList[] = (object) $o;
                        }
                    }
                    $ordersList = array_reverse($ordersList);
                }
            }
        } catch (\Throwable $e) {
            $productsList = [];
            $ordersList = [];
        }

        $products = isset($products) && is_countable($products) ? $products : collect($productsList);
        $totalProductsCount = is_countable($products) ? count($products) : 0;
        $dbOrdersCount = isset($orders) && is_countable($orders) ? count($orders) : count($ordersList);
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

                <!-- Active Link: Settings -->
                <a href="{{ \Illuminate\Support\Facades\Route::has('admin.settings') ? route('admin.settings') : url('/admin/settings') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl bg-white text-indigo-950 font-bold text-sm shadow-md transition">
                    <span class="w-7 h-7 rounded-xl bg-indigo-100 text-indigo-700 flex items-center justify-center text-xs">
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
                    <h1 class="text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight">Store Settings</h1>
                    <p class="text-[11px] text-slate-500 hidden sm:block">Configure store details, contact info & security</p>
                </div>
            </div>

            <!-- Search Input -->
            <div class="flex-1 max-w-md hidden md:block">
                <div class="relative group">
                    <i class="fa-solid fa-magnifying-glass text-slate-400 group-focus-within:text-indigo-600 text-xs absolute left-4 top-1/2 -translate-y-1/2 transition"></i>
                    <input type="text" placeholder="Search settings..."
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
        <main class="p-4 sm:p-8 space-y-6 max-w-5xl w-full mx-auto pb-12">

            <!-- Store Profile Form Card -->
            <section class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-100 shadow-card space-y-6">
                <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                    <div>
                        <h2 class="text-base sm:text-lg font-extrabold text-slate-900">Store Profile</h2>
                        <p class="text-xs text-slate-400">Update your store name, contact email, and location preferences.</p>
                    </div>
                    <span class="w-10 h-10 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-sm">
                        <i class="fa-solid fa-store"></i>
                    </span>
                </div>

                <form onsubmit="event.preventDefault(); alert('Settings saved successfully!');" class="space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1.5">Store Name</label>
                            <input type="text" value="Collection Trend" class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-4 py-3 text-xs text-slate-800 outline-none focus:bg-white focus:border-indigo-400 focus:ring-2 focus:ring-indigo-500/20 transition">
                        </div>
                        <div>
                            <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1.5">Admin Email</label>
                            <input type="email" value="admin@gmail.com" class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-4 py-3 text-xs text-slate-800 outline-none focus:bg-white focus:border-indigo-400 focus:ring-2 focus:ring-indigo-500/20 transition">
                        </div>
                    </div>

                    <div>
                        <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1.5">Store Address</label>
                        <input type="text" value="Phnom Penh, Cambodia" class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-4 py-3 text-xs text-slate-800 outline-none focus:bg-white focus:border-indigo-400 focus:ring-2 focus:ring-indigo-500/20 transition">
                    </div>

                    <div class="pt-2 flex justify-end">
                        <button type="submit" class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-extrabold rounded-2xl shadow-md shadow-indigo-600/20 transition">
                            Save Changes
                        </button>
                    </div>
                </form>
            </section>

            <!-- Security / Password Card -->
            <section class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-100 shadow-card space-y-6">
                <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                    <div>
                        <h2 class="text-base sm:text-lg font-extrabold text-slate-900">Change Password</h2>
                        <p class="text-xs text-slate-400">Ensure your account is using a long, secure password.</p>
                    </div>
                    <span class="w-10 h-10 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-sm">
                        <i class="fa-solid fa-shield-halved"></i>
                    </span>
                </div>

                <form onsubmit="event.preventDefault(); alert('Password updated successfully!');" class="space-y-4">
                    <div>
                        <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1.5">Current Password</label>
                        <input type="password" placeholder="••••••••" class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-4 py-3 text-xs text-slate-800 outline-none focus:bg-white focus:border-indigo-400 focus:ring-2 focus:ring-indigo-500/20 transition">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1.5">New Password</label>
                            <input type="password" placeholder="••••••••" class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-4 py-3 text-xs text-slate-800 outline-none focus:bg-white focus:border-indigo-400 focus:ring-2 focus:ring-indigo-500/20 transition">
                        </div>
                        <div>
                            <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1.5">Confirm New Password</label>
                            <input type="password" placeholder="••••••••" class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-4 py-3 text-xs text-slate-800 outline-none focus:bg-white focus:border-indigo-400 focus:ring-2 focus:ring-indigo-500/20 transition">
                        </div>
                    </div>

                    <div class="pt-2 flex justify-end">
                        <button type="submit" class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-extrabold rounded-2xl shadow-md shadow-indigo-600/20 transition">
                            Update Password
                        </button>
                    </div>
                </form>
            </section>

        </main>
    </div>

    <script>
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
    </script>
</body>
</html>



