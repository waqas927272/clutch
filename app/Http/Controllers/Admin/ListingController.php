<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\AttachmentController;
use App\Models\Listing;
use App\Models\UserMeta;
use App\Models\Notification;
use Illuminate\Http\Request;
use App\Http\Middleware\User;
use App\Models\ApprovalDocument;
use App\Http\Controllers\Controller;
use App\Mail\ListingApprovedMail;
use App\Models\CarBrand;
use App\Models\CarModel;
use App\Models\Insurance;
use App\Models\Order;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use PhpParser\Node\Expr\List_;

class ListingController extends Controller
{
    function __construct()
    {
        $this->ac = new AttachmentController;
    }

    function getListings(Request $request)
    {
        $qry = Listing::query();
        $qry = $qry->orderBy('id', 'desc');

        if ($request->status) {
            $qry->when($request->status, function ($query, $status) {
                return $query->where('status', $status);
            });
        } else {
            $qry->when(true, function ($query) {
                return $query->where('status', 'approved');
            });
        }

        $listings = $qry->get();
        return view('admin.listings', compact('listings'));
    }

    function listingPending()
    {
        $listing_pending = Listing::where('status', '!=', 'approved')->get();
        return view('admin.listing_pending', compact('listing_pending'));
    }

    public function listingView(Request $request)
    {
        $user = auth()->user();
        $single_list = Listing::with(['doc_approve', 'insurance'])->where('id', $request->id)->first();
        $images = $single_list->getMultiImage();
        return view('admin.listing_view', compact('single_list', 'images', 'user'));
    }

    public function listingEdit(Request $request)
    {
        $car_brands = CarBrand::with('models')->get();
        $user = auth()->user();
        $single_list = Listing::with(['doc_approve'])->where('id', $request->id)->first();
        $images = $single_list->getMultiImage();
        return view('admin.listing_edit', compact('single_list', 'images', 'user', 'car_brands'));
    }

    public function listingUpdate(Request $request)
    {
        $listing = Listing::where('id', $request->id)->first();

        if (!$listing) {
            return back()->with('emsg', 'Listing update Failed');
        }

        $features = [];
        foreach (explode(',', $request->features) as $f) {
            $features[] = trim($f);
        }

        $listing->update([
            'vin' => $request->reg_no,
            'address' => $request->address,
            'city' => $request->city,
            'transmission' => $request->transmission,
            'car_brand' => $request->car_brand,
            'car_model' => $request->car_model,
            'car_year' => $request->car_year,
            'car_color' => $request->car_color,
            'fuel' => $request->fuel,
            'features' => $features,
            'nin_number' => $request->nin_number,
            'car_description' => $request->car_description,
            'daily_price' => $request->daily_price,
            'registration_expiry' => $request->registration_expiry,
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
        if ($request->file('transaction_receipt')) {
            $transaction_receipt = $this->ac->attachUpdate($listing, $request->file('transaction_receipt'), 'transaction_receipt');
        }

        // Return success response
        return back()->with('msg', 'Listing update successfully');
    }


    public function getModel(Request $request)
    {
        $models = CarModel::where('brand_id', $request->brand_id)->get();
        return response()->json([
            'models' => $models,
        ]);
    }

    public function docVerification(Request $request)
    {

        $check_verify = ApprovalDocument::where('listing_id', $request->listing_id)->first();

        if ($check_verify) {

            switch ($request->value) {
                case 'registration':
                    $field = 'reg_doc_status';
                    $field_name = 'Registration';
                    break;
                case 'owner_id':
                    $field = 'owner_id_doc_status';
                    $field_name = 'Owner’s ID';
                    break;
                case 'address':
                    $field = 'owner_address_doc_status';
                    $field_name = 'Address';
                    break;
                case 'address_ownership':
                    $field = 'prof_ownership_doc_status';
                    $field_name = 'Ownership Prof';
                    break;
                case 'bank':
                    $field = 'bank_doc_status';
                    $field_name = 'Bank Receipt';
                    break;
                default:
                    // Handle default case if needed
                    break;
            }

            if ($request->btnValue == 'accept') {
                $check_verify->update([$field => 'approved']);

                $update_list = ApprovalDocument::where('listing_id', $request->listing_id)
                    ->where('bank_doc_status', 'approved')
                    ->where('reg_doc_status', 'approved')
                    ->where('owner_id_doc_status', 'approved')
                    ->where('owner_address_doc_status', 'approved')
                    ->where('prof_ownership_doc_status', 'approved')
                    ->first();

                if ($update_list) {

                    //Listing Approve
                    $list = Listing::where('id', $update_list->listing_id)->first();
                    if ($list) {
                        $list->update(['status' => 'approved']);

                        // Bell Notification
                        $noti = Notification::create([
                            'user_id' => $list->user->id,
                            'type' => 'order',
                            'seen' => 0,
                            'parent_object_type' => Listing::class,
                            'parent_object_id' => auth()->id(),
                            'trigger_user_id' => $list->user->id,
                            'body' => $list->user->getFullName() . ' your list approve by admin.',
                        ]);

                        // Send Mail to owner approvel
                        $data = [
                            'owner' => $list->user,
                            'listing' => $list,
                        ];

                        Mail::to($data['owner']->email)->send(new ListingApprovedMail($data));
                    }

                    //Listing Transaction Approve
                    $list_trans = Transaction::where('listing_id', $update_list->listing_id)->first();
                    if ($list_trans) {
                        $list_trans->update(['status' => 'approved']);
                    }

                    //owner referral point on first listing approved
                    $list_count = Listing::where('user_id', $list->user_id)->where('status', 'approved')->count();

                    if ($list_count <= 1) {
                        $meta = UserMeta::where('user_id', $list->user_id)->where('key', config('meta.referral.user'))->first();
                        if ($meta) {
                            $meta->status = 'completed';
                            $meta->save();

                            $refer_meta = UserMeta::where('user_id', $meta->value)->where('key', config('meta.referral.point'))->first();
                            if (!$refer_meta) {
                                $refer_meta = new UserMeta;
                                $refer_meta->user_id = $meta->value;
                                $refer_meta->value = 0;
                            }
                            $refer_meta->value += config('meta.referral.owner_bonus');
                            $refer_meta->save();
                        }
                    }
                }
            } else {
                $reject_update = $check_verify->update([$field => 'reject']);
                if ($reject_update) {
                    $notification = new Notification();
                    $notification->type = 'user_doc_reject';
                    $notification->user_id = $request->request_user_id;
                    $notification->trigger_user_id = Auth::user()->id;
                    $notification->body = 'Your ' . $field_name . ' Document rejected by admin. Please upload again!';
                    $notification->save();
                }
            }
            return response()->json([
                'msg' => 'User found successfully',
            ]);
        } else {
            return response()->json([
                'emsg' => 'User not found',
            ]);
        }
    }
}
