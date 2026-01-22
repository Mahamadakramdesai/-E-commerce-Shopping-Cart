<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Collection;

class DailySalesMail extends Mailable
{
    use Queueable, SerializesModels;

    public Collection $orders;
    /**
     * Create a new message instance.
     */
    public function __construct(Collection $orders)
    {
        $this->orders = $orders;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this
            ->subject('Daily Sales Report')
            ->view('emails.daily-sales');
    }   
}
