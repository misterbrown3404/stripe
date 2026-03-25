<?php

namespace App\Http\Controllers;

use App\Models\DailyLog;
use Illuminate\Http\Request;

class FeedController extends Controller
{
    public function index(Request $request)
    {
        // Toggle incognito in session for demo
        if ($request->has('toggle_incog')) {
            session(['incognito' => !session('incognito', false)]);
            return back();
        }

        $logs = DailyLog::with(['user.profile'])
            ->orderBy('created_at', 'desc')
            ->get();
            
        return view('feed', [
            'active' => 'feed',
            'logs' => $logs,
            'incognito' => session('incognito', false)
        ]);
    }
}
