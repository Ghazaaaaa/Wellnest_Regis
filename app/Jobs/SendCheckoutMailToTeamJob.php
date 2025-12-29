<?php

namespace App\Jobs;

use App\Models\Order;
use App\Models\User;
use App\Services\OrderMailerService;
use DB;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendCheckoutMailToTeamJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $user;
    public $order;

    public function __construct($user, Order $order)
    {
        $this->user = $user;
        $this->order = $order;
    }

    public function handle(OrderMailerService $mailer)
    {
        DB::beginTransaction();
        try {
            if ($this->order->email_to_team_sent_at) {
                return;
            }

            // Kirim email
            $mailer->sendCheckoutMailToTeam($this->user, $this->order);

            // Tandai email terkirim
            $this->order->email_to_team_sent_at = now();
            $this->order->save();

            // Commit transaksi
            DB::commit();
        } catch (\Exception $e) {
            // Rollback jika terjadi error
            DB::rollBack();
            throw $e;
        }
    }
}
