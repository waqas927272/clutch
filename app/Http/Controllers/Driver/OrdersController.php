<?php

namespace App\Http\Controllers\Driver;

use Carbon\Carbon;
use App\Models\User;

use App\Models\Order;

use App\Models\Refund;
use App\Models\Review;
use App\Models\Listing;
use App\Models\Transaction;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Http\Controllers\AttachmentController;
use App\Mail\AdminNewOrderMail;
use App\Mail\OrderMail;
use App\Mail\PaymentCompletedMail;
use App\Mail\RefundMail;
use App\Models\BankDetail;

class OrdersController extends Controller
{
    function __construct()
    {
        $this->ac = new AttachmentController;
    }
    function getOrders()
    {
        $title = 'Orders';
        $user = auth()->user();
        $orders = $user->orders()->latest()
            ->where('status', '!=', 'cancel')
            ->where('status', '!=', 'refunded')->get();
        return view('driver.orders', compact('user', 'orders', 'title'));
    }

    function getActiveOrders()
    {
        $user = auth()->user();
        $orders = $user->active_orders()->latest()->get();
        $title = 'Active Orders';
        return view('driver.orders', compact('user', 'orders', 'title'));
    }

    function getCompletedOrders()
    {
        $user = auth()->user();
        $orders = $user->completed_orders()->latest()->get();
        $title = 'Complted Orders';
        return view('driver.orders', compact('user', 'orders', 'title'));
    }

    function getCancelOrders()
    {
        $user = auth()->user();
        $orders = $user->cancel_orders()->latest()->get();
        $title = 'Cancel Orders';
        return view('driver.orders', compact('user', 'orders', 'title'));
    }

    function getApprovedOrders()
    {
        $user = auth()->user();
        $orders = $user->approved_orders()->latest()->get();
        $title = 'Complted Orders';
        return view('driver.orders', compact('user', 'orders', 'title'));
    }

    function getOrder($id)
    {
        $order = Order::findOrFail($id);
        $listing = $order->listing;
        $images = $listing->images;
        $user = $order->user;
        $title = "Order";
        return view('driver.order', compact('order', 'listing', 'images', 'user', 'title'));
    }
    function getTransactions(Request $request)
    {
        $title = 'Transactions';
        $user = auth()->user();
        $qry = Transaction::query();
        $qry = $qry->where('user_id', $user->id);
        $qry = $qry->where('type', '=', NULL);
        $qry = $qry->where('status', '=', 'completed');
        $qry = $qry->orderBy('id', 'desc');

        $fromDate = $request->input('from_date');
        $toDate = $request->input('to_date');

        if ($request->isMethod('post')) {

            if ($fromDate && $toDate) {
                $timestampFrom = strtotime($fromDate);
                $formattedFrom = date('Y-m-d', $timestampFrom);

                $timestampTo = strtotime($toDate . ' +1 day');
                $formattedTo = date('Y-m-d', $timestampTo);

                $qry->where(function ($query) use ($formattedFrom, $formattedTo) {
                    $query->where('date', '>=', $formattedFrom)
                        ->where('date', '<=', $formattedTo);
                });
            }
        }

        $transactions = $qry->get();
        return view('driver.transactions', compact('user', 'transactions', 'title'));
    }

    function getTransactionsPrfile(Request $request)
    {
        $title = 'Transactions';
        $user = auth()->user();
        $qry = Transaction::query();
        $qry = $qry->where('user_id', $user->id);
        $qry = $qry->where('type', 'Profile');
        $qry = $qry->where('status', 'approved');
        $qry = $qry->orderBy('id', 'desc');

        $fromDate = $request->input('from_date');
        $toDate = $request->input('to_date');

        if ($request->isMethod('post')) {

            if ($fromDate && $toDate) {
                $timestampFrom = strtotime($fromDate);
                $formattedFrom = date('Y-m-d', $timestampFrom);

                $timestampTo = strtotime($toDate . ' +1 day');
                $formattedTo = date('Y-m-d', $timestampTo);

                $qry->where(function ($query) use ($formattedFrom, $formattedTo) {
                    $query->where('date', '>=', $formattedFrom)
                        ->where('date', '<=', $formattedTo);
                });
            }
        }

        $transactions = $qry->get();
        return view('driver.profile_transactions', compact('user', 'transactions', 'title'));
    }

    function getCreateOrder($id, $slug, Request $request)
    {
        if ($request->extend_order_id) {
            $order = Order::where('id', $request->extend_order_id)->first();
            if ($order->timeframe == 'indefinite') {
                $extend_id = $request->extend_order_id;
                $admin = User::where('role', 'admin')->first();
                $bank_details = BankDetail::where('user_id', $admin->id)->first();
                return view('driver.order-extend-payment', compact('extend_id', 'order', 'bank_details'));
                // return redirect()->route('driver.order.pay', ['id' => $request->extend_order_id]);
            }
        }

        $user = auth()->user();
        $listing = Listing::findOrFail($id);
        $images = $listing->images;
        $owner = $listing->user;
        $reviews = $listing->getReviews();
        $title = "Booking";

        $similar_listings = Listing::query();
        $similar_listings = $similar_listings->where('user_id', '!=', $user->id)
            ->where('id', '!=', $id)
            ->where('status', 'approved')
            ->whereDoesntHave('orders', function ($query) {
                $query->where('handover', 'checkedout');
            });

        if ($listing->city) {
            $similar_listings = $similar_listings->where('city', $listing->city);
        }

        $similar_listings = $similar_listings->where('daily_price', '<=', $listing->daily_price);

        $similar_listings = $similar_listings->limit(10)->get();

        $averageRating = Review::where('owner_id', $owner->id)->avg('rating');

        return view('driver.book', compact('reviews', 'similar_listings', 'listing', 'images', 'owner', 'user', 'title', 'averageRating'));
    }


    function postCreateOrder($id, Request $request)
    {
        $me = auth()->user();
        // Check if the user has any existing active bookings
        $existingOrder = Order::where('user_id', $me->id)
            ->whereNotIn('status', ['rejected', 'cancel'])
            ->whereNot('handover', 'checkedin')
            ->first();


        if ($existingOrder) {
            return redirect()->route('driver.order.index')->with('emsg', 'You already have an existing active booking.');
        }

        if (Auth::user()->driver_status != 'verified' && Auth::user()->driver_payment_status != 'completed') {
            return redirect()->route('driver.profile')->with('profile_verify', 'Please verify your driver profile first!');
        } else {

            $me = auth()->user();
            $start_date = Carbon::parse($request->start_date);

            $listing = Listing::findOrFail($id);
            $end_date = null;
            if ($request->rental_timeframe == 'fixed') {
                $days = intval($request->duration);
                if (!$days || !$request->start_date) {
                    return redirect()->back()->with('emsg', 'Please fill all required fields.');
                }
                $end_date = Carbon::parse($request->start_date)->addDays($days - 1);
            } else {
                // Add 6 days from the start date
                if (!$request->start_date) {
                    return redirect()->back()->with('emsg', 'Please fill all required fields.');
                }
                $end_date = Carbon::parse($request->start_date)->addDays(6);
            }


            // $orders = Order::where('listing_id', $id)
            //     ->whereDate('end_date', '<=', $end_date)
            //     ->get();

            // $order_found = false;

            // //User loop to handle overlapping date
            // foreach ($orders as $order) {
            //     if (
            //         $start_date->between(Carbon::parse($order->start_date), Carbon::parse($order->end_date)) ||
            //         $end_date->between(Carbon::parse($order->start_date), Carbon::parse($order->end_date))
            //     ) {
            //         $order_found = true;
            //         break;
            //     }
            // }

            // if ($order_found) {
            //     return redirect()->back()->with('emsg', 'This car is already requested for this time period, Please use different time period.');
            // }

            DB::beginTransaction();
            $order = $me->orders()->create([
                'listing_id' => $id,
                'start_date' => $start_date,
                'end_date' => $end_date,
                'type' => 'booking',
                'timeframe' => $request->rental_timeframe,
                'status' => 'pending'
            ]);

            if ($request->extend_order_id) {
                $extend = Order::where('id', $request->extend_order_id)->first();
                $extend->extend_order_id = $order->id;
                $extend->save();
            }

            $owner = User::find($listing->user_id);

            $data = [
                'driver' => $me,
                'owner' => $owner,
                'start_date' => $start_date,
                'end_date' => $end_date,
                'listing' => $listing
            ];

            $noti = Notification::create([
                'user_id' => $owner->id,
                'type' => 'order',
                'seen' => 0,
                'parent_object_type' => Order::class,
                'parent_object_id' => $order->id,
                'trigger_user_id' => auth()->id(),
                'link' => route('owner.order.index'),
                'body' => auth()->user()->getFullName() . ' has submitted request for  (' . $listing->getFullName() . ').',
            ]);


            // Send Mail to Owner
            Mail::to($data['owner']->email)->send(new OrderMail($data));
            //Send Mail to Admins
            $admins = User::where('role', 'admin')->get();

            // Loop through each admin and send email
            foreach ($admins as $admin) {
                Mail::to($admin->email)->send(new AdminNewOrderMail($data));
            }

            DB::commit();
        }
        return redirect()->route('driver.order.index')->with('msg', 'Booking request sent Successfully.');
    }

    public function orderPayment($id)
    {
        $order = Order::find($id);
        // if ($order->user_id != auth()->id() || ($order->payment_status == 'completed' || $order->payment_status == 'submitted')) {
        if ($order->extend_order_id != NULL) {
            return redirect()->route('driver.dashboard')->with('emsg', 'Invalid redirection');
        } else {

            $admin = User::where('role', 'admin')->first();
            $bank_details = BankDetail::where('user_id', $admin->id)->first();

            return view('driver.order-payment', compact('order', 'bank_details'));
        }
    }

    public function orderPaymentProcess(Request $request)
    {
        $request->validate([
            'order_id' => 'required',
            'card_number' => 'required_if:payment_option,card',
            'card_name' => 'required_if:payment_option,card',
            'cvv' => 'required_if:payment_option,card',
            'expiry_month' => 'required_if:payment_option,card',
            'expiry_year' => 'required_if:payment_option,card',
            'bank_receipt' => 'required_if:payment_option,bank',
        ]);

        $order = Order::where('id', $request->order_id)->with('listing')->first();

        // if ($order->user_id != auth()->id() || $order->payment_status == 'completed') {
        if ($order->extend_order_id != NULL) {
            return redirect()->route('driver.dashboard')->with('emsg', 'Invalid redirection');
        }

        if ($request->extend_order_id) {
            // Retrieve the order to be extended
            $extend = Order::where('id', $request->extend_order_id)->first();
            if ($extend) {
                // Parse the current end_date as a Carbon instance for easy date manipulation
                $extend->start_date = $extend->end_date;
                $endDate = \Carbon\Carbon::parse($extend->end_date);
                $newEndDate = $endDate->addDays(6);
                $extend->end_date = $newEndDate;
                $extend->extend_order_id = $request->extend_order_id;
                $extend->save();
            }
        }


        DB::beginTransaction();

        $this->ac->attachUpdate($order, $request->file('bank_receipt'), 'order_bank_receipt');


        $send_id = User::where('role', 'admin')->first();

        $trans = new Transaction();
        $trans->user_id = Auth::user()->id;
        $trans->order_id = $request->order_id;
        $trans->owner_id = $request->owner_id;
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
        $order->payment_status = 'submitted';
        $order->save();

        // Update admin's balance
        // $send_id->balance += $admin_amount;
        // $send_id->save();

        // $noti = Notification::create([
        //     'user_id' => $order->listing->user_id,
        //     'type' => 'order',
        //     'seen' => 0,
        //     'parent_object_type' => Order::class,
        //     'parent_object_id' => $order->id,
        //     'trigger_user_id' => auth()->id(),
        //     'link' => route('owner.order.index'),
        //     'body' => auth()->user()->getFullName() . ' has paid the payment for against the order (' . $order->listing->getFullName() . '), Please review',
        // ]);

        $data = [
            'user' => $order->user,
            'owner' => $order->listing->user,
            'listing' => $order->listing,
        ];

        // Mail::to($data['owner']->email)->send(new PaymentCompletedMail($data));

        //Send Mail to Admins
        $admins = DB::table('users')->where('role', 'admin')->get();

        // Loop through each admin and send email
        foreach ($admins as $admin) {
            Mail::to($admin->email)->send(new PaymentCompletedMail($data));

            $noti = Notification::create([
                'user_id' => $admin->id,
                'type' => 'order',
                'seen' => 0,
                'parent_object_type' => Order::class,
                'parent_object_id' => $order->id,
                'trigger_user_id' => auth()->id(),
                'body' => auth()->user()->getFullName() . ' has paid the payment the (' . $order->listing->getFullName() . '), Please review',
            ]);
        }

        DB::commit();

        return redirect()->route('driver.dashboard')->with('msg', 'Submitted successfully');
    }

    public function postCreateReview($id, Request $request)
    {
        if (Auth::user()->driver_status != 'verified' && Auth::user()->driver_payment_status != 'completed') {
            return redirect()->back()->with('emsg', 'You are guest');
        } else {
            $request->validate([
                'review' => 'required',
                'rating' => 'required'
            ]);

            $review = new Review;
            $review->user_id = auth()->id();
            $review->owner_id = $request->owner_id;
            $review->reviewable_type = Listing::class;
            $review->reviewable_id = $id;
            $review->text = $request->review;
            $review->rating = $request->rating;
            $review->save();

            return redirect()->back()->with('msg', 'Review added successfully');
        }
    }

    public function refund(Request $request)
    {
        $refund_exist = Refund::where('order_id', $request->order_id)->where('user_id', auth()->id())->first();
        if ($refund_exist) {
            return redirect()->back()->with('emsg', 'Refund request exist');
        } else {
            $imageName = '';
            if ($request->hasFile('refund')) {
                $imageName = time() . '.' . $request->refund->extension();
                $request->refund->move(public_path('refund'), $imageName);
                $imageName = 'refund/' . $imageName;
            }

            $refund = new Refund;
            $refund->user_id = Auth::user()->id;
            $refund->order_id = $request->order_id;
            $refund->owner_id = $request->owner_id;
            $refund->description = $request->description;
            $refund->image = $imageName;
            $res = $refund->save();

            if ($res) {
                $change_status = Order::where('id', $request->order_id)->first();
                $change_status->update(['status' => 'refunded']);

                //Notifcation for owner
                $noti = Notification::create([
                    'user_id' => $request->owner_id,
                    'type' => 'order',
                    'seen' => 0,
                    'parent_object_type' => Refund::class,
                    'parent_object_id' => $refund->id,
                    'trigger_user_id' => auth()->id(),
                    'link' => null,
                    'body' => auth()->user()->getFullName() . ' has refund request.',
                ]);

                $data = [
                    'user' => $refund->user,
                    'owner' => $refund->owner,
                ];

                Mail::to($data['owner']->email)->send(new RefundMail($data));

                //Send Mail to Admins
                $admins = DB::table('users')->where('role', 'admin')->get();

                // Loop through each admin and send email
                foreach ($admins as $admin) {
                    Mail::to($admin->email)->send(new RefundMail($data));

                    //Notification for admin
                    $noti = Notification::create([
                        'user_id' => $admin->id,
                        'type' => 'order',
                        'seen' => 0,
                        'parent_object_type' => Refund::class,
                        'parent_object_id' => $refund->id,
                        'trigger_user_id' => auth()->id(),
                        'link' => null,
                        'body' => auth()->user()->getFullName() . ' has refund request.',
                    ]);
                }
            }

            return redirect()->back()->with('msg', 'Refund request added successfully');
        }
    }

    public function refundRequest(Request $request)
    {
        $qry = Refund::query();
        $qry = $qry->where('user_id', Auth::user()->id);
        $qry = $qry->orderBy('id', 'desc');

        if ($request->isMethod('post')) {
            $qry->when($request->name, function ($query, $name) {
                return $query->whereHas('owner', function ($q) use ($name) {
                    $q->where(function ($query) use ($name) {
                        $query->where('firstname', 'like', "%$name%")
                            ->orWhere('lastname', 'like', "%$name%");
                    });
                });
            });
        }
        $refunds = $qry->get();

        // return $refunds;

        return view('driver.refunds', compact('refunds'));
    }

    public function cancelStatus(Request $request)
    {
        $cancel = Order::where('id', $request->id)->first();
        $cancel->update(['status' => 'cancel']);
        return back()->with('msg', 'Order canceled!');
    }

    public function ownerProfile(Request $request)
    {
        $user = auth()->user();
        $listing = Listing::with(['user.listings' => function ($query) {
            $query->where('status', 'approved')
                ->whereDoesntHave('orders', function ($query) {
                    $query->where('handover', 'checkedout')
                        ->orWhere('handover', 'reserve');
                });
        }])->where('user_id', $request->id)->first();


        $owner = $listing->user ?? '';

        if ($owner) {
            $owner_review = Review::where('owner_id', $owner->id)->get();
            return view('driver.owner', compact('owner', 'owner_review', 'listing'));
        } else {
            return back()->with('emsg', "You can't view the administrator profile.");
        }
    }
}
