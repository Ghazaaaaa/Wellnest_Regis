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
use Illuminate\Support\Str;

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
            'qrUrl' => $qrUrl,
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
        // Create a simple unique token
        return Str::random(60);
    }

    /**
     * Store token in cache with expiration
     */
    private function storeToken(string $token, int $visitorId, int $orderId): void
    {
        // Store token data in cache for 30 days
        $tokenData = [
            'visitor_id' => $visitorId,
            'order_id' => $orderId,
            'created_at' => now()->timestamp,
            'expires_at' => now()->addDays(30)->timestamp,
            'token' => $token
        ];

        Cache::put(
            'visitor_login_token_' . $token,
            $tokenData,
            now()->addDays(30)
        );

        // Also store reverse lookup for cleanup
        Cache::put(
            'visitor_token_for_' . $visitorId . '_' . $orderId,
            $token,
            now()->addDays(30)
        );
    }

    /**
     * Generate login link with token for email
     * Returns: /visitor/auto-login/{token}
     */
    public function generateLoginLink(int $visitorId, int $orderId): string
    {
        $cacheKey = "login_link_{$visitorId}_{$orderId}";

        // Check if link already exists in cache
        if (Cache::has($cacheKey)) {
            $link = Cache::get($cacheKey);
            \Log::info("Returning cached login link for visitor {$visitorId}, order {$orderId}: {$link}");
            return $link;
        }

        // Generate a unique token
        $token = $this->generateLoginToken($visitorId, $orderId);

        // Store the token in cache
        $this->storeToken($token, $visitorId, $orderId);

        // Generate URL WITHOUT signed route - just simple token URL
        $link = url('/visitor/auto-login/' . $token);

        // Alternatively, use route() helper if your route is named correctly
        // $link = route('visitor.auto-login', ['token' => $token]);

        \Log::info("Generated new login link:", [
            'visitor_id' => $visitorId,
            'order_id' => $orderId,
            'token' => $token,
            'link' => $link,
            'route_pattern' => '/visitor/auto-login/{token}'
        ]);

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
            \Log::warning("Token not found in cache: {$token}");
            return null;
        }

        // Check if token is expired
        if (isset($tokenData['expires_at']) && $tokenData['expires_at'] < now()->timestamp) {
            \Log::warning("Token expired: {$token}");
            Cache::forget($cacheKey);
            return null;
        }

        \Log::info("Token validated successfully:", [
            'token' => $token,
            'visitor_id' => $tokenData['visitor_id'] ?? 'N/A',
            'order_id' => $tokenData['order_id'] ?? 'N/A'
        ]);

        return $tokenData;
    }

    /**
     * Handle auto-login from email link (for route) - now using token
     */
    public function handleAutoLogin(string $token)
    {
        \Log::info("Auto-login attempt with token: {$token}");
        \Log::info("Request URL: " . request()->fullUrl());
        \Log::info("Request method: " . request()->method());

        // Validate and get token data
        $tokenData = $this->validateToken($token);

        if (!$tokenData) {
            \Log::error("Token validation failed for token: {$token}");
            abort(403, 'This login link has expired or is invalid.');
        }

        $visitorId = $tokenData['visitor_id'];
        $orderId = $tokenData['order_id'];

        // Verify visitor exists
        $visitor = Visitor::find($visitorId);

        if (!$visitor) {
            \Log::error("Visitor not found: {$visitorId}");
            abort(404, 'Visitor not found.');
        }

        // Verify order exists and belongs to visitor
        $order = VisitorOrder::where('id', $orderId)
            ->where('visitor_id', $visitorId)
            ->first();

        if (!$order) {
            \Log::error("Order not found or doesn't belong to visitor", [
                'order_id' => $orderId,
                'visitor_id' => $visitorId
            ]);
            abort(403, 'Invalid access.');
        }

        \Log::info("Authentication successful:", [
            'visitor_id' => $visitorId,
            'visitor_email' => $visitor->email,
            'order_id' => $orderId
        ]);

        // Set session for authenticated visitor
        session([
            'visitor_id' => $visitorId,
            'visitor_authenticated' => true,
            'visitor_name' => $visitor->name,
            'visitor_email' => $visitor->email,
            'visitor_order_id' => $orderId,
            'visitor_login_time' => now(),
            'visitor_login_token' => $token
        ]);

        // Delete the used token for one-time use (optional)
        // Cache::forget('visitor_login_token_' . $token);
        // Cache::forget('visitor_token_for_' . $visitorId . '_' . $orderId);
        // Cache::forget("login_link_{$visitorId}_{$orderId}");

        return redirect()->route('visitor-activity-status')
            ->with('success', "Welcome back, {$visitor->name}!");
    }

    /**
     * Clean up expired tokens (call this from a scheduled job)
     */
    public function cleanupExpiredTokens(): void
    {
        // Cache handles expiration automatically
        // This method is kept for backward compatibility
    }

    /**
     * Debug: List all tokens in cache (for debugging only)
     */
    public function debugListTokens(): array
    {
        $tokens = [];

        // This is a simplified approach - in production, you'd use Redis scan or similar
        // For debugging purposes only
        for ($i = 0; $i < 100; $i++) {
            $key = 'visitor_login_token_' . $i;
            if (Cache::has($key)) {
                $tokens[$key] = Cache::get($key);
            }
        }

        return $tokens;
    }
}
