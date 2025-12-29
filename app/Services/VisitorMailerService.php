<?php
namespace App\Services;

use App\Mail\VisitorQrMail;
use App\Models\User;
use App\Models\Order;
use App\Models\Visitor;
use App\Models\VisitorVisitorQr;
use Illuminate\Support\Facades\Mail;
use App\Mail\OrderCheckoutMail;
use App\Mail\OrderPaidMail;
use App\Mail\OrderCanceledMail;

class VisitorMailerService
{
    public function sendQrMail(VisitorVisitorQr $visitorVisitorQr)
    {
        Mail::to($visitorVisitorQr->visitor->email)->send(new VisitorQrMail($visitorVisitorQr));
    }
}
