<div class="topbar" style="padding-bottom:{{ $paddingBottom ?? '14' }}px">
    @if(isset($greeting))
        <div>
            <div style="font-size:11px;color:#444;margin-bottom:2px">{{ $greeting }}</div>
            <div style="font-size:16px;font-weight:600;color:#fff">{{ $name ?? (Auth::check() ? Auth::user()->name : 'User') }} 👋</div>
        </div>
    @else
        <div class="topbar-title">{{ $title ?? '' }}</div>
    @endif

    <div class="topbar-right">
        @if(isset($pill))
            <div class="pill"><div class="dot-green"></div>{{ $pill }}</div>
        @endif
        @if(isset($badge))
            <div style="background:#0b1a10;border:1px solid #1a3a22;border-radius:20px;padding:4px 10px;font-size:10px;color:#4ade80">{{ $badge }}</div>
        @endif
        @if(isset($avatar))
            <div class="av-sm" style="position:relative">👤
                <div class="notif-dot"></div>
            </div>
        @endif
    </div>
</div>
