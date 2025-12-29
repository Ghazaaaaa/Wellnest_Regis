<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use App\Notifications\SendTwoFactorCode;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        $user = $request->user();
        $currentIp = $request->ip();

        
        if($user->hasRole('admin')){
            return redirect()->route('admin.dashboard');
        }
        if($user->hasRole('event-team')){
            return redirect()->route('admin.dashboard');
        }
        if($user->hasRole('business-team')){
            return redirect()->route('admin.dashboard');
        }
        // if($user->hasRole('exhibitor')){
        //     return redirect()->route('event-closed');
        // }

        // 2FA
        // if (is_null($user->two_factor_last_verified_at)) {
        //     $user->update([
        //         'two_factor_last_verified_at' => now(),
        //         'last_login_ip' => $currentIp,
        //     ]);
    
        //     return redirect()->intended(RouteServiceProvider::HOME);
        // }

        // // New IP
        // if ($user->last_login_ip !== $currentIp) {
        //     $user->generateTwoFactorCode();
        //     $user->notify(new SendTwoFactorCode());
    
        // }
        // End of 2FA

        // // Jika sudah lebih dari 3 hari sejak verifikasi terakhir, minta 2FA
        // if (now()->diffInDays($user->two_factor_last_verified_at) >= 3) {
        //     $user->generateTwoFactorCode();
        //     $user->notify(new SendTwoFactorCode());

        // }

        $user->update(['last_login_ip' => $currentIp]);

        return redirect()->intended(RouteServiceProvider::HOME);
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
