<?php

namespace App\Mail;

use App\Models\Order;
use App\Models\OrderTracking;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class TrackingUpdateMail extends Mailable
{
    use Queueable, SerializesModels;

    public $order;
    public $tracking;

    public function __construct(Order $order, OrderTracking $tracking)
    {
        $this->order = $order;
        $this->tracking = $tracking;
    }

    public function build()
    {
        return $this->subject('Mise à jour de suivi pour votre commande')
            ->view('emails.tracking_update')
            ->with([
                'order' => $this->order,
                'tracking' => $this->tracking,
            ]);
    }
}
