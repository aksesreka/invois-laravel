<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Log;
use App\Models\Payment;
use App\Models\Business;
use Carbon\Carbon;

class SubscriptionController extends Controller
{
    public function index() {
        return view('subscription.index');
    }

    public function create(Request $request) {
        $user = Auth::user();
        $business = $user->business;

        // 1. DETERMINE PRICE
        $plan = $request->plan;   // 'regular' or 'premium'
        $cycle = $request->cycle; // 'monthly' or 'yearly'
        $amount = 0;

        if ($plan == 'regular') {
            $amount = ($cycle == 'yearly') ? 100.00 : 10.00;
        } elseif ($plan == 'premium') {
            $amount = ($cycle == 'yearly') ? 150.00 : 15.00;
        }

        // Validate
        if ($amount == 0) return back()->with('error', 'Invalid plan selected');

        // 2. CREATE ORDER
        $orderId = 'SUB-' . time() . '-' . $business->id;

        Payment::create([
            'business_id' => $business->id,
            'reference_id' => $orderId,
            'tier_plan' => $plan,
            'billing_cycle' => $cycle, // <--- New Field
            'amount' => $amount,
            'status' => 'pending'
        ]);

        // 3. CHIP-IN PAYLOAD (FIXED)
        $payload = [
            'brand_id' => env('CHIPIN_BRAND_ID'),
            // 'client_email' => ...  <-- REMOVE THIS OLD LINE

            // ADD THIS NEW 'client' BLOCK
            'client' => [
                'email' => $user->email,
                'phone' => $business->phone ?? '0123456789', // Phone is usually required
                'full_name' => $user->name,
            ],

            'client_ip' => $request->ip(),
            'purchase' => [
                'currency' => 'MYR',
                'products' => [
                    [
                        'name' => ucfirst($plan) . ' Tier (' . ucfirst($cycle) . ')',
                        'price' => $amount * 100, // Price in cents
                        'quantity' => 1
                    ]
                ],
                'billing' => [
                    'firstname' => $user->name,
                    'email' => $user->email,
                ]
            ],
            'reference' => $orderId,
            'success_callback' => route('subscription.return'),
            'failure_callback' => route('subscription.return'),
            'cancel_callback' => route('subscription.return'),
            'callback_url' => route('subscription.callback')
        ];

        // Send to Chip-In
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . env('CHIPIN_API_KEY')
        ])->post(env('CHIPIN_URL'), $payload);

        if ($response->successful()) {
            return redirect($response->json()['checkout_url']);
        }

        return back()->with('error', 'Payment gateway error: ' . $response->body());
    }

    // AUTOMATIC ASSIGNMENT LOGIC
    public function callback(Request $request) {
            // LOGGING: This saves exactly what Chip-In sends to storage/logs/laravel.log
            Log::info('------------------------------------------');
            Log::info('🔴 WEBHOOK HIT (Background):', $request->all());

            // Adjust these keys based on what we see in the logs later
            $status = $request->input('status');
            $reference = $request->input('reference');

            // If Chip-In uses 'id' instead of 'reference', fallback:
            if (!$reference) $reference = $request->input('id');

            $payment = Payment::where('reference_id', $reference)->first();

            if ($payment) {
                Log::info("✅ Payment Found: ID " . $payment->id);

                if ($status == 'paid' || $status == 'success') { // Check for 'success' too

                    // UPDATE PAYMENT
                    $payment->update(['status' => 'paid']);

                    // UPDATE BUSINESS TIER
                    $business = Business::find($payment->business_id);

                    // Calculate Expiry
                    $currentExpiry = $business->subscription_expires_at ? Carbon::parse($business->subscription_expires_at) : now();
                    if ($currentExpiry->isPast()) $currentExpiry = now();

                    $newExpiry = ($payment->billing_cycle == 'yearly')
                        ? $currentExpiry->addYear()
                        : $currentExpiry->addMonth();

                    $business->update([
                        'tier' => $payment->tier_plan,
                        'subscription_expires_at' => $newExpiry
                    ]);

                    Log::info("🚀 UPGRADE SUCCESS: {$business->id} to {$payment->tier_plan}");
                } else {
                    Log::warning("⚠️ Payment status was: " . $status);
                }
            } else {
                Log::error("❌ Payment Record NOT FOUND for reference: " . $reference);
            }

            return response('OK', 200);
        }

    public function returnUrl(Request $request) {
            Log::info('🟢 USER RETURNED (Redirect):', $request->all());

            // Optional: If Webhook is slow, we can try to update here too (Securely)
            // But for now, let's just see if they get here.

            return redirect()->route('dashboard')->with('success', 'Payment processed! If your plan hasn\'t updated yet, please refresh in a moment.');
        }
}
