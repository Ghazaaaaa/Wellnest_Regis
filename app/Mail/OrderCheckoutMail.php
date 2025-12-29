<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

namespace App\Mail;

use App\Models\Customer;
use Auth;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Log;

class OrderCheckoutMail extends Mailable
{
    use Queueable, SerializesModels;

    public $order;
    public $is_team;

    public $user;

    public function __construct($order, $is_team = null, $user = null)
    {
        $this->order = $order;
        $this->is_team = $is_team;
        $this->user = $user;
    }

    public function envelope()
    {
        $subject = '';

        if($this->is_team == true){
            $subject = 'Incoming Order from '.$this->user->name;
        } else {
            $subject = 'Order Checkout Success';
        }
        return new Envelope(
            subject: $subject
        );
    }

    public function content()
    {
        return new Content(
            view: 'emails.order.checkout',
            with: [
                'order' => $this->order,
                'user' => $this->user,
                'is_team' => $this->is_team,
            ]
        );
    }

    public function attachments()
    {
        return [];
    }
}
