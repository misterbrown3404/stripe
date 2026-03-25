<?php

namespace App\Http\Controllers;

use App\Models\Badge;
use App\Models\Profile;
use App\Models\Streak;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Fetch Profile or create default
        $profile = Profile::firstOrCreate(
            ['user_id' => $user->id],
            ['username' => explode('@', $user->email)[0], 'role' => 'Hustler']
        );
        
        $streak = Streak::where('user_id', $user->id)->first();
        $badges = Badge::all(); // For demo, fetching all
        
        return view('profile', [
            'active' => 'profile',
            'user' => $user,
            'profile' => $profile,
            'streak' => $streak,
            'badges' => $badges
        ]);
    }

    public function updateSettings(Request $request)
    {
        $profile = Auth::user()->profile;
        
        $profile->update([
            'auto_post' => $request->has('auto_post'),
            'shame_mode' => $request->has('shame_mode'),
        ]);

        return back()->with('success', 'Settings updated!');
    }
}
