<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserProfile;
use App\Models\UserAuthenticate;
use App\Models\UserOption;
use App\Models\UserPrivacy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
        ]);

        // Find user by username or email
        $user = User::where('username', $request->login)
            ->orWhere('email', $request->login)
            ->first();

        if (!$user) {
            return back()->withErrors(['login' => 'Invalid credentials'])->withInput();
        }

        // Check password
        $auth = $user->authenticate;
        if (!$auth || !$auth->verifyPassword($request->password)) {
            return back()->withErrors(['login' => 'Invalid credentials'])->withInput();
        }

        // Check user state
        if ($user->user_state !== 'valid') {
            return back()->withErrors(['login' => 'Your account is not active'])->withInput();
        }

        if ($user->is_banned) {
            return back()->withErrors(['login' => 'Your account has been banned'])->withInput();
        }

        // Login user
        Auth::login($user, $request->filled('remember'));
        
        // Update last activity
        $user->update(['last_activity' => time()]);

        return redirect()->intended(route('forum.index'))
            ->with('success', 'Welcome back, ' . $user->username . '!');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'username' => 'required|string|min:3|max:50|unique:xf_user,username|regex:/^[a-zA-Z0-9_]+$/',
            'email' => 'required|email|max:120|unique:xf_user,email',
            'password' => 'required|string|min:8|confirmed',
            'terms' => 'accepted',
        ]);

        $now = time();

        // Create user
        $user = User::create([
            'username' => $request->username,
            'email' => $request->email,
            'user_group_id' => 2, // Registered
            'secondary_group_ids' => '',
            'register_date' => $now,
            'last_activity' => $now,
            'user_state' => 'valid',
            'timezone' => 'UTC',
        ]);

        // Create authentication record
        $auth = new UserAuthenticate(['user_id' => $user->user_id]);
        $auth->setPassword($request->password);
        $auth->save();

        // Create profile
        UserProfile::create([
            'user_id' => $user->user_id,
        ]);

        // Create options
        UserOption::create([
            'user_id' => $user->user_id,
        ]);

        // Create privacy settings
        UserPrivacy::create([
            'user_id' => $user->user_id,
        ]);

        // Login user
        Auth::login($user);

        return redirect()->route('forum.index')
            ->with('success', 'Welcome to the forum, ' . $user->username . '!');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('forum.index')
            ->with('success', 'You have been logged out');
    }
}
