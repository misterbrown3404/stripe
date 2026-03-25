<x-guest-layout>
    <div class="auth-title">Welcome Back</div>
    <div class="auth-sub">Log in to keep your streak alive.</div>

    @if ($errors->any())
        <div style="color: #ef4444; font-size: 12px; margin-bottom: 20px;">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div>
            <label for="email">Email Address</label>
            <input id="email" type="email" name="email" :value="old('email')" required autofocus />
        </div>

        <div>
            <label for="password">Password</label>
            <input id="password" type="password" name="password" required />
        </div>

        <button type="submit" class="btn btn-green" style="width: 100%">Log In</button>

        <div class="auth-links">
            <a class="auth-link" href="{{ route('register') }}">Need an account?</a>
            @if (Route::has('password.request'))
                <a class="auth-link" href="{{ route('password.request') }}">Forgot password?</a>
            @endif
        </div>
    </form>
</x-guest-layout>
