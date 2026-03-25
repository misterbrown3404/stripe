<?php

namespace App\Http\Controllers;

use App\Models\DailyLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LogWinController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $isPremium = $user->isPremium();

        $feedbacks = [
            "Omo, you try well! Your consistency dey pay off. Log this win and keep moving 🚀",
            "Better work! No slack o, the grind must continue. Build that fire! 🔥",
            "I see you! Your wins dey always inspire. No stop, you hear? 🙌",
            "This one proper! You dey turn your grind to proper wins. Keep am steady! 💻",
            "No break am o! Your streak dey look fine. Log am now make e continue. 🚀"
        ];

        $premiumFeedbacks = [
            "Premium levels! Your grind different, your wins heavy. Keep that 👑 energy!",
            "Oya! Consistent grind, consistent growth. As you be Premium member, your win get extra weight! 💎",
            "E chokee! Your streak dey shine like gold. No loose focus, the top dey wait for you! 🏔️",
            "Oshey! Hustle king/queen, I see the effort. Premium members no dey carry last! 🔥",
            "Levels dey! Your win today be fire. As we dey support you now, sky be the limit! 🚀"
        ];
        
        $pool = $isPremium ? array_merge($feedbacks, $premiumFeedbacks) : $feedbacks;
        $feedback = $pool[array_rand($pool)];

        return view('logwin', [
            'active' => 'home',
            'feedback' => $feedback
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'task_text' => 'required|string|max:255',
            'note' => 'nullable|string',
            'proof' => 'nullable|file|mimes:jpg,jpeg,png,mp4,mov,avi|max:20480', // 20MB max
        ]);

        $proofUrl = null;
        if ($request->hasFile('proof')) {
            $path = $request->file('proof')->store('proofs', 'public');
            $proofUrl = asset('storage/' . $path);
        }

        $log = DailyLog::create([
            'user_id' => Auth::id(),
            'date' => now()->toDateString(),
            'task_text' => $request->task_text,
            'note' => $request->note,
            'proof_url' => $proofUrl,
            'points_earned' => 50,
        ]);

        $streak = \App\Models\Streak::firstOrCreate(['user_id' => Auth::id()]);
        
        // Social Sharing Simulation
        $msg = "Logged my win on #StreakVibe: {$request->task_text}! 🔥 Day " . ($streak->current_streak + 1) . " on the grind.";
        \Illuminate\Support\Facades\Log::channel('stack')->info("SOCIAL_SHARE: " . $msg);

        // Update streak
        // $streak record is already fetched above
        if ($streak) {
            $lastLog = $streak->last_log_date ? \Carbon\Carbon::parse($streak->last_log_date) : null;
            $isConsecutive = $lastLog && $lastLog->isYesterday();
            
            $streak->update([
                'current_streak' => $isConsecutive ? $streak->current_streak + 1 : 1,
                'last_log_date' => now()->toDateString(),
            ]);
        }

        return redirect()->route('home')->with('success', 'Win logged! Your streak is now ' . ($streak ? $streak->current_streak : 1) . '🔥');
    }
}
