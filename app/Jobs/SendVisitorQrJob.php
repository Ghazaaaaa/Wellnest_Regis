<?php

namespace App\Jobs;

use App\Models\VisitorOrder;
use App\Models\VisitorVisitorQr;
use App\Services\VisitorMailerService;
use DB;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendVisitorQrJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $visitorVisitorQr;
    public $loginLink;
    public $qrUrl; // Add this property

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(VisitorVisitorQr $visitorVisitorQr, $loginLink = null, $qrUrl = null)
    {
        $this->visitorVisitorQr = $visitorVisitorQr;
        $this->loginLink = $loginLink;
        $this->qrUrl = $qrUrl; // Store the QR URL
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle(VisitorMailerService $mailer)
    {
        // Memulai transaksi
        DB::beginTransaction();
        try {
            // if ($this->visitorVisitorQr->email_sent_at) {
            //     return;
            // }

            // Check if visitor relationship exists
            if (!$this->visitorVisitorQr->visitor || !$this->visitorVisitorQr->visitor->email) {
                throw new \Exception('Visitor email not found');
            }

            // Kirim email with the login link and QR URL parameters
            $mailer->sendQrMail($this->visitorVisitorQr, $this->loginLink, $this->qrUrl);

            // Tandai email terkirim
            $this->visitorVisitorQr->is_email_sending = false;
            $this->visitorVisitorQr->email_sent_at = now();
            $this->visitorVisitorQr->save();

            // Commit transaksi
            DB::commit();
        } catch (\Exception $e) {
            // Rollback jika terjadi error
            DB::rollBack();

            // Log the error for debugging
            \Log::error('SendVisitorQrJob failed: ' . $e->getMessage(), [
                'visitor_id' => $this->visitorVisitorQr->visitor_id ?? 'unknown',
                'visitor_visitor_qr_id' => $this->visitorVisitorQr->id,
                'error' => $e->getMessage()
            ]);

            throw $e;
        }
    }
}
