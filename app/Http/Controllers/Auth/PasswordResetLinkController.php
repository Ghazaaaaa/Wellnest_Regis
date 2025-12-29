<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Jobs\SendPasswordResetLinkMailJob;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\View\View;
use RateLimiter;

class PasswordResetLinkController extends Controller
{
    /**
     * Display the password reset link request view.
     */
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Handle an incoming password reset link request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */

     public function store(Request $request): RedirectResponse
     {
         $validated = $request->validate([
             'email' => ['required', 'email'],
         ]);
     
         $email = strtolower($validated['email']);
         $key = 'password-reset:' . sha1($email);
     
         if (RateLimiter::tooManyAttempts($key, 1)) {
             $seconds = RateLimiter::availableIn($key);
             return back()->withErrors([
                 'email' => "Please wait {$seconds} seconds before retrying.",
             ])->withInput();
         }
     
         RateLimiter::hit($key, 60); 
     
         // Dispatch job ke queue prioritas tinggi
         SendPasswordResetLinkMailJob::dispatch($email)->onQueue('high');
     
         return back()->with('status', __('If your email is registered, we have sent a reset link.'));
     }
}
