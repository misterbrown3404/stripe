@extends('layouts.app')
@section('title', 'StreakVibe — Connect Socials')
@section('hide_nav', 'true')

@section('content')
<div class="ob-screen">
    <div class="ob-progress">
        <div class="ob-dot done"></div>
        <div class="ob-dot done"></div>
        <div class="ob-dot done"></div>
        <div class="ob-dot"></div>
    </div>

    <div class="sc-big-card">
        <div style="font-size:40px;margin-bottom:12px">𝕏</div>
        <div class="sc-name" style="font-size:20px;font-weight:700">
            @if(isset($connections['twitter-oauth-2']))
                Linked: {{ $connections['twitter-oauth-2'] }}
            @else
                Connect Your X
            @endif
        </div>
        <div class="sc-desc" style="font-size:12px;opacity:0.7;margin:8px 0 16px">Connect so your wins go show on your TL automatically and keep you accountable.</div>
        @if(isset($connections['twitter-oauth-2']))
            <div class="btn btn-outline" style="border-color:#4ade80;color:#4ade80;pointer-events:none">✓ Connected to X</div>
        @else
            <a href="{{ route('social.redirect', ['provider' => 'twitter-oauth-2']) }}" class="btn btn-green">Connect X account</a>
        @endif
    </div>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-top:16px">
        <div class="social-card mini">
            <div style="font-size:24px">📸</div>
            <div class="sc-name">Instagram</div>
            <div class="sc-connect">Soon</div>
        </div>
        <div class="social-card mini">
            <div style="font-size:24px">💼</div>
            <div class="sc-name">LinkedIn</div>
            <div class="sc-connect">Soon</div>
        </div>
        <div class="social-card mini" 
             @if(!isset($connections['tiktok'])) onclick="window.location.href='{{ route('social.redirect', ['provider' => 'tiktok']) }}'" @endif 
             style="cursor:pointer">
            <div style="font-size:24px">🎵</div>
            <div class="sc-name">TikTok</div>
            <div class="sc-connect" style="color:#4ade80">
                @if(isset($connections['tiktok']))
                    {{ '@' . $connections['tiktok'] }}
                @else
                    Connect
                @endif
            </div>
        </div>
    </div>

    <div style="margin-top:auto;padding-top:16px">
        <a href="{{ route('onboarding.tutorial') }}" class="btn btn-green">Done, let's go!</a>
        <a href="{{ route('onboarding.tutorial') }}" class="btn-ghost">Skip for now →</a>
    </div>
</div>
@endsection
