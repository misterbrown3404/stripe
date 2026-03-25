@extends('layouts.app')
@section('title', 'StreakVibe — How it Works')
@section('hide_nav', 'true')

@section('content')
<div class="ob-screen">
    <div id="tutorial-slides">
        <!-- Slide 1 -->
        <div class="tut-slide active" data-index="0">
            <div style="font-size:64px;margin-bottom:24px">📝</div>
            <div class="ob-title">Log Daily Wins</div>
            <div class="ob-sub">Log your task every day to keep your streak burning hot. No break am o! 🔥</div>
        </div>

        <!-- Slide 2 -->
        <div class="tut-slide" data-index="1" style="display:none">
            <div style="font-size:64px;margin-bottom:24px">🗣️</div>
            <div class="ob-title">AI Support</div>
            <div class="ob-sub">Our AI go cheer you up in proper Pidgin and give you points as you dey grind. 💻</div>
        </div>

        <!-- Slide 3 -->
        <div class="tut-slide" data-index="2" style="display:none">
            <div style="font-size:64px;margin-bottom:24px">🚨</div>
            <div class="ob-title">Public Shame</div>
            <div class="ob-sub">Miss 3 days in a row? We go post "Top Loser" for your X handle. Stay focused! 😂</div>
        </div>
    </div>

    <div class="ob-progress" style="margin-top:24px">
        <div class="ob-dot active" data-dot="0"></div>
        <div class="ob-dot" data-dot="1"></div>
        <div class="ob-dot" data-dot="2"></div>
    </div>

    <div style="margin-top:auto;padding-top:16px">
        <button id="nextBtn" class="btn btn-green w-full" onclick="nextSlide()">Next</button>
        <a id="finishBtn" href="{{ route('home') }}" class="btn btn-green w-full" style="display:none">Start My Journey!</a>
    </div>
</div>

<script>
let currentSlide = 0;
const slides = document.querySelectorAll('.tut-slide');
const dots = document.querySelectorAll('.ob-dot');
const nextBtn = document.getElementById('nextBtn');
const finishBtn = document.getElementById('finishBtn');

function nextSlide() {
    slides[currentSlide].style.display = 'none';
    dots[currentSlide].classList.remove('active');
    
    currentSlide++;
    
    if (currentSlide === slides.length - 1) {
        nextBtn.style.display = 'none';
        finishBtn.style.display = 'block';
    }
    
    slides[currentSlide].style.display = 'block';
    dots[currentSlide].classList.add('active');
}
</script>

<style>
.tut-slide {
    text-align: center;
    animation: fadeIn 0.5s ease;
}
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}
.ob-dot.active {
    background: #00ff88;
    box-shadow: 0 0 10px #00ff88;
}
</style>
@endsection
