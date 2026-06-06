<?php

namespace App\Console\Commands;

use App\Http\Middleware\User;
use App\Models\Transaction;
use App\Models\User as ModelsUser;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class AvailableBalance extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'owner:balance';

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
        // Get completed transactions
        $completedTransactions = Transaction::where('type', NULL)->where('status', 'completed')->get();

        foreach ($completedTransactions as $transaction) {
            $user = ModelsUser::find($transaction->owner_id);
            if ($user) {
                // Update user's balance
                $user->balance += $transaction->owner_amount;
                $user->save();

                // Update transaction's owner_amount to 0
                $transaction->owner_amount = 0;
                $transaction->save();
            }
        }
    }
}
