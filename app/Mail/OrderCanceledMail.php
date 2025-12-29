<?php

namespace App\Mail;

use Auth;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OrderCanceledMail extends Mailable
{
    use Queueable, SerializesModels;
    public $order;

    public $is_team;

    public $user;

    /**
     * Create a new message instance.
     *
     * @return void
     */

    public function __construct($order,$is_team = null, $user = null)
    {
        $this->order = $order;
        $this->is_team = $is_team;
        $this->user = $user;
    }

    /**
     * Get the message envelope.
     *
     * @return \Illuminate\Mail\Mailables\Envelope
     */
    public function envelope()
    {
        $subject = '';

        if($this->is_team == true){
            $subject = 'Canceled Order from '.$this->user->name;
        } else {
            $subject = 'Order Canceled';
        }
        return new Envelope(
            subject: $subject
        );
    }

    /**
     * Get the message content definition.
     *
     * @return \Illuminate\Mail\Mailables\Content
     */
    public function content()
    {
        $user = Auth::user();
        return new Content(
            view:'emails.order.canceled',
            with: [
                'order' => $this->order,
                'user' => $user
            ]
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array
     */
    public function attachments()
    {
        return [];
    }
}
