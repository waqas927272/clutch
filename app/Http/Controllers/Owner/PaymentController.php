<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Session;

use App\Models\Listing;
use App\Models\Payout;
use App\Models\Transaction;

class PaymentController extends Controller
{
    public function listingPayment($listing)
    {
        $user = auth()->user();
        $token = Str::random(50);

        $url = "https://api.paystack.co/transaction/initialize";

        $total_fees = tm_get_listing_fee(0) + ($listing->tracker ? tm_get_tracker_fee(0) : 0);

        $fields = [
            'email' => $user->email,
            'amount' => strval($total_fees * 100),
            'callback_url' => route('paystack.listing.paid', [$listing->id, $token]),
        ];
        $fields_string = http_build_query($fields);
        
        $ch = curl_init();
        $tm_paystack_sk = tm_paystack_sk();
        //set the url, number of POST vars, POST data
        curl_setopt($ch,CURLOPT_URL, $url);
        curl_setopt($ch,CURLOPT_POST, true);
        curl_setopt($ch,CURLOPT_POSTFIELDS, $fields_string);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            "Authorization: Bearer {$tm_paystack_sk}",
            "Cache-Control: no-cache",
        ));
        //So that curl_exec returns the contents of the cURL; rather than echoing it
        curl_setopt($ch,CURLOPT_RETURNTRANSFER, true); 

        //execute post
        $result = curl_exec($ch);

        // Decode the JSON response
        $responseData = json_decode($result, true);
        // Check if the JSON was decoded successfully
        if ($responseData !== null) {
            // Extract the authorization URL
            $error_msg = '';
            if(!$responseData['status']){
                $error_msg = $responseData['message'];
                $authorizationURL = '';
            }else{
                $authorizationURL = $responseData['data']['authorization_url'];
            }
            Session::put([
                'reference_id' => $responseData['data']['reference'],
            ]);
            // Redirect the user to the authorization URL
            return [$authorizationURL, $error_msg, $token];
            header("Location: " . $authorizationURL);
            exit;
        } else {
            // Handle JSON decoding error
            echo "Error decoding JSON response.";
        }

    }
    public function payListing($listing, $token)
    {
        $listing = Listing::findOrFail($listing);
        if($listing->secret_token == $token){
            // Creatig Payout
            $transaction = $user->transactions()->create([
                'transfer_id' => Session::get('reference_id'),
                'amount' => (intval($listing->amount)/100),
                'status' => 'completed',
                'date' => now()->format('Y-m-d'),
            ]);
            $listing->update([
                'status' => 'complete'
            ]);
            return redirect()->route('owner.dashboard')->with('msg','Listing created succussfully.');
        }else{
            return redirect()->route('owner.dashboard')->with('emsg','Something went wrong.');
        }
    }
    public function withdraw(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric'
        ]);
        $user = auth()->user();
        $rec_code = $user->getRecipientCode();
        if(!$rec_code){
            return json_encode([
                'status' => false,
                'message' => "Cannot send request. API request failed.",
            ]);
        }
        if(!$rec_code->status){
            // return redirect()->route('owner.settings')->with('emsg', $rec_code->message);
            $response = [
                'status' => false,
                'message' => $rec_code->message,
            ];
            if($rec_code->message == 'Account number is invalid'){
                $response['redirect'] = route('owner.settings');
            }
            return json_encode($response);
        };
        $url = "https://api.paystack.co/transfer";
        $fields = [
            "source" => "balance", 
            "reason" => "Withdraw", 
            "amount" => floatval($request->amount) * 100, 
            "recipient" => $rec_code->data->recipient_code,
        ];
        $fields_string = http_build_query($fields);
        //open connection
        $ch = curl_init();
        $tm_paystack_sk = tm_paystack_sk();
        //set the url, number of POST vars, POST data
        curl_setopt($ch,CURLOPT_URL, $url);
        curl_setopt($ch,CURLOPT_POST, true);
        curl_setopt($ch,CURLOPT_POSTFIELDS, $fields_string);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            "Authorization: Bearer {$tm_paystack_sk}",
            "Cache-Control: no-cache",
        ));

        //So that curl_exec returns the contents of the cURL; rather than echoing it
        curl_setopt($ch,CURLOPT_RETURNTRANSFER, true); 
        //execute post
        $result = curl_exec($ch);
        $response = json_decode($result);
        // Creatig Payout
        $payout = $user->payouts()->create([
            'transfer_id' => $response->data->transfer_code,
            'amount' => (intval($response->data->amount)/100),
            'status' => 'pending',
            'date' => now()->format('Y-m-d'),
        ]);
        Session::put([
            'payout_id' => $payout->id,
            'transfer_code' => $response->data->transfer_code,
            'amount' => $response->data->amount
        ]);
        return $result;    
    }
    public function finalizeWithdraw(Request $request)
    {
        $request->validate([
            'otp' => 'required|numeric',
            'transfer_code' => 'required',
        ]);
        $user = auth()->user();
        $payout = Payout::findOrFail(Session::get('payout_id'));
        // Deduct from balance
        $s_transfer = Session::get('transfer_code');
        $s_amount = Session::get('amount');
        if($s_transfer != $request->transfer_code){
            return json_encode([
                'status' => false,
                'message' => 'An error occurred before withdrawal.',
            ]);
        }
        $url = "https://api.paystack.co/transfer/finalize_transfer";
        $fields = [
            "transfer_code" => $request->transfer_code, 
            "otp" => $request->otp
        ];
        $fields_string = http_build_query($fields);
        $tm_paystack_sk = tm_paystack_sk();
        $ch = curl_init();
        curl_setopt($ch,CURLOPT_URL, $url);
        curl_setopt($ch,CURLOPT_POST, true);
        curl_setopt($ch,CURLOPT_POSTFIELDS, $fields_string);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            "Authorization: Bearer {$tm_paystack_sk}",
            "Cache-Control: no-cache",
        ));
        curl_setopt($ch,CURLOPT_RETURNTRANSFER, true); 
        $result = curl_exec($ch);
        
        if(json_decode($result)->status){
            // Deduction from user balance
            $old_balance = floatval($user->balance);
            $new_balance = $old_balance - (floatval($s_amount)/100);
            $user->update([
                'balance' => $new_balance
            ]);
            $payout->update(['status' => 'completed']);
        }

        return $result;
    }
    public function t1()
    {
        $url = "https://api.paystack.co/transferrecipient";

        $fields = [
            "type" => "nuban",
            "name" => "Tolu Robert",
            "account_number" => "2033438847",
            "bank_code" => "011",
            "currency" => "NGN"
        ];

        $fields_string = http_build_query($fields);

        $ch = curl_init();

        $tm_paystack_sk = tm_paystack_sk();
        //set the url, number of POST vars, POST data
        curl_setopt($ch,CURLOPT_URL, $url);
        curl_setopt($ch,CURLOPT_POST, true);
        curl_setopt($ch,CURLOPT_POSTFIELDS, $fields_string);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            "Authorization: Bearer {$tm_paystack_sk}",
            "Cache-Control: no-cache",
        ));

        //So that curl_exec returns the contents of the cURL; rather than echoing it
        curl_setopt($ch,CURLOPT_RETURNTRANSFER, true); 

        //execute post
        $result = curl_exec($ch);
        $url = "https://api.paystack.co/transfer";
        $fields = [
            "source" => "balance", 
            "reason" => "Calm down", 
            "amount" => 3794800, 
            "recipient" => "RCP_1e28bnlld02ngp6"
        ];
        $fields_string = http_build_query($fields);
        //open connection
        $ch = curl_init();
        $tm_paystack_sk = tm_paystack_sk();
        //set the url, number of POST vars, POST data
        curl_setopt($ch,CURLOPT_URL, $url);
        curl_setopt($ch,CURLOPT_POST, true);
        curl_setopt($ch,CURLOPT_POSTFIELDS, $fields_string);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            "Authorization: Bearer {$tm_paystack_sk}",
            "Cache-Control: no-cache",
        ));

        //So that curl_exec returns the contents of the cURL; rather than echoing it
        curl_setopt($ch,CURLOPT_RETURNTRANSFER, true); 

        //execute post
        $result = curl_exec($ch);
        echo $result;
    }
    function t2()
    {
        $url = "https://api.paystack.co/transaction/initialize";
        $fields = [
            'email' => "customer@email.com",
            'amount' => "20000",
        ];
        $fields_string = http_build_query($fields);
        
        $ch = curl_init();
        $tm_paystack_sk = tm_paystack_sk();
        //set the url, number of POST vars, POST data
        curl_setopt($ch,CURLOPT_URL, $url);
        curl_setopt($ch,CURLOPT_POST, true);
        curl_setopt($ch,CURLOPT_POSTFIELDS, $fields_string);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            "Authorization: Bearer {$tm_paystack_sk}",
            "Cache-Control: no-cache",
        ));
        //So that curl_exec returns the contents of the cURL; rather than echoing it
        curl_setopt($ch,CURLOPT_RETURNTRANSFER, true); 

        //execute post
        $result = curl_exec($ch);

        // Decode the JSON response
        $responseData = json_decode($result, true);

        // Check if the JSON was decoded successfully
        if ($responseData !== null) {
            // Extract the authorization URL
            $authorizationURL = $responseData['data']['authorization_url'];

            // Redirect the user to the authorization URL
            header("Location: " . $authorizationURL);
            exit;
        } else {
            // Handle JSON decoding error
            echo "Error decoding JSON response.";
        }
    }
}
