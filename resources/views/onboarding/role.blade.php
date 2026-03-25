@extends('layouts.app')
@section('title', 'StreakVibe — Who You Be?')
@section('hide_nav', 'true')

@section('content')
<div class="ob-screen">
    <div class="ob-progress">
        <div class="ob-dot done"></div>
        <div class="ob-dot done"></div>
        <div class="ob-dot"></div>
        <div class="ob-dot"></div>
    </div>

    <div class="ob-title">Who you be?</div>
    <div class="ob-sub">Help us suggest the right tasks for your hustle.</div>

    <form id="roleForm" action="{{ route('onboarding.role.store') }}" method="POST">
        @csrf
        <input type="hidden" name="role" id="selectedRole" value="Student">
        
        <div class="role-container">
            <div class="role-card sel" onclick="selectRole(this, 'Student')">
                <div class="role-ico">🎓</div>
                <div>
                    <div class="role-name">Student</div>
                    <div class="role-desc">UNILAG, ABU, anywhere wey you dey</div>
                </div>
            </div>
            <div class="role-card" onclick="selectRole(this, 'Corper')">
                <div class="role-ico">🪖</div>
                <div>
                    <div class="role-name">Corper</div>
                    <div class="role-desc">NYSC and still building</div>
                </div>
            </div>
            <div class="role-card" onclick="selectRole(this, 'Side Hustler')">
                <div class="role-ico">💼</div>
                <div>
                    <div class="role-name">Side Hustler</div>
                    <div class="role-desc">Full-time grind, part-time sleep</div>
                </div>
            </div>
        </div>

        <div style="margin-top:auto;padding-top:16px">
            <button type="submit" class="btn btn-green w-full">Continue</button>
        </div>
    </form>
</div>

<script>
function selectRole(el, role) {
    document.querySelectorAll('.role-card').forEach(c => c.classList.remove('sel'));
    el.classList.add('sel');
    document.getElementById('selectedRole').value = role;
}
</script>
@endsection
