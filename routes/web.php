<?php

use App\Http\Controllers\ShopController;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Kreait\Firebase\Contract\Database;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Helper ពិនិត្យស្ថានភាព Login តាម Session (មិនបង្ខំ SQL Auth guard)
$isUserSessionLoggedIn = function (): bool {
    return session()->has('user_id')
        || session()->has('user_email')
        || session()->has('user_name')
        || (bool) session('admin_logged_in');
};

// Helper ទាញ User ពី Session / Firebase (ឬ SQL បើមាន)
$resolveCurrentUser = function (Database $database) {
    $email = strtolower(trim((string) session('user_email', '')));
    $userId = session('user_id');

    if ($email !== '') {
        try {
            if (Schema::hasTable('users')) {
                $sqlUser = User::where('email', $email)->first();
                if ($sqlUser) {
                    return $sqlUser;
                }
            }
        } catch (\Throwable $e) {
            // មិនប្រើ SQL ពេលគ្មាន database
        }

        foreach (['customers', 'users'] as $node) {
            try {
                $rows = $database->getReference($node)->getValue();
                if (is_array($rows)) {
                    foreach ($rows as $key => $row) {
                        if (!is_array($row)) {
                            continue;
                        }
                        $rowEmail = strtolower(trim((string) ($row['email'] ?? '')));
                        $rowId = (string) ($row['id'] ?? $key);
                        if ($rowEmail === $email || ($userId !== null && $rowId === (string) $userId)) {
                            $row['id'] = $row['id'] ?? $key;
                            return (object) $row;
                        }
                    }
                }
            } catch (\Throwable $e) {
                Log::warning("Firebase {$node} lookup error: " . $e->getMessage());
            }
        }
    }

    if (session()->has('user_name')) {
        return (object) [
            'id'     => $userId ?? 'session-user',
            'name'   => (string) session('user_name'),
            'email'  => $email,
            'role'   => (string) session('user_role', 'user'),
            'avatar' => session('user_avatar'),
        ];
    }

    return null;
};

// Test Firebase Realtime Database Connection (/test-firebase)
Route::get('/test-firebase', function (Database $database) {
    $database->getReference('test_connection')->set([
        'status'  => 'connected',
        'project' => 'summer-api',
        'time'    => now()->toDateTimeString(),
    ]);

    $data = $database->getReference('test_connection')->getValue();

    return response()->json([
        'success'       => true,
        'firebase_data' => $data,
    ]);
});

// Helper normalize image URL
$normalizeProductImage = function (?string $rawImage): string {
    $img = trim((string) ($rawImage ?? ''));
    if ($img === '') {
        return 'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?w=400';
    }
    if (
        !str_starts_with($img, 'http://') &&
        !str_starts_with($img, 'https://') &&
        !str_starts_with($img, 'data:image') &&
        !str_starts_with($img, '/storage')
    ) {
        return asset('storage/' . ltrim($img, '/'));
    }
    return $img;
};

// Helper ទាញផលិតផលពី Firebase Realtime Database សម្រាប់បង្ហាញលើ Shop / Home / Admin
$getFirebaseProductsList = function (Database $database) use ($normalizeProductImage): array {
    $rawProducts = $database->getReference('products')->getValue() ?? [];
    if (!is_array($rawProducts)) {
        $rawProducts = [];
    }

    $items = [];
    foreach ($rawProducts as $key => $p) {
        if (!is_array($p)) {
            continue;
        }

        $stock = max(0, (int) ($p['stock'] ?? 0));
        $rawStatus = strtolower((string) ($p['status'] ?? 'active'));
        $isOutOfStock = $stock <= 0 || $rawStatus === 'out_of_stock';
        $status = $isOutOfStock ? 'out_of_stock' : 'active';

        $price = is_numeric($p['price'] ?? null) ? (float) $p['price'] : 0.0;
        $oldPriceRaw = $p['old_price'] ?? null;
        $oldPrice = (is_numeric($oldPriceRaw) && (float) $oldPriceRaw > $price)
            ? (float) $oldPriceRaw
            : null;

        $badge = $isOutOfStock
            ? 'OUT OF STOCK'
            : (!empty($p['badge']) ? (string) $p['badge'] : 'IN STOCK');

        $id = $p['id'] ?? $key;

        $items[] = [
            'id'             => $id,
            'firebase_key'   => (string) $key,
            'name'           => (string) ($p['name'] ?? 'Product'),
            'category'       => strtolower((string) ($p['category'] ?? 'fashion')),
            'price'          => $price,
            'old_price'      => $oldPrice,
            'stock'          => $stock,
            'status'         => $status,
            'display_target' => (string) ($p['display_target'] ?? 'all_products'),
            'image'          => $normalizeProductImage($p['image'] ?? null),
            'badge'          => $badge,
            'description'    => (string) ($p['description'] ?? ''),
            'created_at'     => (string) ($p['created_at'] ?? ''),
        ];
    }

    return array_reverse($items);
};

$getFirebaseShopProducts = function (Database $database) use ($getFirebaseProductsList): array {
    $products = collect($getFirebaseProductsList($database));

    $newArrivals = $products->filter(function ($item) {
        return in_array($item['display_target'], ['new_arrivals', 'both'], true);
    })->values()->all();

    $allProducts = $products->filter(function ($item) {
        return in_array($item['display_target'], ['all_products', 'both'], true);
    })->values()->all();

    return [
        'products'    => $products->values()->all(),
        'newArrivals' => $newArrivals,
        'allProducts' => $allProducts,
    ];
};

// Helper ទាញ Orders ពី Firebase Realtime Database
$getFirebaseOrdersList = function (Database $database): array {
    $rawOrders = $database->getReference('orders')->getValue() ?? [];
    if (!is_array($rawOrders)) {
        $rawOrders = [];
    }

    $items = [];
    foreach ($rawOrders as $key => $o) {
        if (!is_array($o)) {
            continue;
        }

        $itemsCount = max(1, (int) ($o['items_count'] ?? 1));
        $items[] = [
            'id'               => $o['id'] ?? $key,
            'firebase_key'     => (string) $key,
            'order_code'       => (string) ($o['order_code'] ?? ('#ORD' . $key)),
            'user_id'          => $o['user_id'] ?? null,
            'customer_name'    => (string) ($o['customer_name'] ?? 'Customer'),
            'customer_email'   => (string) ($o['customer_email'] ?? ''),
            'customer_phone'   => (string) ($o['customer_phone'] ?? '-'),
            'customer_address' => (string) ($o['customer_address'] ?? '-'),
            'items_summary'    => !empty($o['items_summary']) ? (string) $o['items_summary'] : ($itemsCount . ' item(s)'),
            'items_count'      => $itemsCount,
            'total'            => is_numeric($o['total'] ?? null) ? (float) $o['total'] : 0.0,
            'status'           => (string) ($o['status'] ?? 'Processing'),
            'created_at'       => (string) ($o['created_at'] ?? now()->toDateTimeString()),
        ];
    }

    return array_reverse($items);
};

// Helper ទាញ Customers / Users ពី Firebase Realtime Database
$getFirebaseCustomersList = function (Database $database): array {
    $fbCustomers = $database->getReference('customers')->getValue();
    $fbUsers = $database->getReference('users')->getValue();

    $source = (is_array($fbCustomers) && !empty($fbCustomers))
        ? $fbCustomers
        : (is_array($fbUsers) ? $fbUsers : []);

    $items = [];
    foreach ($source as $key => $u) {
        if (!is_array($u)) {
            continue;
        }
        $items[] = [
            'id'         => $u['id'] ?? $key,
            'name'       => (string) ($u['name'] ?? 'Customer'),
            'email'      => (string) ($u['email'] ?? '-'),
            'phone'      => (string) ($u['phone'] ?? '-'),
            'address'    => (string) ($u['address'] ?? '-'),
            'role'       => (string) ($u['role'] ?? 'user'),
            'created_at' => (string) ($u['created_at'] ?? now()->toDateTimeString()),
            'updated_at' => (string) ($u['updated_at'] ?? ($u['created_at'] ?? now()->toDateTimeString())),
        ];
    }

    return array_reverse($items);
};

// Helper function សម្រាប់ផ្ទៀងផ្ទាត់ Admin Login
$handleAdminLogin = function (string $email, string $password, Database $database): bool {
    $email = strtolower(trim($email));

    if ($email === 'admin@gmail.com' && ($password === '123456789' || $password === '12345678')) {
        session([
            'admin_logged_in' => true,
            'user_role'       => 'admin',
            'user_email'      => $email,
            'user_name'       => 'Admin',
        ]);

        return true;
    }

    foreach (['customers', 'users'] as $node) {
        try {
            $rows = $database->getReference($node)->getValue();
            if (is_array($rows)) {
                foreach ($rows as $key => $u) {
                    if (!is_array($u)) {
                        continue;
                    }
                    $uEmail = strtolower(trim((string) ($u['email'] ?? '')));
                    $uHash = (string) ($u['password'] ?? '');
                    $isAdmin = $uEmail === 'admin@gmail.com' || (($u['role'] ?? null) === 'admin');
                    if ($uEmail === $email && $uHash !== '' && Hash::check($password, $uHash) && $isAdmin) {
                        session([
                            'admin_logged_in' => true,
                            'user_role'       => 'admin',
                            'user_id'         => $u['id'] ?? $key,
                            'user_email'      => $uEmail,
                            'user_name'       => (string) ($u['name'] ?? 'Admin'),
                            'user_avatar'     => $u['avatar'] ?? null,
                        ]);

                        return true;
                    }
                }
            }
        } catch (\Throwable $e) {
            Log::warning("Admin Firebase {$node} lookup error: " . $e->getMessage());
        }
    }

    try {
        if (Schema::hasTable('users')) {
            $user = User::where('email', $email)->first();
            if ($user && Hash::check($password, $user->password) && (
                $email === 'admin@gmail.com' ||
                ($user->role ?? null) === 'admin' ||
                !empty($user->is_admin)
            )) {
                session([
                    'admin_logged_in' => true,
                    'user_role'       => 'admin',
                    'user_id'         => $user->id,
                    'user_email'      => $user->email,
                    'user_name'       => $user->name,
                    'user_avatar'     => $user->avatar ? asset('storage/' . $user->avatar) : null,
                ]);

                return true;
            }
        }
    } catch (\Throwable $e) {
        // មិនប្រើ SQL ពេលគ្មាន database
    }

    return false;
};

// ==========================================
// 1. Frontend Public Routes
// ==========================================
Route::get('/', function (Database $database) use ($getFirebaseShopProducts) {
    $data = $getFirebaseShopProducts($database);

    return view('welcome', [
        'apiProducts' => $data['products'],
        'newArrivals' => $data['newArrivals'],
        'allProducts' => $data['allProducts'],
        'products'    => $data['products'],
    ]);
})->name('home');

Route::get('/shop', [ShopController::class, 'index'])->name('shop');

Route::get('/summer-drop', function () {
    return view('summer-drop');
})->name('summer.drop');

Route::get('/collections', function () {
    return view('collections');
})->name('collections');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

Route::get('/about', function () {
    return view('about');
})->name('about');

// ==========================================
// 2. Authentication Routes
// ==========================================
Route::get('/login', function () {
    return view('login');
})->name('login');

Route::post('/login', function (Request $request, Database $database) use ($handleAdminLogin) {
    $credentials = $request->validate([
        'email'    => ['required', 'email'],
        'password' => ['required', 'string'],
    ]);

    $email = strtolower(trim($credentials['email']));
    $password = $credentials['password'];

    if ($handleAdminLogin($email, $password, $database)) {
        return redirect()->route('admin.dashboard');
    }

    // ពិនិត្យក្នុង Firebase node 'customers' / 'users'
    $fbUsers = $database->getReference('customers')->getValue();
    if (!is_array($fbUsers) || empty($fbUsers)) {
        $fbUsers = $database->getReference('users')->getValue() ?? [];
    }

    if (is_array($fbUsers)) {
        foreach ($fbUsers as $key => $u) {
            if (!is_array($u)) {
                continue;
            }
            $uEmail = strtolower(trim((string) ($u['email'] ?? '')));
            $uHash = (string) ($u['password'] ?? '');
            if ($uEmail === $email && $uHash !== '' && Hash::check($password, $uHash)) {
                $userId = $u['id'] ?? $key;
                $userName = (string) ($u['name'] ?? 'Customer');
                $role = (string) ($u['role'] ?? 'user');

                session([
                    'admin_logged_in' => $role === 'admin',
                    'user_role'       => $role,
                    'user_id'         => $userId,
                    'user_email'      => $uEmail,
                    'user_name'       => $userName,
                    'user_avatar'     => $u['avatar'] ?? null,
                ]);

                return redirect()->route('home')->with('success', 'Welcome back, ' . $userName . '!');
            }
        }
    }

    try {
        if (Schema::hasTable('users')) {
            $user = User::where('email', $email)->first();
            if ($user && Hash::check($password, $user->password)) {
                session([
                    'admin_logged_in' => false,
                    'user_role'       => 'user',
                    'user_id'         => $user->id,
                    'user_email'      => $user->email,
                    'user_name'       => $user->name,
                    'user_avatar'     => $user->avatar ? asset('storage/' . $user->avatar) : null,
                ]);

                return redirect()->route('home')->with('success', 'Welcome back, ' . $user->name . '!');
            }
        }
    } catch (\Throwable $e) {
        // មិនប្រើ SQL ពេលគ្មាន database
    }

    return back()->withErrors([
        'email' => 'Invalid email or password.',
    ])->withInput($request->only('email'));
})->name('login.submit');

Route::post('/admin/login-process', function (Request $request, Database $database) use ($handleAdminLogin) {
    $credentials = $request->validate([
        'email'    => ['required', 'email'],
        'password' => ['required', 'string'],
    ]);

    if ($handleAdminLogin($credentials['email'], $credentials['password'], $database)) {
        return redirect()->route('admin.dashboard');
    }

    return back()->withErrors([
        'email' => 'Invalid admin email or password.',
    ])->withInput($request->only('email'));
})->name('admin.login.submit');

Route::get('/signup', function () {
    return view('signup');
})->name('signup');

Route::post('/signup', function (Request $request, Database $database) {
    $validated = $request->validate([
        'name'     => ['required', 'string', 'max:255'],
        'email'    => ['required', 'email', 'max:255'],
        'password' => ['required', 'string', 'min:6'],
    ]);

    $cleanName = trim($validated['name']);
    $cleanEmail = strtolower(trim($validated['email']));
    $assignedRole = $cleanEmail === 'admin@gmail.com' ? 'admin' : 'user';
    $hashedPassword = Hash::make($validated['password']);

    // ពិនិត្យ email ជាន់គ្នាក្នុង Firebase customers / users
    foreach (['customers', 'users'] as $node) {
        $existingFb = $database->getReference($node)->getValue() ?? [];
        if (is_array($existingFb)) {
            foreach ($existingFb as $u) {
                if (is_array($u) && strtolower(trim((string) ($u['email'] ?? ''))) === $cleanEmail) {
                    return back()->withErrors([
                        'email' => 'The email has already been taken.',
                    ])->withInput($request->except('password'));
                }
            }
        }
    }

    $customerRef = $database->getReference('customers')->push();
    $customerId = $customerRef->getKey();
    $nowStr = now()->toDateTimeString();

    $customerPayload = [
        'id'         => $customerId,
        'name'       => $cleanName,
        'email'      => $cleanEmail,
        'password'   => $hashedPassword,
        'role'       => $assignedRole,
        'created_at' => $nowStr,
        'updated_at' => $nowStr,
    ];

    $customerRef->set($customerPayload);
    $database->getReference("users/{$customerId}")->set($customerPayload);

    session([
        'admin_logged_in' => $assignedRole === 'admin',
        'user_role'       => $assignedRole,
        'user_id'         => $customerId,
        'user_email'      => $cleanEmail,
        'user_name'       => $cleanName,
        'user_avatar'     => null,
    ]);

    if ($assignedRole === 'admin') {
        return redirect()->route('admin.dashboard')->with('success', 'Welcome back, ' . $cleanName . '!');
    }

    return redirect()->route('home')->with('success', 'Welcome, ' . $cleanName . '!');
})->name('signup.store');

Route::post('/logout', function (Request $request) {
    $request->session()->forget(['admin_logged_in', 'user_role', 'user_id', 'user_email', 'user_name', 'user_avatar']);
    $request->session()->regenerateToken();

    return redirect()->route('home');
})->name('logout');

// ==========================================
// 2B. User My Account & Checkout Routes
// ==========================================
Route::get('/account', function (Database $database) use ($isUserSessionLoggedIn, $resolveCurrentUser) {
    if (!$isUserSessionLoggedIn()) {
        return redirect()->route('signup')->with('error', 'សូម Sign Up ឬ Sign In ជាមុនសិន!');
    }

    $user = $resolveCurrentUser($database);

    return view('account', [
        'user' => $user,
    ]);
})->name('account');

Route::post('/account/update', function (Request $request, Database $database) use ($isUserSessionLoggedIn) {
    if (!$isUserSessionLoggedIn()) {
        return redirect()->route('signup')->with('error', 'សូម Sign Up ឬ Sign In ជាមុនសិន!');
    }

    $currentEmail = strtolower(trim((string) session('user_email', '')));
    $validated = $request->validate([
        'name'     => ['required', 'string', 'max:255'],
        'email'    => ['required', 'email', 'max:255'],
        'password' => ['nullable', 'string', 'min:6', 'confirmed'],
        'avatar'   => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
    ]);

    $newName = trim($validated['name']);
    $newEmail = strtolower(trim($validated['email']));
    $avatarUrl = session('user_avatar');

    if ($request->hasFile('avatar')) {
        $path = $request->file('avatar')->store('avatars', 'public');
        $avatarUrl = asset('storage/' . $path);
    }

    foreach (['customers', 'users'] as $node) {
        $fbRows = $database->getReference($node)->getValue() ?? [];
        if (is_array($fbRows)) {
            foreach ($fbRows as $key => $u) {
                if (!is_array($u)) {
                    continue;
                }
                $uEmail = strtolower(trim((string) ($u['email'] ?? '')));
                if ($uEmail === $currentEmail || $uEmail === $newEmail) {
                    $updateData = [
                        'name'       => $newName,
                        'email'      => $newEmail,
                        'updated_at' => now()->toDateTimeString(),
                    ];
                    if (!empty($validated['password'])) {
                        $updateData['password'] = Hash::make($validated['password']);
                    }
                    if ($avatarUrl) {
                        $updateData['avatar'] = $avatarUrl;
                    }
                    $database->getReference("{$node}/{$key}")->update($updateData);
                }
            }
        }
    }

    session([
        'user_name'   => $newName,
        'user_email'  => $newEmail,
        'user_avatar' => $avatarUrl,
    ]);

    return redirect()->route('account')->with('success', 'បានកែប្រែព័ត៌មានផ្ទាល់ខ្លួនដោយជោគជ័យ!');
})->name('account.update');

Route::post('/checkout', function (Request $request, Database $database) use ($isUserSessionLoggedIn) {
    if (!$isUserSessionLoggedIn()) {
        return response()->json([
            'message' => 'សូម Sign In ឬ Sign Up account ជាមុនសិន មុនពេលធ្វើការទិញ!',
        ], 401);
    }

    $validated = $request->validate([
        'customer_name'    => ['required', 'string', 'max:255'],
        'customer_phone'   => ['required', 'string', 'min:6', 'max:50'],
        'customer_address' => ['required', 'string', 'min:4', 'max:500'],
        'items_summary'    => ['nullable', 'string', 'max:1000'],
        'items_count'      => ['required', 'integer', 'min:1'],
        'total'            => ['required', 'numeric', 'min:0'],
        'items'            => ['nullable', 'array'],
        'items.*.id'       => ['nullable'],
        'items.*.name'     => ['nullable', 'string', 'max:255'],
        'items.*.qty'      => ['nullable', 'integer', 'min:1'],
    ]);

    $updatedProducts = [];

    // 1. កាត់ stock ក្នុង Firebase node 'products'
    $rawProducts = $database->getReference('products')->getValue() ?? [];
    if (is_array($rawProducts)) {
        $deductFirebaseStock = function (string $itemName, $rawId, int $qty) use (&$rawProducts, $database, &$updatedProducts) {
            $deductQty = max(1, $qty);
            $cleanId = preg_replace('/^(new_|all_|item_|prod_)/i', '', (string) $rawId);
            $lowerName = mb_strtolower(trim($itemName));

            foreach ($rawProducts as $key => $prod) {
                if (!is_array($prod)) {
                    continue;
                }

                $prodId = (string) ($prod['id'] ?? $key);
                $prodName = mb_strtolower(trim((string) ($prod['name'] ?? '')));

                $matched = ($rawId !== null && $rawId !== '' && ((string) $key === (string) $rawId || $prodId === (string) $rawId || ($cleanId !== '' && $prodId === $cleanId)))
                    || ($lowerName !== '' && $prodName === $lowerName);

                if ($matched) {
                    $currentStock = max(0, (int) ($prod['stock'] ?? 0));
                    $newStock = max(0, $currentStock - $deductQty);
                    $newStatus = $newStock <= 0 ? 'out_of_stock' : 'active';

                    $database->getReference("products/{$key}")->update([
                        'stock'  => $newStock,
                        'status' => $newStatus,
                    ]);

                    $rawProducts[$key]['stock'] = $newStock;
                    $rawProducts[$key]['status'] = $newStatus;

                    $updatedProducts[] = [
                        'id'     => $prodId,
                        'name'   => $prod['name'] ?? $itemName,
                        'stock'  => $newStock,
                        'status' => $newStatus,
                    ];
                    break;
                }
            }
        };

        $items = $request->input('items', []);
        $deductedAny = false;

        if (is_array($items) && count($items) > 0) {
            foreach ($items as $item) {
                $rawId = $item['id'] ?? $item['product_id'] ?? null;
                $itemName = trim((string) ($item['name'] ?? ''));
                $qty = max(1, (int) ($item['qty'] ?? $item['quantity'] ?? 1));
                $deductFirebaseStock($itemName, $rawId, $qty);
                $deductedAny = true;
            }
        }

        if (!$deductedAny && !empty($validated['items_summary'])) {
            $parts = explode(',', (string) $validated['items_summary']);
            foreach ($parts as $part) {
                $part = trim($part);
                if ($part === '') {
                    continue;
                }
                $qty = 1;
                $namePart = $part;
                if (preg_match('/^(.*?)\s*\(\s*x\s*(\d+)\s*\)$/i', $part, $matches)) {
                    $namePart = trim($matches[1]);
                    $qty = max(1, (int) $matches[2]);
                }
                if ($namePart !== '') {
                    $deductFirebaseStock($namePart, null, $qty);
                }
            }
        }
    }

    // 2. រក្សាទុក Order ទៅ Firebase node 'orders'
    $orderRef = $database->getReference('orders')->push();
    $orderKey = $orderRef->getKey();
    $orderCode = 'ORD' . str_pad((string) rand(1000, 9999), 4, '0', STR_PAD_LEFT);
    $createdAt = now()->toDateTimeString();

    $orderPayload = [
        'id'               => $orderKey,
        'order_code'       => $orderCode,
        'user_id'          => session('user_id'),
        'customer_name'    => trim($validated['customer_name']),
        'customer_email'   => strtolower(trim((string) session('user_email', ''))),
        'customer_phone'   => trim($validated['customer_phone']),
        'customer_address' => trim($validated['customer_address']),
        'items_summary'    => $validated['items_summary'] ?? ($validated['items_count'] . ' item(s)'),
        'items_count'      => (int) $validated['items_count'],
        'total'            => (float) $validated['total'],
        'status'           => 'Processing',
        'created_at'       => $createdAt,
    ];

    $orderRef->set($orderPayload);

    // Update phone/address របស់ customer ក្នុង Firebase node 'customers'
    if (!empty($orderPayload['customer_email'])) {
        $fbCustomers = $database->getReference('customers')->getValue() ?? [];
        if (is_array($fbCustomers)) {
            foreach ($fbCustomers as $cKey => $cData) {
                if (is_array($cData) && strtolower(trim((string) ($cData['email'] ?? ''))) === $orderPayload['customer_email']) {
                    $database->getReference("customers/{$cKey}")->update([
                        'phone'      => $orderPayload['customer_phone'],
                        'address'    => $orderPayload['customer_address'],
                        'updated_at' => $createdAt,
                    ]);
                }
            }
        }
    }

    return response()->json([
        'status'           => true,
        'message'          => 'Order saved to Firebase and stock updated.',
        'updated_products' => $updatedProducts,
        'order'            => $orderPayload,
    ], 200);
})->name('checkout.store');

// ==========================================
// 3. Admin Protected Routes
// ==========================================
Route::prefix('admin')->name('admin.')->group(function () use (
    $getFirebaseProductsList,
    $getFirebaseOrdersList,
    $getFirebaseCustomersList
) {

    Route::get('/dashboard', function (Database $database) use ($getFirebaseProductsList, $getFirebaseOrdersList) {
        if (!session('admin_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('login')->with('error', 'សូម Login ជា Admin ជាមុនសិន!');
        }

        $products = collect($getFirebaseProductsList($database))->map(fn ($p) => (object) $p);
        $orders = collect($getFirebaseOrdersList($database))->map(fn ($o) => (object) $o);

        return view('dashboard', compact('products', 'orders'));
    })->name('dashboard');

    Route::get('/products', function (Database $database) use ($getFirebaseProductsList, $getFirebaseOrdersList) {
        if (!session('admin_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('login');
        }

        $products = collect($getFirebaseProductsList($database))->map(fn ($p) => (object) $p);
        $orders = collect($getFirebaseOrdersList($database))->map(fn ($o) => (object) $o);

        return view('admin.products', compact('products', 'orders'));
    })->name('products');

    Route::get('/products/create', function (Database $database) use ($getFirebaseProductsList, $getFirebaseOrdersList) {
        if (!session('admin_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('login');
        }

        $products = collect($getFirebaseProductsList($database))->map(fn ($p) => (object) $p);
        $orders = collect($getFirebaseOrdersList($database))->map(fn ($o) => (object) $o);

        return view('admin.add-product', compact('products', 'orders'));
    })->name('products.create');

    Route::post('/products/store', function (Request $request, Database $database) {
        if (!session('admin_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('login');
        }

        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'category'       => 'required|string|max:100',
            'price'          => 'required|numeric|min:0',
            'old_price'      => 'nullable|numeric|min:0',
            'badge'          => 'nullable|string|max:100',
            'stock'          => 'required|integer|min:0',
            'status'         => 'nullable|string|in:active,out_of_stock',
            'display_target' => 'nullable|string|in:all_products,new_arrivals,both',
            'image'          => 'nullable|string|max:500',
            'description'    => 'nullable|string',
        ]);

        $stock = max(0, (int) $validated['stock']);
        $requestedStatus = strtolower((string) ($validated['status'] ?? 'active'));

        if ($requestedStatus === 'active' && $stock <= 0) {
            $stock = 1;
        }
        if ($requestedStatus === 'out_of_stock') {
            $stock = 0;
        }

        $finalStatus = $stock > 0 ? 'active' : 'out_of_stock';

        $ref = $database->getReference('products')->push();
        $payload = [
            'id'             => $ref->getKey(),
            'name'           => trim($validated['name']),
            'category'       => strtolower(trim($validated['category'])),
            'price'          => (float) $validated['price'],
            'old_price'      => isset($validated['old_price']) && $validated['old_price'] !== null ? (float) $validated['old_price'] : null,
            'badge'          => ($validated['badge'] ?? '') !== '' ? $validated['badge'] : null,
            'stock'          => $stock,
            'status'         => $finalStatus,
            'display_target' => $validated['display_target'] ?? 'all_products',
            'image'          => ($validated['image'] ?? '') !== '' ? $validated['image'] : 'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?w=300',
            'description'    => $validated['description'] ?? '',
            'created_at'     => now()->toDateTimeString(),
        ];

        $ref->set($payload);

        return redirect()->route('admin.products')->with('success', 'Product added to Firebase and synced to Shop!');
    })->name('products.store');

    Route::get('/orders', function (Database $database) use ($getFirebaseOrdersList) {
        if (!session('admin_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('login');
        }

        $orders = collect($getFirebaseOrdersList($database))->map(fn ($o) => (object) $o);

        return view('admin.orders', compact('orders'));
    })->name('orders');

    Route::patch('/orders/{id}/status', function (Request $request, $id, Database $database) {
        if (!session('admin_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('login');
        }

        $validated = $request->validate([
            'status' => ['required', 'string', 'in:Pending,Processing,Shipped,Delivered'],
        ]);

        $newStatus = $validated['status'];
        $rawOrders = $database->getReference('orders')->getValue() ?? [];
        $updatedFirebase = false;

        if (is_array($rawOrders)) {
            if (isset($rawOrders[$id]) && is_array($rawOrders[$id])) {
                $database->getReference("orders/{$id}")->update([
                    'status'     => $newStatus,
                    'updated_at' => now()->toDateTimeString(),
                ]);
                $updatedFirebase = true;
            } else {
                foreach ($rawOrders as $key => $item) {
                    if (is_array($item) && (string) ($item['id'] ?? '') === (string) $id) {
                        $database->getReference("orders/{$key}")->update([
                            'status'     => $newStatus,
                            'updated_at' => now()->toDateTimeString(),
                        ]);
                        $updatedFirebase = true;
                        break;
                    }
                }
            }
        }

        if (!$updatedFirebase) {
            abort(404, 'Order not found in Firebase.');
        }

        return redirect()->route('admin.orders')->with('success', 'Order status updated in Firebase!');
    })->name('orders.status');

    Route::get('/customers', function (Database $database) use ($getFirebaseCustomersList, $getFirebaseOrdersList) {
        if (!session('admin_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('login');
        }

        $customers = collect($getFirebaseCustomersList($database))->map(fn ($c) => (object) $c);
        $orders = collect($getFirebaseOrdersList($database))->map(fn ($o) => (object) $o);

        return view('admin.customers', compact('customers', 'orders'));
    })->name('customers');

    Route::get('/analytics', function () {
        if (!session('admin_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('login');
        }
        return view('admin.analytics');
    })->name('analytics');

    Route::get('/marketing', function () {
        if (!session('admin_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('login');
        }
        return view('admin.marketing');
    })->name('marketing');

    Route::get('/discounts', function () {
        if (!session('admin_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('login');
        }
        return view('admin.discounts');
    })->name('discounts');

    Route::get('/settings', function () {
        if (!session('admin_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('login');
        }
        return view('admin.settings');
    })->name('settings');

    Route::get('/shop', [ShopController::class, 'index'])->name('shop');

    Route::put('/products/{id}', function (Request $request, $id, Database $database) {
        if (!session('admin_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('login');
        }

        $rawProducts = $database->getReference('products')->getValue() ?? [];
        $targetKey = null;
        $existing = null;

        if (is_array($rawProducts)) {
            if (isset($rawProducts[$id]) && is_array($rawProducts[$id])) {
                $targetKey = $id;
                $existing = $rawProducts[$id];
            } else {
                foreach ($rawProducts as $key => $item) {
                    if (is_array($item) && (string) ($item['id'] ?? '') === (string) $id) {
                        $targetKey = $key;
                        $existing = $item;
                        break;
                    }
                }
            }
        }

        if (!$targetKey) {
            abort(404, 'Product not found in Firebase.');
        }

        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'category'       => 'required|string|max:100',
            'price'          => 'required|numeric|min:0',
            'old_price'      => 'nullable|numeric|min:0',
            'badge'          => 'nullable|string|max:100',
            'stock'          => 'required|integer|min:0',
            'status'         => 'nullable|string|in:active,out_of_stock',
            'display_target' => 'nullable|string|in:all_products,new_arrivals,both',
            'image'          => 'nullable|string|max:500',
            'description'    => 'nullable|string',
        ]);

        $stock = max(0, (int) $validated['stock']);
        $requestedStatus = strtolower((string) ($validated['status'] ?? 'active'));

        if ($requestedStatus === 'active' && $stock <= 0) {
            $stock = 1;
        }
        if ($requestedStatus === 'out_of_stock') {
            $stock = 0;
        }

        $finalStatus = $stock > 0 ? 'active' : 'out_of_stock';
        $name = trim($validated['name']);

        $updatedPayload = [
            'id'             => $existing['id'] ?? $targetKey,
            'name'           => $name,
            'category'       => strtolower(trim($validated['category'])),
            'price'          => (float) $validated['price'],
            'old_price'      => isset($validated['old_price']) && $validated['old_price'] !== null ? (float) $validated['old_price'] : null,
            'badge'          => ($validated['badge'] ?? '') !== '' ? $validated['badge'] : null,
            'stock'          => $stock,
            'status'         => $finalStatus,
            'display_target' => $validated['display_target'] ?? 'all_products',
            'image'          => ($validated['image'] ?? '') !== '' ? $validated['image'] : 'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?w=300',
            'description'    => $validated['description'] ?? '',
            'updated_at'     => now()->toDateTimeString(),
        ];

        $database->getReference("products/{$targetKey}")->update($updatedPayload);

        return redirect()
            ->route('admin.products')
            ->with('success', "Updated #{$targetKey} ({$name}) — " . ($finalStatus === 'active' ? "In Stock ({$stock})" : "Out of Stock"));
    })->name('products.update');

    Route::delete('/products/{id}', function ($id, Database $database) {
        if (!session('admin_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('login');
        }

        $rawProducts = $database->getReference('products')->getValue() ?? [];
        $targetKey = null;

        if (is_array($rawProducts)) {
            if (isset($rawProducts[$id])) {
                $targetKey = $id;
            } else {
                foreach ($rawProducts as $key => $item) {
                    if (is_array($item) && (string) ($item['id'] ?? '') === (string) $id) {
                        $targetKey = $key;
                        break;
                    }
                }
            }
        }

        if (!$targetKey) {
            abort(404, 'Product not found in Firebase.');
        }

        $database->getReference("products/{$targetKey}")->remove();

        return redirect()->route('admin.products')->with('success', 'Product deleted from Firebase successfully!');
    })->name('products.destroy');
});