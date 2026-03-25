<x-guest-layout>
    <div class="auth-title">Join StreakVibe</div>
    <div class="auth-sub">Start your consistency journey today.</div>

    @if ($errors->any())
        <div style="color: #ef4444; font-size: 12px; margin-bottom: 20px;">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div>
            <label for="name">Full Name</label>
            <input id="name" type="text" name="name" :value="old('name')" required autofocus />
        </div>

        <div>
            <label for="email">Email Address</label>
            <input id="email" type="email" name="email" :value="old('email')" required />
        </div>

        <div>
            <label for="password">Password</label>
            <input id="password" type="password" name="password" required />
        </div>

        <div>
            <label for="password_confirmation">Confirm Password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required />
        </div>

        <button type="submit" class="btn btn-green" style="width: 100%">Create Account</button>

        <div class="auth-links">
            <a class="auth-link" href="{{ route('login') }}">Already have an account?</a>
        </div>
    </form>
</x-guest-layout>
