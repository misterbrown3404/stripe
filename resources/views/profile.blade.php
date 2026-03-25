@extends('layouts.app')
@section('title', 'StreakVibe — Profile')

@section('content')
<div class="screen-content" style="padding:0 20px">
    {{-- Profile Header --}}
    <div class="prof-header">
        <div class="prof-av">👤</div>
        <div style="font-size:16px;font-weight:600;color:#fff;margin-bottom:3px">{{ $user->name }}</div>
        <div style="font-size:11px;color:#444;margin-bottom:14px">{{ $profile->role }} · Since {{ $user->created_at->format('M Y') }}</div>
        <div class="stats-3">
            <div class="stat-box">
                <div class="stat-n" style="color:#fb923c">🔥{{ $streak->current_streak }}</div>
                <div class="stat-l">Streak</div>
            </div>
            <div class="stat-box">
                <div class="stat-n">1,240</div>
                <div class="stat-l">Points</div>
            </div>
            <div class="stat-box">
                <div class="stat-n">{{ $badges->count() }}</div>
                <div class="stat-l">Badges</div>
            </div>
        </div>
    </div>

    {{-- Badges --}}
    <div class="label" style="margin-bottom:10px">Badges</div>
    <div class="badge-row">
        @foreach($badges as $badge)
        <div class="badge"><span class="badge-ico">{{ $badge->icon }}</span><div class="badge-l earned">{{ $badge->name }}</div></div>
        @endforeach
        @if($badges->isEmpty())
        <div class="badge"><span class="badge-ico">🔥</span><div class="badge-l earned">First Flame</div></div>
        <div class="badge" style="opacity:.4"><span class="badge-ico">💪</span><div class="badge-l">7-Day Hero</div></div>
        @endif
    </div>

    {{-- Streak Calendar --}}
    <div class="label" style="margin-bottom:10px">Streak calendar</div>
    <div class="card" style="margin-bottom:20px;padding:14px">
        <div style="display:grid;grid-template-columns:repeat(7,1fr);gap:4px">
            <div style="font-size:8px;color:#333;text-align:center">M</div>
            <div style="font-size:8px;color:#333;text-align:center">T</div>
            <div style="font-size:8px;color:#333;text-align:center">W</div>
            <div style="font-size:8px;color:#333;text-align:center">T</div>
            <div style="font-size:8px;color:#333;text-align:center">F</div>
            <div style="font-size:8px;color:#333;text-align:center">S</div>
            <div style="font-size:8px;color:#333;text-align:center">S</div>

            @for($i=0; $i<21; $i++)
            <div style="height:18px;border-radius:4px;background:{{ $i < 15 ? '#1a3a22' : ($i == 18 ? '#4ade80' : '#161616') }};border:1px solid {{ $i < 15 ? '#1a3a22' : '#1e1e1e' }}"></div>
            @endfor
        </div>
        <div style="display:flex;gap:12px;margin-top:10px;align-items:center">
            <div style="display:flex;align-items:center;gap:5px"><div style="width:10px;height:10px;background:#1a3a22;border-radius:2px"></div><span style="font-size:10px;color:#333">Logged</span></div>
            <div style="display:flex;align-items:center;gap:5px"><div style="width:10px;height:10px;background:#4ade80;border-radius:2px"></div><span style="font-size:10px;color:#333">Today</span></div>
            <div style="display:flex;align-items:center;gap:5px"><div style="width:10px;height:10px;background:#161616;border:1px solid #1e1e1e;border-radius:2px"></div><span style="font-size:10px;color:#333">Missed</span></div>
        </div>
    </div>

    {{-- Social & Sharing --}}
    <div class="label" style="margin-bottom:10px">Social & sharing</div>
    <form action="{{ route('profile.settings.update') }}" method="POST" id="socialSettingsForm">
        @csrf
        <div class="card" style="margin-bottom:16px;padding:14px">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px">
                <div>
                    <div style="font-size:13px;color:#fff;font-weight:500">Auto-push wins</div>
                    <div style="font-size:10px;color:#333;margin-top:2px">Share every win to connected socials</div>
                </div>
                <div class="tog {{ $profile->auto_post ? 'on' : '' }}" onclick="toggleSetting(this, 'auto_post_input')"></div>
                <input type="checkbox" name="auto_post" id="auto_post_input" style="display:none" {{ $profile->auto_post ? 'checked' : '' }}>
            </div>
            
            <div style="display:flex;justify-content:space-between;align-items:center">
                <div>
                    <div style="font-size:13px;color:#fff;font-weight:500">Public Shame Mode</div>
                    <div style="font-size:10px;color:#333;margin-top:2px">Miss 3 days? We post "Top Loser" alert 😂</div>
                </div>
                <div class="tog {{ $profile->shame_mode ? 'on' : '' }}" onclick="toggleSetting(this, 'shame_mode_input')"></div>
                <input type="checkbox" name="shame_mode" id="shame_mode_input" style="display:none" {{ $profile->shame_mode ? 'checked' : '' }}>
            </div>
        </div>
    </form>

    <div class="card" style="margin-bottom:16px;padding:6px 14px">
        <div class="soc-row">
            <div class="soc-ico">𝕏</div>
            <div class="soc-info">
                <div class="soc-name">X (Twitter)</div>
                <div class="soc-status">@ {{ $profile->username }} · Connected ✓</div>
            </div>
            <span style="font-size:11px;color:#333;cursor:pointer">Revoke</span>
        </div>
        <div class="soc-row">
            <div class="soc-ico">📸</div>
            <div class="soc-info">
                <div class="soc-name">Instagram</div>
                <div class="soc-status off">Not connected</div>
            </div>
            <span style="font-size:11px;color:#4ade80;cursor:pointer">Connect</span>
        </div>
    </div>

    <script>
    function toggleSetting(el, inputId) {
        const input = document.getElementById(inputId);
        el.classList.toggle('on');
        input.checked = el.classList.contains('on');
        
        // Auto-submit after small delay
        setTimeout(() => {
            document.getElementById('socialSettingsForm').submit();
        }, 300);
    }
    </script>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn btn-outline" style="width:100%;border-color:#300;color:#933;margin-bottom:24px">Sign Out</button>
    </form>

    {{-- Premium CTA --}}
    <a href="{{ url('/premium') }}" class="card-green" style="margin-bottom:24px;cursor:pointer;display:flex;align-items:center;justify-content:space-between;text-decoration:none">
        <div>
            <div style="font-size:14px;color:#4ade80;font-weight:600;margin-bottom:3px">Go Premium 👑</div>
            <div style="font-size:11px;color:#2a5a35">Unlimited tasks · Streak saver · Better AI</div>
        </div>
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#4ade80" stroke-width="2"><path d="m9 18 6-6-6-6"/></svg>
    </a>
</div>
@endsection
