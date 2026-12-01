<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Product — Collection Trend</title>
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
        $adminGreetingName = auth()->user()->name ?? session('user_name') ?? 'Admin';
        $adminAvatar = session('user_avatar') ?: 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=120';$productsCount = class_exists(\App\Models\Product::class) ? \App\Models\Product::count() : 0;
        $ordersCount = (\Illuminate\Support\Facades\Schema::hasTable('orders') && class_exists(\App\Models\Order::class))
            ? \App\Models\Order::count()
            : 12;
    @endphp

    <div id="mobileSidebarBackdrop" class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs z-40 hidden lg:hidden"></div>

    <!-- 1. Sidebar Navigation -->
    <aside id="sidebarDrawer" class="fixed lg:static inset-y-0 left-0 z-50 w-72 bg-gradient-to-b from-[#1E1B4B] via-[#312E81] to-[#4338CA] text-white flex flex-col justify-between p-5 shadow-2xl transform -translate-x-full lg:translate-x-0 transition-transform duration-300 shrink-0">
        <div class="space-y-7 overflow-y-auto pr-1">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-11 h-11 rounded-2xl bg-white/15 border border-white/20 backdrop-blur-md flex items-center justify-center shadow-lg">
                        <i class="fa-solid fa-crown text-amber-300 text-lg"></i>
                    </div>
                    <div>
                        <div class="flex items-center gap-1.5">
                            <span class="font-extrabold text-base tracking-tight text-white">CollectionTrend</span>
                            <span class="text-[9px] font-black uppercase tracking-wider bg-amber-400 text-slate-900 px-1.5 py-0.5 rounded-md">PRO</span>
                        </div>
                        <p class="text-xs text-indigo-200/90 mt-0.5">Welcome back, {{ $adminGreetingName }}</p>
                    </div>
                </div>
                <button id="closeSidebarBtn" type="button" class="lg:hidden w-8 h-8 rounded-xl bg-white/10 hover:bg-white/20 flex items-center justify-center text-white" aria-label="Close sidebar">
                    <i class="fa-solid fa-xmark text-sm"></i>
                </button>
            </div>

            <div class="space-y-1.5">
                <p class="px-3 text-[10px] font-bold uppercase tracking-widest text-indigo-300/80 mb-2">Main Menu</p>

                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl text-indigo-100 hover:bg-white/10 hover:text-white font-medium text-sm transition">
                    <span class="w-7 h-7 rounded-xl bg-white/10 flex items-center justify-center text-xs"><i class="fa-solid fa-chart-pie"></i></span>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('admin.products') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-2xl bg-white text-indigo-950 font-bold text-sm shadow-md transition">
                    <div class="flex items-center gap-3">
                        <span class="w-7 h-7 rounded-xl bg-indigo-100 text-indigo-700 flex items-center justify-center text-xs"><i class="fa-solid fa-box-open"></i></span>
                        <span>Products</span>
                    </div>
                    <span class="bg-indigo-100 text-indigo-700 text-[11px] font-extrabold px-2.5 py-0.5 rounded-full">{{ $productsCount }}</span>
                </a>

                <a href="{{ route('admin.orders') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-2xl text-indigo-100 hover:bg-white/10 hover:text-white font-medium text-sm transition">
                    <div class="flex items-center gap-3">
                        <span class="w-7 h-7 rounded-xl bg-white/10 flex items-center justify-center text-xs"><i class="fa-solid fa-bag-shopping"></i></span>
                        <span>Orders</span>
                    </div>
                    <span id="adminOrdersBadge" class="bg-rose-500 text-white text-[11px] font-extrabold px-2.5 py-0.5 rounded-full shadow-sm">{{ $ordersCount }}</span>
                </a>

                <a href="{{ route('admin.customers') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl text-indigo-100 hover:bg-white/10 hover:text-white font-medium text-sm transition">
                    <span class="w-7 h-7 rounded-xl bg-white/10 flex items-center justify-center text-xs"><i class="fa-solid fa-users"></i></span>
                    <span>Customers</span>
                </a>

                <a href="{{ route('admin.analytics') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl text-indigo-100 hover:bg-white/10 hover:text-white font-medium text-sm transition">
                    <span class="w-7 h-7 rounded-xl bg-white/10 flex items-center justify-center text-xs"><i class="fa-solid fa-arrow-trend-up"></i></span>
                    <span>Analytics</span>
                </a>
            </div>

            <div class="space-y-1.5">
                <p class="px-3 text-[10px] font-bold uppercase tracking-widest text-indigo-300/80 mb-2">Growth & Store</p>

                <a href="{{ route('admin.marketing') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl text-indigo-100 hover:bg-white/10 hover:text-white font-medium text-sm transition">
                    <span class="w-7 h-7 rounded-xl bg-white/10 flex items-center justify-center text-xs"><i class="fa-solid fa-bullhorn"></i></span>
                    <span>Marketing</span>
                </a>

                <a href="{{ route('admin.discounts') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl text-indigo-100 hover:bg-white/10 hover:text-white font-medium text-sm transition">
                    <span class="w-7 h-7 rounded-xl bg-white/10 flex items-center justify-center text-xs"><i class="fa-solid fa-tags"></i></span>
                    <span>Discounts</span>
                </a>

                <a href="{{ route('admin.settings') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl text-indigo-100 hover:bg-white/10 hover:text-white font-medium text-sm transition">
                    <span class="w-7 h-7 rounded-xl bg-white/10 flex items-center justify-center text-xs"><i class="fa-solid fa-sliders"></i></span>
                    <span>Settings</span>
                </a>

                <a href="{{ route('shop') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-2xl bg-white/10 hover:bg-white/15 text-white font-semibold text-sm transition border border-white/10 mt-2">
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-store text-amber-300 text-xs"></i>
                        <span>Live Storefront</span>
                    </div>
                    <i class="fa-solid fa-arrow-up-right-from-square text-[11px] text-indigo-200"></i>
                </a>
            </div>
        </div>

        <div class="mt-4 bg-white/10 backdrop-blur-md border border-white/15 rounded-3xl p-4">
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
        <header class="sticky top-0 z-30 bg-white/85 backdrop-blur-xl border-b border-slate-200/70 px-4 sm:px-8 py-3.5 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <button id="openSidebarBtn" type="button" class="lg:hidden w-10 h-10 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-700 flex items-center justify-center transition" aria-label="Open menu">
                    <i class="fa-solid fa-bars text-sm"></i>
                </button>
                <div>
                    <h1 class="text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight">Add New Product</h1>
                    <p class="text-[11px] text-slate-500 hidden sm:block">Publish new items directly to your store catalog</p>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('admin.products') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">
                    <i class="fa-solid fa-arrow-left text-[11px]"></i>
                    <span>Back to Products</span>
                </a>
                <img src="{{ $adminAvatar }}" alt="{{ $adminGreetingName }}" class="w-10 h-10 rounded-2xl object-cover ring-2 ring-indigo-100">
            </div>
        </header>

        <main class="p-4 sm:p-8 max-w-4xl w-full mx-auto pb-12">
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-100 shadow-card space-y-6">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-4">
                    <div>
                        <h2 class="text-base sm:text-lg font-extrabold text-slate-900">Product Information</h2>
                        <p class="text-xs text-slate-400">Fill in the details below to add a new item to your database.</p>
                    </div>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-indigo-50 text-indigo-700 text-[11px] font-bold">
                        <i class="fa-solid fa-database text-[10px]"></i> MySQL Catalog
                    </span>
                </div>

                <form id="addProductForm" action="{{ route('admin.products.store') }}" method="POST" class="space-y-5">
                    @csrf

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Product Name</label>
                        <input id="prodName" type="text" name="name" placeholder="e.g. Summer Floral Dress, Classic T-Shirt..." required
                               class="w-full bg-slate-50 focus:bg-white border border-slate-200 focus:border-indigo-400 rounded-2xl px-4 py-3 text-xs text-slate-800 outline-none focus:ring-2 focus:ring-indigo-500/20 transition">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Category</label>
                            <select id="prodCategory" name="category" required
                                    class="w-full bg-slate-50 focus:bg-white border border-slate-200 focus:border-indigo-400 rounded-2xl px-4 py-3 text-xs text-slate-800 outline-none focus:ring-2 focus:ring-indigo-500/20 transition">
                                <option value="fashion">Fashion</option>
                                <option value="dress">Dress</option>
                                <option value="hats">Hats</option>
                                <option value="t-shirts">T-shirts</option>
                                <option value="shoes">Shoes</option>
                                <option value="accessories">Accessories</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Price ($)</label>
                            <input id="prodPrice" type="number" step="0.01" name="price" placeholder="59.99" required
                                   class="w-full bg-slate-50 focus:bg-white border border-slate-200 focus:border-indigo-400 rounded-2xl px-4 py-3 text-xs text-slate-800 outline-none focus:ring-2 focus:ring-indigo-500/20 transition">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Stock Quantity</label>
                            <input id="prodStock" type="number" name="stock" placeholder="45" required
                                   class="w-full bg-slate-50 focus:bg-white border border-slate-200 focus:border-indigo-400 rounded-2xl px-4 py-3 text-xs text-slate-800 outline-none focus:ring-2 focus:ring-indigo-500/20 transition">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Status</label>
                            <select id="prodStatus" name="status"
                                    class="w-full bg-slate-50 focus:bg-white border border-slate-200 focus:border-indigo-400 rounded-2xl px-4 py-3 text-xs text-slate-800 outline-none focus:ring-2 focus:ring-indigo-500/20 transition">
                                <option value="active">Active</option>
                                <option value="out_of_stock">Out of Stock</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Show On Shop Section</label>
                            <select id="prodDisplayTarget" name="display_target"
                                    class="w-full bg-slate-50 focus:bg-white border border-slate-200 focus:border-indigo-400 rounded-2xl px-4 py-3 text-xs text-slate-800 outline-none focus:ring-2 focus:ring-indigo-500/20 transition">
                                <option value="all_products" selected>All Products Only</option>
                                <option value="new_arrivals">New Arrivals Only</option>
                                <option value="both">Both (New Arrivals & All Products)</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Product Image URL</label>
                        <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4">
                            <input id="prodImageUrl" type="url" name="image" placeholder="https://images.unsplash.com/photo-..."
                                   class="flex-1 w-full bg-slate-50 focus:bg-white border border-slate-200 focus:border-indigo-400 rounded-2xl px-4 py-3 text-xs text-slate-800 outline-none focus:ring-2 focus:ring-indigo-500/20 transition">
                            <div class="w-16 h-16 rounded-2xl bg-slate-100 border border-slate-200 overflow-hidden shrink-0 flex items-center justify-center shadow-xs">
                                <img id="prodImagePreview" src="https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?w=300" alt="Preview" class="w-full h-full object-cover">
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Description</label>
                        <textarea id="prodDescription" name="description" rows="4" placeholder="Enter product description..."
                                  class="w-full bg-slate-50 focus:bg-white border border-slate-200 focus:border-indigo-400 rounded-2xl px-4 py-3 text-xs text-slate-800 outline-none focus:ring-2 focus:ring-indigo-500/20 transition"></textarea>
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex justify-end gap-3">
                        <a href="{{ route('admin.products') }}" class="px-6 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-2xl transition">
                            Cancel
                        </a>
                        <button type="submit" class="px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-extrabold rounded-2xl shadow-lg shadow-indigo-600/20 transition">
                            Save Product
                        </button>
                    </div>
                </form>
            </div>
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

        const SHARED_PRODUCTS_KEY = 'ct_shared_products_v1';
        const ORDERS_KEY = 'ct_shop_orders_v1';
        const channel = ('BroadcastChannel' in window) ? new BroadcastChannel('collection_trend_sync') : null;
        const DEFAULT_IMAGE_URL = 'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?w=300';

        const imageUrlInput = document.getElementById('prodImageUrl');
        const imagePreviewEl = document.getElementById('prodImagePreview');

        imageUrlInput?.addEventListener('input', () => {
            const url = (imageUrlInput.value || '').trim();
            if (imagePreviewEl) {
                imagePreviewEl.src = url || DEFAULT_IMAGE_URL;
            }
        });

        imagePreviewEl?.addEventListener('error', () => {
            imagePreviewEl.src = DEFAULT_IMAGE_URL;
        });

        document.getElementById('addProductForm')?.addEventListener('submit', () => {
            const enteredUrl = (imageUrlInput?.value || '').trim();
            const finalImageUrl = enteredUrl || DEFAULT_IMAGE_URL;
            const displayTarget = document.getElementById('prodDisplayTarget')?.value || 'all_products';

            const items = JSON.parse(localStorage.getItem(SHARED_PRODUCTS_KEY) || '[]');
            const newProduct = {
                id: String(Date.now()),
                name: (document.getElementById('prodName')?.value || '').trim(),
                category: (document.getElementById('prodCategory')?.value || 'fashion').trim(),
                price: Number(document.getElementById('prodPrice')?.value) || 59.99,
                stock: Number(document.getElementById('prodStock')?.value) || 0,
                status: document.getElementById('prodStatus')?.value || 'active',
                display_target: displayTarget,
                image: finalImageUrl,
                description: (document.getElementById('prodDescription')?.value || '').trim(),
                source: 'admin_create',
            };
            items.unshift(newProduct);
            localStorage.setItem(SHARED_PRODUCTS_KEY, JSON.stringify(items));
            channel?.postMessage({ type: 'products_updated', items });
        });

        try {
            const orders = JSON.parse(localStorage.getItem(ORDERS_KEY) || '[]');
            const badge = document.getElementById('adminOrdersBadge');
            if (badge && Array.isArray(orders) && orders.length > 0) {
                badge.textContent = String(12 + orders.length);
            }
        } catch {}
    </script>
</body>
</html>