<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserAlert;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    /**
     * Show member profile
     */
    public function show($userId, $slug = null)
    {
        $user = User::with(['profile', 'userGroup', 'trophies'])
            ->findOrFail($userId);

        $recentPosts = $user->posts()
            ->with('thread')
            ->visible()
            ->orderBy('post_date', 'desc')
            ->limit(10)
            ->get();

        $recentThreads = $user->threads()
            ->with('node')
            ->visible()
            ->orderBy('post_date', 'desc')
            ->limit(10)
            ->get();

        return view('profile.show', compact('user', 'recentPosts', 'recentThreads'));
    }

    /**
     * Show account settings
     */
    public function account()
    {
        $user = Auth::user()->load('profile');
        return view('profile.account', compact('user'));
    }

    /**
     * Update account settings
     */
    public function updateAccount(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'email' => 'required|email|max:120|unique:xf_user,email,' . $user->user_id . ',user_id',
            'custom_title' => 'nullable|string|max:50',
            'timezone' => 'required|string|max:50',
            'signature' => 'nullable|string|max:500',
            'location' => 'nullable|string|max:100',
            'website' => 'nullable|url|max:200',
            'about' => 'nullable|string|max:2000',
        ]);

        $user->update([
            'email' => $request->email,
            'custom_title' => $request->custom_title ?? '',
            'timezone' => $request->timezone,
        ]);

        $user->profile()->updateOrCreate(
            ['user_id' => $user->user_id],
            [
                'signature' => $request->signature ?? '',
                'location' => $request->location ?? '',
                'website' => $request->website ?? '',
                'about' => $request->about ?? '',
            ]
        );

        return back()->with('success', 'Account settings updated successfully!');
    }

    /**
     * Show password change form
     */
    public function password()
    {
        return view('profile.password');
    }

    /**
     * Update password
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = Auth::user();
        $auth = $user->authenticate;

        if (!$auth->verifyPassword($request->current_password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect']);
        }

        $auth->setPassword($request->password);
        $auth->save();

        return back()->with('success', 'Password changed successfully!');
    }

    /**
     * Show alerts
     */
    public function alerts()
    {
        $alerts = Auth::user()->alerts()
            ->with('user')
            ->orderBy('event_date', 'desc')
            ->paginate(20);

        return view('profile.alerts', compact('alerts'));
    }

    /**
     * Mark all alerts as read
     */
    public function markAlertsRead()
    {
        $user = Auth::user();
        
        UserAlert::where('alerted_user_id', $user->user_id)
            ->where('read_date', 0)
            ->update(['read_date' => time()]);

        $user->update([
            'alerts_unread' => 0,
            'alerts_unviewed' => 0,
        ]);

        return back()->with('success', 'All alerts marked as read');
    }
}
