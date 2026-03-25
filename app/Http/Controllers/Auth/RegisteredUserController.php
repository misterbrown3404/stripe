<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Illuminate\Support\Facades\Mail;
use App\Mail\WelcomeEmail;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // Create initial profile and streak
        \App\Models\Profile::create([
            'user_id' => $user->id,
            'username' => strtolower(str_replace(' ', '_', $user->name . rand(10, 99))),
            'role' => 'New User',
        ]);

        \App\Models\Streak::create([
            'user_id' => $user->id,
            'current_streak' => 0,
            'longest_streak' => 0,
        ]);

        event(new Registered($user));

        // Send Welcome Email
        Mail::to($user->email)->send(new WelcomeEmail($user));

        Auth::login($user);

        return redirect(route('onboarding.role', absolute: false));
    }
}
