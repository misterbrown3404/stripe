<?php

namespace App\Http\Controllers;

use App\Models\DailyLog;
use App\Models\Streak;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Fetch streak (create default if missing)
        $streak = Streak::firstOrCreate(
            ['user_id' => $user->id],
            ['current_streak' => 0, 'longest_streak' => 0]
        );
        
        // Fetch 3 personalized tasks for "Today's Tasks"
        $role = $user->profile->role ?? 'Student';
        $categories = match($role) {
            'Student' => ['Learning', 'Coding'],
            'Corper' => ['Network', 'Business', 'Learning'],
            'Side Hustler' => ['Finance', 'Business', 'Network'],
            default => ['Learning', 'Business']
        };

        $limit = $user->isPremium() ? 10 : 3;
        $tasks = Task::whereIn('category', $categories)->inRandomOrder()->limit($limit)->get();
        if ($tasks->count() < $limit) {
            $tasks = Task::inRandomOrder()->limit($limit)->get();
        }
        
        $hasLoggedToday = DailyLog::where('user_id', $user->id)
            ->whereDate('date', now()->toDateString())
            ->exists();
        
        return view('home', [
            'active' => 'home',
            'user' => $user,
            'streak' => $streak,
            'tasks' => $tasks,
            'hasLoggedToday' => $hasLoggedToday
        ]);
    }
}
