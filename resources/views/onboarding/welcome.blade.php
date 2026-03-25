@extends('layouts.app')
@section('title', 'StreakVibe — Welcome')
@section('hide_nav', 'true')

@section('content')
<div class="ob-screen">
    <div class="ob-progress">
        <div class="ob-dot done"></div>
        <div class="ob-dot"></div>
        <div class="ob-dot"></div>
        <div class="ob-dot"></div>
    </div>

    <div style="text-align:center;padding:20px 0 24px">
        <div style="font-size:56px;margin-bottom:16px">🔥</div>
        <div class="ob-title" style="font-size:24px;margin-bottom:10px">Build Your Streak 🔥</div>
        <div class="ob-sub" style="font-size:16px;line-height:1.4">Turn daily grind<br>to career wins.</div>
    </div>

    <div style="margin-top:auto">
        <a href="{{ route('register') }}" class="btn btn-green">Get Started</a>
        <a href="{{ route('login') }}" class="btn-ghost">I get account already</a>
    </div>
</div>
@endsection
