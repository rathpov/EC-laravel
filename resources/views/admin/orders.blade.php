<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Management — Collection Trend</title>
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
<body class="bg-[#F5F7FF] text-slate-800 antialiased flex h-screen overflow-hidden">

    @php
        use Carbon\Carbon;
        use Kreait\Firebase\Contract\Database;

        $normalizeMediaUrl = function (?string $rawImg, string $fallback): string {
            $img = trim((string) ($rawImg ?? ''));
            if ($img === '') {
                return $fallback;
            }
            if (
                str_starts_with($img, 'http://') ||
                str_starts_with($img, 'https://') ||
                str_starts_with($img, 'data:image') ||
                str_starts_with($img, '/')
            ) {
                return $img;
            }
            return asset('storage/' . ltrim($img, '/'));
        };

        $firebaseDb = null;
        try {
            $firebaseDb = app(Database::class);
        } catch (\Throwable $e) {
            $firebaseDb = null;
        }

        // 1. ទាញ Orders ពី Firebase Realtime Database (ឬ fallback ទៅ $orders បើមាន)
        $rawFirebaseOrders = [];
        if ($firebaseDb) {
            try {
                $val = $firebaseDb->getReference('orders')->getValue();
                if (is_array($val)) {
                    $rawFirebaseOrders = $val;
                }
            } catch (\Throwable $e) {
                $rawFirebaseOrders = [];
            }
        }

        $dbOrders = [];
        if (!empty($rawFirebaseOrders)) {
            foreach ($rawFirebaseOrders as $key => $o) {
                if (!is_array($o)) {
                    continue;
                }

                $rawDate = $o['created_at'] ?? ($o['order_date'] ?? null);
                try {
                    $dt = $rawDate ? Carbon::parse($rawDate) : now();
                } catch (\Throwable $e) {
                    $dt = now();
                }

                $itemsCount = (int) ($o['items_count'] ?? 1);
                $dbOrders[] = [
                    'id'               => $o['id'] ?? $key,
                    'order_code'       => $o['order_code'] ?? ('#ORD' . $key),
                    'customer_name'    => $o['customer_name'] ?? 'Customer',
                    'customer_phone'   => $o['customer_phone'] ?? '-',
                    'customer_address' => $o['customer_address'] ?? '-',
                    'items_summary'    => !empty($o['items_summary']) ? $o['items_summary'] : ($itemsCount . ' item(s)'),
                    'items_count'      => max(1, $itemsCount),
                    'total'            => (float) ($o['total'] ?? 0),
                    'status'           => $o['status'] ?: 'Processing',
                    'order_date'       => $dt->format('Y-m-d'),
                    'order_time'       => $dt->format('h:i A'),
                    'created_at'       => $dt->diffForHumans(),
                    'source'           => 'firebase',
                ];
            }
            $dbOrders = array_reverse($dbOrders);
        } elseif (isset($orders)) {
            $dbOrders = collect($orders)->map(function ($o) use ($normalizeMediaUrl) {
                $isArr = is_array($o);
                $id = $isArr ? ($o['id'] ?? null) : ($o->id ?? null);
                $rawDate = $isArr ? ($o['created_at'] ?? null) : ($o->created_at ?? null);
                try {
                    $dt = $rawDate ? Carbon::parse($rawDate) : now();
                } catch (\Throwable $e) {
                    $dt = now();
                }

                $itemsCount = (int) ($isArr ? ($o['items_count'] ?? 1) : ($o->items_count ?? 1));
                $summary = $isArr ? ($o['items_summary'] ?? null) : ($o->items_summary ?? null);

                return [
                    'id'               => $id,
                    'order_code'       => ($isArr ? ($o['order_code'] ?? null) : ($o->order_code ?? null)) ?? ('#ORD' . $id),
                    'customer_name'    => ($isArr ? ($o['customer_name'] ?? null) : ($o->customer_name ?? null)) ?? 'Customer',
                    'customer_phone'   => ($isArr ? ($o['customer_phone'] ?? null) : ($o->customer_phone ?? null)) ?? '-',
                    'customer_address' => ($isArr ? ($o['customer_address'] ?? null) : ($o->customer_address ?? null)) ?? '-',
                    'items_summary'    => $summary ?: ($itemsCount . ' item(s)'),
                    'items_count'      => max(1, $itemsCount),
                    'total'            => (float) (($isArr ? ($o['total'] ?? 0) : ($o->total ?? 0)) ?? 0),
                    'status'           => (($isArr ? ($o['status'] ?? null) : ($o->status ?? null)) ?: 'Processing'),
                    'order_date'       => $dt->format('Y-m-d'),
                    'order_time'       => $dt->format('h:i A'),
                    'created_at'       => $dt->diffForHumans(),
                    'source'           => 'firebase',
                ];
            })->values()->all();
        }

        // 2. ទាញ Products Catalog ពី Firebase Realtime Database
        $allProductsCatalog = [];
        if ($firebaseDb) {
            try {
                $rawFirebaseProducts = $firebaseDb->getReference('products')->getValue();
                if (is_array($rawFirebaseProducts)) {
                    foreach ($rawFirebaseProducts as $pKey => $p) {
                        if (!is_array($p)) {
                            continue;
                        }
                        $allProductsCatalog[] = [
                            'id'    => $p['id'] ?? $pKey,
                            'name'  => $p['name'] ?? ($p['title'] ?? ''),
                            'image' => $normalizeMediaUrl(
                                $p['image'] ?? null,
                                'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?w=120'
                            ),
                        ];
                    }
                }
            } catch (\Throwable $e) {
                $allProductsCatalog = [];
            }
        }

        $adminGreetingName = session('user_name') ?? auth()->user()->name ?? 'Admin';
        $adminAvatar = $normalizeMediaUrl(
            session('user_avatar') ?: null,
            'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=120'
        );
        $productsCount = count($allProductsCatalog);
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

                <a href="{{ route('admin.products') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-2xl text-indigo-100 hover:bg-white/10 hover:text-white font-medium text-sm transition">
                    <div class="flex items-center gap-3">
                        <span class="w-7 h-7 rounded-xl bg-white/10 flex items-center justify-center text-xs"><i class="fa-solid fa-box-open"></i></span>
                        <span>Products</span>
                    </div>
                    <span class="bg-white/15 text-white text-[11px] font-bold px-2.5 py-0.5 rounded-full">{{ $productsCount }}</span>
                </a>

                <a href="{{ route('admin.orders') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-2xl bg-white text-indigo-950 font-bold text-sm shadow-md transition">
                    <div class="flex items-center gap-3">
                        <span class="w-7 h-7 rounded-xl bg-indigo-100 text-indigo-700 flex items-center justify-center text-xs"><i class="fa-solid fa-bag-shopping"></i></span>
                        <span>Orders</span>
                    </div>
                    <span id="sidebarOrdersBadge" class="bg-rose-500 text-white text-[11px] font-extrabold px-2.5 py-0.5 rounded-full shadow-sm">{{ count($dbOrders) }}</span>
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
        <header class="sticky top-0 z-30 bg-white/90 backdrop-blur-xl border-b border-slate-200/70 px-4 sm:px-8 py-3 flex items-center justify-between gap-4 lg:hidden">
            <div class="flex items-center gap-3">
                <button id="openSidebarBtn" type="button" class="w-10 h-10 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-700 flex items-center justify-center transition" aria-label="Open menu">
                    <i class="fa-solid fa-bars text-sm"></i>
                </button>
                <span class="font-extrabold text-base text-slate-900">Order Management</span>
            </div>
            <img src="{{ $adminAvatar }}" alt="{{ $adminGreetingName }}" class="w-9 h-9 rounded-2xl object-cover ring-2 ring-indigo-100">
        </header>

        <main class="p-4 sm:p-7 space-y-5 max-w-[1440px] w-full mx-auto pb-12">
            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-bold px-4 py-3 rounded-2xl flex items-center gap-2">
                    <i class="fa-solid fa-circle-check text-emerald-600"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <!-- Top Title + 3 Summary Stat Cards -->
            <section class="grid grid-cols-1 xl:grid-cols-12 gap-4 items-center">
                <div class="xl:col-span-5 flex items-center gap-3.5">
                    <div class="w-12 h-12 rounded-2xl bg-[#4F46E5] text-white flex items-center justify-center text-lg shadow-md shadow-indigo-500/25 shrink-0">
                        <i class="fa-solid fa-cart-shopping"></i>
                    </div>
                    <div>
                        <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight leading-tight">Order Management</h1>
                        <p class="text-xs text-slate-500 mt-0.5">Manage and track all customer orders efficiently (Firebase)</p>
                    </div>
                </div>

                <div class="xl:col-span-7 grid grid-cols-1 sm:grid-cols-3 gap-3.5">
                    <!-- Stat 1: Total Orders -->
                    <div class="bg-white rounded-2xl px-4 py-3.5 border border-slate-100 shadow-card flex items-center gap-3.5">
                        <div class="w-11 h-11 rounded-2xl bg-indigo-50 text-[#4F46E5] flex items-center justify-center text-base shrink-0">
                            <i class="fa-solid fa-cube"></i>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[11px] font-semibold text-slate-500 truncate">Total Orders</p>
                            <p id="statTotalOrders" class="text-lg font-extrabold text-slate-900 leading-tight mt-0.5">0</p>
                            <p class="text-[10px] font-bold text-indigo-600 mt-0.5">↗ +12%</p>
                        </div>
                    </div>

                    <!-- Stat 2: Shipped -->
                    <div class="bg-white rounded-2xl px-4 py-3.5 border border-slate-100 shadow-card flex items-center gap-3.5">
                        <div class="w-11 h-11 rounded-2xl bg-sky-50 text-sky-600 flex items-center justify-center text-base shrink-0">
                            <i class="fa-solid fa-truck-fast"></i>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[11px] font-semibold text-slate-500 truncate">Shipped</p>
                            <p id="statShippedCount" class="text-lg font-extrabold text-slate-900 leading-tight mt-0.5">0</p>
                            <p class="text-[10px] font-bold text-sky-600 mt-0.5">↗ +8%</p>
                        </div>
                    </div>

                    <!-- Stat 3: Delivered -->
                    <div class="bg-white rounded-2xl px-4 py-3.5 border border-slate-100 shadow-card flex items-center gap-3.5">
                        <div class="w-11 h-11 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-base shrink-0">
                            <i class="fa-solid fa-circle-check"></i>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[11px] font-semibold text-slate-500 truncate">Delivered</p>
                            <p id="statDeliveredCount" class="text-lg font-extrabold text-slate-900 leading-tight mt-0.5">0</p>
                            <p class="text-[10px] font-bold text-emerald-600 mt-0.5">↗ +15%</p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Search + Filter Toolbar Card -->
            <section class="bg-white rounded-2xl p-3 border border-slate-100 shadow-card flex flex-col lg:flex-row items-stretch lg:items-center justify-between gap-3">
                <div class="relative flex-1">
                    <i class="fa-solid fa-magnifying-glass text-slate-400 text-xs absolute left-4 top-1/2 -translate-y-1/2"></i>
                    <input id="orderSearchInput" type="text" placeholder="Search by Order ID, Customer name..."
                           class="w-full bg-white border border-slate-200/80 focus:border-[#4F46E5] rounded-xl pl-10 pr-4 py-2.5 text-xs text-slate-800 placeholder-slate-400 outline-none transition">
                </div>

                <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                    <!-- Status Filter -->
                    <div class="relative inline-flex items-center">
                        <i class="fa-solid fa-filter text-[#4F46E5] text-[11px] absolute left-3.5 pointer-events-none"></i>
                        <select id="statusFilterSelect" class="appearance-none bg-white hover:bg-slate-50 border border-slate-200/90 rounded-xl pl-9 pr-8 py-2.5 text-xs font-bold text-slate-700 outline-none focus:border-[#4F46E5] cursor-pointer transition">
                            <option value="all">All Status</option>
                            <option value="Pending">Pending</option>
                            <option value="Processing">Processing</option>
                            <option value="Shipped">Shipped</option>
                            <option value="Delivered">Delivered</option>
                        </select>
                        <i class="fa-solid fa-chevron-down text-slate-400 text-[10px] absolute right-3 pointer-events-none"></i>
                    </div>

                    <!-- Period / Date Filter -->
                    <div class="relative inline-flex items-center">
                        <i class="fa-regular fa-calendar text-slate-500 text-xs absolute left-3.5 pointer-events-none"></i>
                        <select id="periodFilterSelect" class="appearance-none bg-white hover:bg-slate-50 border border-slate-200/90 rounded-xl pl-9 pr-8 py-2.5 text-xs font-bold text-slate-700 outline-none focus:border-[#4F46E5] cursor-pointer transition">
                            <option value="all" selected>This Month</option>
                            <option value="today">Today</option>
                            <option value="week">Last 7 Days</option>
                        </select>
                        <i class="fa-solid fa-chevron-down text-slate-400 text-[10px] absolute right-3 pointer-events-none"></i>
                    </div>

                    <!-- + New Order Button -->
                    <a href="{{ route('shop') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#4F46E5] hover:bg-[#4338CA] text-white text-xs font-extrabold shadow-sm shadow-indigo-500/25 transition">
                        <i class="fa-solid fa-plus text-[11px]"></i>
                        <span>New Order</span>
                    </a>
                </div>
            </section>

            <!-- Main Orders Table Card -->
            <section class="bg-white rounded-2xl border border-slate-100 shadow-card overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-[#F8FAFF] border-b border-slate-100 text-xs font-extrabold text-slate-800">
                                <th class="py-3.5 px-5">Order</th>
                                <th class="py-3.5 px-4">Invoices</th>
                                <th class="py-3.5 px-4">Customer</th>
                                <th class="py-3.5 px-4">Products</th>
                                <th class="py-3.5 px-4">Total</th>
                                <th class="py-3.5 px-4">Status</th>
                                <th class="py-3.5 px-5 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="adminOrdersBody" class="divide-y divide-slate-100 text-xs text-slate-700">
                            <tr>
                                <td colspan="7" class="py-10 px-6 text-center text-slate-400">Loading orders...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Bottom Summary + Pagination Bar -->
                <div class="px-5 py-3.5 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3 text-xs text-slate-500 font-semibold bg-white">
                    <span id="ordersResultSummary">Showing 0 of 0 orders</span>
                    <div id="ordersPagination" class="flex items-center gap-1.5"></div>
                </div>
            </section>
        </main>
    </div>

    <!-- Order Detail Modal -->
    <div id="orderDetailModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4">
        <div id="orderDetailBackdrop" class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs"></div>
        <div class="relative bg-white rounded-3xl max-w-lg w-full p-6 shadow-2xl z-10 space-y-4 border border-slate-100 max-h-[88vh] overflow-y-auto">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 id="modalOrderCode" class="font-extrabold text-base text-[#4F46E5]">#ORD</h3>
                <button id="closeOrderDetailBtn" type="button" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 flex items-center justify-center text-slate-600">
                    <i class="fa-solid fa-xmark text-xs"></i>
                </button>
            </div>
            <div id="modalOrderBody" class="space-y-3 text-xs text-slate-700"></div>
        </div>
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

        const DB_ORDERS = @json($dbOrders);
        const PRODUCTS_CATALOG = @json($allProductsCatalog);
        const STATUS_ROUTE_TEMPLATE = "{{ route('admin.orders.status', ['id' => '__ID__']) }}";
        const CSRF_TOKEN = "{{ csrf_token() }}";

        const PAGE_SIZE = 5;
        let currentPage = 1;
        let searchTerm = '';
        let statusFilter = 'all';
        let periodFilter = 'all';

        const expandedInvoiceGroups = new Set();
        const expandedProductGroups = new Set();

        function normalizeInvoiceId(code) {
            const raw = String(code || '').trim();
            if (!raw) return '#ORD1000';
            return raw.startsWith('#') ? raw : `#${raw}`;
        }

        function normalizeCustomerNameKey(name) {
            return String(name || 'Customer').trim().toLowerCase().replace(/\s+/g, ' ');
        }

        function normalizeDateKey(rawDate) {
            const str = String(rawDate || '').trim();
            const match = str.match(/\d{4}-\d{2}-\d{2}/);
            if (match) return match[0];

            const parsed = Date.parse(str);
            if (!Number.isNaN(parsed)) {
                const d = new Date(parsed);
                const y = d.getFullYear();
                const m = String(d.getMonth() + 1).padStart(2, '0');
                const day = String(d.getDate()).padStart(2, '0');
                return `${y}-${m}-${day}`;
            }

            const now = new Date();
            const y = now.getFullYear();
            const m = String(now.getMonth() + 1).padStart(2, '0');
            const day = String(now.getDate()).padStart(2, '0');
            return `${y}-${m}-${day}`;
        }

        function findProductImage(itemName) {
            const clean = String(itemName || '').toLowerCase().trim();
            if (Array.isArray(PRODUCTS_CATALOG)) {
                const match = PRODUCTS_CATALOG.find((p) => {
                    const pName = String(p.name || '').toLowerCase().trim();
                    return pName && (clean.includes(pName) || pName.includes(clean));
                });
                if (match && match.image) return match.image;
            }
            if (clean.includes('shoe') || clean.includes('sneaker')) {
                return 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=120';
            }
            if (clean.includes('hat') || clean.includes('cap')) {
                return 'https://images.unsplash.com/photo-1521369909029-2afed882baee?w=120';
            }
            if (clean.includes('book') || clean.includes('library')) {
                return 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?w=120';
            }
            return 'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?w=120';
        }

        function parseItemsListFromSummary(summaryText, fallbackImage = null) {
            const raw = String(summaryText || '').trim();
            if (!raw) return [];

            return raw.split(',').map((part) => part.trim()).filter(Boolean).map((part) => {
                const sizeMatch = part.match(/\[([^\]]+)\]/);
                const qtyMatch = part.match(/\(x(\d+)\)/i);
                const size = sizeMatch ? sizeMatch[1].trim() : '';
                const qty = qtyMatch ? Math.max(1, Number(qtyMatch[1])) : 1;
                const cleanName = part
                    .replace(/\[[^\]]+\]/g, '')
                    .replace(/\(x\d+\)/gi, '')
                    .trim() || 'Item';

                return {
                    name: cleanName,
                    size,
                    qty,
                    image: fallbackImage || findProductImage(cleanName),
                };
            });
        }

        function loadLocalOrders() {
            try {
                const raw = localStorage.getItem('ct_shop_orders_v1');
                const parsed = raw ? JSON.parse(raw) : [];
                if (!Array.isArray(parsed)) return [];
                return [...parsed].reverse().map((o, idx) => {
                    const summaryText = Array.isArray(o.purchasedItems) && o.purchasedItems.length > 0
                        ? o.purchasedItems.map((it) => `${it.name} [${it.size || 'M'}] (x${it.qty || 1})`).join(', ')
                        : (o.itemsSummary || `${o.itemsCount || 1} item(s) from Shop`);

                    const dateKey = normalizeDateKey(o.date);

                    return {
                        id: `local_${idx}`,
                        order_code: normalizeInvoiceId(o.code || `ORD${1000 + idx}`),
                        customer_name: o.customerName || 'Customer',
                        customer_phone: o.customerPhone || '-',
                        customer_address: o.customerAddress || '-',
                        items_summary: summaryText,
                        items_count: Number(o.itemsCount) || 1,
                        total: Number(o.total) || 0,
                        status: o.status || 'Processing',
                        order_date: dateKey,
                        order_time: o.time || '10:00 AM',
                        created_at: o.date || dateKey,
                        first_image: o.firstImage || null,
                        source: 'local',
                    };
                });
            } catch {
                return [];
            }
        }

        function groupOrdersByCustomerAndDate() {
            const dbList = Array.isArray(DB_ORDERS) ? DB_ORDERS : [];
            const localList = loadLocalOrders();
            const existingCodes = new Set(
                dbList.map((o) => normalizeInvoiceId(o.order_code).replace(/^#/, '').toUpperCase())
            );

            const uniqueLocal = localList.filter((lo) => {
                const cleanCode = normalizeInvoiceId(lo.order_code).replace(/^#/, '').toUpperCase();
                return !existingCodes.has(cleanCode);
            });

            const combined = [...dbList, ...uniqueLocal].map((item) => {
                const dateKey = normalizeDateKey(item.order_date || item.date || item.created_at);
                return {
                    ...item,
                    order_code: normalizeInvoiceId(item.order_code),
                    order_date: dateKey,
                    order_time: item.order_time || '10:00 AM',
                };
            });

            const groupsMap = new Map();

            combined.forEach((ord) => {
                const nameKey = normalizeCustomerNameKey(ord.customer_name);
                const groupKey = `${nameKey}__${ord.order_date}`;
                const parsedItems = parseItemsListFromSummary(ord.items_summary, ord.first_image);

                if (!groupsMap.has(groupKey)) {
                    groupsMap.set(groupKey, {
                        groupKey,
                        customerKey: nameKey,
                        order_date: ord.order_date,
                        order_time: ord.order_time,
                        primaryInvoiceId: ord.order_code,
                        invoiceIds: [ord.order_code],
                        customer_name: ord.customer_name || 'Customer',
                        customer_phone: ord.customer_phone || '-',
                        customer_address: ord.customer_address || '-',
                        items_count: Number(ord.items_count) || parsedItems.reduce((s, x) => s + x.qty, 0) || 1,
                        total: Number(ord.total) || 0,
                        status: ord.status || 'Processing',
                        created_at: ord.created_at || ord.order_date,
                        primaryDbId: ord.source === 'firebase' || ord.source === 'db' ? ord.id : null,
                        productRows: parsedItems,
                        ordersList: [{
                            id: ord.id,
                            order_code: ord.order_code,
                            items_summary: ord.items_summary,
                            items_count: Number(ord.items_count) || 1,
                            total: Number(ord.total) || 0,
                            status: ord.status || 'Processing',
                            order_date: ord.order_date,
                            order_time: ord.order_time,
                            created_at: ord.created_at || ord.order_date,
                            customer_phone: ord.customer_phone || '-',
                            customer_address: ord.customer_address || '-',
                            source: ord.source,
                        }],
                    });
                } else {
                    const g = groupsMap.get(groupKey);
                    if (!g.invoiceIds.includes(ord.order_code)) {
                        g.invoiceIds.push(ord.order_code);
                    }
                    g.items_count += (Number(ord.items_count) || parsedItems.reduce((s, x) => s + x.qty, 0) || 1);
                    g.total = Number((g.total + (Number(ord.total) || 0)).toFixed(2));
                    if (ord.customer_phone && ord.customer_phone !== '-') g.customer_phone = ord.customer_phone;
                    if (ord.customer_address && ord.customer_address !== '-') g.customer_address = ord.customer_address;
                    if (!g.primaryDbId && (ord.source === 'firebase' || ord.source === 'db')) {
                        g.primaryDbId = ord.id;
                    }
                    g.productRows.push(...parsedItems);
                    g.ordersList.push({
                        id: ord.id,
                        order_code: ord.order_code,
                        items_summary: ord.items_summary,
                        items_count: Number(ord.items_count) || 1,
                        total: Number(ord.total) || 0,
                        status: ord.status || 'Processing',
                        order_date: ord.order_date,
                        order_time: ord.order_time,
                        created_at: ord.created_at || ord.order_date,
                        customer_phone: ord.customer_phone || '-',
                        customer_address: ord.customer_address || '-',
                        source: ord.source,
                    });
                }
            });

            return [...groupsMap.values()].map((g) => ({
                ...g,
                order_code: g.primaryInvoiceId,
                orders_count: g.ordersList.length,
                all_invoices_text: g.invoiceIds.join(' '),
            }));
        }

        function passesPeriodFilter(dateStr) {
            if (periodFilter === 'all') return true;
            const parsed = Date.parse(`${dateStr}T00:00:00`);
            if (Number.isNaN(parsed)) return true;

            const now = new Date();
            const todayMidnight = new Date(now.getFullYear(), now.getMonth(), now.getDate()).getTime();
            const diffDays = (todayMidnight - parsed) / (1000 * 60 * 60 * 24);

            if (periodFilter === 'today') return diffDays <= 0;
            if (periodFilter === 'week') return diffDays <= 7;
            return true;
        }

        function renderStatusPill(status) {
            if (status === 'Delivered') {
                return `
                    <span class="inline-flex items-center gap-1.5 bg-emerald-50 text-emerald-700 border border-emerald-200/90 font-bold text-[11px] px-3 py-1 rounded-full">
                        <i class="fa-solid fa-circle-check text-[10px] text-emerald-600"></i>
                        <span>Delivered</span>
                    </span>
                `;
            }
            if (status === 'Shipped') {
                return `
                    <span class="inline-flex items-center gap-1.5 bg-sky-50 text-sky-700 border border-sky-200/90 font-bold text-[11px] px-3 py-1 rounded-full">
                        <i class="fa-solid fa-truck-fast text-[10px] text-sky-600"></i>
                        <span>Shipped</span>
                    </span>
                `;
            }
            if (status === 'Pending') {
                return `
                    <span class="inline-flex items-center gap-1.5 bg-rose-50 text-rose-700 border border-rose-200/90 font-bold text-[11px] px-3 py-1 rounded-full">
                        <i class="fa-solid fa-clock text-[10px] text-rose-600"></i>
                        <span>Pending</span>
                    </span>
                `;
            }
            return `
                <span class="inline-flex items-center gap-1.5 bg-amber-50 text-amber-700 border border-amber-200/90 font-bold text-[11px] px-3 py-1 rounded-full">
                    <i class="fa-solid fa-rotate text-[10px] text-amber-600"></i>
                    <span>Processing</span>
                </span>
            `;
        }

        function renderPagination(totalPages) {
            const pagEl = document.getElementById('ordersPagination');
            if (!pagEl) return;

            if (totalPages <= 1) {
                pagEl.innerHTML = '';
                return;
            }

            let html = `
                <button type="button" data-page="${Math.max(1, currentPage - 1)}"
                    class="page-btn w-7 h-7 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-600 flex items-center justify-center text-xs ${currentPage === 1 ? 'opacity-40 pointer-events-none' : ''}">
                    <i class="fa-solid fa-chevron-left text-[10px]"></i>
                </button>
            `;

            for (let p = 1; p <= totalPages; p++) {
                if (totalPages > 6 && p > 3 && p < totalPages) {
                    if (p === 4) {
                        html += `<span class="px-1.5 text-slate-400 text-xs">...</span>`;
                    }
                    continue;
                }
                const active = p === currentPage;
                html += `
                    <button type="button" data-page="${p}"
                        class="page-btn w-7 h-7 rounded-lg text-xs font-extrabold transition ${active ? 'bg-[#4F46E5] text-white shadow-xs' : 'bg-white hover:bg-slate-50 text-slate-600 border border-slate-200'}">
                        ${p}
                    </button>
                `;
            }

            html += `
                <button type="button" data-page="${Math.min(totalPages, currentPage + 1)}"
                    class="page-btn w-7 h-7 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-600 flex items-center justify-center text-xs ${currentPage === totalPages ? 'opacity-40 pointer-events-none' : ''}">
                    <i class="fa-solid fa-chevron-right text-[10px]"></i>
                </button>
            `;

            pagEl.innerHTML = html;
            pagEl.querySelectorAll('.page-btn').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const targetPage = Number(btn.getAttribute('data-page'));
                    if (targetPage && targetPage !== currentPage) {
                        currentPage = targetPage;
                        renderOrders();
                    }
                });
            });
        }

        function renderOrders() {
            const tbody = document.getElementById('adminOrdersBody');
            const summary = document.getElementById('ordersResultSummary');
            const badge = document.getElementById('sidebarOrdersBadge');
            if (!tbody) return;

            const grouped = groupOrdersByCustomerAndDate();
            const totalRawOrders = Array.isArray(DB_ORDERS) ? DB_ORDERS.length : 0;
            if (badge) badge.textContent = String(totalRawOrders);

            const shippedGroups = grouped.filter((g) => g.status === 'Shipped').length;
            const deliveredGroups = grouped.filter((g) => g.status === 'Delivered').length;

            document.getElementById('statTotalOrders').textContent = String(totalRawOrders > 0 ? totalRawOrders : grouped.length);
            document.getElementById('statShippedCount').textContent = String(shippedGroups);
            document.getElementById('statDeliveredCount').textContent = String(deliveredGroups);

            const q = searchTerm.trim().toLowerCase();
            const filtered = grouped.filter((g) => {
                if (statusFilter !== 'all' && g.status !== statusFilter) return false;
                if (!passesPeriodFilter(g.order_date)) return false;
                if (!q) return true;
                return (
                    String(g.all_invoices_text).toLowerCase().includes(q) ||
                    String(g.customer_name).toLowerCase().includes(q) ||
                    String(g.customer_phone).toLowerCase().includes(q) ||
                    String(g.order_date).toLowerCase().includes(q)
                );
            });

            const totalPages = Math.max(1, Math.ceil(filtered.length / PAGE_SIZE));
            if (currentPage > totalPages) currentPage = 1;
            const startIdx = (currentPage - 1) * PAGE_SIZE;
            const pageItems = filtered.slice(startIdx, startIdx + PAGE_SIZE);

            if (summary) {
                summary.textContent = `Showing ${pageItems.length} of ${filtered.length} orders`;
            }

            renderPagination(totalPages);

            if (!pageItems.length) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="7" class="py-12 px-6 text-center text-slate-400">
                            No matching orders found.
                        </td>
                    </tr>
                `;
                return;
            }

            tbody.innerHTML = pageItems.map((g, localIdx) => {
                const globalIdx = startIdx + localIdx;

                const invExpanded = expandedInvoiceGroups.has(g.groupKey);
                const maxInvChips = 7;
                const visibleInv = invExpanded ? g.invoiceIds : g.invoiceIds.slice(0, maxInvChips);
                const hiddenInvCount = g.invoiceIds.length - maxInvChips;

                const invChipsHtml = visibleInv.map((code) => `
                    <span class="bg-slate-100 text-slate-700 font-bold text-[10px] px-2 py-0.5 rounded-md border border-slate-200/60">${code}</span>
                `).join('');

                const moreInvBtnHtml = (!invExpanded && hiddenInvCount > 0)
                    ? `<button type="button" data-group="${g.groupKey}" class="toggle-inv-more-btn text-[10px] font-bold text-slate-500 hover:text-[#4F46E5] bg-slate-50 hover:bg-indigo-50 px-2 py-0.5 rounded-md border border-slate-200/70 transition">+ ${hiddenInvCount} more</button>`
                    : (invExpanded && g.invoiceIds.length > maxInvChips
                        ? `<button type="button" data-group="${g.groupKey}" class="toggle-inv-more-btn text-[10px] font-bold text-[#4F46E5] hover:underline px-1">Show less</button>`
                        : '');

                const prodExpanded = expandedProductGroups.has(g.groupKey);
                const maxProdRows = 3;
                const visibleProds = prodExpanded ? g.productRows : g.productRows.slice(0, maxProdRows);
                const hiddenProdCount = g.productRows.length - maxProdRows;

                const prodListHtml = visibleProds.map((p) => {
                    const sizeTag = p.size ? ` <span class="text-slate-500 font-semibold">[${p.size}]</span>` : '';
                    return `
                        <div class="flex items-center gap-2.5">
                            <img src="${p.image}" alt="${p.name}" class="w-6 h-6 rounded-md object-cover border border-slate-200/80 shrink-0 bg-slate-100">
                            <span class="text-[11px] font-bold text-slate-800 truncate max-w-[190px]">${p.name}${sizeTag}</span>
                            <span class="text-[11px] font-extrabold text-slate-600 shrink-0">×${p.qty}</span>
                        </div>
                    `;
                }).join('');

                const moreProdBtnHtml = (!prodExpanded && hiddenProdCount > 0)
                    ? `<button type="button" data-group="${g.groupKey}" class="toggle-prod-more-btn mt-1 inline-block bg-indigo-50 hover:bg-indigo-100 text-[#4F46E5] text-[10px] font-extrabold px-2.5 py-1 rounded-md transition">+ ${hiddenProdCount} more items</button>`
                    : (prodExpanded && g.productRows.length > maxProdRows
                        ? `<button type="button" data-group="${g.groupKey}" class="toggle-prod-more-btn mt-1 inline-block text-[#4F46E5] text-[10px] font-bold hover:underline">Show less items</button>`
                        : '');

                const actionHtml = g.primaryDbId
                    ? `
                        <form method="POST" action="${STATUS_ROUTE_TEMPLATE.replace('__ID__', encodeURIComponent(g.primaryDbId))}" class="inline-block">
                            <input type="hidden" name="_token" value="${CSRF_TOKEN}">
                            <input type="hidden" name="_method" value="PATCH">
                            <div class="relative inline-flex items-center">
                                <select name="status" onchange="this.form.submit()" class="appearance-none text-[11px] font-bold border border-slate-200 hover:border-slate-300 rounded-xl pl-3 pr-7 py-1.5 bg-white text-slate-700 outline-none focus:border-[#4F46E5] cursor-pointer transition">
                                    <option value="Pending" ${g.status === 'Pending' ? 'selected' : ''}>Pending</option>
                                    <option value="Processing" ${g.status === 'Processing' ? 'selected' : ''}>Processing</option>
                                    <option value="Shipped" ${g.status === 'Shipped' ? 'selected' : ''}>Shipped</option>
                                    <option value="Delivered" ${g.status === 'Delivered' ? 'selected' : ''}>Delivered</option>
                                </select>
                                <i class="fa-solid fa-chevron-down text-slate-400 text-[9px] absolute right-2.5 pointer-events-none"></i>
                            </div>
                        </form>
                    `
                    : '';

                return `
                    <tr class="hover:bg-slate-50/70 transition align-top">
                        <td class="py-4 px-5 whitespace-nowrap">
                            <p class="font-extrabold text-[#4F46E5] text-xs">${g.order_code}</p>
                            <p class="text-[11px] text-slate-500 font-medium mt-1 flex items-center gap-1.5">
                                <i class="fa-regular fa-calendar text-slate-400 text-[10px]"></i>
                                <span>${g.order_date}</span>
                            </p>
                            <p class="text-[11px] text-slate-400 font-medium mt-0.5 flex items-center gap-1.5">
                                <i class="fa-regular fa-clock text-slate-400 text-[10px]"></i>
                                <span>${g.order_time}</span>
                            </p>
                        </td>

                        <td class="py-4 px-4 max-w-[230px]">
                            <div class="flex flex-wrap gap-1">
                                ${invChipsHtml}
                                ${moreInvBtnHtml}
                            </div>
                        </td>

                        <td class="py-4 px-4 whitespace-nowrap">
                            <p class="font-extrabold text-slate-900 text-xs">${g.customer_name}</p>
                            <p class="text-[11px] text-slate-500 font-medium mt-1 flex items-center gap-1.5">
                                <i class="fa-solid fa-phone text-slate-400 text-[10px]"></i>
                                <span>${g.customer_phone}</span>
                            </p>
                            ${g.orders_count > 1 ? `
                                <p class="text-[11px] font-bold text-[#4F46E5] mt-1 flex items-center gap-1.5">
                                    <i class="fa-regular fa-clock text-[10px]"></i>
                                    <span>${g.orders_count} orders same day</span>
                                </p>
                            ` : ''}
                        </td>

                        <td class="py-4 px-4">
                            <div class="space-y-1.5">
                                ${prodListHtml}
                            </div>
                            ${moreProdBtnHtml}
                        </td>

                        <td class="py-4 px-4 whitespace-nowrap">
                            <p class="font-extrabold text-slate-900 text-xs">$${Number(g.total).toFixed(2)}</p>
                            <p class="text-[11px] text-slate-400 font-semibold mt-0.5">${g.items_count} item(s)</p>
                        </td>

                        <td class="py-4 px-4 whitespace-nowrap">
                            ${renderStatusPill(g.status)}
                        </td>

                        <td class="py-4 px-5 text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-2">
                                ${actionHtml}
                                <button type="button" data-idx="${globalIdx}" class="view-order-btn px-3.5 py-1.5 rounded-xl bg-[#4F46E5] hover:bg-[#4338CA] text-white font-bold text-xs shadow-xs transition">
                                    View
                                </button>
                            </div>
                        </td>
                    </tr>
                `;
            }).join('');

            tbody.querySelectorAll('.toggle-inv-more-btn').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const key = btn.getAttribute('data-group');
                    if (!key) return;
                    if (expandedInvoiceGroups.has(key)) expandedInvoiceGroups.delete(key);
                    else expandedInvoiceGroups.add(key);
                    renderOrders();
                });
            });

            tbody.querySelectorAll('.toggle-prod-more-btn').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const key = btn.getAttribute('data-group');
                    if (!key) return;
                    if (expandedProductGroups.has(key)) expandedProductGroups.delete(key);
                    else expandedProductGroups.add(key);
                    renderOrders();
                });
            });

            tbody.querySelectorAll('.view-order-btn').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const i = Number(btn.getAttribute('data-idx'));
                    const grp = filtered[i];
                    if (!grp) return;

                    document.getElementById('modalOrderCode').textContent = `${grp.customer_name} • ${grp.order_date}`;

                    const breakdownHtml = grp.ordersList.map((sub) => `
                        <div class="bg-slate-50 border border-slate-200/80 rounded-2xl p-3 space-y-1">
                            <div class="flex items-center justify-between">
                                <span class="font-extrabold text-[#4F46E5] text-xs">Invoice: ${sub.order_code}</span>
                                <span class="font-extrabold text-slate-900 text-xs">$${Number(sub.total).toFixed(2)}</span>
                            </div>
                            <p class="text-[11px] text-slate-700 font-semibold">${sub.items_summary}</p>
                            <p class="text-[10px] text-slate-400">Date: ${sub.order_date} • Status: ${sub.status} • ${sub.created_at}</p>
                        </div>
                    `).join('');

                    document.getElementById('modalOrderBody').innerHTML = `
                        <div class="space-y-1.5 pb-2 border-b border-slate-100">
                            <p><span class="text-slate-400 font-semibold">Customer:</span> <strong class="text-slate-900">${grp.customer_name}</strong></p>
                            <p><span class="text-slate-400 font-semibold">Order Date:</span> <strong class="text-slate-900">${grp.order_date} (${grp.order_time})</strong></p>
                            <p><span class="text-slate-400 font-semibold">Phone:</span> <strong class="text-slate-900">${grp.customer_phone}</strong></p>
                            <p><span class="text-slate-400 font-semibold">Address:</span> <strong class="text-slate-900">${grp.customer_address}</strong></p>
                            <p><span class="text-slate-400 font-semibold">Daily Total:</span> <strong class="text-[#4F46E5] text-sm">$${Number(grp.total).toFixed(2)}</strong> (${grp.items_count} item(s))</p>
                        </div>
                        <div class="space-y-2">
                            <p class="text-[11px] font-extrabold text-slate-500 uppercase tracking-wider">Invoices on ${grp.order_date} (${grp.orders_count})</p>
                            ${breakdownHtml}
                        </div>
                    `;
                    const modal = document.getElementById('orderDetailModal');
                    modal?.classList.remove('hidden');
                    modal?.classList.add('flex');
                });
            });
        }

        document.getElementById('orderSearchInput')?.addEventListener('input', (e) => {
            searchTerm = e.target.value || '';
            currentPage = 1;
            renderOrders();
        });

        document.getElementById('statusFilterSelect')?.addEventListener('change', (e) => {
            statusFilter = e.target.value || 'all';
            currentPage = 1;
            renderOrders();
        });

        document.getElementById('periodFilterSelect')?.addEventListener('change', (e) => {
            periodFilter = e.target.value || 'all';
            currentPage = 1;
            renderOrders();
        });

        document.getElementById('closeOrderDetailBtn')?.addEventListener('click', () => {
            const modal = document.getElementById('orderDetailModal');
            modal?.classList.add('hidden');
            modal?.classList.remove('flex');
        });

        document.getElementById('orderDetailBackdrop')?.addEventListener('click', () => {
            const modal = document.getElementById('orderDetailModal');
            modal?.classList.add('hidden');
            modal?.classList.remove('flex');
        });

        renderOrders();
    </script>
</body>
</html>