<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\URL;
use Carbon\Carbon;
use Log;
use Storage;
use Symfony\Component\Mime\Email;
use Symfony\Component\Mime\Part\DataPart;
use Symfony\Component\Mime\Part\TextPart;
use Symfony\Component\Mime\Part\HtmlPart;
use Symfony\Component\Mime\Part\Multipart\RelatedPart;
use Symfony\Component\Mime\Part\File;
use App\Services\VisitorMailerService;

class VisitorQrMail extends Mailable
{
    use Queueable, SerializesModels;

    public $visitorVisitorQr;
    public $qrCid;
    public $loginLink;

    // MODIFIED: Accept loginLink as second parameter
    public function __construct($visitorVisitorQr, $loginLink = null)
    {
        $this->visitorVisitorQr = $visitorVisitorQr;

        if ($loginLink) {
            // Use the login link provided from Livewire
            $this->loginLink = $loginLink;
        } else {
            // Fallback: Generate new link if not provided (for backward compatibility)
            $mailerService = app(VisitorMailerService::class);
            $this->loginLink = $mailerService->generateLoginLink(
                $visitorVisitorQr->visitor_id,
                $visitorVisitorQr->visitor_order_id
            );
        }
    }

    public function build()
    {
        $filename = $this->visitorVisitorQr->visitorQr->index;
        $path = storage_path("app/private/event/qrcodes/$filename" . ".png");

        if (!file_exists($path)) {
            return $this->view('emails.visitor.qr')
                ->with([
                    'visitorQr' => $this->visitorVisitorQr,
                    'loginLink' => $this->loginLink,
                    'qrImageUrl' => route('email.qr', ['id' => $this->visitorVisitorQr->id]), // Add this
                ])
                ->subject('QR Code - Wellnest Festival Event Registration');
        }

        $cid = 'qr_' . $this->visitorVisitorQr->visitorQr->name . '@cnn.id';
        $this->qrCid = "cid:$cid";

        // QR File title
        $safeProduct = preg_replace('/[^A-Za-z0-9_\-]/', '_', $this->visitorVisitorQr->visitorOrderDetail->visitorProduct->name ?? 'Product');
        $safeName = preg_replace('/[^A-Za-z0-9_\-]/', '_', $this->visitorVisitorQr->visitorOrder->visitor->name ?? 'Visitor');
        $visitorQrNumber = $this->visitorVisitorQr->visitorQr->nama;
        $downloadName = 'QR_' . $safeProduct . '_' . $safeName . '_' . $this->visitorVisitorQr->visitorOrder->registration_number . '_' . $visitorQrNumber;

        return $this->view('emails.visitor.qr')
            ->with([
                'visitorQr' => $this->visitorVisitorQr,
                'loginLink' => $this->loginLink,
                'qrImageUrl' => route('email.qr', ['id' => $this->visitorVisitorQr->id]), // Add this
            ])
            ->withSymfonyMessage(function (Email $message) use ($path, $cid, $downloadName) {
                $image = new DataPart(fopen($path, 'r'), $downloadName, 'image/png');
                $image->asInline();
                $image->setContentId($cid);
                $message->addPart($image);
            })
            ->subject('QR Code - Wellnest Festival 2026');
    }
}
