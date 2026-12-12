<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customers Management — Collection Trend</title>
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

        $adminGreetingName = session('user_name') ?? auth()->user()->name ?? 'Admin';
        $adminAvatar = $normalizeMediaUrl(
            session('user_avatar') ?: null,
            'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=120'
        );

        // 1. ទាញ Orders ពី Firebase Realtime Database (ឬ fallback ទៅ $orders បើមាន)
        $allOrdersList = [];
        if ($firebaseDb) {
            try {
                $rawFbOrders = $firebaseDb->getReference('orders')->getValue();
                if (is_array($rawFbOrders)) {
                    foreach ($rawFbOrders as $oKey => $o) {
                        if (!is_array($o)) {
                            continue;
                        }
                        $rawDate = $o['created_at'] ?? ($o['order_date'] ?? null);
                        try {
                            $dt = $rawDate ? Carbon::parse($rawDate) : null;
                        } catch (\Throwable $e) {
                            $dt = null;
                        }

                        $itemsCount = (int) ($o['items_count'] ?? 1);
                        $allOrdersList[] = [
                            'id'             => $o['id'] ?? $oKey,
                            'order_code'     => $o['order_code'] ?? ('#ORD' . $oKey),
                            'customer_name'  => (string) ($o['customer_name'] ?? ''),
                            'customer_email' => (string) ($o['customer_email'] ?? ($o['email'] ?? '')),
                            'total'          => (float) ($o['total'] ?? 0),
                            'status'         => (string) ($o['status'] ?? 'Processing'),
                            'items_summary'  => !empty($o['items_summary']) ? (string) $o['items_summary'] : (max(1, $itemsCount) . ' item(s)'),
                            'created_at_obj' => $dt,
                            'date_label'     => $dt ? $dt->format('M d, Y') : '-',
                        ];
                    }
                    $allOrdersList = array_reverse($allOrdersList);
                }
            } catch (\Throwable $e) {
                $allOrdersList = [];
            }
        }

        if (empty($allOrdersList) && isset($orders)) {
            $allOrdersList = collect($orders)->map(function ($o, $idx) {
                $isArr = is_array($o);
                $rawDate = $isArr ? ($o['created_at'] ?? null) : ($o->created_at ?? null);
                try {
                    $dt = $rawDate ? Carbon::parse((string) $rawDate) : null;
                } catch (\Throwable $e) {
                    $dt = null;
                }
                $itemsCount = (int) ($isArr ? ($o['items_count'] ?? 1) : ($o->items_count ?? 1));
                $id = $isArr ? ($o['id'] ?? $idx) : ($o->id ?? $idx);

                return [
                    'id'             => $id,
                    'order_code'     => ($isArr ? ($o['order_code'] ?? null) : ($o->order_code ?? null)) ?? ('#ORD' . $id),
                    'customer_name'  => (string) (($isArr ? ($o['customer_name'] ?? '') : ($o->customer_name ?? '')) ?? ''),
                    'customer_email' => (string) (($isArr ? ($o['customer_email'] ?? '') : ($o->customer_email ?? '')) ?? ''),
                    'total'          => (float) (($isArr ? ($o['total'] ?? 0) : ($o->total ?? 0)) ?? 0),
                    'status'         => (string) (($isArr ? ($o['status'] ?? 'Processing') : ($o->status ?? 'Processing')) ?? 'Processing'),
                    'items_summary'  => (string) (($isArr ? ($o['items_summary'] ?? null) : ($o->items_summary ?? null)) ?: (max(1, $itemsCount) . ' item(s)')),
                    'created_at_obj' => $dt,
                    'date_label'     => $dt ? $dt->format('M d, Y') : '-',
                ];
            })->values()->all();
        }

        $allOrdersCollection = collect($allOrdersList);
        $ordersCount = $allOrdersCollection->count();

        // 2. ទាញចំនួន Products ពី Firebase Realtime Database (ឬ fallback ទៅ $products)
        $productsCount = 0;
        if ($firebaseDb) {
            try {
                $rawFbProducts = $firebaseDb->getReference('products')->getValue();
                if (is_array($rawFbProducts)) {
                    $productsCount = count(array_filter($rawFbProducts, fn ($p) => is_array($p)));
                }
            } catch (\Throwable $e) {
                $productsCount = 0;
            }
        }
        if ($productsCount === 0 && isset($products)) {
            $productsCount = collect($products)->count();
        }

        // 3. ទាញ Customers / Users ដែលបាន Sign Up ទាំងអស់ពី Firebase ('customers' + 'users')
        $rawUsersList = [];
        if ($firebaseDb) {
            try {
                $mergedRaw = [];
                foreach (['customers', 'users'] as $node) {
                    $snap = $firebaseDb->getReference($node)->getValue();
                    if (is_array($snap)) {
                        foreach ($snap as $uKey => $u) {
                            if (!is_array($u)) {
                                continue;
                            }
                            $row = $u;
                            $row['id'] = (string) ($u['id'] ?? $uKey);
                            $mergedRaw[] = $row;
                        }
                    }
                }

                // Deduplicate តាម email (បើមាន email ដូចគ្នា យកទិន្នន័យចុងក្រោយ)
                $dedupedByEmail = [];
                foreach ($mergedRaw as $row) {
                    $emailKey = strtolower(trim((string) ($row['email'] ?? '')));
                    $key = $emailKey !== '' ? $emailKey : ('id_' . $row['id']);
                    $dedupedByEmail[$key] = $row;
                }

                $rawUsersList = array_reverse(array_values($dedupedByEmail));
            } catch (\Throwable $e) {
                $rawUsersList = [];
            }
        }

        $rawUsers = !empty($rawUsersList)
            ? collect($rawUsersList)
            : (isset($customers) ? collect($customers) : collect());

        $now = now();
        $sevenDaysAgo = $now->copy()->subDays(7);
        $thirtyDaysAgo = $now->copy()->subDays(30);

        $registeredCustomers = $rawUsers->values()->map(function ($u, $idx) use ($allOrdersCollection, $sevenDaysAgo, $thirtyDaysAgo) {
            $name = trim((string) (is_array($u) ? ($u['name'] ?? 'Customer') : ($u->name ?? 'Customer'))) ?: 'Customer';
            $email = trim((string) (is_array($u) ? ($u['email'] ?? '-') : ($u->email ?? '-'))) ?: '-';
            $phone = trim((string) (is_array($u) ? ($u['phone'] ?? '-') : ($u->phone ?? '-'))) ?: '-';
            $address = trim((string) (is_array($u) ? ($u['address'] ?? '-') : ($u->address ?? '-'))) ?: '-';
            $role = trim((string) (is_array($u) ? ($u['role'] ?? 'user') : ($u->role ?? 'user'))) ?: 'user';
            $rawId = (string) (is_array($u) ? ($u['id'] ?? ($idx + 1)) : ($u->id ?? ($idx + 1)));

            $rawCreated = is_array($u) ? ($u['created_at'] ?? null) : ($u->created_at ?? null);
            $rawUpdated = is_array($u) ? ($u['updated_at'] ?? null) : ($u->updated_at ?? null);

            try {
                $createdAtObj = $rawCreated ? Carbon::parse((string) $rawCreated) : null;
            } catch (\Throwable $e) {
                $createdAtObj = null;
            }

            try {
                $updatedAtObj = $rawUpdated ? Carbon::parse((string) $rawUpdated) : null;
            } catch (\Throwable $e) {
                $updatedAtObj = null;
            }

            $userOrders = $allOrdersCollection->filter(function ($o) use ($name, $email) {
                $oName = strtolower(trim((string) ($o['customer_name'] ?? '')));
                $uName = strtolower(trim((string) $name));
                $oEmail = strtolower(trim((string) ($o['customer_email'] ?? '')));
                $uEmail = strtolower(trim((string) $email));
                return ($uName !== '' && $oName === $uName)
                    || ($uEmail !== '' && $uEmail !== '-' && $oEmail !== '' && $oEmail === $uEmail);
            });

            $ordersList = $userOrders->map(function ($o) {
                return [
                    'order_code' => $o['order_code'],
                    'total'      => (float) $o['total'],
                    'status'     => $o['status'],
                    'items'      => $o['items_summary'],
                    'date'       => $o['date_label'],
                ];
            })->values()->all();

            $totalOrdersCount = count($ordersList);
            $totalSpent = round($userOrders->sum(fn ($o) => (float) $o['total']), 2);

            $recentOrder = $userOrders->first(function ($o) use ($sevenDaysAgo) {
                return !empty($o['created_at_obj']) && $o['created_at_obj']->gte($sevenDaysAgo);
            });

            $isActiveThisWeek = (bool) $recentOrder
                || ($updatedAtObj && $updatedAtObj->gte($sevenDaysAgo))
                || ($createdAtObj && $createdAtObj->gte($sevenDaysAgo));

            $isNewSignup = $createdAtObj ? $createdAtObj->gte($thirtyDaysAgo) : true;

            $parts = preg_split('/\s+/', $name);
            $initials = strtoupper(
                mb_substr($parts[0] ?? 'C', 0, 1) .
                (isset($parts[1]) ? mb_substr($parts[1], 0, 1) : mb_substr($parts[0] ?? 'U', 1, 1))
            );

            $shortId = strlen($rawId) > 6 ? strtoupper(substr($rawId, -6)) : str_pad($rawId, 3, '0', STR_PAD_LEFT);

            return [
                'id'           => $rawId,
                'code'         => '#CUS-' . $shortId,
                'name'         => $name,
                'email'        => $email,
                'phone'        => $phone,
                'address'      => $address,
                'role'         => $role,
                'initials'     => $initials ?: 'CU',
                'orders_count' => $totalOrdersCount,
                'total_spent'  => $totalSpent,
                'joined_date'  => $createdAtObj ? $createdAtObj->format('M d, Y') : 'Recently',
                'active_week'  => $isActiveThisWeek,
                'new_signup'   => $isNewSignup,
                'orders'       => $ordersList,
            ];
        })->values()->all();

        $totalCustomersCount = count($registeredCustomers);
        $activeThisWeekCount = collect($registeredCustomers)->where('active_week', true)->count();
        $newSignupsCount = collect($registeredCustomers)->where('new_signup', true)->count();
        $repeatBuyersCount = collect($registeredCustomers)->filter(fn ($c) => ($c['orders_count'] ?? 0) >= 2)->count();
        $repeatRate = $totalCustomersCount > 0
            ? number_format(($repeatBuyersCount / $totalCustomersCount) * 100, 1) . '%'
            : '0.0%';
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
                <button id="closeSidebarBtn" type="button" class="lg:hidden w-8 h-8 rounded-xl bg-white/10 hover:bg-white/20 text-white flex items-center justify-center transition" aria-label="Close menu">
                    <i class="fa-solid fa-xmark text-xs"></i>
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

                <a href="{{ route('admin.orders') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-2xl text-indigo-100 hover:bg-white/10 hover:text-white font-medium text-sm transition">
                    <div class="flex items-center gap-3">
                        <span class="w-7 h-7 rounded-xl bg-white/10 flex items-center justify-center text-xs"><i class="fa-solid fa-bag-shopping"></i></span>
                        <span>Orders</span>
                    </div>
                    <span class="bg-rose-500 text-white text-[11px] font-extrabold px-2.5 py-0.5 rounded-full shadow-sm">{{ $ordersCount }}</span>
                </a>

                <a href="{{ route('admin.customers') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-2xl bg-white text-indigo-950 font-bold text-sm shadow-md transition">
                    <div class="flex items-center gap-3">
                        <span class="w-7 h-7 rounded-xl bg-indigo-100 text-indigo-700 flex items-center justify-center text-xs"><i class="fa-solid fa-users"></i></span>
                        <span>Customers</span>
                    </div>
                    <span id="sidebarCustomersBadge" class="bg-indigo-600 text-white text-[11px] font-extrabold px-2.5 py-0.5 rounded-full shadow-sm">{{ $totalCustomersCount }}</span>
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
        <!-- Top Bar -->
        <header class="sticky top-0 z-30 bg-white/90 backdrop-blur-xl border-b border-slate-200/70 px-4 sm:px-8 py-3 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3 shrink-0">
                <button id="openSidebarBtn" type="button" class="lg:hidden w-10 h-10 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-700 flex items-center justify-center transition" aria-label="Open menu">
                    <i class="fa-solid fa-bars text-sm"></i>
                </button>
                <div>
                    <h1 class="text-base sm:text-lg font-extrabold text-slate-900 tracking-tight leading-tight">Customers Management</h1>
                    <p class="text-[11px] text-slate-500 hidden sm:block">Directory, loyalty insights & order history (Firebase)</p>
                </div>
            </div>

            <div class="flex-1 max-w-md hidden md:block">
                <div class="relative">
                    <i class="fa-solid fa-magnifying-glass text-slate-400 text-xs absolute left-4 top-1/2 -translate-y-1/2"></i>
                    <input id="topCustomerSearch" type="text" placeholder="Search customers by name, email, or ID..."
                           class="w-full bg-slate-100/80 focus:bg-white border border-transparent focus:border-indigo-300 rounded-full pl-10 pr-4 py-2 text-xs text-slate-800 placeholder-slate-400 outline-none transition">
                </div>
            </div>

            <div class="flex items-center gap-3 shrink-0">
                <a href="{{ route('admin.products.create') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-[#4F46E5] hover:bg-[#4338CA] text-white text-xs font-extrabold shadow-sm shadow-indigo-500/25 transition">
                    <i class="fa-solid fa-plus text-[11px]"></i>
                    <span>Add Product</span>
                </a>

                <button type="button" class="w-9 h-9 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center transition relative" aria-label="Notifications">
                    <i class="fa-regular fa-bell text-sm"></i>
                </button>

                <div class="hidden sm:flex items-center gap-2.5 pl-1">
                    <img src="{{ $adminAvatar }}" alt="{{ $adminGreetingName }}" class="w-9 h-9 rounded-full object-cover ring-2 ring-indigo-100">
                    <div class="leading-tight">
                        <p class="text-xs font-extrabold text-slate-900">{{ $adminGreetingName }}</p>
                        <p class="text-[10px] text-slate-400 font-medium">Store Administrator</p>
                    </div>
                </div>
            </div>
        </header>

        <main class="p-4 sm:p-7 space-y-5 max-w-[1440px] w-full mx-auto pb-12">
            <!-- Hero Banner Card -->
            <section class="relative rounded-3xl bg-gradient-to-r from-[#1E1B4B] via-[#2E2A72] to-[#3B3596] px-6 sm:px-8 py-6 sm:py-7 overflow-hidden shadow-card">
                <div class="relative z-10 max-w-xl space-y-4">
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-amber-400 tracking-tight">Customer Directory & Insights</h2>
                    <div class="flex flex-wrap items-center gap-3">
                        <button id="exportCsvBtn" type="button" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-amber-400 hover:bg-amber-300 text-slate-950 text-xs font-extrabold shadow-sm transition">
                            <i class="fa-solid fa-file-arrow-down text-xs"></i>
                            <span>Export Customer CSV</span>
                        </button>
                        <a href="{{ route('admin.orders') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/15 border border-white/15 text-white text-xs font-bold transition">
                            <i class="fa-regular fa-clipboard text-xs"></i>
                            <span>View All Orders</span>
                        </a>
                    </div>
                </div>
            </section>

            <!-- 4 KPI Stat Cards -->
            <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
                <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-card flex flex-col justify-between gap-4">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-extrabold uppercase tracking-wider text-slate-500">Total Customers</span>
                        <span class="w-9 h-9 rounded-xl bg-indigo-50 text-[#4F46E5] flex items-center justify-center text-sm">
                            <i class="fa-solid fa-user-group"></i>
                        </span>
                    </div>
                    <div class="flex items-center gap-2.5">
                        <span id="statTotalCustomers" class="text-2xl font-extrabold text-slate-900">{{ number_format($totalCustomersCount) }}</span>
                        <span class="bg-emerald-50 text-emerald-700 text-[10px] font-extrabold px-2 py-0.5 rounded-full">↗ Registered</span>
                    </div>
                    <p class="text-[11px] text-slate-400 font-medium">Registered accounts in Firebase</p>
                </div>

                <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-card flex flex-col justify-between gap-4">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-extrabold uppercase tracking-wider text-slate-500">Active This Week</span>
                        <span class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-sm">
                            <i class="fa-solid fa-user-check"></i>
                        </span>
                    </div>
                    <div class="flex items-center gap-2.5">
                        <span id="statActiveWeek" class="text-2xl font-extrabold text-slate-900">{{ number_format($activeThisWeekCount) }}</span>
                        <span class="bg-emerald-50 text-emerald-700 text-[10px] font-extrabold px-2 py-0.5 rounded-full">↗ 7 Days</span>
                    </div>
                    <p class="text-[11px] text-slate-400 font-medium">Joined or placed orders this week</p>
                </div>

                <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-card flex flex-col justify-between gap-4">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-extrabold uppercase tracking-wider text-slate-500">Repeat Rate</span>
                        <span class="w-9 h-9 rounded-xl bg-amber-50 text-amber-500 flex items-center justify-center text-sm">
                            <i class="fa-solid fa-repeat"></i>
                        </span>
                    </div>
                    <div class="flex items-center gap-2.5">
                        <span id="statRepeatRate" class="text-2xl font-extrabold text-slate-900">{{ $repeatRate }}</span>
                        <span class="bg-emerald-50 text-emerald-700 text-[10px] font-extrabold px-2 py-0.5 rounded-full">{{ $repeatBuyersCount }} buyers</span>
                    </div>
                    <p class="text-[11px] text-slate-400 font-medium">Customers with 2+ orders</p>
                </div>

                <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-card flex flex-col justify-between gap-4">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-extrabold uppercase tracking-wider text-slate-500">New Signups</span>
                        <span class="w-9 h-9 rounded-xl bg-rose-50 text-rose-500 flex items-center justify-center text-sm">
                            <i class="fa-solid fa-user-plus"></i>
                        </span>
                    </div>
                    <div class="flex items-center gap-2.5">
                        <span id="statNewSignups" class="text-2xl font-extrabold text-slate-900">{{ number_format($newSignupsCount) }}</span>
                        <span class="bg-indigo-50 text-indigo-700 text-[10px] font-bold px-2.5 py-0.5 rounded-full">✓ Accounts</span>
                    </div>
                    <p class="text-[11px] text-slate-400 font-medium">Joined in the last 30 days</p>
                </div>
            </section>

            <!-- Registered Customers Table Card -->
            <section class="bg-white rounded-2xl border border-slate-100 shadow-card overflow-hidden">
                <div class="px-6 py-5 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h3 class="text-base font-extrabold text-slate-900">Registered Customers</h3>
                        <p class="text-xs text-slate-400 mt-0.5">All registered customer accounts and their order history.</p>
                    </div>
                    <span id="membersPill" class="bg-indigo-50 text-[#4F46E5] text-xs font-extrabold px-3.5 py-1.5 rounded-full">
                        {{ number_format($totalCustomersCount) }} Members
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-slate-100 text-[11px] font-extrabold uppercase tracking-wider text-slate-400">
                                <th class="py-3.5 px-6">Customer Name</th>
                                <th class="py-3.5 px-6">Email Address</th>
                                <th class="py-3.5 px-6">Total Orders</th>
                                <th class="py-3.5 px-6">Joined Date</th>
                                <th class="py-3.5 px-6 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="customersTableBody" class="divide-y divide-slate-100 text-xs text-slate-700">
                            @forelse($registeredCustomers as $idx => $c)
                                @php
                                    $avatarClasses = [
                                        'bg-indigo-100 text-indigo-700',
                                        'bg-rose-100 text-rose-600',
                                        'bg-amber-100 text-amber-700',
                                        'bg-emerald-100 text-emerald-700',
                                        'bg-sky-100 text-sky-700',
                                    ];
                                    $avClass = $avatarClasses[$idx % count($avatarClasses)];
                                    $badgeClass = ($c['orders_count'] ?? 0) > 0
                                        ? 'bg-emerald-50 text-emerald-700 border-emerald-200/80'
                                        : 'bg-amber-50 text-amber-700 border-amber-200/80';
                                @endphp
                                <tr class="hover:bg-slate-50/70 transition">
                                    <td class="py-4 px-6 whitespace-nowrap">
                                        <div class="flex items-center gap-3">
                                            <div class="w-9 h-9 rounded-full {{ $avClass }} font-extrabold text-xs flex items-center justify-center shrink-0">
                                                {{ $c['initials'] }}
                                            </div>
                                            <div>
                                                <p class="font-extrabold text-slate-900 text-xs">{{ $c['name'] }}</p>
                                                <p class="text-[11px] text-slate-400 font-medium mt-0.5">ID: {{ $c['code'] }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-4 px-6 whitespace-nowrap text-slate-600 font-medium">{{ $c['email'] }}</td>
                                    <td class="py-4 px-6 whitespace-nowrap">
                                        <span class="inline-flex items-center {{ $badgeClass }} border font-extrabold text-[11px] px-3 py-1 rounded-full">
                                            {{ $c['orders_count'] }} {{ $c['orders_count'] === 1 ? 'Order' : 'Orders' }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-6 whitespace-nowrap text-slate-600 font-medium">{{ $c['joined_date'] }}</td>
                                    <td class="py-4 px-6 whitespace-nowrap text-right">
                                        <button type="button" data-idx="{{ $idx }}" class="view-customer-btn px-3.5 py-1.5 rounded-lg bg-slate-100 hover:bg-indigo-50 hover:text-[#4F46E5] text-slate-700 font-bold text-xs transition">
                                            View
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-12 px-6 text-center text-slate-400">
                                        No registered customer accounts found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="px-6 py-4 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3 text-xs text-slate-500 font-medium">
                    <span id="customersResultSummary">Showing {{ min(5, $totalCustomersCount) }} of {{ $totalCustomersCount }} results</span>
                    <div id="customersPagination" class="flex items-center gap-1.5"></div>
                </div>
            </section>
        </main>
    </div>

    <!-- Customer Detail Modal -->
    <div id="customerDetailModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4">
        <div id="customerDetailBackdrop" class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs"></div>
        <div class="relative bg-white rounded-3xl max-w-lg w-full p-6 shadow-2xl z-10 space-y-4 border border-slate-100 max-h-[88vh] overflow-y-auto">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <div>
                    <h3 id="modalCustomerName" class="font-extrabold text-base text-slate-900">Customer Name</h3>
                    <p id="modalCustomerCode" class="text-[11px] font-bold text-[#4F46E5]">ID: #CUS-001</p>
                </div>
                <button id="closeCustomerDetailBtn" type="button" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 flex items-center justify-center text-slate-600">
                    <i class="fa-solid fa-xmark text-xs"></i>
                </button>
            </div>
            <div id="modalCustomerBody" class="space-y-3 text-xs text-slate-700"></div>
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

        const REGISTERED_CUSTOMERS = @json($registeredCustomers);
        const PAGE_SIZE = 5;
        let currentPage = 1;
        let searchQuery = '';

        const AVATAR_STYLES = [
            'bg-indigo-100 text-indigo-700',
            'bg-rose-100 text-rose-600',
            'bg-amber-100 text-amber-700',
            'bg-emerald-100 text-emerald-700',
            'bg-sky-100 text-sky-700',
        ];

        function getFilteredCustomers() {
            const list = Array.isArray(REGISTERED_CUSTOMERS) ? REGISTERED_CUSTOMERS : [];
            const q = searchQuery.trim().toLowerCase();
            if (!q) return list;

            return list.filter((c) =>
                String(c.name || '').toLowerCase().includes(q) ||
                String(c.email || '').toLowerCase().includes(q) ||
                String(c.code || '').toLowerCase().includes(q) ||
                String(c.id || '').toLowerCase().includes(q)
            );
        }

        function renderPagination(totalPages) {
            const pagEl = document.getElementById('customersPagination');
            if (!pagEl) return;

            if (totalPages <= 1) {
                pagEl.innerHTML = '';
                return;
            }

            let html = `
                <button type="button" data-page="${Math.max(1, currentPage - 1)}"
                    class="cust-page-btn px-3 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-600 font-semibold text-xs ${currentPage === 1 ? 'opacity-40 pointer-events-none' : ''}">
                    Previous
                </button>
            `;

            for (let p = 1; p <= totalPages; p++) {
                const active = p === currentPage;
                html += `
                    <button type="button" data-page="${p}"
                        class="cust-page-btn w-7 h-7 rounded-lg text-xs font-extrabold transition ${active ? 'bg-[#4F46E5] text-white shadow-xs' : 'bg-white hover:bg-slate-50 text-slate-600 border border-slate-200'}">
                        ${p}
                    </button>
                `;
            }

            html += `
                <button type="button" data-page="${Math.min(totalPages, currentPage + 1)}"
                    class="cust-page-btn px-3 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-600 font-semibold text-xs ${currentPage === totalPages ? 'opacity-40 pointer-events-none' : ''}">
                    Next
                </button>
            `;

            pagEl.innerHTML = html;
            pagEl.querySelectorAll('.cust-page-btn').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const target = Number(btn.getAttribute('data-page'));
                    if (target && target !== currentPage) {
                        currentPage = target;
                        renderCustomersTable();
                    }
                });
            });
        }

        function renderCustomersTable() {
            const tbody = document.getElementById('customersTableBody');
            const summary = document.getElementById('customersResultSummary');
            if (!tbody) return;

            const filtered = getFilteredCustomers();
            const totalPages = Math.max(1, Math.ceil(filtered.length / PAGE_SIZE));
            if (currentPage > totalPages) currentPage = 1;

            const startIdx = (currentPage - 1) * PAGE_SIZE;
            const pageItems = filtered.slice(startIdx, startIdx + PAGE_SIZE);

            if (summary) {
                const fromNum = filtered.length === 0 ? 0 : startIdx + 1;
                const toNum = Math.min(filtered.length, startIdx + pageItems.length);
                summary.textContent = `Showing ${fromNum} to ${toNum} of ${filtered.length} results`;
            }

            renderPagination(totalPages);

            if (!pageItems.length) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="5" class="py-12 px-6 text-center text-slate-400">
                            No registered customer accounts found.
                        </td>
                    </tr>
                `;
                return;
            }

            tbody.innerHTML = pageItems.map((c, idx) => {
                const avatarStyle = AVATAR_STYLES[(startIdx + idx) % AVATAR_STYLES.length];
                const ordersBadgeClass = c.orders_count > 0
                    ? 'bg-emerald-50 text-emerald-700 border-emerald-200/80'
                    : 'bg-amber-50 text-amber-700 border-amber-200/80';

                return `
                    <tr class="hover:bg-slate-50/70 transition">
                        <td class="py-4 px-6 whitespace-nowrap">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-full ${avatarStyle} font-extrabold text-xs flex items-center justify-center shrink-0">
                                    ${c.initials}
                                </div>
                                <div>
                                    <p class="font-extrabold text-slate-900 text-xs">${c.name}</p>
                                    <p class="text-[11px] text-slate-400 font-medium mt-0.5">ID: ${c.code}</p>
                                </div>
                            </div>
                        </td>
                        <td class="py-4 px-6 whitespace-nowrap text-slate-600 font-medium">
                            ${c.email}
                        </td>
                        <td class="py-4 px-6 whitespace-nowrap">
                            <span class="inline-flex items-center ${ordersBadgeClass} border font-extrabold text-[11px] px-3 py-1 rounded-full">
                                ${c.orders_count} ${c.orders_count === 1 ? 'Order' : 'Orders'}
                            </span>
                        </td>
                        <td class="py-4 px-6 whitespace-nowrap text-slate-600 font-medium">
                            ${c.joined_date}
                        </td>
                        <td class="py-4 px-6 whitespace-nowrap text-right">
                            <button type="button" data-idx="${startIdx + idx}" class="view-customer-btn px-3.5 py-1.5 rounded-lg bg-slate-100 hover:bg-indigo-50 hover:text-[#4F46E5] text-slate-700 font-bold text-xs transition">
                                View
                            </button>
                        </td>
                    </tr>
                `;
            }).join('');

            tbody.querySelectorAll('.view-customer-btn').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const i = Number(btn.getAttribute('data-idx'));
                    const cust = filtered[i];
                    if (!cust) return;

                    document.getElementById('modalCustomerName').textContent = cust.name;
                    document.getElementById('modalCustomerCode').textContent = `ID: ${cust.code} • Joined ${cust.joined_date}`;

                    const ordersHtml = Array.isArray(cust.orders) && cust.orders.length > 0
                        ? cust.orders.map((ord) => `
                            <div class="bg-slate-50 border border-slate-200/80 rounded-2xl p-3 flex items-center justify-between gap-2">
                                <div>
                                    <p class="font-extrabold text-[#4F46E5] text-xs">${ord.order_code}</p>
                                    <p class="text-[11px] text-slate-700 font-semibold mt-0.5">${ord.items}</p>
                                    <p class="text-[10px] text-slate-400">${ord.date} • ${ord.status}</p>
                                </div>
                                <span class="font-extrabold text-slate-900 text-xs shrink-0">$${Number(ord.total).toFixed(2)}</span>
                            </div>
                        `).join('')
                        : `<p class="text-xs text-slate-400 bg-slate-50 rounded-2xl p-4 text-center">No orders placed yet.</p>`;

                    document.getElementById('modalCustomerBody').innerHTML = `
                        <div class="space-y-1.5 pb-2 border-b border-slate-100">
                            <p><span class="text-slate-400 font-semibold">Email:</span> <strong class="text-slate-900">${cust.email}</strong></p>
                            <p><span class="text-slate-400 font-semibold">Phone:</span> <strong class="text-slate-900">${cust.phone}</strong></p>
                            <p><span class="text-slate-400 font-semibold">Address:</span> <strong class="text-slate-900">${cust.address}</strong></p>
                            <p><span class="text-slate-400 font-semibold">Total Spent:</span> <strong class="text-emerald-600 text-sm">$${Number(cust.total_spent).toFixed(2)}</strong> (${cust.orders_count} order(s))</p>
                        </div>
                        <div class="space-y-2">
                            <p class="text-[11px] font-extrabold text-slate-500 uppercase tracking-wider">Order History (${cust.orders_count})</p>
                            ${ordersHtml}
                        </div>
                    `;

                    const modal = document.getElementById('customerDetailModal');
                    modal?.classList.remove('hidden');
                    modal?.classList.add('flex');
                });
            });
        }

        document.getElementById('topCustomerSearch')?.addEventListener('input', (e) => {
            searchQuery = e.target.value || '';
            currentPage = 1;
            renderCustomersTable();
        });

        document.getElementById('exportCsvBtn')?.addEventListener('click', () => {
            const list = getFilteredCustomers();
            const headers = ['ID', 'Customer Name', 'Email Address', 'Total Orders', 'Total Spent ($)', 'Joined Date'];
            const rows = list.map((c) => [
                c.code,
                `"${String(c.name || '').replace(/"/g, '""')}"`,
                `"${String(c.email || '').replace(/"/g, '""')}"`,
                c.orders_count,
                Number(c.total_spent || 0).toFixed(2),
                `"${String(c.joined_date || '').replace(/"/g, '""')}"`,
            ].join(','));
            const csv = [headers.join(','), ...rows].join('\n');
            const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = 'registered-customers.csv';
            a.click();
            URL.revokeObjectURL(url);
        });

        document.getElementById('closeCustomerDetailBtn')?.addEventListener('click', () => {
            const modal = document.getElementById('customerDetailModal');
            modal?.classList.add('hidden');
            modal?.classList.remove('flex');
        });

        document.getElementById('customerDetailBackdrop')?.addEventListener('click', () => {
            const modal = document.getElementById('customerDetailModal');
            modal?.classList.add('hidden');
            modal?.classList.remove('flex');
        });

        renderCustomersTable();
    </script>
</body>
</html>
