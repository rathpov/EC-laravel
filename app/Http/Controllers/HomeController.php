<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class HomeController extends Controller
{
    public function index()
    {
        return view('welcome');
    }

    public function shop()
    {
        return view('shop');
    }

    public function showSignup()
    {
        return view('signup');
    }

    public function signup(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        try {
            $email = strtolower(trim($validated['email']));
            $role = $email === 'admin@gmail.com' ? 'admin' : 'user';

            $data = [
                'name' => trim($validated['name']),
                'email' => $email,
                'password' => Hash::make($validated['password']),
            ];

            if (Schema::hasColumn('users', 'role')) {
                $data['role'] = $role;
            }

            $user = User::create($data);

            Auth::login($user);
            session(['user_name' => $user->name, 'user_role' => $user->role ?? $role]);

            if (($user->role ?? $role) === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            return redirect()->route('shop');
        } catch (\Throwable $e) {
            Log::error('Signup failed: ' . $e->getMessage());

            return back()
                ->withInput($request->except('password'))
                ->with('error', 'Unable to create account right now. Please check database or try again.');
        }
    }

    public function loginAdmin(Request $request)
    {
        if ($request->email === 'admin@gmail.com' && $request->password === '123456789') {
            session(['admin_logged_in' => true]);
            return redirect()->route('admin.dashboard');
        }

        return back()->with('error', 'Email ឬ Password មិនត្រឹមត្រូវទេ!');
    }
}