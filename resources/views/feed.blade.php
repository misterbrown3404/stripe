@extends('layouts.app')
@section('title', 'StreakVibe — Feed')

@section('content')
<div class="topbar" style="padding-bottom:14px">
    <div class="topbar-title">Feed 👥</div>
    <form action="{{ route('feed') }}" method="GET" id="incogForm">
        <input type="hidden" name="toggle_incog" value="1">
        <div style="display:flex;align-items:center;gap:6px">
            <span style="font-size:11px;color:#444">Incognito</span>
            <div class="tog {{ $incognito ? 'on' : '' }}" onclick="document.getElementById('incogForm').submit()"></div>
        </div>
    </form>
</div>

<div class="screen-content" style="padding:0 20px">
    {{-- Filters --}}
    <div class="filter-row">
        <div class="filter-pill active">All Wins</div>
        <div class="filter-pill inactive">Coding</div>
        <div class="filter-pill inactive">Business</div>
        <div class="filter-pill inactive">My Circle</div>
    </div>

    {{-- Milestone Card --}}
    <div style="background:#0b1a10;border:1px solid #1a3a22;border-radius:18px;padding:16px;margin-bottom:10px;text-align:center">
        <div style="font-size:24px;margin-bottom:6px">🏆</div>
        <div style="font-size:13px;color:#4ade80;font-weight:600;margin-bottom:4px">@TemiAdeola just hit 30 DAYS!</div>
        <div style="font-size:11px;color:#2a5a35;margin-bottom:12px">Legend behaviour. 30 days no stop 👑</div>
        <div style="background:#1a3a22;border-radius:10px;padding:8px;font-size:12px;color:#4ade80;cursor:pointer">Cheer them 🎉</div>
    </div>

    {{-- Feed Grid --}}
    <div class="feed-grid">
        @foreach($logs as $log)
        <div class="feed-card">
            <div class="feed-top">
                <div class="feed-av">👤</div>
                <div class="feed-meta">
                    <div class="feed-name">
                        @if($incognito)
                            Anonymous Hustler 👤
                        @else
                            @ {{ $log->user->profile->username ?? $log->user->name }}
                        @endif
                    </div>
                    <div class="feed-time">{{ $log->created_at->diffForHumans() }}</div>
                </div>
                <div class="streak-pill">🔥 {{ rand(5, 50) }} days</div>
            </div>
            <div class="feed-task">Logged: {{ $log->task_text }} 🚀</div>
            @if($log->proof_url)
            <div style="background:#161616;border-radius:12px;max-height:250px;overflow:hidden;margin-bottom:10px;border:1px solid #1e1e1e">
                @php
                    $extension = pathinfo($log->proof_url, PATHINFO_EXTENSION);
                    $isImage = in_array(strtolower($extension), ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                    $isVideo = in_array(strtolower($extension), ['mp4', 'mov', 'avi', 'webm']);
                @endphp
                
                @if($isImage)
                    <img src="{{ $log->proof_url }}" style="width:100%;height:100%;object-fit:cover">
                @elseif($isVideo)
                    <video src="{{ $log->proof_url }}" controls style="width:100%;max-height:250px"></video>
                @else
                    <div style="padding:20px;text-align:center;font-size:11px;color:#444">Attachment: {{ $extension }}</div>
                @endif
            </div>
            @endif
            <div class="feed-ai">"Nice one! Consistency is key. You dey do well 💪✨"</div>
            <div class="feed-actions">
                <form action="{{ route('feed.cheer', $log->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="feed-btn cheer" style="background:none;border:none;padding:0;cursor:pointer">🎉 Cheer · {{ rand(1, 20) }}</button>
                </form>
                <div class="feed-btn">💬 Reply</div>
                <div class="feed-btn">🔁 Repost</div>
            </div>
        </div>
        @endforeach

        @if($logs->isEmpty())
            <div class="caption" style="text-align:center;padding:40px 0">No activity yet. Be the first to log a win!</div>
        @endif
    </div>
</div>
@endsection
