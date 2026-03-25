@extends('layouts.app')
@section('title', 'StreakVibe — Home')

@section('content')
@include('partials.topbar', ['greeting' => ($hasLoggedToday ? 'Good job,' : 'Keep moving,'), 'name' => Auth::user()->name, 'pill' => 'Live', 'avatar' => true, 'paddingBottom' => '16'])

<div class="screen-content" style="padding:0 20px">
    {{-- Log Today Reminder --}}
    @if(!$hasLoggedToday)
    <div class="card" style="background:#2a1a10;border-color:#4a2a10;margin-bottom:16px;display:flex;align-items:center;gap:12px">
        <div style="font-size:24px">🔥</div>
        <div style="flex:1">
            <div style="font-size:13px;color:#fb923c;font-weight:600">Your streak dey 12 days hot!</div>
            <div style="font-size:11px;color:#854d0e">Log today win now make e no break o!</div>
        </div>
        <a href="{{ route('logwin') }}" class="task-log" style="background:#4a2a10;color:#fb923c;border-color:#854d0e">Log Now</a>
    </div>
    @endif

    {{-- Streak Hero --}}
    <div class="streak-hero">
        <span class="streak-fire">🔥</span>
        <div class="streak-n">{{ $streak->current_streak }}</div>
        <div class="streak-sub">day streak</div>
    </div>

    {{-- Motivational Card --}}
    <div class="card-green" style="margin-bottom:20px;display:flex;align-items:center;gap:12px">
        <div style="flex:1">
            <div style="font-size:12px;color:#4ade80;font-weight:500;margin-bottom:3px">You're on fire!</div>
            <div style="font-size:11px;color:#2a5a35;line-height:1.5">Your streak dey inspire people on X. No break am today o 💪</div>
        </div>
        <div style="font-size:28px">⚡</div>
    </div>

    {{-- Today's Tasks --}}
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:4px">
        <div class="label">Today's tasks</div>
        <div style="font-size:10px;color:#333">{{ $tasks->count() }} of 3 free</div>
    </div>

    <div class="card" style="margin-bottom:16px;padding:6px 14px">
        @foreach($tasks as $task)
        <a href="{{ route('logwin', ['task' => $task->id]) }}" class="task-row" style="text-decoration:none">
            <div class="task-ico">
                @if($task->category == 'Coding') 💻
                @elseif($task->category == 'Finance') 📊
                @elseif($task->category == 'Network') 🎯
                @elseif($task->category == 'Design') 🎨
                @elseif($task->category == 'Learning') 📖
                @elseif($task->category == 'Business') 💼
                @else ✨ @endif
            </div>
            <div class="task-info">
                <div class="task-name">{{ $task->title }}</div>
                <div class="task-dur">~{{ rand(15, 60) }} min · {{ $task->category }}</div>
            </div>
            <div class="task-log">Log</div>
        </a>
        @endforeach
        
        @if($tasks->isEmpty())
            <div class="caption" style="text-align:center;padding:20px 0">No tasks suggested today. Refresh or check back later!</div>
        @endif
    </div>

    <a href="{{ route('logwin') }}" class="btn btn-green" style="margin-bottom:20px;font-size:15px;padding:17px">Log My Win 🏆</a>
</div>
@endsection
