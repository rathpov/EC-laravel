<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    // សម្រាប់បង្ហាញទំព័រដើម (Home)
    public function index()
    {
        return view('welcome'); // ឬ view('shop') អាស្រ័យលើហ្វាល Blade របស់អ្នក
    }

    // បន្ថែម function នេះដើម្បីដោះស្រាយ Error លើទំព័រ /shop
    public function shop()
    {
        return view('shop'); // ហៅទំព័រ shop.blade.php មកបង្ហាញ
    }

    // បង្ហាញទំព័រ Signup (GET /signup)
    public function showSignup()
    {
        return view('signup'); // ផ្លាស់ប្តូរឈ្មោះ view បើ Blade របស់អ្នកឈ្មោះផ្សេង
    }

    // Handle ការចុះឈ្មោះ (POST /signup)
    public function signup(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        $email = strtolower(trim($validated['email']));
        $role = $email === 'admin@gmail.com' ? 'admin' : 'user';

        $user = User::create([
            'name' => trim($validated['name']),
            'email' => $email,
            'password' => $validated['password'], // User model cast 'password' => 'hashed' ដោយស្វ័យប្រវត្តិ
            'role' => $role,
        ]);

        Auth::login($user);
        session(['user_name' => $user->name, 'user_role' => $user->role]);

        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('shop');
    }

    // សម្រាប់ពិនិត្យ Login Admin
    public function loginAdmin(Request $request)
    {
        if ($request->email === 'admin@gmail.com' && $request->password === '123456789') {
            session(['admin_logged_in' => true]);
            return redirect()->route('admin.dashboard');
        }

        return back()->with('error', 'Email ឬ Password មិនត្រឹមត្រូវទេ!');
    }
}
