<?php

namespace App\Jobs;

use App\Models\Order;
use App\Models\User;
use App\Services\OrderMailerService;
use Cache;
use DB;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Password;

class SendPasswordResetLinkMailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $email;

    public function __construct($email)
    {
        $this->email = $email;
    }

    public function handle(): void
    {
        if (Cache::has('password_reset_sent_' . $this->email)) {
            return;
        }

        Password::sendResetLink(['email' => $this->email]);

        Cache::put('password_reset_sent_' . $this->email, true, now()->addMinutes(5));
    }

}
