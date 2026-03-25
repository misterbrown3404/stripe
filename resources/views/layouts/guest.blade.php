<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=0">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'StreakVibe') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
        
        <!-- Styles -->
        <link rel="stylesheet" href="{{ asset('css/streakVibe.css') }}">
        <style>
            body { background: #0a0a0a; display: flex; align-items: center; justify-content: center; min-height: 100vh; margin: 0; font-family: 'Inter', sans-serif; }
            .auth-card { background: #111; border: 1px solid #1a1a1a; border-radius: 24px; padding: 32px; width: 100%; max-width: 400px; }
            .auth-logo { font-size: 40px; text-align: center; margin-bottom: 24px; }
            .auth-title { color: #fff; font-size: 20px; font-weight: 700; text-align: center; margin-bottom: 8px; }
            .auth-sub { color: #444; font-size: 13px; text-align: center; margin-bottom: 32px; }
            label { color: #666; font-size: 12px; font-weight: 600; display: block; margin-bottom: 8px; }
            input[type="email"], input[type="password"], input[type="text"] { width: 100%; background: #161616; border: 1px solid #222; border-radius: 12px; padding: 14px; color: #fff; font-size: 14px; margin-bottom: 20px; outline: none; transition: 0.2s; }
            input:focus { border-color: #4ade80; box-shadow: 0 0 0 2px rgba(74, 222, 128, 0.1); }
            .auth-links { display: flex; justify-content: space-between; align-items: center; margin-top: 16px; }
            .auth-link { color: #444; font-size: 12px; text-decoration: none; }
            .auth-link:hover { color: #4ade80; }
        </style>
    </head>
    <body>
        <div class="auth-card">
            <div class="auth-logo">🔥</div>
            {{ $slot }}
        </div>
    </body>
</html>
