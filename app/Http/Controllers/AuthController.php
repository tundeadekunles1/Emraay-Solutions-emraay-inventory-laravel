<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        \Log::info('Login attempt', ['email' => $request->email, 'ip' => $request->ip()]);
        
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            \Log::info('Login successful', ['user_id' => Auth::id(), 'email' => $request->email]);
            $request->session()->regenerate();
            
            // Update last login
            // Auth::user()->update(['last_login_at' => now()]);
            
            // Redirect cashiers to POS system (simplified role check)
            $user = Auth::user();
            if ($user->name === 'Cashier User' || str_contains(strtolower($user->name), 'cashier')) {
                \Log::info('Redirecting cashier to POS');
                return redirect()->route('pos');
            }
            
            \Log::info('Redirecting to dashboard');
            return redirect()->route('dashboard');
        }

        \Log::info('Login failed - invalid credentials', ['email' => $request->email]);
        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->withInput($request->only('email'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect('/');
    }

    public function showUsers()
    {
        // Simple way to switch users for testing
        $users = User::with('roles')->get();
        return view('auth.users', compact('users'));
    }

    public function switchUser($userId)
    {
        $user = User::findOrFail($userId);
        Auth::login($user);
        
        return redirect()->back()->with('success', "Switched to user: {$user->name}");
    }
}
