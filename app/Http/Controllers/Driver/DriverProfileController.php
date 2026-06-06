<?php

namespace App\Http\Controllers\Driver;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;
use Illuminate\Support\Facades\Hash;

use App\Http\Controllers\AttachmentController;
use App\Mail\ProfileVerificationMail;
use App\Models\BankDetail;
use App\Models\Notification;
use App\Models\Transaction;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class DriverProfileController extends Controller
{
    function __construct()
    {
        $this->ac = new AttachmentController;
    }
    function getProfile($step_force = 0)
    {
        $user = auth()->user();


        // Step 2 Data
        $d_liscence_number = $user->getMetaValue('d_liscence_number');
        $d_driver_liscence = $user->getMetaValue('d_driver_liscence');
        $tmp = explode('/', $d_driver_liscence);
        $d_driver_liscence_name = $d_driver_liscence ? $tmp[count($tmp) - 1] : '';

        $d_address_verification = $user->getMetaValue('d_address_verification');
        $tmp = explode('/', $d_address_verification);
        $d_address_verification_name = $d_address_verification ? $tmp[count($tmp) - 1] : '';

        $d_has_front = $user->getMetaValue('d_front_photo');
        $d_front_photo = $d_has_front ?: asset('img/front_g.png');
        $d_has_side = $user->getMetaValue('d_side_photo');
        $d_side_photo = $d_has_side ?: asset('img/side_g.png');

        $d_nin = $user->getMetaValue('d_nin');
        $d_bvn = $user->getMetaValue('d_bvn');

        $d_ehailing_driver = $user->getMetaValue('d_ehailing_driver');
        $d_ehailing_driver_photo = $user->getMetaValue('d_ehailing_driver_photo');
        $tmp = explode('/', $d_ehailing_driver_photo);
        $d_ehailing_driver_photo_name = $d_ehailing_driver_photo ? $tmp[count($tmp) - 1] : '';

        $d_ref1_fullname = $user->getMetaValue('d_ref1_fullname');
        $d_ref1_phone = $user->getMetaValue('d_ref1_phone');

        $d_ref2_fullname = $user->getMetaValue('d_ref2_fullname');
        $d_ref2_phone = $user->getMetaValue('d_ref2_phone');

        // Step 3 Data
        $d_card_number = $user->getMetaValue("d_card_number");
        $d_card_name = $user->getMetaValue("d_card_name");
        $d_cvv = $user->getMetaValue("d_cvv");
        $d_expiry_month = $user->getMetaValue("d_expiry_month");
        $d_expiry_year = $user->getMetaValue("d_expiry_year");

        $d_bank_name = $user->getMetaValue("d_bank_name");
        $d_account_number = $user->getMetaValue("d_account_number");
        $d_account_name = $user->getMetaValue("d_account_name");
        $d_bsb = $user->getMetaValue("d_bsb");
        $d_bank_receipt = $user->getMetaValue("d_bank_receipt");
        $d_payment_option = $user->getMetaValue("d_payment_option");

        // Verified
        $d_profile_verified = $user->driver_status;

        $step = 2;

        if ($user->driver_status == 'verified' && $user->driver_payment_status == 'completed') {
            $step = 5;
        }

        if ($user->driver_status == 'requested') {
            $step = 4;
        }

        //if payment is reject or no submitted
        if (in_array($user->driver_payment_status, ['pending', 'rejected', null])) {
            $step = 3;
        }

        if ($user->driver_status == 'rejected' || $user->driver_status == 'pending') {
            $step = 2;
        }

        $admin = User::where('role', 'admin')->first();
        $bank_details = BankDetail::where('user_id', $admin->id)->first();

        // return $bank_details;


        $title = 'Profile';
        return view('driver.profile', compact(
            // Global Data
            'user',
            'step',
            'bank_details',

            // Step 2 Data
            'd_driver_liscence',
            'd_driver_liscence_name',

            'd_address_verification',
            'd_address_verification_name',

            'd_ehailing_driver',
            'd_ehailing_driver_photo',
            'd_ehailing_driver_photo_name',

            'd_has_front',
            'd_has_side',
            'd_front_photo',
            'd_side_photo',

            // Step 3 Data
            "d_card_number",
            "d_card_name",
            "d_cvv",
            "d_expiry_month",
            "d_expiry_year",
            "d_bank_name",
            "d_account_number",
            "d_account_name",
            "d_bsb",
            "d_payment_option",

            'title',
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
        ], 'd_');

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
        try {
            DB::beginTransaction();
            $data = [
                // Step 2
                "liscence_number",
                "address_verification",
                "nin",
                "bvn",
                "ehailing_driver",
                "ref1_fullname",
                "ref1_phone",
                "ref2_fullname",
                "ref2_phone",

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
                "driver_liscence",
                "address_verification",
                "front_photo",
                "side_photo",
                "ehailing_driver_photo",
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
                        $user->driver_payment_status = 'submitted';
                        $user->save();

                        //Add Transaction
                        $send_id = User::where('role', 'admin')->first();
                        $trans = new Transaction();
                        $trans->type = 'Profile';
                        $trans->user_id = Auth::user()->id;
                        $trans->send_id = $send_id->id;
                        $trans->date = Carbon::now()->format('Y-m-d');
                        $trans->amount = preg_replace('/[^0-9.]/', '', $request->amount);
                        $trans->status = 'pending';
                        $trans->admin_per = $send_id->commission;
                        $trans->save();

                        $trans->admin_amount = preg_replace('/[^0-9.]/', '', $request->amount);
                        $owner_amount = 0;
                        $trans->owner_amount = $owner_amount;
                        $trans->save();
                    }
                }
            }

            if ($meta) {
                $user->updateMeta($meta, 'd_');
            }
            if ($media) {
                $user->updateMedia($media, 'd_');
                $user->updateMediaStatusToPending();
            }
            $user->deleteMeta('d_profile_verified');

            if ($user->driver_status != 'verified') {
                $user->driver_status = 'requested';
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
            DB::commit();
            return redirect()->route('driver.profile')->with('msg', 'Profile updated.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('emsg', 'User update failed: ' . $e->getMessage());
        }
    }
}
