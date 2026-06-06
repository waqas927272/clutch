<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;

use App\Http\Controllers\AttachmentController;
use App\Mail\ProfileVerificationMail;
use App\Models\Bank;
use App\Models\BankDetail;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class OwnerProfileController extends Controller
{
    function __construct()
    {
        $this->ac = new AttachmentController;
    }
    function getProfile($step_force = 0)
    {
        $user = auth()->user();
        // Step 2 Data
        $o_nin = $user->getMetaValue('o_nin');
        $o_identity = $user->getMetaValue('o_identity');
        $tmp = explode('/', $o_identity);
        $o_identity_name = $o_identity ? $tmp[count($tmp) - 1] : '';


        $o_has_front = $user->getMetaValue('o_front_photo');
        $o_front_photo = $o_has_front ?: asset('img/front_g.png');
        $o_has_side = $user->getMetaValue('o_side_photo');
        $o_side_photo = $o_has_side ?: asset('img/side_g.png');

        $o_bvn = $user->getMetaValue('o_bvn');


        // Step 3 Data
        // $o_card_number = $user->getMetaValue("o_card_number");
        // $o_card_name = $user->getMetaValue("o_card_name");
        // $o_cvv = $user->getMetaValue("o_cvv");
        // $o_expiry_month = $user->getMetaValue("o_expiry_month");
        // $o_expiry_year = $user->getMetaValue("o_expiry_year");

        // $o_bank_name = $user->getMetaValue("o_bank_name");
        // $o_account_number = $user->getMetaValue("o_account_number");
        // $o_account_name = $user->getMetaValue("o_account_name");
        // $o_bsb = $user->getMetaValue("o_bsb");
        // $o_bank_receipt = $user->getMetaValue("o_bank_receipt");
        // $o_payment_option = $user->getMetaValue("o_payment_option");

        $step = 2;

        // check for step 2 completion
        if ($user->owner_status == 'verified') {
            $step = 5;
        }

        if ($user->owner_status == 'requested') {
            $step = 4;
        }

        if ($user->owner_status == 'rejected') {
            $step = 2;
        }

        $title = "Profile";
        return view('owner.profile', compact(
            // Global Data
            'user',
            'step',

            // Step 2 Data
            'o_identity',
            'o_identity_name',

            'o_has_front',
            'o_has_side',
            'o_front_photo',
            'o_side_photo',

            // Step 3 Data
            // "o_card_number",
            // "o_card_name",
            // "o_cvv",
            // "o_expiry_month",
            // "o_expiry_year",
            // "o_bank_name",
            // "o_account_number",
            // "o_account_name",
            // "o_bsb",
            // "o_payment_option",

            'title'
        ));
    }

    // Updating the main profile data (username, email, password, address, etc)
    function updateBasicProfile(Request $request)
    {
        $user = auth()->user();
        $request->validate([
            // 'firstname' => ['required', 'string', 'max:255'],
            // 'lastname' => ['required', 'string', 'max:255'],
            // 'username' => [
            //     'required',
            //     'string',
            //     'max:255',
            //     Rule::unique('users')->ignore(auth()->user()->id),
            // ],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users')->ignore(auth()->user()->id),
            ],
            'password' => ['nullable', 'confirmed', Rules\Password::defaults()],
        ]);

        // updating profile pic
        $dp = $request->file('profile_pic');
        if ($dp) {
            // Removing the old one
            $old = $user->profile_pic;
            if ($old) {
                $old->deleteSelfHard();
            }
            // Attaching files
            $this->ac->attach($user, $dp, 'profile_pic');
        }
        $user->updateMeta([
            "language" => $request->language,
            "address" => $request->address,
        ], 'o_');

        $data = [
            // "firstname" => $request->firstname,
            // "lastname" => $request->lastname,
            // "username" => $request->username,
            "email" => $request->email,
        ];
        $msg = "Profile updated successfully.";

        if ($request->password) {
            $data["password"] = Hash::make($request->password);
            $msg = "Profile & Password updated successfully.";
        }

        $user->update($data);


        return redirect()->back()->with('msg', $msg);
    }

    public function profileVerification(Request $request)
    {
        $data = [
            // Step 2
            "nin",
            "bvn",

            // Step 3
            "card_number",
            "card_name",
            "cvv",
            "expiry_month",
            "expiry_year",

            "bank_name",
            "account_number",
            "account_name",
            "bsb",
            "payment_option",

        ];
        $files = [
            // Step 2
            "identity",
            "front_photo",
            "side_photo",

            // Step 3
            "bank_receipt",
        ];
        $user = auth()->user();


        $meta = [];
        $media = [];
        foreach ($data as $d) {
            if ($request->input($d)) {
                $meta[$d] = $request->input($d);
            }
        }
        foreach ($files as $f) {
            if ($request->file($f)) {
                $media[$f] = $request->file($f);

                // Get file size in bytes
                $fileSizeBytes = filesize($media[$f]->getPathname());
                // Convert bytes to kilobytes
                $fileSizeKB = $fileSizeBytes / 1024;

                // Check if file size exceeds 2 MB
                if ($fileSizeKB > 4096) {
                    return back()->with('emsg', 'File size exceeds 4 MB.');
                }

                if ($f == 'bank_receipt') {
                    $user->owner_payment_status = 'submitted';
                    $user->save();
                }
            }
        }

        if ($meta) {
            $user->updateMeta($meta, 'o_');
        }
        if ($media) {
            $user->updateMedia($media, 'o_');
        }
        $user->deleteMeta('o_profile_verified');

        if ($user->owner_status != 'verified') {
            $user->owner_status = 'requested';
            $user->save();

            //Email Notification
            $admins = DB::table('users')->where('role', 'admin')->get();
            $userFullName = $user->getFullName();
            $userRole = $user->role;

            foreach ($admins as $admin) {
                $data = [
                    'name' => $userFullName,
                    'email' => $admin->email,
                    'role' => $userRole,
                ];

                Mail::to($data['email'])->send(new ProfileVerificationMail($data));

                //Text Notification
                $notification = new Notification();
                $notification->type = 'profile_verification';
                $notification->user_id = $admin->id;
                $notification->parent_object_type = User::class;
                $notification->parent_object_id = $admin->id;
                $notification->trigger_user_id = $user->id;
                $notification->body = $userFullName . ' has sent you a request to verify the profile, please review the profile.';
                $notification->save();
            }
        }

        return redirect()->route('owner.profile')->with('msg', 'Profile updated.');
    }


    /**************** Settings ******************/
    public function getSettings()
    {
        $user = auth()->user();
        // $banks = tm_get_banks();
        $banks = Bank::all();
        $data = [
            'user' => $user,
            'firstname' => $user->firstname,
            'lastname' => $user->lastname,
            'username' => $user->username,
            'email'    => $user->email,
            'dp' => $user->getProfilePic(),
            'middlename' => $user->getMetaValue('o_middlename'),
            'phone' => $user->getMetaValue('o_phone'),
            'zip' => $user->getMetaValue('o_zip'),
            'address' => $user->getMetaValue('o_address'),
            'bio' => $user->getMetaValue('o_bio'),

            // LBR => Legal Business Representative
            // SSN => Social Security Number
            'lbr_firstname' => $user->getMetaValue('o_lbr_firstname'),
            'lbr_lastname' => $user->getMetaValue('o_lbr_lastname'),
            'lbr_dob' => $user->getMetaValue('o_lbr_dob'),
            'lbr_ssn' => $user->getMetaValue('o_lbr_ssn'),
            'lbr_phone' => $user->getMetaValue('o_lbr_phone'),

            'no_business' => $user->getMetaValue('o_no_business'),
            'business_name' => $user->getMetaValue('o_business_name'),
            'tax_id' => $user->getMetaValue('o_tax_id'),

            'billing_address' => $user->getMetaValue('o_billing_address'),
            'billing_city' => $user->getMetaValue('o_billing_city'),
            'billing_state' => $user->getMetaValue('o_billing_state'),
            'billing_zip' => $user->getMetaValue('o_billing_zip'),

            'banks' => $banks,

            'lbr_bank' => $user->getMetaValue('o_lbr_bank'),
            'lbr_account_name' => $user->getMetaValue('o_lbr_account_name'),
            'lbr_account_number' => $user->getMetaValue('o_lbr_account_number'),

            'title' => 'Settings',

        ];

        return view('owner.settings', $data);
    }

    public function updateSettingsProfile(Request $request)
    {
        // INCOMPLETE
        $user = auth()->user();
        $user->update([
            "email" => $request->email,
        ]);
        $user->updateMeta([
            "firstname" => $request->firstname,
            "middlename" => $request->middlename,
            "lastname" => $request->lastname,
            "phone" => $request->phone,
            "zip" => $request->zip,
            "address" => $request->address,
            "bio" => $request->bio,
        ], 'o_');
        $dp = $request->file('profile_pic');
        if ($dp) {
            // Removing the old one
            $old = $user->profile_pic;
            if ($old) {
                $old->deleteSelfHard();
            }
            // Attaching files
            $this->ac->attach($user, $dp, 'profile_pic');
        }
        return redirect()->back()->with('msg', 'Profile updated successfully.');
    }
    public function updateSettingsAccount(Request $request)
    {
        $user = auth()->user();
        $validatedData = $request->validate(
            [
                // "lbr_firstname" => 'required|string|max:255',
                // "lbr_lastname" => 'required|string|max:255',
                // "lbr_dob" => 'required|date',
                // "lbr_ssn" => 'required|string|max:255',
                // "lbr_phone" => 'required|string|max:255',
                // "business_name" => 'string|max:255',
                // "tax_id" => 'string|max:255',
                // "billing_address" => 'required|string|max:255',
                // "billing_city" => 'required|string|max:255',
                // "billing_state" => 'required|string|max:255',
                // "billing_zip" => 'required|string|max:255',


                "lbr_bank" => 'required|string|max:255',
                "lbr_account_name" => 'required|string|max:255',
                "lbr_account_number" => 'required|string',
            ],
            [],
            [
                'lbr_firstname' => 'First Name',
                'lbr_lastname' => 'Last Name',
                'lbr_dob' => 'Date of Birth',
                'lbr_ssn' => 'Social Security Number',
                'lbr_phone' => 'Phone Number',
                'business_name' => 'Business Name',
                'tax_id' => 'Tax ID',
                'billing_address' => 'Billing Address',
                'billing_city' => 'Billing City',
                'billing_state' => 'Billing State',
                'billing_zip' => 'Billing ZIP',

                'lbr_bank' => 'Bank Name',
                'lbr_account_name' => 'Account Name',
                'lbr_account_number' => 'Account Number',
            ]
        );

        $user->updateMeta([
            "lbr_firstname" => $request->lbr_firstname,
            "lbr_lastname" => $request->lbr_lastname,
            "lbr_dob" => $request->lbr_dob,
            "lbr_ssn" => $request->lbr_ssn,
            "lbr_phone" => $request->lbr_phone,
            "no_business" => $request->no_business,
            "business_name" => $request->business_name,
            "tax_id" => $request->tax_id,
            "billing_address" => $request->billing_address,
            "billing_city" => $request->billing_city,
            "billing_state" => $request->billing_state,
            "billing_zip" => $request->billing_zip,

            "lbr_bank" => $request->lbr_bank,
            "lbr_account_name" => $request->lbr_account_name,
            "lbr_account_number" => $request->lbr_account_number,
        ], 'o_');

        $user->getRecipientCode();

        return redirect()->back()->with('msg', "Account Details added successfully.");
    }

    public function updateSettingsBankDetail(Request $request)
    {
        // Validation rules
        $rules = [
            'bank_name' => 'required|string|max:255',
            'account_name' => 'required|string|max:255',
            'account_number' => 'required|string|max:255',
        ];

        // Validate the incoming request with defined rules
        $request->validate($rules);

        $bank_detail = BankDetail::where('user_id', Auth::user()->id)->first();

        if (!$bank_detail) {
            $bank_detail = new BankDetail();
            $bank_detail->user_id = Auth::user()->id;
            $bank_detail->bank_name = $request->bank_name;
            $bank_detail->account_name = $request->account_name;
            $bank_detail->account_number = $request->account_number;
            $bank_detail->save();
            return back()->with('msg', 'Bank Detail added successfully');
        } else {
            $bank_detail->bank_name = $request->bank_name;
            $bank_detail->account_name = $request->account_name;
            $bank_detail->account_number = $request->account_number;
            $bank_detail->save();
            return back()->with('msg', 'Bank Detail updated successfully');
        }
    }
}
