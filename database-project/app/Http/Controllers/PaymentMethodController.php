<?php

namespace App\Http\Controllers;

use App\Models\PaymentMethod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;

class PaymentMethodController extends Controller
{
    /**
     * Store a newly created payment method
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'cardholder_name' => 'required|string|max:255',
            'card_number' => [
                'required',
                'string',
                'regex:/^\d{13,19}$/',
                'unique:payment_methods,card_number'
            ],
            'expiry_date' => [
                'required',
                'string',
                'regex:/^\d{2}\/\d{2}$/',
            ],
        ], [
            'card_number.regex' => 'Card number must be between 13–19 digits',
            'expiry_date.regex' => 'Expiry date must be in MM/YY format',
        ]);


        // Encrypt sensitive data
        $validated['card_number'] = Crypt::encryptString($validated['card_number']);
        $validated['expiry_date'] = Crypt::encryptString($validated['expiry_date']);
        $validated['cvv']  = Crypt::encryptString($request->cvv);
        $validated['user_id'] = Auth::id();

        PaymentMethod::create($validated);

        return redirect()->route('profile.edit', ['tab' => 'payments'])
            ->with('status', 'card-added');
    }

    /**
     * Delete a payment method
     */
    public function destroy(PaymentMethod $paymentMethod)
    {
        // Check if user owns this payment method
        if ($paymentMethod->user_id !== Auth::id()) {
            abort(403);
        }

        $paymentMethod->delete();

        return redirect()->route('profile.edit', ['tab' => 'payments'])
            ->with('status', 'card-deleted');
    }
}