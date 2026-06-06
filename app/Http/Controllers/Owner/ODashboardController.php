<?php

namespace App\Http\Controllers\Owner;

use App\Models\User;
use App\Models\Order;

use App\Models\UserMeta;
use App\Models\Transaction;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Mail\InsuranceMail;
use App\Mail\WithdrawRequestMail;
use App\Models\BankDetail;
use App\Models\GroupChat;
use App\Models\Insurance;
use App\Models\Listing;
use App\Models\Notification;
use App\Models\Refund;
use App\Models\Review;
use App\Models\Withdraw;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class ODashboardController extends Controller
{
    function getProfile()
    {
        return view('owner.profile', ['title' => 'Profile']);
    }

    function getWallet(Request $request)
    {
        $title = "Wallet";
        $user = auth()->user();
        $orders = $user->orders;
        $withdraw_request = Withdraw::where('user_id', Auth::user()->id)->orderBy('id', 'desc')->get();
        // $qry = Transaction::query();
        // $qry = $qry->where('owner_id', $user->id);

        // $transactions = $qry->get();
        // $ownerAmountTotal = $transactions->where('type', '!=', 'Listing')
        //     ->where('status', 'completed')
        //     ->sum('owner_amount');
        return view('owner.wallet', compact('user', 'withdraw_request', 'orders', 'title'));
    }

    function getDashboard()
    {
        $orders = Order::whereHas('listing.user', function ($query) {
            $query->where('user_id', auth()->id());
        })->paginate(10);

        $listings = Listing::with('orders')
            ->where('user_id', auth()->id())
            ->where(function ($query) {
                $query->where('status', 'approved')
                    ->orWhereHas('orders', function ($query) {
                        $query->where('status', 'pending');
                    })
                    ->orWhereHas('orders', function ($query) {
                        $query->whereIn('status', ['approved', 'completed']);
                    })
                    ->orWhereHas('orders', function ($query) {
                        $query->where('status', 'rejected');
                    })
                    ->orWhereHas('orders', function ($query) {
                        $query->where('status', 'approved')->where('payment_status', 'completed')->where('handover', 'checkedout');
                    });
            })
            ->latest()
            ->paginate(10);



        $today_orders = Order::whereHas('listing.user', function ($query) {
            $query->where('user_id', auth()->id());
        })->where('status', 'approved')->where('payment_status', 'completed')->whereDate('start_date', now())->get();
        $today_orders_count = $today_orders->count();

        $tomorrow_orders = Order::whereHas('listing.user', function ($query) {
            $query->where('user_id', auth()->id());
        })->where('status', 'approved')->where('payment_status', 'completed')->whereDate('start_date', now()->addDay())->get();
        $tomorrow_orders_count = $tomorrow_orders->count();

        $week_orders_count = Order::whereHas('listing.user', function ($query) {
            $query->where('user_id', auth()->id());
        })->where('status', 'approved')->where('payment_status', 'completed')->whereBetween('start_date', [now()->subWeek(), now()])->count();

        $month_orders_count = Order::whereHas('listing.user', function ($query) {
            $query->where('user_id', auth()->id());
        })->where('status', 'approved')
            ->where('payment_status', 'completed')
            ->whereDate('start_date', '>=', now()->subMonth())
            ->whereDate('start_date', '<=', now())->count();


        $year_orders_count = Order::whereHas('listing.user', function ($query) {
            $query->where('user_id', auth()->id());
        })->where('status', 'approved')->where('payment_status', 'completed')
            ->whereDate('start_date', '>=', now()->subYear())
            ->whereDate('start_date', '<=', now())->count();

        $late_orders_count = Order::whereHas('listing.user', function ($query) {
            $query->where('user_id', auth()->id());
        })->where('status', 'approved')
            ->where('payment_status', 'completed')
            ->where('handover', '!=', 'checkedin')
            ->whereDate('end_date', '<', now())->count();


        $requested_orders_count = Order::whereHas('listing.user', function ($query) {
            $query->where('user_id', auth()->id());
        })->where('status', 'pending')->count();


        $accepted_orders_count = Order::whereHas('listing.user', function ($query) {
            $query->where('user_id', auth()->id());
        })->whereIn('status', ['approved', 'completed'])->count();


        $rejected_orders_count = Order::whereHas('listing.user', function ($query) {
            $query->where('user_id', auth()->id());
        })->where('status', 'rejected')->count();


        $active_orders_count = Order::whereHas('listing.user', function ($query) {
            $query->where('user_id', auth()->id());
        })->where('status', 'approved')->where('payment_status', 'completed')->where('handover', 'checkedout')->count();

        $title = "Dashboard";
        return view('owner.dashboard', get_defined_vars());
    }
    function getVehicle($id = 0)
    {
        return view('owner.single_vehicle');
    }

    public function refundRequest()
    {
        $refunds = Refund::where('owner_id', Auth::user()->id)->get();
        return view('owner.refunds', compact('refunds'));
    }


    public function chatGroup($id = 0)
    {

        $title = "Group Chats";
        $refund_id = $id;
        $refunds = Refund::all();
        return view('owner.group_chats', compact('title', 'refund_id', 'refunds'));
    }

    public function getGroupChat(Request $request)
    {
        $g_chat = GroupChat::where('refund_id', $request->refund_id)->get();
        $chat_data = $this->groupChatsData($g_chat);
        return response()->json([
            'group_chat' => $chat_data,
        ]);
    }

    private function groupChatsData($g_chats)
    {
        $chatData = [];

        foreach ($g_chats as $c) {
            $chat = [
                'id' => $c->id,
                'user_id' => $c->user_id,
                'message' => $c->message,
                'status' => ucfirst($c->status),
                'date' => $c->getDate(),
                'profile_pic' => $this->getUserProfilePic($c->user_id),
            ];

            $chatData[] = $chat;
        }

        return $chatData;
    }


    function getChats($id = 0)
    {
        $me = auth()->user();
        $chats = User::whereHas('sentMessages', function ($query) use ($me) {
            $query->where('receiver_id', $me->id);
        })
            ->orWhereHas('receivedMessages', function ($query) use ($me) {
                $query->where('sender_id', $me->id);
            })
            ->get()
            ->sortByDesc(function ($user) use ($me) {
                $lastSentMessage = $user->sentMessages->last();
                $lastReceivedMessage = $user->receivedMessages->last();

                if ($lastSentMessage && $lastReceivedMessage) {
                    return max($lastSentMessage->created_at, $lastReceivedMessage->created_at);
                } elseif ($lastSentMessage) {
                    return $lastSentMessage->created_at;
                } elseif ($lastReceivedMessage) {
                    return $lastReceivedMessage->created_at;
                }

                return null;
            });
        $chat_id = $id;
        $title = 'Chats';
        return view('owner.chats', compact('chats', 'chat_id', 'title'));
    }

    function getDriver($id)
    {
        $title = "Driver Profile";
        $driver = User::find($id);
        $reviews = $driver->getReviews(10);
        $owner = Review::where('driver_id', $id)->first();
        $driver_review = Review::where('driver_id', $id)->get();
        return view('owner.driver', compact('driver', 'reviews', 'title', 'driver_review'));
    }

    public function postCreateReview(Request $request)
    {
        if (Auth::user()->owner_status != 'verified') {
            return redirect()->back()->with('emsg', 'You are guest');
        } else {
            $request->validate([
                'review' => 'required',
                'rating' => 'required'
            ]);

            $review = new Review();
            $review->user_id = auth()->id();
            $review->driver_id = $request->driver_id;
            $review->reviewable_type = Review::class;
            $review->text = $request->review;
            $review->rating = $request->rating;
            $review->save();

            return redirect()->back()->with('msg', 'Review added successfully');
        }
    }

    function getTransactions(Request $request)
    {
        $title = "Transactions";
        $user = auth()->user();
        $qry = Transaction::query();
        $qry = $qry->where('owner_id', $user->id)
            ->where('type', '=', NULL);
        $qry = $qry->where('status', '!=', 'refunded');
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

        $list_trans = Transaction::where('owner_id', $user->id)
            ->where('type', '=', 'Listing')
            ->where('status', '=', 'approved')
            ->orderBy('id', 'desc')->get();

        $referral_bonus = Transaction::where('owner_id', $user->id)
            ->where('type', 'Referral')
            ->where('status', 'approved')->get();

        return view('owner.transactions', compact('user', 'transactions', 'list_trans', 'referral_bonus', 'title'));
    }
    public function getReferrals()
    {
        $referral = auth()->user()->getMetaValue(config('meta.referral.key'));
        if (!$referral) {
            $referral = UserMeta::create([
                'user_id' => auth()->id(),
                'key' => config('meta.referral.key'),
                'value' => get_random_number(8),
            ]);
        }
        $point = auth()->user()->getMetaValue(config('meta.referral.point'));
        if (!$point) {
            $meta = new UserMeta;
            $meta->user_id = auth()->id();
            $meta->key = config('meta.referral.point');
            $meta->save();

            $point = 0;
        }

        $registered_users = UserMeta::where('key', config('meta.referral.user'))
            ->where('value', auth()->id())
            ->where('status', 'completed')
            ->pluck('user_id');



        $all_referrals = User::whereIn('id', $registered_users)->get();

        $title = 'Referrals';
        return view('owner.referrals', compact('referral', 'title', 'all_referrals', 'point'));
    }

    public function addBalance(Request $request)
    {
        $user = auth()->user();
        $user_bonus = User::find($user->id);
        if ($user_bonus) {
            $user_bonus->balance += $request->bonus_point;
            $user_bonus->save();

            $existing_referral_point = UserMeta::where('user_id', $user->id)
                ->where('key', 'referral_point')
                ->value('value');
            $new_referral_point = $existing_referral_point - $request->bonus_point;

            UserMeta::updateOrCreate(
                ['user_id' => $user->id, 'key' => 'referral_point'],
                ['value' => $new_referral_point]
            );

            //Add Transaction
            $trans = new Transaction();
            $trans->type = 'Referral';
            $trans->user_id = $user_bonus->id;
            $trans->owner_id = $user_bonus->id;
            $trans->date = Carbon::now()->format('Y-m-d');
            $trans->amount = $request->bonus_point;
            // $trans->owner_amount = $request->bonus_point;
            $trans->status = 'approved';
            $trans->save();

            // Return a success response
            return response()->json(['success' => true, 'msg' => 'Balance added successfully']);
        } else {
            // Return a failure response
            return response()->json(['success' => false, 'emsg' => 'User not found'], 404);
        }
    }


    public function withdrawRequest(Request $request)
    {
        $user = auth()->user();
        $bank_detail_check = BankDetail::where('user_id', $request->user_id)->first();
        if ($bank_detail_check) {
            $check_balance = User::where('id', $request->user_id)->first();
            if ($check_balance->balance <= 0) {
                return response()->json([
                    'emsg' => 'You do not have sufficient funds.',
                ]);
            }

            if ($check_balance->balance < $request->withdraw_amount) {
                return response()->json([
                    'emsg' => 'You do not have sufficient funds.',
                ]);
            }

            $withdraw = new Withdraw();
            $withdraw->user_id = $request->user_id;
            $withdraw->amount = $request->withdraw_amount;
            $withdraw->date = Carbon::now();
            $withdraw->save();

            //Send email to admin
            $data = [
                'owner' => $user,
                'requested_amount' => $request->withdraw_amount,
            ];

            //Send email to admin
            $admins = User::where('role', 'admin')->get();

            foreach ($admins as $admin) {

                Mail::to($admin->email)->send(new WithdrawRequestMail($data));

                $noti = Notification::create([
                    'user_id' => $admin->id,
                    'type' => 'order',
                    'seen' => 0,
                    'parent_object_type' => Order::class,
                    'parent_object_id' => auth()->id(),
                    'trigger_user_id' => auth()->id(),
                    'body' => 'This Owner ' . $data['owner']->getFullName() . ' has made a withdraw request of ₦' . $data['requested_amount'],
                ]);
            }

            return response()->json([
                'msg' => 'Success withdraw Request',
            ]);

        } else {

            return response()->json([
                'emsg' => 'Please add bank detail first!',
            ]);

        }
    }

    public function Insurance()
    {
        $user = auth()->user();
        $listings = Listing::where('user_id', $user->id)->where('status', 'approved')->get();
        return view('owner.insurance', compact('listings', 'user'));
    }

    public function insuranceStore(Request $request)
    {
        $user = auth()->user();
        $check_doc = Insurance::where('user_id', $request->user_id)->where('listing_id', $request->listing_id)->first();
        if (!$check_doc) {
            $validatedData = $request->validate([
                'identity' => 'required|file|mimes:jpeg,png,jpg,gif,pdf|max:4096',
                'listing_id' => 'required',
            ]);

            $imageName = '';

            if ($request->hasFile('identity')) {
                $imageName = time() . '.' . $request->file('identity')->extension();
                $request->file('identity')->move(public_path('identity'), $imageName);
                $imageName = 'identity/' . $imageName;
            }

            $insurance = new Insurance();
            $insurance->user_id = $request->user_id;
            $insurance->listing_id = $request->listing_id;
            $insurance->identity = $imageName;

            // Save the record
            $res = $insurance->save();
            // Check if the record was saved successfully
            if ($res) {

                $data = [
                    'owner' => $user,
                    'listing' => $insurance->listing,
                ];

                //Send email to admin
                $admins = User::where('role', 'admin')->get();

                foreach ($admins as $admin) {
                    Mail::to($admin->email)->send(new InsuranceMail($data));

                    $noti = Notification::create([
                        'user_id' => $admin->id,
                        'type' => 'order',
                        'seen' => 0,
                        'parent_object_type' => Order::class,
                        'parent_object_id' => auth()->id(),
                        'trigger_user_id' => auth()->id(),
                        'body' => 'This Owner ' . $data['owner']->getFullName() . ' upload insurance document against this list ' . $data['listing']->getFullName(),
                    ]);
                }

                return back()->with('msg', 'Insurance document uploaded successfully');
            } else {
                return back()->with('emsg', 'Failed to upload insurance document');
            }
        } else {
            return back()->with('emsg', 'Insurance documents already exist');
        }
    }
}
