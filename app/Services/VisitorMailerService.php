<?php

namespace App\Services;

use App\Mail\VisitorQrMail;
use App\Models\Visitor;
use App\Models\VisitorOrder;
use App\Models\VisitorVisitorQr;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Carbon\Carbon;

class VisitorMailerService
{
    /**
     * Send QR code email to visitor
     */
    public function sendQrMail(VisitorVisitorQr $visitorVisitorQr)
    {
        $loginLink = $this->generateLoginLink(
            $visitorVisitorQr->visitor_id,
            $visitorVisitorQr->visitor_order_id
        );

        Mail::send('emails.visitor.qr', [
            'visitorVisitorQr' => $visitorVisitorQr,
            'loginLink' => $loginLink,
        ], function ($message) use ($visitorVisitorQr) {
            $message->to($visitorVisitorQr->visitor->email)
                ->subject('QR Code - CNN Indonesia Event Information');
        });
    }

    /**
     * Generate signed login link for email
     */
    public function generateLoginLink(int $visitorId, int $orderId): string
    {
        return URL::temporarySignedRoute(
            'visitor.auto-login',
            Carbon::now()->addDays(30),
            [
                'visitorId' => $visitorId,
                'orderId' => $orderId,
            ]
        );
    }

    /**
     * Handle auto-login from email link (for route)
     */
    public function handleAutoLogin(int $visitorId, int $orderId)
    {
        if (!request()->hasValidSignature()) {
            abort(403, 'This login link has expired or is invalid.');
        }

        $visitor = Visitor::findOrFail($visitorId);

        if (!VisitorOrder::where('id', $orderId)->where('visitor_id', $visitorId)->exists()) {
            abort(403, 'Invalid access.');
        }

        session([
            'visitor_id' => $visitorId,
            'visitor_authenticated' => true,
            'visitor_name' => $visitor->name,
            'visitor_email' => $visitor->email,
        ]);

        return redirect()->route('visitor-activity-status')
            ->with('success', "Welcome back, {$visitor->name}!");
    }
}
