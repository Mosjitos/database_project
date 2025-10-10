<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        $user = $request->user();
        $tab = $request->query('tab', 'info'); // Default tab
        $status = $request->query('status', 'all'); // Default filter

        // ดึงข้อมูลตามแท็บ
        $orders = collect();
        $paymentMethods = collect();

        if ($tab === 'orders') {
            // Mock orders 
            $orders = collect([
                [
                    'id' => 1001,
                    'date' => '2025-10-05',
                    'total' => 49.99,
                    'status' => 'completed',
                    'items' => [
                        [
                            'game' => 'Elden Ring',
                            'key' => 'ABCD-EFGH-IJKL-MNOP',
                            'price' => 49.99,
                        ],
                    ],
                ],
                [
                    'id' => 1002,
                    'date' => '2025-09-28',
                    'total' => 19.99,
                    'status' => 'pending',
                    'items' => [
                        [
                            'game' => 'Hades II',
                            'key' => 'WXYZ-1234-ABCD-5678',
                            'price' => 19.99,
                        ],
                    ],
                ],
            ]);

            // รองรับ filter ด้วย
            if ($status !== 'all') {
                $orders = $orders->where('status', $status);
            }
        }


        if ($tab === 'payments') {
            $paymentMethods = $user->paymentMethods ?? collect();
        }

        return view('profile.edit', compact('user', 'tab', 'orders', 'status', 'paymentMethods'));
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
