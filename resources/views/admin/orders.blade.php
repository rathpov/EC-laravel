<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orders Management — Collection Trend</title>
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
        $dbOrders = ($orders ?? collect())->map(function ($o) {
            return [
                'id'               => $o->id,
                'order_code'       => $o->order_code ?? ('#ORD' . $o->id),
                'customer_name'    => $o->customer_name,
                'customer_phone'   => $o->customer_phone,
                'customer_address' => $o->customer_address,
                'items_summary'    => $o->items_summary ?: ($o->items_count . ' item(s)'),
                'items_count'      => (int) ($o->items_count ?? 1),
                'total'            => (float) ($o->total ?? 0),
                'status'           => $o->status ?: 'Processing',
                'created_at'       => optional($o->created_at)->diffForHumans() ?? 'Recently',
                'source'           => 'db',
            ];
        })->values()->all();

        $pendingCount = collect($dbOrders)->whereIn('status', ['Pending', 'Processing'])->count();
        $shippedCount = collect($dbOrders)->where('status', 'Shipped')->count();
        $deliveredCount = collect($dbOrders)->where('status', 'Delivered')->count();

        $adminGreetingName = session('user_name') ?? auth()->user()->name ?? 'Admin';
        $adminAvatar = session('user_avatar') ?: 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=120';
        $productsCount = class_exists(\App\Models\Product::class) ? \App\Models\Product::count() : 0;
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
                    <h1 class="text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight">Orders Management</h1>
                    <p class="text-[11px] text-slate-500 hidden sm:block">Track and update order fulfillment across your storefront</p>
                </div>
            </div>

            <div class="flex-1 max-w-md hidden md:block">
                <div class="relative group">
                    <i class="fa-solid fa-magnifying-glass text-slate-400 group-focus-within:text-indigo-600 text-xs absolute left-4 top-1/2 -translate-y-1/2 transition"></i>
                    <input id="orderSearchInput" type="text" placeholder="Search orders by ID, customer, items..."
                           class="w-full bg-slate-100/80 hover:bg-slate-100 focus:bg-white border border-transparent focus:border-indigo-300 rounded-2xl pl-10 pr-4 py-2 text-xs text-slate-800 placeholder-slate-400 outline-none transition">
                </div>
            </div>

            <div class="flex items-center gap-3">
                <img src="{{ $adminAvatar }}" alt="{{ $adminGreetingName }}" class="w-10 h-10 rounded-2xl object-cover ring-2 ring-indigo-100">
            </div>
        </header>

        <main class="p-4 sm:p-8 space-y-6 max-w-[1440px] w-full mx-auto pb-12">
            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-bold px-4 py-3 rounded-2xl flex items-center gap-2">
                    <i class="fa-solid fa-circle-check text-emerald-600"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <section class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                <div class="bg-white rounded-3xl p-5 border border-slate-100 shadow-card flex items-center gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-lg shrink-0">
                        <i class="fa-solid fa-clock"></i>
                    </div>
                    <div>
                        <p class="text-[11px] text-slate-400 font-bold uppercase tracking-wider">Pending / Processing</p>
                        <h3 id="statPendingCount" class="text-2xl font-extrabold text-slate-900 mt-0.5">{{ $pendingCount }}</h3>
                    </div>
                </div>

                <div class="bg-white rounded-3xl p-5 border border-slate-100 shadow-card flex items-center gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-sky-50 text-sky-600 flex items-center justify-center text-lg shrink-0">
                        <i class="fa-solid fa-truck-fast"></i>
                    </div>
                    <div>
                        <p class="text-[11px] text-slate-400 font-bold uppercase tracking-wider">Shipped Orders</p>
                        <h3 id="statShippedCount" class="text-2xl font-extrabold text-slate-900 mt-0.5">{{ $shippedCount }}</h3>
                    </div>
                </div>

                <div class="bg-white rounded-3xl p-5 border border-slate-100 shadow-card flex items-center gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg shrink-0">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>
                    <div>
                        <p class="text-[11px] text-slate-400 font-bold uppercase tracking-wider">Delivered Orders</p>
                        <h3 id="statDeliveredCount" class="text-2xl font-extrabold text-slate-900 mt-0.5">{{ $deliveredCount }}</h3>
                    </div>
                </div>
            </section>

            <div class="bg-white rounded-3xl border border-slate-100 shadow-card overflow-hidden">
                <div class="p-6 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="text-base sm:text-lg font-extrabold text-slate-900">Recent Customer Orders</h2>
                        <p class="text-xs text-slate-400">Synced with customer orders placed from the User Panel.</p>
                    </div>
                    <a href="{{ route('shop') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-2xl bg-indigo-50 text-indigo-700 text-xs font-bold hover:bg-indigo-100 transition">
                        <i class="fa-solid fa-plus text-[11px]"></i>
                        <span>New Order in User Panel</span>
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50/90 border-b border-slate-100 text-[11px] font-extrabold text-slate-400 uppercase tracking-wider">
                                <th class="py-4 px-6">Order ID</th>
                                <th class="py-4 px-6">Customer</th>
                                <th class="py-4 px-6">Items</th>
                                <th class="py-4 px-6">Total Amount</th>
                                <th class="py-4 px-6">Status</th>
                                <th class="py-4 px-6 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="adminOrdersBody" class="divide-y divide-slate-100 text-xs font-medium text-slate-700">
                            <tr>
                                <td colspan="6" class="py-8 px-6 text-center text-slate-400">Loading customer orders...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="px-6 py-4 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500 font-semibold">
                    <span id="ordersResultSummary">Showing 0 orders</span>
                </div>
            </div>
        </main>
    </div>

    <!-- Order Detail Modal -->
    <div id="orderDetailModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4">
        <div id="orderDetailBackdrop" class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs"></div>
        <div class="relative bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl z-10 space-y-4 border border-slate-100">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 id="modalOrderCode" class="font-extrabold text-base text-indigo-600">#ORD</h3>
                <button id="closeOrderDetailBtn" type="button" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 flex items-center justify-center text-slate-600">
                    <i class="fa-solid fa-xmark text-xs"></i>
                </button>
            </div>
            <div id="modalOrderBody" class="space-y-2 text-xs text-slate-700"></div>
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
        const STATUS_ROUTE_TEMPLATE = "{{ route('admin.orders.status', ['id' => '__ID__']) }}";
        const CSRF_TOKEN = "{{ csrf_token() }}";

        let searchTerm = '';

        function loadLocalOrders() {
            try {
                const raw = localStorage.getItem('ct_shop_orders_v1');
                const parsed = raw ? JSON.parse(raw) : [];
                if (!Array.isArray(parsed)) return [];
                return [...parsed].reverse().map((o, idx) => ({
                    id: `local_${idx}`,
                    order_code: o.code || `#ORD-${idx + 1}`,
                    customer_name: o.customerName || 'Customer',
                    customer_phone: o.customerPhone || '-',
                    customer_address: o.customerAddress || '-',
                    items_summary: `${o.itemsCount || 1} item(s) from Shop`,
                    items_count: Number(o.itemsCount) || 1,
                    total: Number(o.total) || 0,
                    status: 'Processing',
                    created_at: o.date || 'Recently',
                    source: 'local',
                }));
            } catch {
                return [];
            }
        }

        function mergeOrders() {
            const dbList = Array.isArray(DB_ORDERS) ? DB_ORDERS : [];
            const localList = loadLocalOrders();
            const existingCodes = new Set(dbList.map((o) => String(o.order_code || '').replace('#', '')));

            const uniqueLocal = localList.filter((lo) => {
                const cleanCode = String(lo.order_code || '').replace('#', '');
                return !existingCodes.has(cleanCode);
            });

            return [...dbList, ...uniqueLocal];
        }

        function statusBadgeClass(status) {
            switch (status) {
                case 'Delivered': return 'bg-emerald-50 text-emerald-700 border-emerald-200';
                case 'Shipped': return 'bg-sky-50 text-sky-700 border-sky-200';
                case 'Pending': return 'bg-rose-50 text-rose-700 border-rose-200';
                default: return 'bg-amber-50 text-amber-700 border-amber-200';
            }
        }

        function renderOrders() {
            const tbody = document.getElementById('adminOrdersBody');
            const summary = document.getElementById('ordersResultSummary');
            const badge = document.getElementById('sidebarOrdersBadge');
            if (!tbody) return;

            const all = mergeOrders();
            if (badge) badge.textContent = String(all.length);

            const q = searchTerm.trim().toLowerCase();
            const filtered = q
                ? all.filter((o) =>
                    String(o.order_code).toLowerCase().includes(q) ||
                    String(o.customer_name).toLowerCase().includes(q) ||
                    String(o.items_summary).toLowerCase().includes(q)
                )
                : all;

            const pending = all.filter((o) => o.status === 'Pending' || o.status === 'Processing').length;
            const shipped = all.filter((o) => o.status === 'Shipped').length;
            const delivered = all.filter((o) => o.status === 'Delivered').length;

            const elPending = document.getElementById('statPendingCount');
            const elShipped = document.getElementById('statShippedCount');
            const elDelivered = document.getElementById('statDeliveredCount');
            if (elPending) elPending.textContent = String(pending);
            if (elShipped) elShipped.textContent = String(shipped);
            if (elDelivered) elDelivered.textContent = String(delivered);

            if (summary) {
                summary.textContent = `Showing ${filtered.length} of ${all.length} order(s)`;
            }

            if (!filtered.length) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="6" class="py-10 px-6 text-center text-slate-400">
                            No customer orders found yet. Place an order from the User Panel to see it here.
                        </td>
                    </tr>
                `;
                return;
            }

            tbody.innerHTML = filtered.map((o, idx) => {
                const actionHtml = o.source === 'db'
                    ? `
                        <form method="POST" action="${STATUS_ROUTE_TEMPLATE.replace('__ID__', o.id)}" class="inline-block">
                            <input type="hidden" name="_token" value="${CSRF_TOKEN}">
                            <input type="hidden" name="_method" value="PATCH">
                            <select name="status" onchange="this.form.submit()" class="text-[11px] font-bold border border-slate-200 rounded-xl px-2.5 py-1.5 bg-white text-slate-700 outline-none focus:border-indigo-500">
                                <option value="Pending" ${o.status === 'Pending' ? 'selected' : ''}>Pending</option>
                                <option value="Processing" ${o.status === 'Processing' ? 'selected' : ''}>Processing</option>
                                <option value="Shipped" ${o.status === 'Shipped' ? 'selected' : ''}>Shipped</option>
                                <option value="Delivered" ${o.status === 'Delivered' ? 'selected' : ''}>Delivered</option>
                            </select>
                        </form>
                    `
                    : '';

                return `
                    <tr class="hover:bg-slate-50/70 transition">
                        <td class="py-4 px-6 font-extrabold text-indigo-600">${o.order_code}</td>
                        <td class="py-4 px-6">
                            <p class="font-bold text-slate-900">${o.customer_name}</p>
                            <p class="text-[10px] text-slate-400">${o.customer_phone} • ${o.created_at}</p>
                        </td>
                        <td class="py-4 px-6 text-slate-600 font-semibold">${o.items_summary}</td>
                        <td class="py-4 px-6 font-extrabold text-slate-900">$${Number(o.total).toFixed(2)}</td>
                        <td class="py-4 px-6">
                            <span class="${statusBadgeClass(o.status)} border font-extrabold text-[10px] px-3 py-1 rounded-full">${o.status}</span>
                        </td>
                        <td class="py-4 px-6 text-right space-x-2 whitespace-nowrap">
                            ${actionHtml}
                            <button type="button" data-idx="${idx}" class="view-order-btn px-3 py-1.5 rounded-xl bg-indigo-50 text-indigo-600 font-bold hover:bg-indigo-100 transition">View</button>
                        </td>
                    </tr>
                `;
            }).join('');

            tbody.querySelectorAll('.view-order-btn').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const i = Number(btn.getAttribute('data-idx'));
                    const ord = filtered[i];
                    if (!ord) return;
                    document.getElementById('modalOrderCode').textContent = ord.order_code;
                    document.getElementById('modalOrderBody').innerHTML = `
                        <p><span class="text-slate-400 font-semibold">Customer:</span> <strong class="text-slate-900">${ord.customer_name}</strong></p>
                        <p><span class="text-slate-400 font-semibold">Phone:</span> <strong class="text-slate-900">${ord.customer_phone}</strong></p>
                        <p><span class="text-slate-400 font-semibold">Address:</span> <strong class="text-slate-900">${ord.customer_address}</strong></p>
                        <p><span class="text-slate-400 font-semibold">Items:</span> <strong class="text-slate-900">${ord.items_summary}</strong></p>
                        <p><span class="text-slate-400 font-semibold">Total:</span> <strong class="text-indigo-600">$${Number(ord.total).toFixed(2)}</strong></p>
                        <p><span class="text-slate-400 font-semibold">Status:</span> <strong class="text-slate-900">${ord.status}</strong></p>
                    `;
                    const modal = document.getElementById('orderDetailModal');
                    modal?.classList.remove('hidden');
                    modal?.classList.add('flex');
                });
            });
        }

        document.getElementById('orderSearchInput')?.addEventListener('input', (e) => {
            searchTerm = e.target.value || '';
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