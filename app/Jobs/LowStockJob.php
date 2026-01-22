<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;
use App\Mail\LowStockMail;
use App\Models\Product;
class LowStockJob implements ShouldQueue
{
    use Queueable;
    public Product $product;
    /**
     * Create a new job instance.
     */
    public function __construct(Product $product)
    {
        $this->product = $product;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
         Mail::to('admin@example.com')
    ->send(new LowStockMail($this->product));
    }
}
