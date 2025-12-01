<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->with('error', '❌ No account found with that email.');
        }

        // Check if the user is blocked
        if ($user->is_blocked == 1) {
            return back()->with('error', '❌ This account has been blocked.');
        }

        if (!Hash::check($request->password, $user->password)) {
            return back()->with('error', '❌ Incorrect password.');
        }

        Auth::login($user);

        if ($user->is_admin) {
            return redirect()->route('admin.dashboard')->with('success', '✅ Admin login successful!');
        } else {
            return redirect()->route('dashboard')->with('success', '✅ Login successful!');
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();
        return redirect()->route('login')->with('success', 'You have been logged out.');
    }
}
