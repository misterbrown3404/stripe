<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('app:check-streak-failure')]
#[Description('Command description')]
class CheckStreakFailure extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Checking for streak failures...');

        // Users who have shame_mode ON
        $profiles = \App\Models\Profile::where('shame_mode', true)->get();

        foreach ($profiles as $profile) {
            $streak = \App\Models\Streak::where('user_id', $profile->user_id)->first();
            
            if (!$streak || !$streak->last_log_date) continue;

            $lastLog = \Carbon\Carbon::parse($streak->last_log_date);
            $daysSinceLog = $lastLog->diffInDays(now());

            if ($daysSinceLog >= 3) {
                // Trigger Public Shame
                $this->warn("User {$profile->username} broke streak! ($daysSinceLog days)");
                
                // Simulate Social Post
                $msg = "🚨 TOP LOSER ALERT 🚨 @{$profile->username} just broke streak 😭 3 days no grind = career on pause. Help am restart! #StreakVibe";
                
                \Illuminate\Support\Facades\Log::channel('stack')->info("SOCIAL_SHAME: " . $msg);
            }
        }

        $this->info('Streak check complete.');
    }
}
