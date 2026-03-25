<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Subscription;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SubscriptionController extends Controller
{
    public function checkout(Request $request)
    {
        $user = Auth::user();
        $amount = $request->plan == 'yearly' ? 2400000 : 250000; // in kobo

        $response = Http::withToken(config('services.paystack.secret_key'))
            ->post(config('services.paystack.payment_url') . '/transaction/initialize', [
                'email' => $user->email,
                'amount' => $amount,
                'callback_url' => route('subscription.callback'),
                'metadata' => [
                    'user_id' => $user->id,
                    'plan' => $request->plan
                ]
            ]);

        if ($response->successful()) {
            return redirect($response->json()['data']['authorization_url']);
        }

        return back()->with('error', 'Paystack initialization failed. Try again.');
    }

    public function callback(Request $request)
    {
        $reference = $request->reference;

        $response = Http::withToken(config('services.paystack.secret_key'))
            ->get(config('services.paystack.payment_url') . "/transaction/verify/{$reference}");

        if ($response->successful() && $response->json()['data']['status'] == 'success') {
            $data = $response->json()['data'];
            $metadata = $data['metadata'];

            Subscription::updateOrCreate(
                ['user_id' => $metadata['user_id']],
                [
                    'paystack_id' => $data['id'],
                    'status' => 'active',
                    'expires_at' => $metadata['plan'] == 'yearly' ? now()->addYear() : now()->addMonth()
                ]
            );

            return redirect()->route('home')->with('success', 'Welcome to StreakVibe Premium! 👑');
        }

        return redirect()->route('premium')->with('error', 'Payment verification failed.');
    }
}
