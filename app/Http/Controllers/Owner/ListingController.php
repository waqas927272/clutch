<?php

namespace App\Http\Controllers\Owner;

use Carbon\Carbon;
use App\Models\Order;

use App\Models\Listing;
use App\Models\CarBrand;
use App\Models\CarModel;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Controllers\AttachmentController;
use App\Http\Controllers\Owner\PaymentController as OwnerPaymentController;
use App\Mail\ListingMail;
use App\Models\ApprovalDocument;
use App\Models\ApprovalDocuments;
use App\Models\BankDetail;
use App\Models\Notification;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class ListingController extends Controller
{
    function __construct()
    {
        $this->ac = new AttachmentController;
        $this->pc = new OwnerPaymentController;
    }

    function getListings(Request $request)
    {
        $user = auth()->user();
        $listings = Listing::query();
        $listings = $listings->where('user_id', $user->id);

        if ($request->status) {
            $listings->when($request->status, function ($query, $status) {
                return $query->where('status', $status);
            });
        } elseif ($request->status == 'rented') {
            $listings->whereHas('orders', function ($query) {
                $query->where('status', 'approved');
            });
        } elseif ($request->status == 'draft') {
            $listings->whereIn('status', ['draft', 'pending']);
        } else {
            $listings->when(true, function ($query) {
                return $query->whereIn('status', ['approved', 'pending']);
            });
        }

        // if ($request->has('status')) {
        //     $status = $request->status;
        //     if ($status == 'rented') {
        //         $listings->whereHas('orders', function ($query) {
        //             $query->where('status', 'approved');
        //         });
        //     } elseif ($status == 'draft') {
        //         $listings->whereIn('status', ['draft', 'pending']);
        //     } else {
        //         $listings->where('status', $status);
        //     }
        // }

        $listings = $listings->latest()->get();

        $title = "Listings";
        return view('owner.listings', compact('user', 'listings', 'title'));
    }


    function editListing($id)
    {
        $listing = Listing::findOrFail($id);
        $user = auth()->user();
        $title = "Edit Listing";
        return view('owner.listing.edit', compact('listing', 'user', 'title'));
    }
    function getCreateListing()
    {
        $user = auth()->user();
        $title = "Create Listing";
        if (Auth::user()->owner_status != 'verified') {
            return redirect()->route('owner.profile')->with('profile_verify', 'Please verify your owner profile first');
        } else {
            return view('owner.listing.create', compact('user', 'title',));
        }
    }

    function postCreateListing(Request $request)
    {
        if (Auth::user()->owner_status != 'verified') {

            $emsg = 'Please verify your owner profile first';
            return response()->json([
                'emsg' => $emsg,
            ]);
        } else {
            $user = auth()->user();
            $step = intval($request->step);
            $redirect = false;

            $id = intval($request->listing_id);
            $listing = false;
            if ($id) {
                $listing = Listing::find($id);
            } else {
                $user->listings()->where('status', '=', 'draft')->delete();
                $listing = $user->listings()->create([]);
            }

            $carBrands = [];
            $carModels = [];

            switch ($step) {
                case 1:
                    $validationRules['address'] = ['required', 'string', 'max:255'];
                    $request->validate($validationRules);
                    $listing->update([
                        'address' => $request->address,
                        'city' => $request->city
                    ]);
                    $carBrands = CarBrand::all();
                    if ($listing && $listing->car_brand) {
                        $brand = CarBrand::where('name', $listing->car_brand)->with('models')->first();

                        if ($brand) {
                            $carModels = $brand->models;
                        }
                    }
                    break;
                case 2:
                    $validationRules = [
                        'car_brand' => ['required', 'string', 'max:255'],
                        'car_model' => ['required', 'string', 'max:255'],
                        'car_year' => ['required', 'integer', 'min:1900', 'max:' . date('Y')],
                        'car_color' => ['required', 'string', 'max:255'],
                        'fuel' => ['required', 'string'],
                        'transmission' => ['required', 'string'],
                    ];
                    $features = [];
                    foreach (explode(',', $request->features) as $f) {
                        $features[] = trim($f);
                    }

                    $listing->update([
                        "vin" => $request->reg_no,
                        "car_brand" => $request->car_brand,
                        "car_model" => $request->car_model,
                        "car_year" => $request->car_year,
                        "car_color" => $request->car_color,
                        "car_description" => $request->car_description,
                        "features" => $features,
                        "fuel" => $request->fuel,
                        "mileage" => $request->mileage,
                        "transmission" => $request->transmission,
                    ]);

                    $request->validate($validationRules);

                    break;
                case 3:
                    $validationRules = [
                        'daily_price' => ['required', 'numeric', 'min:0'],
                    ];
                    $request->validate($validationRules);
                    $listing->update([
                        'daily_price' => $request->daily_price,
                    ]);
                    break;
                case 5:
                    $validationRules = [
                        "registration" => 'required|file|max:4096',
                        "registration_expiry" => 'required',
                        "owner_id" => 'required|file|max:4096',
                        "nin_number" => 'required',
                        "owner_address" => 'required|file|max:4096',
                        "owner_address_prof" => 'required|file|max:4096',
                    ];

                    if (!$request->edit) {
                        $request->validate($validationRules);
                    }
                    $listing->update([
                        "registration_expiry" => $request->registration_expiry,
                        "nin_number" => $request->nin_number,
                    ]);
                    if ($request->file('registration')) {
                        $registration = $this->ac->attach($listing, $request->file('registration'), 'registration');
                    }
                    if ($request->file('owner_id')) {
                        $owner_id = $this->ac->attach($listing, $request->file('owner_id'), 'owner_id');
                    }
                    if ($request->file('owner_address')) {
                        $owner_address = $this->ac->attach($listing, $request->file('owner_address'), 'owner_address');
                    }
                    if ($request->file('owner_address_prof')) {
                        $owner_address_prof = $this->ac->attach($listing, $request->file('owner_address_prof'), 'owner_address_prof');
                    }
                    break;

                default:
                    $validationRules = [];
            }


            // Validate the request data for the specified step
            // $request->validate($validationRules);
            $msg = '';
            $emsg = '';
            $wait = true;
            $edit = $listing && $listing->status != 'draft' ? true : false;


            if ($edit && ($step == -1 || $step == 6 || $step == 7)) {
                $step++;
            }

            if ($edit && ($step == 7 || $step == 6)) {
                $html = '';
                $msg = 'Listing updated succussfully. You will be redirected shortly.';
                $redirect = route('owner.dashboard');
            } else if ($step < 7) {
                $step++;
                $viewName = 'partials.owner.listing.' . $step;
                $edit_btn = 'Continue';
                $admins = User::where('role', 'admin')->first();
                $bank_name = $admins->bankdetail->bank_name;
                $account_name = $admins->bankdetail->account_name;
                $account_number = $admins->bankdetail->account_number;
                $html = view($viewName, compact('user', 'listing', 'carBrands', 'carModels', 'edit', 'edit_btn', 'bank_name', 'account_name', 'account_number'))->render();
            } else {
                $html = '';
                if ($request->payment_method && $request->payment_method == 'paystack') {
                    [$redirect, $emsg, $token] = $this->pc->listingPayment($listing);
                    $listing->update(['secret_token' => $token]);
                    $wait = false;
                } else {
                    $listing->update([
                        "status" => 'pending',
                    ]);

                    // For Document Approval 
                    $doc_approve = new ApprovalDocument();
                    $doc_approve->request_user_id = Auth::user()->id;
                    $doc_approve->listing_id = $id;
                    $doc_approve->save();

                    // For Transaction
                    $send_id = User::where('role', 'admin')->first();
                    $trans = new Transaction();
                    $trans->type = 'Listing';
                    $trans->user_id = Auth::user()->id;
                    $trans->listing_id = $id;
                    $trans->owner_id = Auth::user()->id;
                    $trans->send_id = $send_id->id;
                    $trans->date = Carbon::now()->format('Y-m-d');
                    $trans->amount = preg_replace('/[^0-9.]/', '', $request->amount);
                    $trans->status = 'pending';
                    $trans->admin_per = $send_id->commission;

                    $admin_amount = ($trans->amount / 100) * $send_id->commission;
                    $trans->admin_amount = $admin_amount;
                    $owner_amount = $trans->amount - $admin_amount;
                    $trans->owner_amount = $owner_amount;
                    $trans->save();

                    // Update admin's balance
                    // $send_id->balance += preg_replace('/[^0-9.]/', '', $request->amount);
                    // $send_id->save();

                    $noti = Notification::create([
                        'user_id' => $send_id->id,
                        'type' => 'order',
                        'seen' => 0,
                        'parent_object_type' => Order::class,
                        'parent_object_id' => auth()->id(),
                        'trigger_user_id' => auth()->id(),
                        'body' => auth()->user()->getFullName() . ' create new list',
                    ]);

                    $data = [
                        'owner' => $listing->user,
                        'listing' => $listing,
                    ];

                    //Send Mail to Admins
                    $admins = DB::table('users')->where('role', 'admin')->get();

                    // Loop through each admin and send email
                    foreach ($admins as $admin) {
                        Mail::to($admin->email)->send(new ListingMail($data));
                    }

                    $request->validate(['transaction_receipt' => 'required'], [], ['transaction_receipt' => 'Transaction Receipt']);
                    $transaction_receipt = $this->ac->attach($listing, $request->file('transaction_receipt'), 'transaction_receipt');
                    $msg = 'Listing created succussfully. You will be redirected shortly.';
                    $redirect = route('owner.insurance.index');
                }
            }

            return response()->json([
                'html' => $html,
                'msg' => $msg,
                'emsg' => $emsg,
                'listing_id' => $listing->id,
                'step' => $step,
                'redirect' => $redirect,
                'wait' => $wait,
            ]);
        }
    }

    function postUpdateListing(Request $request)
    {
        if (Auth::user()->owner_status != 'verified') {

            $emsg = 'Please verify your owner profile first';
            return response()->json([
                'emsg' => $emsg,
            ]);
        } else {


            $user = auth()->user();
            $step = intval($request->step);
            $redirect = false;

            $id = intval($request->listing_id);
            if ($id != 0) {
                $listing = Listing::find($id);
            } else {
                $user->listings()->where('status', '=', 'draft')->delete();
                $listing = $user->listings()->create([]);
            }

            $carBrands = [];
            $carModels = [];

            switch ($step) {
                case 1:
                    $validationRules['address'] = ['required', 'string', 'max:255'];
                    $request->validate($validationRules);
                    $listing->update([
                        'address' => $request->address,
                        'city' => $request->city
                    ]);
                    $carBrands = CarBrand::all();
                    if ($listing && $listing->car_brand) {
                        $brand = CarBrand::where('name', $listing->car_brand)->with('models')->first();

                        if ($brand) {
                            $carModels = $brand->models;
                        }
                    }
                    break;
                case 2:
                    $validationRules = [
                        'reg_no' => ['required', 'string'],
                        'car_brand' => ['required', 'string', 'max:255'],
                        'car_model' => ['required', 'string', 'max:255'],
                        'car_year' => ['required', 'integer', 'min:1900', 'max:' . date('Y')],
                        'car_color' => ['required', 'string', 'max:255'],
                        'fuel' => ['required', 'string'],
                        'transmission' => ['required', 'string'],
                    ];
                    $request->validate($validationRules);
                    $features = [];
                    // cleaning
                    foreach (explode(',', $request->features) as $f) {
                        $features[] = trim($f);
                    }
                    $listing->update([
                        "vin" => $request->reg_no,
                        "car_brand" => $request->car_brand,
                        "car_model" => $request->car_model,
                        "car_year" => $request->car_year,
                        "car_color" => $request->car_color,
                        "car_description" => $request->car_description,
                        "features" => $features,
                        "fuel" => $request->fuel,
                        "mileage" => $request->mileage,
                        "transmission" => $request->transmission,
                    ]);
                    break;
                case 3:
                    $validationRules = [
                        'daily_price' => ['required', 'numeric', 'min:0'],
                    ];
                    $request->validate($validationRules);
                    $listing->update([
                        'daily_price' => $request->daily_price,
                         'weekly_discount' => $request->weekly_discount,
                         'monthly_discount' => $request->monthly_discount,
                    ]);
                    break;
                case 5:
                    $validationRules = [
                        "registration" => ['required'],
                        "registration_expiry" => ['required'],
                        "owner_id" => ['required'],
                        // "owner_id_expiry" => ['required'],
                        "nin_number" => ['required'],
                        "owner_address" => ['required'],
                        "owner_address_prof" => ['required'],
                    ];
                    if (!$request->edit) {
                        $request->validate($validationRules);
                    }
                    $listing->update([
                        "registration_expiry" => $request->registration_expiry,
                        // "owner_id_expiry" => $request->owner_id_expiry,
                        "nin_number" => $request->nin_number,
                    ]);
                    if ($request->file('registration')) {
                        $registration = $this->ac->attachUpdate($listing, $request->file('registration'), 'registration');
                    }
                    if ($request->file('owner_id')) {
                        $owner_id = $this->ac->attachUpdate($listing, $request->file('owner_id'), 'owner_id');
                    }
                    if ($request->file('owner_address')) {
                        $owner_address = $this->ac->attachUpdate($listing, $request->file('owner_address'), 'owner_address');
                    }
                    if ($request->file('owner_address_prof')) {
                        $owner_address_prof = $this->ac->attachUpdate($listing, $request->file('owner_address_prof'), 'owner_address_prof');
                    }
                    break;
                default:
                    $validationRules = [];
            }


            // Validate the request data for the specified step
            // $request->validate($validationRules);
            $msg = '';
            $emsg = '';
            $wait = true;
            $edit = $listing && $listing->status != 'draft' ? true : false;

            if ($edit && ($step == -1 || $step == 5 || $step == 6)) {
                $step++;
            }

            if ($edit && ($step == 6 || $step == 5)) {
                $html = '';
                $msg = 'Listing updated succussfully. You will be redirected shortly.';
                $redirect = route('owner.dashboard');
            } else if ($step < 7) {
                $step++;
                $viewName = 'partials.owner.listing.' . $step;
                $edit_btn = 'Submit';
                $html = view($viewName, compact('user', 'listing', 'carBrands', 'carModels', 'edit', 'edit_btn'))->render();
            } else {
                $html = '';
                if ($request->payment_method && $request->payment_method == 'paystack') {
                    [$redirect, $emsg, $token] = $this->pc->listingPayment($listing);
                    $listing->update(['secret_token' => $token]);
                    $wait = false;
                } else {
                    $listing->update([
                        "status" => 'pending',
                    ]);
                    $doc_approve = new ApprovalDocument();
                    $doc_approve->request_user_id = Auth::user()->id;
                    $doc_approve->listing_id = $id;
                    $doc_approve->save();
                    $request->validate(['transaction_receipt' => 'required'], [], ['transaction_receipt' => 'Transaction Receipt']);
                    $transaction_receipt = $this->ac->attach($listing, $request->file('transaction_receipt'), 'transaction_receipt');
                    $msg = 'Listing created succussfully. You will be redirected shortly.';
                    $redirect = route('owner.dashboard');
                }
            }

            return response()->json([
                'html' => $html,
                'msg' => $msg,
                'emsg' => $emsg,
                'listing_id' => $listing->id,
                'step' => $step,
                'redirect' => $redirect,
                'wait' => $wait,
            ]);
        }
    }

    function getStepHTML(Request $request)
    {
        $step = $request->step ?: 0;
        $listing_id = $request->listing_id ?: 0;
        $listing = false;
        if ($listing_id) {
            $listing = Listing::find($listing_id);
        }
        $carBrands = [];
        $carModels = [];

        if ($request->step == 2) {
            $carBrands = CarBrand::all();
            if ($listing && $listing->car_brand) {
                $brand = CarBrand::where('name', $listing->car_brand)->with('models')->first();

                if ($brand) {
                    $carModels = $brand->models;
                }
            }
        }
        $edit = $listing && $listing->status != 'draft' ? true : false;
        $user = auth()->user();

        $viewName = 'partials.owner.listing.' . $step;
        if ($edit) {
            $edit_btn = 'Submit';
        } else {

            $edit_btn = 'Continue';
        }
        // Retrieve all admin users
        $admins = User::where('role', 'admin')->first();
        $bank_name = $admins->bankdetail->bank_name;
        $account_name = $admins->bankdetail->account_name;
        $account_number = $admins->bankdetail->account_number;

        $html = view($viewName, compact('user', 'listing', 'carBrands', 'carModels', 'edit', 'edit_btn', 'bank_name', 'account_name', 'account_number'))->render();

        return response()->json(['html' => $html]);
    }

    function getModels(Request $request)
    {

        $carModels = [];
        $brand = CarBrand::where('name', $request->brand)->with('models')->first();

        if ($brand) {
            $carModels = $brand->models;
        }

        return response()->json(['models' => $carModels]);
    }

    function updateStatusListing($id, Request $request)
    {
        $listing = Listing::find($id);

        if ($request->status != 'deleted') {
            $listing->status = $request->status;
            $listing->save();

            $msg = 'Listing status updated';
        } else {
            $order = Order::where('listing_id', $id)
                ->whereDate('end_date', '>', Carbon::now())
                ->where('status', 'approved')
                ->first();
            if ($order) {
                return redirect()->back()->with('emsg', 'You can not delete a listing who is rented.');
            }
            $listing->delete();
            $msg = 'Listing deleted';
        }

        return redirect()->back()->with('msg', $msg);
    }

    function deleteImage(Request $request)
    {
        $att =  $this->ac->delete($request->id);
        return response()->json(['data' => $att]);
    }
}
