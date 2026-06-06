<?php

namespace App\Console\Commands;

use App\Models\Order;
use Illuminate\Console\Command;

class CancelPendingOrders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'orders:reject';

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
        $pendingOrders = Order::where(function ($query) {
            $query->where('payment_status', 'pending')
                ->orWhere('status', 'approved');
        })->where('created_at', '<=', now()->subMinutes(2))->get();

        foreach ($pendingOrders as $order) {
            $order->update(['status' => 'reject', 'handover' => 'pending']);
        }
    }
}
