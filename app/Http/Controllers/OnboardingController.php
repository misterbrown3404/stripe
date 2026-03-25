<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OnboardingController extends Controller
{
    public function welcome()
    {
        if (Auth::check()) {
            return redirect()->route('home');
        }
        return view('onboarding.welcome', ['hide_nav' => true]);
    }

    public function role()
    {
        return view('onboarding.role', ['hide_nav' => true]);
    }

    public function storeRole(Request $request)
    {
        $request->validate([
            'role' => 'required|string|in:Student,Corper,Side Hustler',
        ]);

        $user = Auth::user();
        $user->profile->update([
            'role' => $request->role,
        ]);

        return redirect()->route('onboarding.social');
    }

    public function social()
    {
        $connections = Auth::user()->socialConnections->pluck('username', 'platform')->toArray();
        return view('onboarding.social', [
            'hide_nav' => true,
            'connections' => $connections
        ]);
    }

    public function tutorial()
    {
        return view('onboarding.tutorial', ['hide_nav' => true]);
    }
}
