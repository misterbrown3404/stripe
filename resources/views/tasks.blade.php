@extends('layouts.app')
@section('title', 'StreakVibe — Tasks')

@section('content')
@include('partials.topbar', ['title' => 'Tasks 📋', 'badge' => '3/3 used 🔒'])

<div class="screen-content" style="padding:0 20px;padding-top:14px">
    {{-- Search --}}
    <div class="search-bar">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#444" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
        <input type="text" placeholder="Search tasks...">
    </div>

    {{-- Category Filters --}}
    <div class="filter-row">
        @foreach($categories as $category)
        <a href="{{ route('tasks', ['category' => $category]) }}" 
           class="filter-pill {{ (request('category') == $category || (!request('category') && $category == 'All')) ? 'active' : 'inactive' }}"
           style="text-decoration: none;">
            {{ $category }}
        </a>
        @endforeach
    </div>

    {{-- AI Task Generator (Premium) --}}
    <div class="card-green" style="margin-bottom:16px;display:flex;align-items:center;gap:12px;opacity:.6">
        <div style="flex:1">
            <div style="font-size:12px;color:#4ade80;font-weight:600;margin-bottom:2px">✨ AI Task Generator</div>
            <div style="font-size:11px;color:#2a5a35">Tell AI your goal — premium only</div>
        </div>
        <a href="{{ url('/premium') }}" style="background:#0b1a10;border:1px solid #1a3a22;border-radius:8px;padding:5px 10px;font-size:10px;color:#4ade80;text-decoration:none">👑 Upgrade</a>
    </div>

    {{-- Task Grid --}}
    <div class="label" style="margin-bottom:12px">All tasks ({{ $tasks->count() }})</div>
    <div class="task-grid">
        @foreach($tasks as $task)
        <a href="{{ route('logwin', ['task' => $task->id]) }}" class="card-sm" style="cursor:pointer;text-decoration:none">
            <div style="font-size:22px;margin-bottom:8px">
                @if($task->category == 'Coding') 💻
                @elseif($task->category == 'Finance') 📊
                @elseif($task->category == 'Network') 🎯
                @elseif($task->category == 'Design') 🎨
                @elseif($task->category == 'Learning') 📖
                @elseif($task->category == 'Business') 💼
                @else ✨ @endif
            </div>
            <div style="font-size:12px;color:#ccc;font-weight:500;margin-bottom:4px;line-height:1.4">{{ $task->title }}</div>
            <div style="background:#0b1a10;border-radius:6px;padding:2px 7px;display:inline-block;font-size:10px;color:#4ade80">{{ $task->category }}</div>
            <div style="font-size:10px;color:#333;margin-top:6px">~{{ rand(15, 60) }} min</div>
        </a>
        @endforeach
    </div>

    {{-- Unlock more --}}
    <div style="background:#0b0b0b;border:1px solid #1a3a22;border-radius:14px;padding:12px 14px;text-align:center;margin-bottom:20px">
        <div style="font-size:12px;color:#2a5a35">Showing all {{ $tasks->count() }} tasks. <a href="{{ url('/premium') }}" style="color:#4ade80;text-decoration:none">Unlock advanced AI →</a></div>
    </div>
</div>
@endsection
