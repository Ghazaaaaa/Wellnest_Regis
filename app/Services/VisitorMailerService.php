<?php

namespace App\Services;

use App\Mail\VisitorQrMail;
use App\Models\Visitor;
use App\Models\VisitorOrder;
use App\Models\VisitorVisitorQr;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

class VisitorMailerService
{
    /**
     * Send QR code email to visitor
     */
    public function sendQrMail(VisitorVisitorQr $visitorVisitorQr, $loginLink = null, $qrUrl = null)
    {
        // Generate login link if not provided
        if (!$loginLink) {
            $loginLink = $this->generateLoginLink(
                $visitorVisitorQr->visitor_id,
                $visitorVisitorQr->visitor_order_id
            );
        }

        // Generate QR URL if not provided
        if (!$qrUrl) {
            $qrUrl = route('email.qr', ['id' => $visitorVisitorQr->id]);
        }

        // Send email with both login link and QR URL
        Mail::send('emails.visitor.qr', [
            'visitorVisitorQr' => $visitorVisitorQr,
            'loginLink' => $loginLink,
            'qrUrl' => $qrUrl, // Add QR URL to email data
            'visitor' => $visitorVisitorQr->visitor,
            'order' => $visitorVisitorQr->visitorOrder,
            'product' => $visitorVisitorQr->visitorOrderDetail->visitorProduct ?? null,
        ], function ($message) use ($visitorVisitorQr) {
            $message->to($visitorVisitorQr->visitor->email)
                ->subject('QR Code - Wellnest Festival Event Registration');
        });
    }

    /**
     * Alternative method for sending QR email with all parameters
     */
    public function sendQrMailWithParams(VisitorVisitorQr $visitorVisitorQr, $loginLink = null, $qrUrl = null)
    {
        return $this->sendQrMail($visitorVisitorQr, $loginLink, $qrUrl);
    }

    /**
     * Generate a unique login token
     */
    private function generateLoginToken(int $visitorId, int $orderId): string
    {
        // Create a unique token using visitor ID, order ID, timestamp, and random bytes
        $data = $visitorId . '|' . $orderId . '|' . now()->timestamp . '|' . bin2hex(random_bytes(16));
        return Hash::make($data);
    }

    /**
     * Store token in cache with expiration
     */
    private function storeToken(string $token, int $visitorId, int $orderId): void
    {
        // Store token data in cache for 30 days
        Cache::put(
            'visitor_login_token_' . $token,
            [
                'visitor_id' => $visitorId,
                'order_id' => $orderId,
                'created_at' => now()->timestamp,
                'token' => $token
            ],
            now()->addDays(30) // Token valid for 30 days
        );
    }

    /**
     * Generate signed login link with token for email
     */
    public function generateLoginLink(int $visitorId, int $orderId): string
    {
        $cacheKey = "login_link_{$visitorId}_{$orderId}";

        // Check if link already exists in cache
        if (Cache::has($cacheKey)) {
            return Cache::get($cacheKey);
        }

        // Generate a unique token
        $token = $this->generateLoginToken($visitorId, $orderId);

        // Store the token in cache
        $this->storeToken($token, $visitorId, $orderId);

        // Generate signed URL with token
        $link = URL::temporarySignedRoute(
            'visitor.auto-login',
            Carbon::now()->addDays(30),
            ['token' => $token]
        );

        // Store the link in cache for reuse
        Cache::put($cacheKey, $link, now()->addDays(30));

        return $link;
    }

    /**
     * Generate QR URL for a visitor QR record
     */
    public function generateQrUrl(VisitorVisitorQr $visitorVisitorQr): string
    {
        return route('email.qr', ['id' => $visitorVisitorQr->id]);
    }

    /**
     * Validate and retrieve token data
     */
    private function validateToken(string $token): ?array
    {
        $cacheKey = 'visitor_login_token_' . $token;
        $tokenData = Cache::get($cacheKey);

        if (!$tokenData) {
            return null; // Token expired or doesn't exist
        }

        // Optional: Remove token after validation for one-time use
        // Cache::forget($cacheKey);

        return $tokenData;
    }

    /**
     * Handle auto-login from email link (for route) - now using token
     */
    public function handleAutoLogin(string $token)
    {
        // Validate the signed URL first
        if (!request()->hasValidSignature()) {
            abort(403, 'This login link has expired or is invalid.');
        }

        // Validate and get token data
        $tokenData = $this->validateToken($token);

        if (!$tokenData) {
            abort(403, 'This login link has expired or is invalid.');
        }

        $visitorId = $tokenData['visitor_id'];
        $orderId = $tokenData['order_id'];

        // Verify visitor exists
        $visitor = Visitor::findOrFail($visitorId);

        // Verify order exists and belongs to visitor
        if (!VisitorOrder::where('id', $orderId)->where('visitor_id', $visitorId)->exists()) {
            abort(403, 'Invalid access.');
        }

        // Set session for authenticated visitor
        session([
            'visitor_id' => $visitorId,
            'visitor_authenticated' => true,
            'visitor_name' => $visitor->name,
            'visitor_email' => $visitor->email,
            'visitor_order_id' => $orderId,
            'visitor_login_time' => now(),
            'visitor_login_token' => $token // Store token in session for additional validation if needed
        ]);

        return redirect()->route('visitor-activity-status')
            ->with('success', "Welcome back, {$visitor->name}!");
    }

    /**
     * Clean up expired tokens (call this from a scheduled job)
     */
    public function cleanupExpiredTokens(): void
    {
        // Cache handles expiration automatically, but you can add manual cleanup if needed
        // Note: This is optional as Cache::put() with expiration handles auto-cleanup
    }
}
