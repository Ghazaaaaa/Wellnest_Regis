<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Jobs\SendEmailVerificationMailJob;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use RateLimiter;

class EmailVerificationNotificationController extends Controller
{
    /**
     * Send a new email verification notification.
     */
    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();

        // Cek apakah email sudah terverifikasi
        if ($user->hasVerifiedEmail()) {
            return redirect()->intended(RouteServiceProvider::HOME);
        }

        $key = 'email-verification:' . $user->id;
        if (RateLimiter::tooManyAttempts($key, 1)) {
            return back()->withErrors([
                'email' => 'Too many requests. Please wait before requesting again.'
            ]);
        }

        RateLimiter::hit($key, 60); 

        SendEmailVerificationMailJob::dispatch($user)->onQueue('high');

        return back()->with('status', 'verification-link-sent');
    }
}
