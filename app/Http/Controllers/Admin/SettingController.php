<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\AttachmentController;
use App\Http\Controllers\Controller;
use App\Models\Bank;
use App\Models\BankDetail;
use App\Models\Faq;
use App\Models\TermPolicy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SettingController extends Controller
{
    function __construct()
    {
        $this->ac = new AttachmentController;
    }
    function getFaqs()
    {
        $faqs = Faq::where('type', 'home')->get();
        return view('admin.home_faqs', compact('faqs'));
    }

    function getFaqsOwner()
    {
        $faqs = Faq::where('type', 'owner')->get();
        return view('admin.owner_faqs', compact('faqs'));
    }

    function getFaqsDriver()
    {
        $faqs = Faq::where('type', 'driver')->get();
        return view('admin.driver_faqs', compact('faqs'));
    }

    function getFaqsContact()
    {
        $faqs = Faq::where('type', 'contact')->get();
        return view('admin.contact_faqs', compact('faqs'));
    }

    public function faqsStore(Request $request)
    {
        $requestData = $request->all();
        $questions = $requestData['question'];
        $answers = $requestData['answer'];
        $type = $requestData['type'];

        $count = count($questions);

        for ($i = 0; $i < $count; $i++) {
            $faq = new Faq();
            $faq->type = $type;
            $faq->user_id = Auth::user()->id;
            $faq->question = $questions[$i];
            $faq->answer = $answers[$i];
            $faq->save();
        }

        return back()->with('msg', 'FAQs saved successfully');
    }

    public function faqsDelete(Request $request)
    {
        $faq = Faq::find($request->id);

        if ($faq) {
            $faq->delete();
            return response()->json(['success' => true]);
        } else {
            return response()->json(['success' => false]);
        }
    }


    function getTerms()
    {
        $terms = TermPolicy::where('type', 'terms')->get();
        return view('admin.terms', compact('terms'));
    }

    function getPrivacy()
    {
        $plicies = TermPolicy::where('type', 'policy')->get();
        return view('admin.privacy', compact('plicies'));
    }

    public function termPrivacyStore(Request $request)
    {
        $requestData = $request->all();
        $titles = $requestData['title'];
        $descriptions = $requestData['description'];
        $type = $requestData['type'];

        $count = count($titles);

        for ($t = 0; $t < $count; $t++) {
            $term = new TermPolicy();
            $term->type = $type;
            $term->user_id = Auth::user()->id;
            $term->title = $titles[$t];
            $term->description = $descriptions[$t];
            $term->save();
        }

        return back()->with('msg', 'Data saved successfully');
    }

    public function termPrivacyDelete(Request $request)
    {
        $term = TermPolicy::find($request->id);

        if ($term) {
            $term->delete();
            return response()->json(['success' => true]);
        } else {
            return response()->json(['success' => false]);
        }
    }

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
            'listing_fee'    => $user->listing_fee,
            'tracker_fee'    => $user->tracker_fee,
            'profile_fee'    => $user->profile_fee,
            "commission" => $user->commission,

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

        // return $data;

        return view('admin.settings', $data);
    }
    public function updateSettingsProfile(Request $request)
    {
        // INCOMPLETE
        $user = auth()->user();
        $user->update([
            "email" => $request->email,
            "listing_fee" => $request->listing_fee,
            "tracker_fee" => $request->tracker_fee,
            "profile_fee" => $request->profile_fee,
            "commission" => $request->commission,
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
        $validatedData = $request->validate([
            "lbr_firstname" => 'required|string|max:255',
            "lbr_lastname" => 'required|string|max:255',
            "lbr_dob" => 'required|date',
            "lbr_ssn" => 'required|string|max:255',
            "lbr_phone" => 'required|string|max:255',
            "business_name" => 'string|max:255',
            "tax_id" => 'string|max:255',
            "billing_address" => 'required|string|max:255',
            "billing_city" => 'required|string|max:255',
            "billing_state" => 'required|string|max:255',
            "billing_zip" => 'required|string|max:255',


            "lbr_bank" => 'required|string|max:255',
            "lbr_account_name" => 'required|string|max:255',
            "lbr_account_number" => 'required|string',
        ], [], [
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
        ]);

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
            return back()->with('msg', 'Bank Detail update successfully');
        }
    }
}
