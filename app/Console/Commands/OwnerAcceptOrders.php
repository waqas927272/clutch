<?php

namespace App\Console\Commands;

use App\Models\Order;
use Illuminate\Console\Command;

class OwnerAcceptOrders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'orders:cancel';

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
        $ownerOrders = Order::where(function ($query) {
            $query->where('payment_status', 'pending')
                ->orWhere('status', 'pending');
        })->where('created_at', '<=', now()->subMinutes(2))->get();

        foreach ($ownerOrders as $order) {
            $order->update(['status' => 'cancel']);
        }
    }
}
