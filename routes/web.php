<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ShopController;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Helper function សម្រាប់ផ្ទៀងផ្ទាត់ Admin Login
$handleAdminLogin = function (string $email, string $password): bool {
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

    $user = User::where('email', $email)->first();
    if ($user && Hash::check($password, $user->password) && (
        $email === 'admin@gmail.com' ||
        ($user->role ?? null) === 'admin' ||
        !empty($user->is_admin)
    )) {
        Auth::login($user);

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

    return false;
};

// Helper ទាញផលិតផលពី Database (MySQL / MariaDB)
$getDatabaseShopProducts = function () {
    $products = Product::where('status', '!=', 'out_of_stock')
        ->orderByDesc('id')
        ->get()
        ->map(function ($p) {
            $img = $p->image ?: 'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?w=400';
            if (
                !str_starts_with($img, 'http://') &&
                !str_starts_with($img, 'https://') &&
                !str_starts_with($img, 'data:image') &&
                !str_starts_with($img, '/storage')
            ) {
                $img = asset('storage/' . ltrim($img, '/'));
            }

            $stock = (int) ($p->stock ?? 0);

            return [
                'id'             => $p->id,
                'name'           => $p->name,
                'category'       => $p->category ?: 'fashion',
                'price'          => (float) $p->price,
                'stock'          => $stock,
                'status'         => $p->status ?: 'active',
                'display_target' => $p->display_target ?: 'all_products',
                'image'          => $img,
                'badge'          => $stock > 0 ? 'In Stock' : 'Out of Stock',
                'description'    => $p->description ?? '',
            ];
        });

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

// ==========================================
// 1. Frontend Public Routes (Database Only)
// ==========================================
Route::get('/', function () use ($getDatabaseShopProducts) {
    $data = $getDatabaseShopProducts();

    return view('welcome', [
        'apiProducts' => $data['products'],
        'newArrivals' => $data['newArrivals'],
        'allProducts' => $data['allProducts'],
        'products'    => $data['products'],
    ]);
})->name('home');

Route::get('/shop', function () use ($getDatabaseShopProducts) {
    $data = $getDatabaseShopProducts();

    return view('shop', [
        'apiProducts' => $data['products'],
        'newArrivals' => $data['newArrivals'],
        'allProducts' => $data['allProducts'],
        'products'    => $data['products'],
    ]);
})->name('shop');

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

Route::post('/login', function (Request $request) use ($handleAdminLogin) {
    $credentials = $request->validate([
        'email'    => ['required', 'email'],
        'password' => ['required', 'string'],
    ]);

    $email = strtolower(trim($credentials['email']));
    $password = $credentials['password'];

    if ($handleAdminLogin($email, $password)) {
        return redirect()->route('admin.dashboard');
    }

    $user = User::where('email', $email)->first();

    if ($user && Hash::check($password, $user->password)) {
        Auth::login($user);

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

    return back()->withErrors([
        'email' => 'Invalid email or password.',
    ])->withInput($request->only('email'));
})->name('login.submit');

Route::post('/admin/login-process', function (Request $request) use ($handleAdminLogin) {
    $credentials = $request->validate([
        'email'    => ['required', 'email'],
        'password' => ['required', 'string'],
    ]);

    if ($handleAdminLogin($credentials['email'], $credentials['password'])) {
        return redirect()->route('admin.dashboard');
    }

    return back()->withErrors([
        'email' => 'Invalid admin email or password.',
    ])->withInput($request->only('email'));
})->name('admin.login.submit');

Route::get('/signup', function () {
    return view('signup');
})->name('signup');

Route::post('/signup', function (Request $request) {
    $validated = $request->validate([
        'name'     => ['required', 'string', 'max:255'],
        'email'    => ['required', 'email', 'max:255', 'unique:users,email'],
        'password' => ['required', 'string', 'min:6'],
    ]);

    $cleanEmail = strtolower(trim($validated['email']));
    $assignedRole = $cleanEmail === 'admin@gmail.com' ? 'admin' : 'user';

    try {
        $user = new User();
        $user->name = trim($validated['name']);
        $user->email = $cleanEmail;
        $user->password = Hash::make($validated['password']);
        $user->role = $assignedRole;
        $user->save();
    } catch (\Throwable $e) {
        Log::error('Signup failed: ' . $e->getMessage());

        return back()->withErrors([
            'email' => 'Unable to create account right now. Please check database or try again.',
        ])->withInput($request->except('password'));
    }

    Auth::login($user);

    session([
        'admin_logged_in' => $assignedRole === 'admin',
        'user_role'       => $assignedRole,
        'user_id'         => $user->id,
        'user_email'      => $user->email,
        'user_name'       => $user->name,
        'user_avatar'     => null,
    ]);

    if ($assignedRole === 'admin') {
        return redirect()->route('admin.dashboard')->with('success', 'Welcome back, ' . $user->name . '!');
    }

    return redirect()->route('home')->with('success', 'Welcome, ' . $user->name . '!');
})->name('signup.store');

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->forget(['admin_logged_in', 'user_role', 'user_id', 'user_email', 'user_name', 'user_avatar']);
    $request->session()->regenerateToken();

    return redirect()->route('home');
})->name('logout');

// ==========================================
// 2B. User My Account & Checkout Routes
// ==========================================
Route::get('/account', function () {
    if (!Auth::check() && !session()->has('user_name')) {
        return redirect()->route('signup')->with('error', 'សូម Sign Up ឬ Sign In ជាមុនសិន!');
    }

    $user = Auth::user();
    if (!$user && session()->has('user_email')) {
        $user = User::where('email', session('user_email'))->first();
    }

    return view('account', [
        'user' => $user,
    ]);
})->name('account');

Route::post('/account/update', function (Request $request) {
    if (!Auth::check() && !session()->has('user_name')) {
        return redirect()->route('signup')->with('error', 'សូម Sign Up ឬ Sign In ជាមុនសិន!');
    }

    $user = Auth::user();
    if (!$user && session()->has('user_email')) {
        $user = User::where('email', session('user_email'))->first();
    }

    if (!$user) {
        return redirect()->route('signup');
    }

    $validated = $request->validate([
        'name'     => ['required', 'string', 'max:255'],
        'email'    => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
        'password' => ['nullable', 'string', 'min:6', 'confirmed'],
        'avatar'   => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
    ]);

    $user->name = $validated['name'];
    $user->email = strtolower(trim($validated['email']));

    if (!empty($validated['password'])) {
        $user->password = Hash::make($validated['password']);
    }

    if ($request->hasFile('avatar')) {
        if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
            Storage::disk('public')->delete($user->avatar);
        }
        $path = $request->file('avatar')->store('avatars', 'public');
        $user->avatar = $path;
    }

    $user->save();
    Auth::login($user);

    session([
        'user_id'     => $user->id,
        'user_name'   => $user->name,
        'user_email'  => $user->email,
        'user_avatar' => $user->avatar ? asset('storage/' . $user->avatar) : null,
    ]);

    return redirect()->route('account')->with('success', 'បានកែប្រែព័ត៌មានផ្ទាល់ខ្លួនដោយជោគជ័យ!');
})->name('account.update');

Route::post('/checkout', function (Request $request) {
    $isLoggedIn = Auth::check()
        || session()->has('user_id')
        || session()->has('user_email')
        || session()->has('user_name');

    if (!$isLoggedIn) {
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
    ]);

    $orderCode = 'ORD-' . str_pad((string) rand(1000, 9999), 4, '0', STR_PAD_LEFT);
    $savedOrder = null;

    if (Schema::hasTable('orders')) {
        $nextNum = (Order::max('id') ?? 0) + 1244;
        $orderCode = 'ORD' . $nextNum;

        $savedOrder = Order::create([
            'order_code'       => $orderCode,
            'user_id'          => Auth::id() ?? session('user_id'),
            'customer_name'    => $validated['customer_name'],
            'customer_phone'   => $validated['customer_phone'],
            'customer_address' => $validated['customer_address'],
            'items_summary'    => $validated['items_summary'] ?? ($validated['items_count'] . ' item(s)'),
            'items_count'      => $validated['items_count'],
            'total'            => $validated['total'],
            'status'           => 'Processing',
        ]);
    }

    return response()->json([
        'status'  => true,
        'message' => 'Order saved successfully.',
        'order'   => $savedOrder ?: [
            'order_code'       => $orderCode,
            'customer_name'    => $validated['customer_name'],
            'customer_phone'   => $validated['customer_phone'],
            'customer_address' => $validated['customer_address'],
            'items_summary'    => $validated['items_summary'] ?? ($validated['items_count'] . ' item(s)'),
            'items_count'      => $validated['items_count'],
            'total'            => $validated['total'],
            'status'           => 'Processing',
            'created_at'       => now()->toDateTimeString(),
        ],
    ], 200);
})->name('checkout.store');

// ==========================================
// 3. Admin Protected Routes
// ==========================================
Route::prefix('admin')->name('admin.')->group(function () {

    // Dashboard
    Route::get('/dashboard', function () {
        if (!session('admin_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('login')->with('error', 'សូម Login ជា Admin ជាមុនសិន!');
        }

        $products = Product::orderByDesc('id')->get();

        return view('dashboard', compact('products'));
    })->name('dashboard');

    // Products Management
    Route::get('/products', function () {
        if (!session('admin_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('login');
        }
        $products = Product::orderByDesc('id')->get();
        return view('admin.products', compact('products'));
    })->name('products');

    Route::get('/products/create', function () {
        if (!session('admin_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('login');
        }
        return view('admin.add-product');
    })->name('products.create');

    Route::post('/products/store', function (Request $request) {
        if (!session('admin_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('login');
        }

        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'category'       => 'required|string|max:100',
            'price'          => 'required|numeric|min:0',
            'stock'          => 'required|integer|min:0',
            'status'         => 'required|string|max:50',
            'display_target' => 'nullable|string|in:all_products,new_arrivals,both',
            'image'          => 'nullable|string|max:500',
            'description'    => 'nullable|string',
        ]);

        $validated['display_target'] = $validated['display_target'] ?? 'all_products';
        $validated['image'] = $validated['image'] ?: 'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?w=300';

        Product::create($validated);

        return redirect()->route('admin.products')->with('success', 'Product added to database successfully!');
    })->name('products.store');

    // Orders Management
    Route::get('/orders', function () {
        if (!session('admin_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('login');
        }

        $orders = Schema::hasTable('orders')
            ? Order::orderByDesc('id')->get()
            : collect();

        return view('admin.orders', compact('orders'));
    })->name('orders');

    Route::patch('/orders/{id}/status', function (Request $request, $id) {
        if (!session('admin_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('login');
        }

        $validated = $request->validate([
            'status' => ['required', 'string', 'in:Pending,Processing,Shipped,Delivered'],
        ]);

        if (Schema::hasTable('orders')) {
            $order = Order::findOrFail($id);
            $order->update(['status' => $validated['status']]);
        }

        return redirect()->route('admin.orders')->with('success', 'Order status updated!');
    })->name('orders.status');

    // Other Admin Pages
    Route::get('/customers', function () {
        if (!session('admin_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('login');
        }
        return view('admin.customers');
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

    // Update Product in Database
    Route::put('/products/{id}', function (Request $request, $id) {
        if (!session('admin_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('login');
        }

        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'category'       => 'required|string|max:100',
            'price'          => 'required|numeric|min:0',
            'stock'          => 'required|integer|min:0',
            'status'         => 'required|string|max:50',
            'display_target' => 'nullable|string|in:all_products,new_arrivals,both',
            'image'          => 'nullable|string|max:500',
            'description'    => 'nullable|string',
        ]);

        $validated['display_target'] = $validated['display_target'] ?? 'all_products';
        $validated['image'] = $validated['image'] ?: 'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?w=300';

        $product->update($validated);

        return redirect()->route('admin.products')->with('success', 'Product updated in database successfully!');
    })->name('products.update');

    // Delete Product from Database
    Route::delete('/products/{id}', function ($id) {
        if (!session('admin_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('login');
        }

        $product = Product::findOrFail($id);
        $product->delete();

        return redirect()->route('admin.products')->with('success', 'Product deleted from database successfully!');
    })->name('products.destroy');

});
