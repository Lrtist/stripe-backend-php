<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Stripe\StripeClient;

class StripeController extends Controller
{
    public function connectionToken()
    {
        $stripe = new StripeClient(env('STRIPE_SECRET_KEY'));
        $token = $stripe->terminal->connectionTokens->create();
        return response()->json([
            'success' => true,
            'data' => $token->secret
        ]);
    }

    public function createPaymentIntent(Request $request)
    {
        try {
            $amount = $request->input('amount');
            $currency = $request->input('currency');

            $stripe = new StripeClient(env('STRIPE_SECRET_KEY'));
            $paymentIntent = $stripe->paymentIntents->create([
                'amount' => round($amount * 100),
                'currency' => strtolower($currency),
                'payment_method_types' => ['card_present'],
                'capture_method' => 'automatic',
            ]);

            return response()->json([
                'success' => true,
                'client_secret' => $paymentIntent->client_secret,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}