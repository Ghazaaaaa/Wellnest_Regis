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

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(VisitorVisitorQr $visitorVisitorQr)
    {
        $this->visitorVisitorQr = $visitorVisitorQr;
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
            // Kirim email
            $mailer->sendQrMail($this->visitorVisitorQr);

            // Tandai email terkirim
            $this->visitorVisitorQr->is_email_sending = false;
            $this->visitorVisitorQr->email_sent_at = now();
            $this->visitorVisitorQr->save();

            // Commit transaksi
            DB::commit();
        } catch (\Exception $e) {
            // Rollback jika terjadi error
            DB::rollBack();
            throw $e;
        }
    }
}
