<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Kreait\Firebase\Contract\Database;

class HomeController extends Controller
{
    public function __construct(private Database $database)
    {
    }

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
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        try {
            $email = strtolower(trim($validated['email']));
            $role = $email === 'admin@gmail.com' ? 'admin' : 'user';

            $usersRef = $this->database->getReference('users');
            $existingUsers = $usersRef->getValue() ?? [];

            if (is_array($existingUsers)) {
                foreach ($existingUsers as $user) {
                    if (is_array($user) && strtolower((string) ($user['email'] ?? '')) === $email) {
                        return back()
                            ->withInput($request->except('password'))
                            ->withErrors(['email' => 'The email has already been taken.']);
                    }
                }
            }

            $newUserRef = $usersRef->push();
            $userData = [
                'id'         => $newUserRef->getKey(),
                'name'       => trim($validated['name']),
                'email'      => $email,
                'password'   => Hash::make($validated['password']),
                'role'       => $role,
                'created_at' => now()->toIso8601String(),
            ];

            $newUserRef->set($userData);

            session([
                'user_id'   => $userData['id'],
                'user_name' => $userData['name'],
                'user_role' => $userData['role'],
            ]);

            if ($role === 'admin') {
                session(['admin_logged_in' => true]);
                return redirect()->route('admin.dashboard');
            }

            return redirect()->route('shop');
        } catch (\Throwable $e) {
            Log::error('Signup failed: ' . $e->getMessage());

            return back()
                ->withInput($request->except('password'))
                ->with('error', 'Unable to create account right now. Please check Firebase connection or try again.');
        }
    }

    public function loginAdmin(Request $request)
    {
        if ($request->email === 'admin@gmail.com' && $request->password === '123456789') {
            session([
                'admin_logged_in' => true,
                'user_role'       => 'admin',
            ]);

            return redirect()->route('admin.dashboard');
        }

        return back()->with('error', 'Email ឬ Password មិនត្រឹមត្រូវទេ!');
    }
}