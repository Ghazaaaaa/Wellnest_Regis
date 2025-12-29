<?php
namespace App\Services;

use App\Models\User;
use App\Models\Order;
use Illuminate\Support\Facades\Mail;
use App\Mail\OrderCheckoutMail;
use App\Mail\OrderPaidMail;
use App\Mail\OrderCanceledMail;

class OrderMailerService
{
    public function sendCheckoutMail(User $user, Order $order)
    {
        Mail::to($user->email)->send(new OrderCheckoutMail($order));
    }

    public function sendCheckoutMailToTeam($user, Order $order){
        Mail::to(["info@halal-festival.id","jefta.winowod@cnn.id","syiffa.fauzia@cnn.id","Ibnu.sina@cnn.id","Cut.ika@cnn.id"])->send(new OrderCheckoutMail($order,  true, $user));
    }

    public function sendPaidMail(User $user, Order $order)
    {
        Mail::to($user->email)->send(new OrderPaidMail($order));
    }

    public function sendCanceledMail(User $user, Order $order)
    {
        Mail::to($user->email)->send(new OrderCanceledMail($order));
    }
    public function sendCanceledMailToTeam(User $user, Order $order)
    {
        Mail::to($user->email)->send(new OrderCanceledMail($order));
    }
}
