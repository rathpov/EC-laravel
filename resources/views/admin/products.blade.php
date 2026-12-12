<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products Management — Collection Trend</title>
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
        $productsCollection = collect($products ?? []);
        $ordersCollection = collect($orders ?? []);
        $adminGreetingName = session('user_name') ?: 'Admin';
        $adminAvatar = session('user_avatar') ?: 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=120';
        $ordersCount = $ordersCollection->count();
    @endphp

    <div id="mobileSidebarBackdrop" class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs z-40 hidden lg:hidden"></div>

    <!-- 1. Sidebar Navigation -->
    <aside id="sidebarDrawer" class="fixed lg:static inset-y-0 left-0 z-50 w-72 bg-gradient-to-b from-[#1E1B4B] via-[#312E81] to-[#4338CA] text-white flex flex-col justify-between p-5 shadow-2xl transform -translate-x-full lg:translate-x-0 transition-transform duration-300 shrink-0">
        <div class="space-y-7 overflow-y-auto pr-1">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div>
                        <div class="flex items-center gap-1.5">
                            <span class="font-extrabold text-base tracking-tight text-white">CollectionTrend</span>
                        </div>
                    </div>
                </div>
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
                    <span class="bg-indigo-100 text-indigo-700 text-[11px] font-extrabold px-2.5 py-0.5 rounded-full">{{ $productsCollection->count() }}</span>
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

                <a href="{{ route('admin.settings') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl text-indigo-100 hover:bg-white/10 hover:text-white font-medium text-sm transition">
                    <span class="w-7 h-7 rounded-xl bg-white/10 flex items-center justify-center text-xs"><i class="fa-solid fa-sliders"></i></span>
                    <span>Settings</span>
                </a>

                <a href="{{ route('home') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-2xl bg-white/10 hover:bg-white/15 text-white font-semibold text-sm transition border border-white/10 mt-2">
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
                    <h1 class="text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight">Products Catalog</h1>
                    <p class="text-[11px] text-slate-500 hidden sm:block">Auto Out of Stock when sold out in Shop</p>
                </div>
            </div>

            <div class="flex-1 max-w-md hidden md:block">
                <div class="relative group">
                    <i class="fa-solid fa-magnifying-glass text-slate-400 group-focus-within:text-indigo-600 text-xs absolute left-4 top-1/2 -translate-y-1/2 transition"></i>
                    <input id="adminSearchInput" type="text" placeholder="Search products by name, category..."
                           class="w-full bg-slate-100/80 hover:bg-slate-100 focus:bg-white border border-transparent focus:border-indigo-300 rounded-2xl pl-10 pr-4 py-2 text-xs text-slate-800 placeholder-slate-400 outline-none transition">
                </div>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('admin.products.create') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-2xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold shadow-sm shadow-indigo-600/20 transition">
                    <i class="fa-solid fa-plus text-[11px]"></i>
                    <span>Add Product</span>
                </a>
                <img src="{{ $adminAvatar }}" alt="{{ $adminGreetingName }}" class="w-10 h-10 rounded-2xl object-cover ring-2 ring-indigo-100">
            </div>
        </header>

        <main class="p-4 sm:p-8 space-y-6 max-w-[1440px] w-full mx-auto pb-12">
            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-2xl text-xs font-bold flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-circle-check text-emerald-600"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            @if($errors->any())
                <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-2xl text-xs font-bold flex items-center gap-2">
                    <i class="fa-solid fa-circle-exclamation text-rose-600"></i>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-card flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h2 class="text-base sm:text-lg font-extrabold text-slate-900">All Products</h2>
                </div>
                <div class="flex items-center gap-2.5">
                    <a href="{{ route('admin.products.create') }}" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-extrabold rounded-2xl shadow-md shadow-indigo-600/20 transition">
                        <i class="fa-solid fa-plus"></i>
                        <span>Add New Product</span>
                    </a>
                </div>
            </div>

            <div class="bg-white rounded-3xl border border-slate-100 shadow-card overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50/90 border-b border-slate-100 text-[11px] font-extrabold text-slate-400 uppercase tracking-wider">
                                <th class="py-4 px-6">Product</th>
                                <th class="py-4 px-6">Category</th>
                                <th class="py-4 px-6">Display On</th>
                                <th class="py-4 px-6">Price</th>
                                <th class="py-4 px-6">Stock</th>
                                <th class="py-4 px-6">Status</th>
                                <th class="py-4 px-6 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="adminProductsTableBody" class="divide-y divide-slate-100 text-xs font-medium text-slate-700">
                            @php
                                $allowedCategories = ['fashion', 'dress', 'hats', 't-shirts', 'shoes', 'accessories'];
                                $fallbackImg = 'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?w=300';
                            @endphp

                            @forelse($productsCollection as $product)
                                @php
                                    $prodId = data_get($product, 'id', '');
                                    $prodName = data_get($product, 'name', 'Product');
                                    $rawCategory = strtolower(trim((string) data_get($product, 'category', 'fashion')));
                                    $cleanCategory = in_array($rawCategory, $allowedCategories) ? $rawCategory : 'fashion';

                                    $imgUrl = data_get($product, 'image') ?: $fallbackImg;
                                    if (!str_starts_with($imgUrl, 'http://') && !str_starts_with($imgUrl, 'https://') && !str_starts_with($imgUrl, 'data:image')) {
                                        $imgUrl = asset('storage/' . ltrim($imgUrl, '/'));
                                    }

                                    $stockQty = max(0, (int) data_get($product, 'stock', 0));
                                    $rawStatus = strtolower(trim((string) data_get($product, 'status', 'active')));
                                    $isInStock = ($stockQty > 0) && ($rawStatus !== 'out_of_stock');
                                    $effectiveStatus = $isInStock ? 'active' : 'out_of_stock';

                                    $target = data_get($product, 'display_target', 'all_products');
                                    $statusLabel = $isInStock ? 'In Stock' : 'Out of Stock';
                                    $searchBlob = strtolower($prodName . ' ' . $cleanCategory . ' ' . $statusLabel . ' ' . $target);
                                    $priceVal = (float) data_get($product, 'price', 0);
                                    $oldPriceVal = data_get($product, 'old_price');
                                @endphp
                                <tr class="product-row hover:bg-slate-50/70 transition" data-search="{{ $searchBlob }}">
                                    <td class="py-4 px-6">
                                        <div class="flex items-center gap-3.5">
                                            <div class="w-11 h-11 rounded-2xl bg-slate-100 border border-slate-200/70 overflow-hidden shrink-0">
                                                <img src="{{ $imgUrl }}"
                                                     class="w-full h-full object-cover"
                                                     alt="{{ $prodName }}"
                                                     onerror="this.onerror=null;this.src='{{ $fallbackImg }}';">
                                            </div>
                                            <div>
                                                <p class="font-bold text-slate-900">{{ $prodName }}</p>
                                                <p class="text-[11px] text-slate-400">ID: #PRD-{{ $prodId }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-4 px-6">
                                        <span class="bg-indigo-50 text-indigo-700 font-bold px-3 py-1 rounded-xl text-[11px]">
                                            {{ ucfirst($cleanCategory) }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-6">
                                        @if($target === 'new_arrivals')
                                            <span class="bg-amber-50 text-amber-700 border border-amber-200 px-3 py-1 rounded-full text-[10px] font-extrabold">New Arrivals</span>
                                        @elseif($target === 'both')
                                            <span class="bg-sky-50 text-sky-700 border border-sky-200 px-3 py-1 rounded-full text-[10px] font-extrabold">Both</span>
                                        @else
                                            <span class="bg-slate-100 text-slate-700 border border-slate-200 px-3 py-1 rounded-full text-[10px] font-extrabold">All Products</span>
                                        @endif
                                    </td>
                                    <td class="py-4 px-6 font-extrabold text-slate-900">
                                        ${{ number_format($priceVal, 2) }}
                                        @if(!empty($oldPriceVal) && (float) $oldPriceVal > $priceVal)
                                            <span class="block text-[10px] font-semibold text-slate-400 line-through">${{ number_format((float) $oldPriceVal, 2) }}</span>
                                        @endif
                                    </td>
                                    <td class="py-4 px-6 font-bold {{ $isInStock ? 'text-emerald-600' : 'text-rose-600' }}">
                                        {{ $stockQty }} in stock
                                    </td>
                                    <td class="py-4 px-6">
                                        <span class="{{ $isInStock ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-rose-50 text-rose-700 border-rose-200' }} border font-extrabold text-[10px] px-3 py-1 rounded-full">
                                            {{ $statusLabel }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-6 text-right">
                                        <div class="inline-flex items-center gap-2">
                                            <button
                                                type="button"
                                                class="edit-prod-btn w-9 h-9 rounded-xl bg-indigo-50 text-indigo-600 hover:bg-indigo-100 transition flex items-center justify-center"
                                                data-id="{{ $prodId }}"
                                                data-name="{{ e($prodName) }}"
                                                data-category="{{ $cleanCategory }}"
                                                data-price="{{ $priceVal }}"
                                                data-old-price="{{ $oldPriceVal ?? '' }}"
                                                data-badge="{{ e(data_get($product, 'badge', '')) }}"
                                                data-stock="{{ $stockQty }}"
                                                data-status="{{ $effectiveStatus }}"
                                                data-display-target="{{ $target }}"
                                                data-image="{{ e(data_get($product, 'image', '')) }}"
                                                data-description="{{ e(data_get($product, 'description', '')) }}"
                                                title="Edit Product">
                                                <i class="fa-solid fa-pen text-xs"></i>
                                            </button>

                                            <form action="{{ route('admin.products.destroy', $prodId) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this product from Firebase?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="w-9 h-9 rounded-xl bg-rose-50 text-rose-600 hover:bg-rose-100 transition flex items-center justify-center" title="Delete Product">
                                                    <i class="fa-solid fa-trash text-xs"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr id="emptyDbRow">
                                    <td colspan="7" class="py-10 text-center text-slate-400 font-semibold">
                                        No products found in Firebase. Click "Add New Product" to create one.
                                    </td>
                                </tr>
                            @endforelse

                            <tr id="noSearchMatchRow" class="hidden">
                                <td colspan="7" class="py-10 text-center text-slate-400 font-semibold">
                                    No matching products found.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="px-6 py-4 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500 font-semibold">
                    <span id="adminTotalCountText">Total Products: {{ $productsCollection->count() }}</span>
                </div>
            </div>
        </main>
    </div>

    <!-- Edit Product Modal -->
    <div id="editProductModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4">
        <div id="editModalBackdrop" class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs"></div>
        <div class="relative bg-white rounded-3xl max-w-lg w-full p-6 shadow-2xl z-10 space-y-4 border border-slate-100 max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <div>
                    <h3 class="text-base font-extrabold text-slate-900">Edit Product</h3>
                    <p id="editModalTargetHint" class="text-[11px] text-slate-400">Saves to Firebase & updates Shop immediately</p>
                </div>
                <button id="closeEditModalBtn" type="button" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 flex items-center justify-center text-slate-600">
                    <i class="fa-solid fa-xmark text-xs"></i>
                </button>
            </div>

            <form id="editProductForm" method="POST" action="{{ url('/admin/products/1') }}" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">PRODUCT NAME *</label>
                    <input id="editProdName" name="name" type="text" required class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-4 py-2.5 text-xs outline-none focus:ring-2 focus:ring-indigo-500/30">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">CATEGORY (SHOP FILTER)</label>
                        <select id="editProdCategory" name="category" class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-4 py-2.5 text-xs outline-none focus:ring-2 focus:ring-indigo-500/30">
                            <option value="fashion">Fashion</option>
                            <option value="dress">Dress</option>
                            <option value="hats">Hats</option>
                            <option value="t-shirts">T-shirts</option>
                            <option value="shoes">Shoes</option>
                            <option value="accessories">Accessories</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">SHOW ON (SHOP SECTION)</label>
                        <select id="editProdDisplayTarget" name="display_target" class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-4 py-2.5 text-xs outline-none focus:ring-2 focus:ring-indigo-500/30">
                            <option value="all_products">All Products Only</option>
                            <option value="new_arrivals">New Arrivals Only</option>
                            <option value="both">Both</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">DISCOUNT (%)</label>
                        <input id="editProdDiscount" type="number" step="0.01" min="0" max="100" placeholder="e.g. 20" class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-4 py-2.5 text-xs outline-none focus:ring-2 focus:ring-indigo-500/30">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">ORIGINAL / OLD PRICE ($)</label>
                        <input id="editProdOldPrice" name="old_price" type="number" step="0.01" min="0" placeholder="Optional" class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-4 py-2.5 text-xs outline-none focus:ring-2 focus:ring-indigo-500/30">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">SALE PRICE ($) *</label>
                        <input id="editProdPrice" name="price" type="number" step="0.01" min="0" required class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-4 py-2.5 text-xs font-extrabold text-indigo-700 outline-none focus:ring-2 focus:ring-indigo-500/30">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">BADGE TAG</label>
                        <input id="editProdBadge" name="badge" type="text" placeholder="e.g. New, -20%" class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-4 py-2.5 text-xs outline-none focus:ring-2 focus:ring-indigo-500/30">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">STOCK QTY *</label>
                        <input id="editProdStock" name="stock" type="number" min="0" required class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-4 py-2.5 text-xs outline-none focus:ring-2 focus:ring-indigo-500/30">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">STATUS</label>
                        <select id="editProdStatus" name="status" class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-4 py-2.5 text-xs outline-none focus:ring-2 focus:ring-indigo-500/30">
                            <option value="active">Active (In Stock)</option>
                            <option value="out_of_stock">Out of Stock</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">IMAGE URL OR STORAGE PATH</label>
                    <input id="editProdImage" name="image" type="text" class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-4 py-2.5 text-xs outline-none focus:ring-2 focus:ring-indigo-500/30">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">DESCRIPTION</label>
                    <textarea id="editProdDescription" name="description" rows="3" class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-4 py-2.5 text-xs outline-none focus:ring-2 focus:ring-indigo-500/30"></textarea>
                </div>

                <div class="pt-2 flex justify-end gap-2">
                    <button id="cancelEditBtn" type="button" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-2xl transition">
                        Cancel
                    </button>
                    <button id="saveEditProdBtn" type="submit" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-extrabold rounded-2xl shadow-md shadow-indigo-600/20 transition inline-flex items-center gap-2">
                        <span>Save & Publish</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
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

            const editModal = document.getElementById('editProductModal');
            const editForm = document.getElementById('editProductForm');
            const editDiscountInput = document.getElementById('editProdDiscount');
            const editOldPriceInput = document.getElementById('editProdOldPrice');
            const editPriceInput = document.getElementById('editProdPrice');
            const editBadgeInput = document.getElementById('editProdBadge');
            const editStockInput = document.getElementById('editProdStock');
            const editStatusSelect = document.getElementById('editProdStatus');
            const saveEditProdBtn = document.getElementById('saveEditProdBtn');
            const editModalTargetHint = document.getElementById('editModalTargetHint');

            let isSyncingPrices = false;
            let basePriceBeforeDiscount = 0;

            function applyDiscountToPrice() {
                if (isSyncingPrices || !editDiscountInput || !editOldPriceInput || !editPriceInput) return;
                isSyncingPrices = true;

                const rawDiscount = editDiscountInput.value.trim();
                if (rawDiscount === '') {
                    if (basePriceBeforeDiscount > 0) {
                        editPriceInput.value = basePriceBeforeDiscount.toFixed(2);
                    }
                    isSyncingPrices = false;
                    return;
                }

                let discount = Number(rawDiscount);
                if (!Number.isFinite(discount) || discount < 0) {
                    discount = 0;
                }
                if (discount > 100) {
                    discount = 100;
                    editDiscountInput.value = '100';
                }

                let originalPrice = Number(editOldPriceInput.value);
                if (!Number.isFinite(originalPrice) || originalPrice <= 0) {
                    const currentSale = Number(editPriceInput.value);
                    originalPrice = basePriceBeforeDiscount > 0
                        ? basePriceBeforeDiscount
                        : (Number.isFinite(currentSale) && currentSale > 0 ? currentSale : 0);
                    if (originalPrice > 0) {
                        editOldPriceInput.value = originalPrice.toFixed(2);
                    }
                }

                if (originalPrice > 0) {
                    const salePrice = originalPrice * (1 - discount / 100);
                    editPriceInput.value = Math.max(0, salePrice).toFixed(2);
                }

                if (editBadgeInput && discount > 0) {
                    const currentBadge = (editBadgeInput.value || '').trim();
                    if (!currentBadge || currentBadge.toUpperCase() === 'IN STOCK' || /^-\d+(\.\d+)?%$/.test(currentBadge)) {
                        const cleanPct = Number.isInteger(discount) ? String(discount) : String(Number(discount.toFixed(1)));
                        editBadgeInput.value = `-${cleanPct}%`;
                    }
                }

                isSyncingPrices = false;
            }

            function syncDiscountFromPrices() {
                if (isSyncingPrices || !editDiscountInput || !editOldPriceInput || !editPriceInput) return;
                isSyncingPrices = true;

                const oldP = Number(editOldPriceInput.value);
                const saleP = Number(editPriceInput.value);

                if (Number.isFinite(oldP) && oldP > 0 && Number.isFinite(saleP) && oldP > saleP) {
                    const pct = ((oldP - saleP) / oldP) * 100;
                    editDiscountInput.value = Number.isInteger(pct) ? String(pct) : pct.toFixed(1);
                    basePriceBeforeDiscount = oldP;
                } else {
                    if (Number.isFinite(saleP) && saleP > 0 && (!Number.isFinite(oldP) || oldP <= 0)) {
                        basePriceBeforeDiscount = saleP;
                    }
                    editDiscountInput.value = '';
                }

                isSyncingPrices = false;
            }

            editDiscountInput?.addEventListener('input', applyDiscountToPrice);
            editOldPriceInput?.addEventListener('input', () => {
                const oldP = Number(editOldPriceInput.value);
                if (Number.isFinite(oldP) && oldP > 0) {
                    basePriceBeforeDiscount = oldP;
                }
                if (editDiscountInput && editDiscountInput.value.trim() !== '') {
                    applyDiscountToPrice();
                } else {
                    syncDiscountFromPrices();
                }
            });
            editPriceInput?.addEventListener('input', () => {
                if (!editDiscountInput || editDiscountInput.value.trim() === '') {
                    const saleP = Number(editPriceInput.value);
                    if (Number.isFinite(saleP) && saleP > 0) {
                        basePriceBeforeDiscount = saleP;
                    }
                    syncDiscountFromPrices();
                }
            });

            let leftPageAt = null;
            document.addEventListener('visibilitychange', () => {
                const isModalOpen = editModal && !editModal.classList.contains('hidden');
                if (document.hidden) {
                    leftPageAt = Date.now();
                } else if (!isModalOpen && leftPageAt && (Date.now() - leftPageAt) > 1000) {
                    window.location.reload();
                }
            });

            function syncStatusFromStock() {
                if (!editStockInput || !editStatusSelect) return;
                const qty = Number(editStockInput.value);
                if (!Number.isFinite(qty) || qty <= 0) {
                    editStockInput.value = '0';
                    editStatusSelect.value = 'out_of_stock';
                } else {
                    editStatusSelect.value = 'active';
                }
            }

            function syncStockFromStatus() {
                if (!editStockInput || !editStatusSelect) return;
                const qty = Number(editStockInput.value);
                if (editStatusSelect.value === 'out_of_stock') {
                    editStockInput.value = '0';
                } else if (!Number.isFinite(qty) || qty <= 0) {
                    editStockInput.value = '1';
                }
            }

            editStockInput?.addEventListener('input', syncStatusFromStock);
            editStatusSelect?.addEventListener('change', syncStockFromStatus);

            function buildUpdateUrl(id) {
                const base = "{{ url('/admin/products') }}".replace(/\/+$/, '');
                return `${base}/${encodeURIComponent(id)}`;
            }

            function openEditModalFromBtn(btn) {
                const id = btn.getAttribute('data-id');
                if (!id || !editForm || !editModal) return;

                const actionUrl = buildUpdateUrl(id);
                editForm.setAttribute('action', actionUrl);
                if (editModalTargetHint) {
                    editModalTargetHint.textContent = `Product #PRD-${id} → ${actionUrl}`;
                }

                const priceNum = Number(btn.getAttribute('data-price') || 0);
                const oldPriceRaw = btn.getAttribute('data-old-price') || '';
                const oldPriceNum = Number(oldPriceRaw);

                document.getElementById('editProdName').value = btn.getAttribute('data-name') || '';
                document.getElementById('editProdCategory').value = (btn.getAttribute('data-category') || 'fashion').toLowerCase();
                if (editPriceInput) editPriceInput.value = Number.isFinite(priceNum) ? priceNum.toFixed(2) : '0.00';
                if (editOldPriceInput) editOldPriceInput.value = oldPriceRaw !== '' && Number.isFinite(oldPriceNum) && oldPriceNum > 0 ? oldPriceNum.toFixed(2) : '';
                if (editBadgeInput) editBadgeInput.value = btn.getAttribute('data-badge') || '';

                if (editDiscountInput) {
                    if (Number.isFinite(oldPriceNum) && oldPriceNum > 0 && Number.isFinite(priceNum) && oldPriceNum > priceNum) {
                        const pct = ((oldPriceNum - priceNum) / oldPriceNum) * 100;
                        editDiscountInput.value = Number.isInteger(pct) ? String(pct) : pct.toFixed(1);
                        basePriceBeforeDiscount = oldPriceNum;
                    } else {
                        editDiscountInput.value = '';
                        basePriceBeforeDiscount = Number.isFinite(priceNum) && priceNum > 0 ? priceNum : 0;
                    }
                }

                const stockVal = Number(btn.getAttribute('data-stock') ?? 0);
                const safeStock = Number.isFinite(stockVal) ? Math.max(0, stockVal) : 0;
                if (editStockInput) editStockInput.value = String(safeStock);

                const statusVal = btn.getAttribute('data-status') || (safeStock > 0 ? 'active' : 'out_of_stock');
                if (editStatusSelect) {
                    editStatusSelect.value = safeStock <= 0 ? 'out_of_stock' : statusVal;
                }

                document.getElementById('editProdDisplayTarget').value = btn.getAttribute('data-display-target') || 'all_products';
                document.getElementById('editProdImage').value = btn.getAttribute('data-image') || '';
                document.getElementById('editProdDescription').value = btn.getAttribute('data-description') || '';

                if (saveEditProdBtn) {
                    saveEditProdBtn.disabled = false;
                    saveEditProdBtn.innerHTML = '<span>Save & Publish</span>';
                }

                editModal.classList.remove('hidden');
                editModal.classList.add('flex');
            }

            function closeEditModal() {
                if (!editModal) return;
                editModal.classList.add('hidden');
                editModal.classList.remove('flex');
            }

            editForm?.addEventListener('submit', () => {
                if (saveEditProdBtn) {
                    saveEditProdBtn.disabled = true;
                    saveEditProdBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin text-xs"></i><span>Saving...</span>';
                }
            });

            document.addEventListener('click', (e) => {
                const editBtn = e.target.closest('.edit-prod-btn');
                if (editBtn) {
                    e.preventDefault();
                    openEditModalFromBtn(editBtn);
                }
            });

            document.getElementById('closeEditModalBtn')?.addEventListener('click', closeEditModal);
            document.getElementById('cancelEditBtn')?.addEventListener('click', closeEditModal);
            document.getElementById('editModalBackdrop')?.addEventListener('click', closeEditModal);

            const searchInput = document.getElementById('adminSearchInput');
            const totalText = document.getElementById('adminTotalCountText');
            const noMatchRow = document.getElementById('noSearchMatchRow');

            searchInput?.addEventListener('input', () => {
                const q = searchInput.value.trim().toLowerCase();
                const rows = document.querySelectorAll('#adminProductsTableBody .product-row');
                let visibleCount = 0;

                rows.forEach((row) => {
                    const hay = row.getAttribute('data-search') || '';
                    const match = !q || hay.includes(q);
                    row.classList.toggle('hidden', !match);
                    if (match) visibleCount++;
                });

                if (noMatchRow && rows.length > 0) {
                    noMatchRow.classList.toggle('hidden', visibleCount > 0);
                }

                if (totalText) {
                    totalText.textContent = `Total Products: ${visibleCount}`;
                }
            });
        });
    </script>
</body>
</html>