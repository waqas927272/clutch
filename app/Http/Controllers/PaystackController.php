<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Session;

use App\Models\Listing;
use App\Models\Payout;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Facades\Http;

class PaystackController extends Controller
{
    private $SECRET_KEY, $user, $CURL_HANDLE;

    /**
     * Controller constructor.
     *
     * Initializes Paystack Secret Key, User instance, and cURL handle.
     */
    public function __construct()
    {
        // Paystack Secret Key
        $this->SECRET_KEY = tm_paystack_sk();

        // Define User
        $this->user = new User();

        // Curl Handle
        $this->CURL_HANDLE = curl_init();
    }

    /**
     * Process payout for a listing after Paystack redirection.
     *
     * @param  mixed $listing The listing for which the payout is processed.
     * @param  mixed $token   A random token for additional verification or tracking.
     * @return void
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException if the listing is not found.
     *
     * This method is responsible for processing the payment for a listing after the user
     * has been redirected back from Paystack.
     */
    public function listingPayment($listing)
    {
        $token = Str::random(50);

        $url = "https://api.paystack.co/transaction/initialize";

        $total_fees = tm_get_listing_fee(0) + ($listing->tracker ? tm_get_tracker_fee(0) : 0);

        $fields = [
            'email' => $this->user->email,
            'name' => $this->user->getFullName(),
            'amount' => strval($total_fees * 100),
            'callback_url' => route('paystack.listing.paid', [$listing->id, $token]),
        ];
        $fields_string = http_build_query($fields);

        // Set the url, number of POST vars, POST data
        curl_setopt($this->CURL_HANDLE, CURLOPT_URL, $url);
        curl_setopt($this->CURL_HANDLE, CURLOPT_POST, true);
        curl_setopt($this->CURL_HANDLE, CURLOPT_POSTFIELDS, $fields_string);
        curl_setopt($this->CURL_HANDLE, CURLOPT_HTTPHEADER, array(
            "Authorization: Bearer {$this->SECRET_KEY}",
            "Cache-Control: no-cache",
        ));
        // So that curl_exec returns the contents of the cURL; rather than echoing it
        curl_setopt($this->CURL_HANDLE, CURLOPT_RETURNTRANSFER, true);

        // Execute POST
        $result = curl_exec($this->CURL_HANDLE);

        // Decode the JSON response
        $responseData = json_decode($result, true);

        // Check if the JSON was decoded successfully
        if ($responseData !== null) {
            // Extract the authorization URL
            $error_msg = '';
            if (!$responseData['status']) {
                $error_msg = $responseData['message'];
                $authorizationURL = '';
            } else {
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

    /**
     * Get a list of banks for a specified country using the Paystack API.
     *
     * @param  string $country The country code (default is 'nigeria').
     * @return array|null       An array of bank information or null on API error.
     */
    public function getBanks(string $country = 'nigeria')
    {
        $response = Http::withHeaders([
            'Authorization' => "Bearer {$this->SECRET_KEY}",
            'Cache-Control' => 'no-cache',
        ])->get("https://api.paystack.co/bank", ['country' => $country]);

        $banks = $response->json()['data'];

        return $banks;
    }


    /**
     * Validate account number through Paystack API.
     *
     * @param  array $fields [
     *     'bank_code',
     *     'country_code',
     *     'account_number',
     *     'account_name',
     *     'account_type',
     *     'document_type',
     *     'document_number'
     * ]
     * @param  bool  $echo   Flag to determine whether to echo the result or return it.
     * @return void|string   If $echo is true, echoes the result; otherwise, returns the result.
     *
     * !NOTE: This endpoint costs ZAR 3 for every successful request.
     */
    public function validateAccountNumber(array $fields, bool $echo = true)
    {
        // Prepare data for the request
        $data = [
            'bank_code' => $fields['bank_code'],
            'country_code' => $fields['country_code'],
            'account_number' => $fields['account_number'],
            'account_name' => $fields['account_name'],
            'account_type' => $fields['account_type'],
            'document_type' => $fields['document_type'],
            'document_number' => $fields['document_number']
        ];

        // Return an error if required fields are empty
        if (empty($data['bank_code']) || empty($data['country_code']) || empty($data['account_number']) || empty($data['account_name']) || empty($data['account_type']) || empty($data['document_type']) || empty($data['document_number'])) {
            echo "#error: Some required fields are empty" . var_dump($data);
            exit;
        }

        // Execute the HTTP post request using Laravel's HTTP client
        $response = Http::withHeaders([
            'Authorization' => "Bearer {$this->SECRET_KEY}",
            'Cache-Control' => 'no-cache',
        ])->post('https://api.paystack.co/bank/validate', $data);

        // Output or return the result based on the $echo flag
        if ($echo) {
            echo $response->body();
        } else {
            return $response->body();
        }
    }

    /**
     * Resolve account number details through Paystack API.
     *
     * @param  int    $account_number Customer's account number.
     * @param  string $bank_code      Bank code for the customer's account.
     * @return void|string            If $echo is true, echoes the result; otherwise, returns the result.
     *
     * The Resolve Account Number API takes the customer’s account number and bank code
     * and returns the account details of the customer.
     */
    public function resolveAccountNumber(int $account_number, string $bank_code)
    {
        $response = Http::withHeaders([
            'Authorization' => "Bearer {$this->SECRET_KEY}",
            'Cache-Control' => 'no-cache',
        ])->get('https://api.paystack.co/bank/resolve', ['account_number' => $account_number, 'bank_code' => $bank_code]);

        $responseData = $response->json();

        if (isset($responseData['data'])) {
            $accountDetails = $responseData['data'];
            return response()->json($accountDetails);
        } else {
            return response()->json(['error' => 'Data key not found in API response'], 500);
        }
    }

    /**
     * Process account details from a form submission.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function processAccountDetails(Request $request)
    {
        $bank_code = $request->input('bank_code');
        $account_number = $request->input('account_number');

        // Validate and resolve account details using the Paystack API
        $response = $this->resolveAccountNumber($account_number, $bank_code);

        // Output the response
        return $response;
    }

    /**
     * Process payout for a listing after Paystack redirection.
     *
     * @param  mixed $listing The listing for which the payout is processed.
     * @param  mixed $token   A random token for additional verification or tracking.
     * @return void
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException if the listing is not found.
     *
     * This method is responsible for processing the payment for a listing after the user
     * has been redirected back from Paystack.
     */
    public function payListing($listing, $token)
    {
        $listing = Listing::findOrFail($listing);
        if ($listing->secret_token == $token) {
            // Creating Payout
            $transaction = $this->user->transactions()->create([
                'transfer_id' => Session::get('reference_id'),
                'amount' => (intval($listing->amount) / 100),
                'status' => 'completed',
                'date' => now()->format('Y-m-d'),
            ]);

            $listing->update([
                'status' => 'complete'
            ]);
            return redirect()->route('owner.dashboard')->with('msg', 'Listing created successfully.');
        } else {
            return redirect()->route('owner.dashboard')->with('emsg', 'Something went wrong.');
        }
    }

    /**
     * Withdraw funds for the user initiates a withdrawal request for the user, creating a payout record
     *
     * @param  Request $request The HTTP request containing the withdrawal amount.
     * @return string           JSON response from the Paystack API.
     */
    public function withdraw(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric'
        ]);

        $rec_code = $this->user->getRecipientCode();
        if (!$rec_code) {
            return json_encode([
                'status' => false,
                'message' => "Cannot send request. API request failed.",
            ]);
        }
        if (!$rec_code->status) {
            $dash = get_dash();
            $redirect = route('driver.profile');
            if ($dash == 'owner') {
                $redirect = route('owner.settings');
            }
            $response = [
                'status' => false,
                'message' => $rec_code->message,
                'redirect' => $redirect,
            ];
            if ($rec_code->message == 'Account number is invalid') {
                $response['redirect'] = route('owner.settings');
            }
            return json_encode($response);
        }

        // Initialize cURL
        $url = "https://api.paystack.co/transfer";
        $fields = [
            "source" => "balance",
            "reason" => "Withdraw",
            "amount" => floatval($request->amount) * 100,
            "recipient" => $rec_code->data->recipient_code,
        ];
        $fields_string = http_build_query($fields);

        // Set the url, number of POST vars, POST data
        curl_setopt($this->CURL_HANDLE, CURLOPT_URL, $url);
        curl_setopt($this->CURL_HANDLE, CURLOPT_POST, true);
        curl_setopt($this->CURL_HANDLE, CURLOPT_POSTFIELDS, $fields_string);
        curl_setopt($this->CURL_HANDLE, CURLOPT_HTTPHEADER, array(
            "Authorization: Bearer {$this->SECRET_KEY}",
            "Cache-Control: no-cache",
        ));

        // So that curl_exec returns the contents of the cURL; rather than echoing it
        curl_setopt($this->CURL_HANDLE, CURLOPT_RETURNTRANSFER, true);

        // Execute POST
        $result = curl_exec($this->CURL_HANDLE);
        $response = json_decode($result);

        // Creating Payout
        $payout = $this->user->payouts()->create([
            'transfer_id' => $response->data->transfer_code,
            'amount' => (intval($response->data->amount) / 100),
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

    /**
     * Finalize the withdrawal process deducts the amount from the user's balance and updating the payout status
     *
     * @param  Request $request The HTTP request containing OTP and transfer code.
     * @return string           JSON response from the Paystack API.
     */
    public function finalizeWithdraw(Request $request)
    {
        $request->validate([
            'otp' => 'required|numeric',
            'transfer_code' => 'required',
        ]);

        $payout = Payout::findOrFail(Session::get('payout_id'));

        // Deduct from balance
        $s_transfer = Session::get('transfer_code');
        $s_amount = Session::get('amount');
        if ($s_transfer != $request->transfer_code) {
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

        // Set the url, number of POST vars, POST data
        curl_setopt($this->CURL_HANDLE, CURLOPT_URL, $url);
        curl_setopt($this->CURL_HANDLE, CURLOPT_POST, true);
        curl_setopt($this->CURL_HANDLE, CURLOPT_POSTFIELDS, $fields_string);
        curl_setopt($this->CURL_HANDLE, CURLOPT_HTTPHEADER, array(
            "Authorization: Bearer {$this->SECRET_KEY}",
            "Cache-Control: no-cache",
        ));
        curl_setopt($this->CURL_HANDLE, CURLOPT_RETURNTRANSFER, true);
        $result = curl_exec($this->CURL_HANDLE);

        if (json_decode($result)->status) {
            // Deduction from user balance
            $old_balance = floatval($this->user->balance);
            $new_balance = $old_balance - (floatval($s_amount) / 100);
            $this->user->update([
                'balance' => $new_balance
            ]);
            $payout->update(['status' => 'completed']);
        }

        return $result;
    }

    /**
     * Example 1: Demonstrates interactions with the Paystack API for creating transfers.
     *
     * @return void
     */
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

        // Set the url, number of POST vars, POST data
        curl_setopt($this->CURL_HANDLE, CURLOPT_URL, $url);
        curl_setopt($this->CURL_HANDLE, CURLOPT_POST, true);
        curl_setopt($this->CURL_HANDLE, CURLOPT_POSTFIELDS, $fields_string);
        curl_setopt($this->CURL_HANDLE, CURLOPT_HTTPHEADER, array(
            "Authorization: Bearer {$this->SECRET_KEY}",
            "Cache-Control: no-cache",
        ));

        // So that curl_exec returns the contents of the cURL; rather than echoing it
        curl_setopt($this->CURL_HANDLE, CURLOPT_RETURNTRANSFER, true);

        // Execute POST
        $result = curl_exec($this->CURL_HANDLE);

        $url = "https://api.paystack.co/transfer";
        $fields = [
            "source" => "balance",
            "reason" => "Calm down",
            "amount" => 3794800,
            "recipient" => "RCP_1e28bnlld02ngp6"
        ];
        $fields_string = http_build_query($fields);

        // Set the url, number of POST vars, POST data
        curl_setopt($this->CURL_HANDLE, CURLOPT_URL, $url);
        curl_setopt($this->CURL_HANDLE, CURLOPT_POST, true);
        curl_setopt($this->CURL_HANDLE, CURLOPT_POSTFIELDS, $fields_string);
        curl_setopt($this->CURL_HANDLE, CURLOPT_HTTPHEADER, array(
            "Authorization: Bearer {$this->SECRET_KEY}",
            "Cache-Control: no-cache",
        ));

        // So that curl_exec returns the contents of the cURL; rather than echoing it
        curl_setopt($this->CURL_HANDLE, CURLOPT_RETURNTRANSFER, true);

        // Execute POST
        $result = curl_exec($this->CURL_HANDLE);

        echo $result;
    }

    /**
     * Example 2: Demonstrates interactions with the Paystack API for initializing transactions.
     *
     * @return void
     */
    public function t2()
    {
        $url = "https://api.paystack.co/transaction/initialize";
        $fields = [
            'email' => "customer@email.com",
            'amount' => "20000",
        ];
        $fields_string = http_build_query($fields);

        // Set the url, number of POST vars, POST data
        curl_setopt($this->CURL_HANDLE, CURLOPT_URL, $url);
        curl_setopt($this->CURL_HANDLE, CURLOPT_POST, true);
        curl_setopt($this->CURL_HANDLE, CURLOPT_POSTFIELDS, $fields_string);
        curl_setopt($this->CURL_HANDLE, CURLOPT_HTTPHEADER, array(
            "Authorization: Bearer {$this->SECRET_KEY}",
            "Cache-Control: no-cache",
        ));
        // So that curl_exec returns the contents of the cURL; rather than echoing it
        curl_setopt($this->CURL_HANDLE, CURLOPT_RETURNTRANSFER, true);

        // Execute POST
        $result = curl_exec($this->CURL_HANDLE);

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
