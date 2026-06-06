<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Middleware\User;
use App\Mail\WithdrawRequestApproveMail;
use App\Models\BankDetail;
use App\Models\Listing;
use App\Models\Notification;
use App\Models\Order;
use App\Models\Transaction;
use App\Models\Withdraw;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class PaymentController extends Controller
{
    function getPayments(Request $request)
    {
        $trans = Transaction::where('type', NULL)->orderBy('id', 'desc');
        $list_trans = Transaction::where('type', '=', 'Listing')->orderBy('id', 'desc');
        $profile_trans = Transaction::where('type', 'Profile')->orderBy('id', 'desc');

        // Applying date filter if provided
        if ($request->filled('from_date') && $request->filled('to_date')) {
            $fromDate = $request->input('from_date');
            $toDate = $request->input('to_date');

            $trans->whereBetween('date', [$fromDate, $toDate]);
            $list_trans->whereBetween('date', [$fromDate, $toDate]);
            $profile_trans->whereBetween('date', [$fromDate, $toDate]);
        }

        // Executing queries and fetching results
        $trans = $trans->get();
        $list_trans = $list_trans->get();
        $profile_trans = $profile_trans->get();

        return view('admin.payment', compact('trans', 'list_trans', 'profile_trans'));
    }

    public function getWithdraw()
    {
        $withdraws = Withdraw::orderBy('id', 'desc')->get();
        return view('admin.withdraw', compact('withdraws'));
    }

    public function withdrawApprove(Request $request)
    {
        $bank_detail_check = BankDetail::where('user_id', $request->user_id)->first();
        if ($bank_detail_check) {

            $amount_match = Withdraw::where('id', $request->id)->first();

            if ($amount_match) {
                $imageName = '';
                if ($request->hasFile('image')) {
                    // If an image is provided, upload and save it
                    $imageName = time() . '.' . $request->image->extension();
                    $request->image->move(public_path('withdraw'), $imageName);
                    $imageName = 'withdraw/' . $imageName;
                }

                // Update the withdrawal status and image if provided
                $updateData = ['status' => 'approved'];
                if (!empty($imageName)) {
                    $updateData['image'] = $imageName;

                    // Subtract the withdrawal amount from the user's balance
                    DB::table('users')
                        ->where('id', $request->user_id)
                        ->decrement('balance', $request->withdraw_amount);
                }

                // Update the withdrawal status and image
                $amount_match->update($updateData);

                //Send email to admin
                $data = [
                    'owner' => $bank_detail_check->user,
                    'withdraw_amount' => $request->withdraw_amount,
                ];

                Mail::to($data['owner']->email)->send(new WithdrawRequestApproveMail($data));

                $noti = Notification::create([
                    'user_id' => $request->user_id,
                    'type' => 'order',
                    'seen' => 0,
                    'parent_object_type' => Order::class,
                    'parent_object_id' => auth()->id(),
                    'trigger_user_id' => auth()->id(),
                    'body' => $data['owner']->getFullName() . ' your withdraw request has been approve by admin of amount ₦' . $data['withdraw_amount'],
                ]);

                return back()->with('msg', 'Request approved successfully');
            } else {
                return back()->with('emsg', 'No matching withdrawal found for the specified amount');
            }
        } else {
            return back()->with('emsg', 'Please add bank detail first!');
        }
    }



    function getAnalytics()
    {
        $data['trans'] = Transaction::all();

        $data['completed_order'] = Order::where('payment_status', 'completed')
            ->where('status', 'approved')
            ->where('handover', 'checkedin')
            ->count();

        $data['total_car_listed'] = Listing::where('status', 'approved')
            ->count();

        $data['active_car'] = Order::where('payment_status', 'completed')
            ->where('status', 'approved')
            ->count();

        $transactions = Transaction::where('status', 'completed')->get();

        $total_revenue = 0;

        foreach ($transactions as $transaction) {
            $amount = $transaction->amount;
            $admin_percentage = $transaction->admin_per;
            $admin_commission = $amount * ($admin_percentage / 100);
            $total_revenue += $admin_commission;
        }

        $data['admin_commission'] = $total_revenue;


        return view('admin.analytics', compact('data'));
    }
}
