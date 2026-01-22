<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use App\Models\Order;
use App\Mail\DailySalesMail;
class DailySalesReport extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
     protected $signature = 'report:daily-sales';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
         $orders = Order::with('items.product')->whereDate('created_at', today())->get();
    
        Mail::to('admin@example.com')
            ->send(new DailySalesMail($orders));
    }
}
