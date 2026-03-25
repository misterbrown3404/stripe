<?php

namespace App\Http\Controllers;

  use App\Models\SocialConnection;
  use Illuminate\Http\Request;
  use Illuminate\Support\Facades\Auth;
  use Laravel\Socialite\Facades\Socialite;

  class SocialController extends Controller
  {
      public function redirect($provider)
      {
          return Socialite::driver($provider)->redirect();
      }

      public function callback($provider)
      {
          try {
              $user = Socialite::driver($provider)->user();
              
              SocialConnection::updateOrCreate(
                  ['user_id' => Auth::id(), 'platform' => $provider],
                  [
                      'access_token' => $user->token,
                      'username' => $user->getNickname() ?? $user->getName(),
                  ]
              );

              return redirect()->route('onboarding.social')->with('success', "Connected to {$provider}!");
          } catch (\Exception $e) {
              return redirect()->route('onboarding.social')->with('error', "Failed to connect to {$provider}: " . $e->getMessage());
          }
      }
  }
