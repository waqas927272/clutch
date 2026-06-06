<?php

namespace App\Console\Commands;

use App\Http\Middleware\User;
use App\Models\Transaction;
use App\Models\User as ModelsUser;
use App\Models\UserMeta;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class ReferalBalance extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'referrals:balance';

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
        $ref_user = UserMeta::where('key', config('meta.referral.user'))
            ->where('status', 'completed')
            ->pluck('value');


        $processedUsers = []; // Keep track of processed users

        foreach ($ref_user as $userId) {
            // Check if user has already been processed
            if (in_array($userId, $processedUsers)) {
                continue; // Skip processing this user
            }

            $referralPoints = UserMeta::where('user_id', $userId)
                ->where('key', 'referral_point')
                ->pluck('value')
                ->sum();

            if ($referralPoints > 0) {

                // Get the owner and update their balance
                $owner = ModelsUser::find($userId);
                if ($owner) {
                    $owner->balance += $referralPoints;
                    $owner->save();

                    UserMeta::updateOrCreate(
                        ['user_id' => $userId, 'key' => 'referral_point'],
                        ['value' => 0]
                    );

                    //Add Transaction
                    $trans = new Transaction();
                    $trans->type = 'Referral';
                    $trans->user_id = $owner->id;
                    $trans->owner_id = $owner->id;
                    $trans->date = Carbon::now()->format('Y-m-d');
                    $trans->amount = $referralPoints;
                    $trans->owner_amount = $referralPoints;
                    $trans->status = 'approved';
                    $trans->save();

                    // Mark user as processed
                    $processedUsers[] = $userId;
                }
            }
        }

        Log::info('Referral points calculated and added to owner balances.');
    }
}
