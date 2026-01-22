<?php

namespace App\Mail;

use App\Models\Product;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class LowStockMail extends Mailable
{
    use SerializesModels;

    public function __construct(public Product $product) {}

    public function build()
    {
        return $this->subject('Low Stock Alert')
            ->view('emails.low-stock');
    }
}