<?php

namespace App\Http\Controllers\Driver;

use App\Http\Controllers\Controller;
use App\Models\CarBrand;
use App\Models\CarModel;
use App\Models\GroupChat;
use App\Models\Listing;
use App\Models\Refund;
use App\Models\Review;
use App\Models\Transaction;
use App\Models\User;
use App\Models\UserMeta;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DDashboardController extends Controller
{
    public function getProfile()
    {
        return view('driver.profile', ['title' => 'Profile']);
    }
    public function getWallet()
    {
        $user = auth()->user();
        $transactions = Transaction::all();
        $orders = $user->orders;
        $title = 'Wallet';
        return view('driver.wallet', compact('user', 'transactions', 'orders', 'title'));
    }
    public function getReferrals(Request $request)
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

        $all_referrals = User::whereIn('id', $registered_users);

        if ($request->isMethod('post')) {
            $input = $request->input('name'); // Assuming input field is named 'input'
            $all_referrals->where(function ($query) use ($input) {
                $query->where('firstname', 'like', '%' . $input . '%')
                    ->orWhere('lastname', 'like', '%' . $input . '%')
                    ->orWhere('email', 'like', '%' . $input . '%');
            });
        }


        $all_referrals = $all_referrals->get();

        $title = 'Referrals';
        return view('driver.referrals', compact('referral', 'title', 'all_referrals', 'point'));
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

    public function getDashboard(Request $request)
    {
        // return $request->car_year;
        $user = auth()->user();

        $locations = Listing::where('city', '!=', null)
            ->where('status', 'approved')
            ->whereHas('user', function ($query) {
                $query->where('suspend_status', '!=', 'yes');
            })
            ->pluck('city')
            ->unique();

        $maxPrice = Listing::where('status', 'approved')->max('daily_price');

        $listings = Listing::query();
        $listings = $listings->where('user_id', '!=', $user->id)
            ->where('status', 'approved')
            ->whereDoesntHave('orders', function ($query) {
                $query->where('handover', 'checkedout');
                $query->orWhere('handover', 'reserve');
            })
            ->whereDoesntHave('user', function ($query) {
                $query->where('suspend_status', 'yes');
            });

        if ($request->location) {
            $listings = $listings->where('city', $request->location);
        }

        if ($request->search_glob) {
            $searchTerm = $request->search_glob;

            $listings = $listings->where(function ($query) use ($searchTerm) {
                $query->where('city', 'like', "%$searchTerm%")
                    ->orWhere('car_brand', 'like', "%$searchTerm%")
                    ->orWhere('car_year', 'like', "%$searchTerm%");
            });
        }

        if ($request->price_range) {
            $price = explode('-', $request->price_range);
            $listings = $listings->where('daily_price', '>=', $price[0])
                ->where('daily_price', '<=', $price[1]);
        }

        // Check if brand_name is provided and not empty
        if ($request->has('brand_name') && $request->brand_name) {
            $brandName = $request->brand_name;

            // Check if models is provided and not empty
            if ($request->has('models') && $request->models) {
                $models = $request->models;

                // Assuming models is an array of model names
                $listings = $listings->where('car_brand', $brandName)
                    ->whereIn('car_model', [$models]);
            } else {
                // Only brand_name is provided
                $listings = $listings->where('car_brand', $brandName);
            }
        }

        if ($request->car_year) {
            $listings = $listings->where('car_year', $request->car_year);
        }

        if ($request->sort && $request->sort == 'price_asc') {
            $listings = $listings->orderBy('daily_price', 'asc');
        }

        if ($request->sort && $request->sort == 'price_desc') {
            $listings = $listings->orderBy('daily_price', 'desc');
        }
        $listings = $listings->paginate(25);
        // return $listings;
        $title = 'Dashboard';
        return view('driver.dashboard', compact('locations', 'listings', 'title', 'maxPrice'));
    }

    public function getMakes(Request $request)
    {
        if ($request->location) {
            $makes = Listing::select('car_brand')
                ->where('city', $request->location)
                ->where('status', 'approved')
                ->whereHas('user', function ($query) {
                    $query->where('suspend_status', '!=', 'yes');
                })
                ->distinct()
                ->get();
        } else {
            $makes = Listing::select('car_brand')
                ->where('status', 'approved')
                ->whereHas('user', function ($query) {
                    $query->where('suspend_status', '!=', 'yes');
                })
                ->distinct()
                ->get();
        }
        return response()->json([
            'makes' => $makes
        ]);
    }


    public function getModels(Request $request)
    {
        $models = Listing::select('car_model')
            ->where('car_brand', $request->car_brand)
            ->whereHas('user', function ($query) {
                $query->where('suspend_status', '!=', 'yes');
            })
            ->distinct()
            ->get();
        
        return response()->json([
            'models' => $models
        ]);
    }
    

    public function getYear(Request $request)
    {
        $car_year = Listing::where('car_model', $request->car_model)
            ->where('status', 'approved')
            ->whereHas('user', function ($query) {
                $query->where('suspend_status', '!=', 'yes');
            })
            ->pluck('car_year');

        return response()->json([
            'car_year' => $car_year
        ]);
    }

    public function getVehicle($id = 0)
    {
        // not being used for now
        return view('driver.single_vehicle');
    }

    public function chatGroup($id = 0)
    {
        $title = "Group Chats";
        $refund_id = $id;
        $refunds = Refund::all();
        return view('driver.group_chats', compact('title', 'refund_id', 'refunds'));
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

    public function getChats($id = 0)
    {
        if (Auth::user()->owner_status == 'pending' && Auth::user()->driver_status == 'pending') {
            return back()->with('emsg', 'You are guest');
        } else {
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
            return view('driver.chats', compact('chats', 'chat_id', 'title'));
        }
    }
}
