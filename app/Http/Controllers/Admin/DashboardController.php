<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Models\UserMeta;

use App\Models\Transaction;
use App\Models\Notification;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Mail\AdminProfileApproveMail;
use App\Mail\AdminProfileRejectMail;
use App\Mail\ListStatusMail;
use App\Mail\ProfileApproveMail;
use App\Mail\RefundStatusMail;
use App\Mail\UserSuspendActiveMail;
use App\Models\Bank;
use App\Models\Chat;
use App\Models\GroupChat;
use App\Models\Listing;
use App\Models\Refund;
use App\Models\Review;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class DashboardController extends Controller
{
    public $documents = [
        'd_liscence' => 'Driver lisence',
        'd_address_verification' => 'Address verification',
        'd_photos' => 'Photos',
        'd_nin' => 'Driver NIN',
        'd_bvn' => 'Driver BVn',
        'o_identity' => 'Owner Identity',
        'o_photos' => 'Owner Photos',
        'o_nin' => 'Owner NIN',
        'o_bvn' => 'Owner BVN'
    ];
    function getProfile()
    {
        return view('owner.profile', ['title' => 'Profile']);
    }
    function getWallet()
    {
        $user = auth()->user();
        $transactions = Transaction::all();
        $orders = $user->orders;
        $title = "Wallet";
        return view('owner.wallet', compact('user', 'transactions', 'orders', 'title'));
    }
    function getReferrals()
    {
        return view('owner.referrals', ['title' => 'Referrals']);
    }

    function getDashboard()
    {
        $user = auth()->user();
        $title = "Dashboard";
        return view('admin.dashboard', compact('user', 'title'));
    }
    function getUsers(Request $request)
    {
        $user = auth()->user();
        $qry = User::query();
        $qry = $qry->where('id', '!=', Auth::user()->id);

        $qry->when($request->status_owner, function ($query, $status_owner) {
            return $query->where('role', 'owner')->where('owner_status', '=', $status_owner);
        });

        $qry->when($request->status_driver, function ($query, $status_driver) {
            return $query->where('role', 'driver')->where('driver_status', '=', $status_driver);
        });

        $users = $qry->get();
        $title = "Users";
        return view('admin.users', compact('user', 'users', 'title'));
    }

    function getDrivers(Request $request)
    {
        /**** NEEDS IMPLEMENTATION (ONLY SHOW Drivers HERE) ****/
        $user = auth()->user();

        $qry = User::query();
        $qry = $qry->where('id', '!=', Auth::user()->id);
        $qry = $qry->where('role', '!=', 'moderator');
        if ($request->status) {
            $qry->when($request->status, function ($query, $status) {
                return $query
                    ->where('driver_status', $status)
                    ->whereIn('driver_payment_status', ['completed', 'submitted']);
            });
        } else {
            $qry->when(true, function ($query) {
                return $query->whereIn('driver_status', ['pending']);
            });
        }

        $users = $qry->orderBy('id', 'desc')->get();
        $title = "Drivers";
        return view('admin.drivers', compact('user', 'users', 'title'));
    }


    function getOwners(Request $request)
    {
        $user = auth()->user();
        $qry = User::query();
        $qry = $qry->where('id', '!=', Auth::user()->id);
        $qry = $qry->where('role', '!=', 'moderator');
        if ($request->owner_status) {
            $qry->when($request->owner_status, function ($query, $owner_status) {
                return $query
                    ->where('owner_status', $owner_status);
            });
        } else {
            $qry->when(true, function ($query) {
                return $query->whereIn('owner_status', ['pending']);
            });
        }
        $users = $qry->with('listings')->orderBy('id', 'desc')->get();
        $title = "Owners";
        // return $users;
        return view('admin.owners', compact('user', 'users', 'title'));
    }



    function getMods()
    {
        $user = auth()->user();
        $users = User::where('role', 'moderator')->get();
        $title = "Moderators";
        return view('admin.mods', compact('user', 'users', 'title'));
    }

    function createMod(Request $request)
    {
        $request->validate([
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => 'required|unique:users,email',
            'password' => 'required|confirmed'
        ]);

        $user = new User;
        $user->firstname = $request->first_name;
        $user->lastname = $request->last_name;
        $user->email = $request->email;
        $user->password = bcrypt($request->password);
        $user->role = 'moderator';
        $user->save();

        return redirect()->route('admin.mods.index')->with('msg', 'Moderator created successfully');
    }

    function getVehicle($id = 0)
    {
        return view('owner.single_vehicle');
    }

    public function chatGroup($id = 0)
    {
        $title = "Group Chats";
        $refund_id = $id;
        $refunds = Refund::all();
        return view('admin.group_chats', compact('title', 'refund_id', 'refunds'));
    }

    public function getGroupChatUsers(Request $request)
    {
        $refund_id = $request->refund_id;

        // Fetching group chat users with their latest messages
        $chat_users = GroupChat::with('user')
            ->where('refund_id', $refund_id)
            ->whereIn('id', function ($query) use ($refund_id) {
                $query->select(DB::raw('MAX(id)'))
                    ->from('group_chats')
                    ->where('refund_id', $refund_id)
                    ->groupBy('user_id');
            })
            ->get();

        // Transforming the fetched data
        $chat_users_data = $this->transformGroupChatUsersData($chat_users);

        return response()->json([
            'group_chat_users' => $chat_users_data,
        ]);
    }

    private function transformGroupChatUsersData($chat_users)
    {
        $transformed_data = [];

        foreach ($chat_users as $chat_user) {
            $user_data = [
                'id' => $chat_user->user->id,
                'name' => $chat_user->user->getFullName(),
                'role' => $chat_user->user->role,
                'profile_pic' => $this->getUserProfilePic($chat_user->user_id),
            ];

            $transformed_data[] = $user_data;
        }

        return $transformed_data;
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

    private function getUserProfilePic($user_id)
    {
        $user = User::find($user_id);
        if ($user) {
            return $user->getProfilePic();
        }
        return null; // Or default profile picture URL
    }

    public function groupChatStore(Request $request)
    {
        $g_chat = new GroupChat();
        $g_chat->user_id = Auth::user()->id;
        $g_chat->refund_id = $request->refund_id;
        $g_chat->message = $request->message;
        $g_chat->status = 'sean';
        $g_chat->save();
        return response()->json([
            'success' => true,
        ]);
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
        $title = "Chats";
        return view('admin.chats', compact('chats', 'chat_id', 'title'));
    }

    function getDriver($id)
    {
        $driver = User::findOrFail($id);
        $reviews = $driver->getReviews(10);
        $title = "Driver Profile";
        return view('owner.driver', compact('driver', 'reviews', 'title'));
    }
    function getTransactions()
    {
        $user = auth()->user();
        $transactions = $user->transactions;
        $payouts = $user->payouts;
        $title = "Transactions";
        return view('owner.transactions', compact('user', 'transactions', 'payouts', 'title'));
    }

    /**/
    function verifyUserDocument(Request $request)
    {
        // return [$request->type];
        $redirect = false;
        if ($request->type == 'd_photos') {
            $type = ['d_front_photo', 'd_side_photo'];
        } else if ($request->type == 'o_photos') {
            $type = ['o_front_photo', 'o_side_photo'];
        } else if ($request->type == 'd_liscence') {
            $type = ['d_liscence_number', 'd_driver_liscence'];
        } else {
            $type = [$request->type];
        }

        $metas = UserMeta::where('user_id', $request->user_id)
            ->whereIn('key', $type)
            ->get();

        if ($request->user == 'driver') {

            $user_metas = [
                'd_bank_receipt',
                'd_driver_liscence',
                'd_liscence_number',
                'd_address_verification',
                'd_front_photo',
                'd_side_photo',
                'd_nin',
                'd_bvn',
                'd_ref1_fullname',
                'd_ref1_phone',
                'd_ref2_fullname',
                'd_ref2_phone',
            ];

            if ($request->d_ehailing_driver_photo) {
                $user_metas[] = 'd_ehailing_driver_photo';
            }
        } else if ($request->user == 'owner') {
            $user_metas = [
                'o_identity',
                'o_front_photo',
                'o_side_photo',
                'o_nin',
                'o_bvn',
            ];
        }



        if ($metas) {
            foreach ($metas as $meta) {
                $meta->status = $request->status;
                $meta->comment = $request->comment;
                $meta->save();
            }

            if ($request->user == 'driver') {

                $check_status = [
                    'd_bank_receipt',
                    'd_driver_liscence',
                    'd_liscence_number',
                    'd_address_verification',
                    'd_front_photo',
                    'd_side_photo',
                    'd_nin',
                    'd_bvn',
                    'd_ref1_fullname',
                    'd_ref1_phone',
                    'd_ref2_fullname',
                    'd_ref2_phone',
                ];

                if ($request->d_ehailing_driver_photo) {
                    $check_status[] = 'd_ehailing_driver_photo';
                }

                // Count the number of accepted or rejected items from the UserMeta table
                $reload_check = UserMeta::where('user_id', $request->user_id)
                    ->whereIn('key', $check_status)
                    ->whereIn('status', ['accepted', 'rejected'])->count();

                // Check if 'd_ehailing_driver_photo' exists in the request
                $ehailing_photo_exists = in_array('d_ehailing_driver_photo', $request->keys());

                // Check conditions for setting $redirect to true
                if (!$ehailing_photo_exists && $reload_check == 12) {
                    $redirect = true;
                } elseif ($ehailing_photo_exists && $reload_check >= 12) {
                    $redirect = true;
                }
            }

            if ($request->user == 'owner') {
                $reload_check_owner = UserMeta::where('user_id', $request->user_id)
                    ->whereIn('key', [
                        'o_identity',
                        'o_front_photo',
                        'o_side_photo',
                        'o_nin',
                        'o_bvn'
                    ])
                    ->whereIn('status', ['accepted', 'rejected'])
                    ->count();

                if ($reload_check_owner  == 5) {
                    $redirect = true;
                }
            }


            if ($request->status == 'accepted' && $request->type != 'd_bank_receipt' && $request->type != 'o_bank_receipt') {

                $verified = UserMeta::where('user_id', $request->user_id)
                    ->whereIn('key', $user_metas)
                    ->where('status', 'accepted')->count();


                if ($verified == count($user_metas)) {
                    $status_type = $request->user . "_status";
                    $user = User::where('id', $request->user_id)->first();
                    $user->$status_type = 'verified';
                    $user->save();

                    //Profile Transaction Approve
                    $p_verify = Transaction::where('user_id', $user->id)->first();
                    if ($p_verify) {
                        $p_verify->update(['status' => 'approved']);
                    }

                    if ($request->user == 'driver') {
                        $meta = UserMeta::where('user_id', $user->id)->where('key', config('meta.referral.user'))->first();
                        if ($meta) {
                            $meta->status = 'completed';
                            $meta->save();

                            $refer_meta = UserMeta::where('user_id', $meta->value)->where('key', config('meta.referral.point'))->first();
                            if (!$refer_meta) {
                                $refer_meta = new UserMeta;
                                $refer_meta->user_id = $meta->value;
                                $refer_meta->value = 0;
                            }
                            $refer_meta->value += config('meta.referral.driver_bonus');
                            $refer_meta->save();
                        }
                    }
                }
            } else if ($request->type == 'd_bank_receipt' || $request->type == 'o_bank_receipt') {
                $status_type = $request->user . '_payment_status';
                $user = User::where('id', $request->user_id)->first();
                $user->$status_type = $request->status == 'accepted' ? 'completed' : 'rejected';
                $user->save();
            } else if ($request->status == 'rejected') {

                $rejected = UserMeta::where('user_id', $request->user_id)
                    ->whereIn('key', $user_metas)
                    ->where('status', 'rejected')->count();

                if ($rejected > count($user_metas)) {
                    $status_type = $request->user . '_status';
                    $user = User::where('id', $request->user_id)->first();
                    $user->$status_type = 'pending';
                    $user->save();
                } else {
                    $status_type = $request->user . '_status';
                    $user = User::where('id', $request->user_id)->first();
                    $user->$status_type = 'pending';
                    $user->save();
                }
            }

            $user_data = User::where('id', $request->user_id)->first();

            $msg = "Profile document $request->status successfully";

            return response()->json([
                'msg' => $msg,
                'data' => $user_data,
                'redirect' => $redirect,
            ]);
        }

        return redirect()->back()->with('emsg', 'Invalid document');
    }

    public function docVerifyEmail(Request $request)
    {
        $user = User::where('id', $request->user_id)->first();

        if (!$user) {
            return response()->json(['error' => 'User not found'], 404);
        }

        $data = [
            'name' => $user->getFullName(),
            'email' => $user->email,
        ];

        try {
            if ($request->role == 'driver') {
                if ($user->driver_status == 'verified' && $user->driver_payment_status == 'completed') {
                    $mail = new AdminProfileApproveMail($data);
                    Notification::create([
                        'user_id' => $user->id,
                        'type' => 'user_verification',
                        'seen' => 0,
                        'parent_object_type' => User::class,
                        'parent_object_id' => $user->id,
                        'trigger_user_id' => auth()->id(),
                        'link' => null,
                        'body' => 'Admin Approved your document please review',
                    ]);
                } elseif ($user->driver_status == 'pending' || $user->driver_payment_status == 'rejected') {
                    $mail = new AdminProfileRejectMail($data);
                    Notification::create([
                        'user_id' => $user->id,
                        'type' => 'user_verification',
                        'seen' => 0,
                        'parent_object_type' => User::class,
                        'parent_object_id' => $user->id,
                        'trigger_user_id' => auth()->id(),
                        'link' => null,
                        'body' => 'Admin Reject your document please review',
                    ]);
                }
            } elseif ($request->role == 'owner') {
                if ($user->owner_status == 'verified') {
                    $mail = new AdminProfileApproveMail($data);
                    Notification::create([
                        'user_id' => $user->id,
                        'type' => 'user_verification',
                        'seen' => 0,
                        'parent_object_type' => User::class,
                        'parent_object_id' => $user->id,
                        'trigger_user_id' => auth()->id(),
                        'link' => null,
                        'body' => 'Admin Approved your document please review',
                    ]);
                } elseif ($user->owner_status == 'rejected') {
                    $mail = new AdminProfileRejectMail($data);
                    Notification::create([
                        'user_id' => $user->id,
                        'type' => 'user_verification',
                        'seen' => 0,
                        'parent_object_type' => User::class,
                        'parent_object_id' => $user->id,
                        'trigger_user_id' => auth()->id(),
                        'link' => null,
                        'body' => 'Admin Reject your document please review',
                    ]);
                }
            }

            if (isset($mail)) {
                Mail::to($data['email'])->send($mail);
                return response()->json(['msg' => 'Email sent successfully'], 200);
            }
        } catch (\Exception $e) {
            return response()->json(['emsg' => 'Failed to send email'], 500);
        }
    }


    function update_referral($type, $user_id)
    {
    }

    public function refundRequest()
    {
        $refunds = Refund::orderBy('id', 'desc')->get();
        return view('admin.refunds', compact('refunds'));
    }

    public function refundApprove(Request $request)
    {
        $ap_refund = Refund::where('order_id', $request->order_id)->first();

        if ($ap_refund) {
            // Update the image and description
            $imageName = '';
            if ($request->hasFile('bank_receipt')) {
                $imageName = time() . '.' . $request->bank_receipt->extension();
                $request->bank_receipt->move(public_path('refund'), $imageName);
                $imageName = 'refund/' . $imageName;
            }

            // Set the properties of $ap_refund
            $ap_refund->description = $request->description;
            $ap_refund->image = $imageName;
            $ap_refund->status = 'refunded';
            if ($ap_refund->update()) {

                // Status update refunded transaction
                $trans = Transaction::where('order_id', $request->order_id)->first();

                if ($trans) {
                    // Calculate refunded amounts by subtracting refunded amount from original amounts
                    $a_refunded_amount = $trans->admin_amount;
                    $o_refunded_amount = $trans->owner_amount;

                    // Update transaction status to "refunded" and adjust amounts accordingly
                    $trans->update([
                        'status' => 'refunded',
                        'admin_amount' => $trans->admin_amount - $a_refunded_amount,
                        'owner_amount' => $trans->owner_amount - $o_refunded_amount,
                    ]);
                }



                $data = [
                    'user' => $ap_refund->user,
                    'owner' => $ap_refund->owner,
                    'status' => 'refunded',
                ];

                //Notifcation for owner
                $noti = Notification::create([
                    'user_id' => $data['owner']->id,
                    'type' => 'order',
                    'seen' => 0,
                    'parent_object_type' => Refund::class,
                    'parent_object_id' => $ap_refund->id,
                    'trigger_user_id' => auth()->id(),
                    'link' => null,
                    'body' => 'Admin has approve refund request.',
                ]);
                //Send Mail To Owner
                Mail::to($data['owner']->email)->send(new RefundStatusMail($data));



                //Notifcation for Driver
                $noti = Notification::create([
                    'user_id' => $data['user']->id,
                    'type' => 'order',
                    'seen' => 0,
                    'parent_object_type' => Refund::class,
                    'parent_object_id' => $ap_refund->id,
                    'trigger_user_id' => auth()->id(),
                    'link' => null,
                    'body' => 'Admin has approve refund request.',
                ]);

                //Send Mail To Driver
                Mail::to($data['user']->email)->send(new RefundStatusMail($data));
            }
        }

        // Redirect back with a message
        return redirect()->back()->with('msg', 'Refund successfully');
    }

    public function refundReject(Request $request)
    {
        $r_approve = Refund::where('order_id', $request->order_id)->first();
        if ($r_approve) {
            $r_approve->update(['status' => 'reject']);

            $data = [
                'user' => $r_approve->user,
                'owner' => $r_approve->owner,
                'status' => 'reject',
            ];

            //Notifcation for owner
            $noti = Notification::create([
                'user_id' => $data['owner']->id,
                'type' => 'order',
                'seen' => 0,
                'parent_object_type' => Refund::class,
                'parent_object_id' => $r_approve->id,
                'trigger_user_id' => auth()->id(),
                'link' => null,
                'body' => 'Admin has reject refund request.',
            ]);
            //Send Mail To Owner
            Mail::to($data['owner']->email)->send(new RefundStatusMail($data));



            //Notifcation for Driver
            $noti = Notification::create([
                'user_id' => $data['user']->id,
                'type' => 'order',
                'seen' => 0,
                'parent_object_type' => Refund::class,
                'parent_object_id' => $r_approve->id,
                'trigger_user_id' => auth()->id(),
                'link' => null,
                'body' => 'Admin has reject refund request.',
            ]);

            //Send Mail To Driver
            Mail::to($data['user']->email)->send(new RefundStatusMail($data));

            return response()->json([
                'msg' => 'Refunded Rejected!',
            ]);
        } else {
            return response()->json([
                'emsg' => 'Refunded failed!',
            ]);
        }
    }

    public function changeStatus(Request $request)
    {
        $change = User::where('id', $request->user_id)->first();
        if ($change) {
            $change->update(['suspend_status' => $request->suspend_status]);

            $data = [
                'user' => $change,
                'status' => $request->suspend_status,
            ];

            if ($request->suspend_status == 'no') {
                // Bell Notification
                Notification::create([
                    'user_id' => $data['user']->id,
                    'type' => 'user_verification',
                    'seen' => 0,
                    'parent_object_type' => User::class,
                    'parent_object_id' => auth()->id(),
                    'trigger_user_id' => auth()->id(),
                    'link' => null,
                    'body' => 'Admin ' . ($data['status'] == 'yes' ? 'Suspend' : 'Active') . ' your account.',
                ]);
            }

            //Email Notification
            Mail::to($data['user']->email)->send(new UserSuspendActiveMail($data));

            $status_msg = $request->suspend_status == 'yes' ? 'suspended' : 'active';
            if ($request->suspend_status == 'yes') {
                $change->listings()->where('status', '!=', 'pending')->where('status', '!=', 'draft')->update(['status' => 'suspend']);
            } else {
                $change->listings()->where('status', '!=', 'pending')->where('status', '!=', 'draft')->update(['status' => 'approved']);
            }
            return back()->with('msg', 'User status ' . $status_msg);
        } else {
            // handle the case when the user is not found
            return back()->with('emsg', 'User not found');
        }
    }

    public function suspendListing(Request $request)
    {
        $listing_suspend = Listing::where('id', $request->listing_id)->first();
        if ($listing_suspend) {
            $listing_suspend->update(['status' => $request->status]);
            $status_msg = $request->status == 'suspend' ? 'suspended' : 'active';

            $data = [
                'owner' => $listing_suspend->user,
                'listing' => $listing_suspend,
                'status' => $listing_suspend->status,
            ];

            // Bell Notification
            Notification::create([
                'user_id' => $data['owner']->id,
                'type' => 'user_verification',
                'seen' => 0,
                'parent_object_type' => Listing::class,
                'parent_object_id' => auth()->id(),
                'trigger_user_id' => auth()->id(),
                'link' => null,
                'body' => 'Your List ' . $data['listing']->getFullName() . ' is ' . ($data['status'] == 'approved' ? 'Active' : 'Suspend') . ' by Admin.',
            ]);

            //Email Notification
            Mail::to($data['owner']->email)->send(new ListStatusMail($data));

            return back()->with('msg', 'Listing status ' . $status_msg);
        } else {
            // handle the case when the user is not found
            return back()->with('emsg', 'Listing not found');
        }
    }

    public function chatSee(Request $request)
    {
        $me = auth()->user();
        // Assuming $chat_id is the ID of the user whose chat you want to see
        $chat_id = $request->id;

        $chat_see = Chat::whereIn('id', function ($query) use ($request) {
            $query->select(DB::raw('MAX(id)'))
                ->from('chats')
                ->where('receiver_id', $request->id)
                ->orWhere('sender_id', $request->id)
                ->groupBy(
                    DB::raw('CASE WHEN sender_id > receiver_id THEN sender_id ELSE receiver_id END'),
                    DB::raw('CASE WHEN sender_id > receiver_id THEN receiver_id ELSE sender_id END')
                );
        })
            ->get();

        $title = "Chat See";

        return view('admin.see_chats', compact('chat_see', 'chat_id', 'title'));
    }

    public function getChatSee(Request $request)
    {
        $senderId = $request->input('sender_id');
        $receiverId = $request->input('receiver_id');

        $chat_see = Chat::where(function ($query) use ($senderId, $receiverId) {
            $query->where('sender_id', $senderId)
                ->where('receiver_id', $receiverId);
        })
            ->orWhere(function ($query) use ($senderId, $receiverId) {
                $query->where('sender_id', $receiverId)
                    ->where('receiver_id', $senderId);
            })
            ->get();

        $see = chats_see($chat_see, $receiverId);

        return response()->json([
            'see_chat' => $see,
        ]);
    }

    public function editUser(Request $request)
    {
        $user_edit = User::where('id', $request->id)->first();

        if ($user_edit) {

            $d_driver_liscence = $user_edit->getMetaValue('d_driver_liscence');
            $d_address_verification = $user_edit->getMetaValue('d_address_verification');
            $d_front_photo = $user_edit->getMetaValue('d_front_photo');
            $d_side_photo = $user_edit->getMetaValue('d_side_photo');

            $d_liscence_number = $user_edit->getMetaValue('d_liscence_number');
            $d_nin = $user_edit->getMetaValue('d_nin');
            $d_bvn = $user_edit->getMetaValue('d_bvn');
            $d_ref1_fullname = $user_edit->getMetaValue('d_ref1_fullname');
            $d_ref1_phone = $user_edit->getMetaValue('d_ref1_phone');
            $d_ref2_fullname = $user_edit->getMetaValue('d_ref2_fullname');
            $d_ref2_phone = $user_edit->getMetaValue('d_ref2_phone');


            $o_identity = $user_edit->getMetaValue('o_identity');
            $o_front_photo = $user_edit->getMetaValue('o_front_photo');
            $o_side_photo = $user_edit->getMetaValue('o_side_photo');
            $o_nin = $user_edit->getMetaValue('o_nin');
            $o_bvn = $user_edit->getMetaValue('o_bvn');


            $data = [
                'd_driver_liscence' => $d_driver_liscence,
                'd_address_verification' => $d_address_verification,
                'd_front_photo' => $d_front_photo,
                'd_side_photo' => $d_side_photo,
                'd_liscence_number' => $d_liscence_number,
                'd_nin' => $d_nin,
                'd_bvn' => $d_bvn,
                'd_ref1_fullname' => $d_ref1_fullname,
                'd_ref1_phone' => $d_ref1_phone,
                'd_ref2_fullname' => $d_ref2_fullname,
                'd_ref2_phone' => $d_ref2_phone,

                'o_identity' => $o_identity,
                'o_front_photo' => $o_front_photo,
                'o_side_photo' => $o_side_photo,
                'o_nin' => $o_nin,
                'o_bvn' => $o_bvn,
            ];
        }
        return view('admin.edit_user', compact('user_edit', 'data'));
    }

    public function updateUser(Request $request)
    {

        try {
            DB::beginTransaction();

            $user_update = User::findOrFail($request->id);
            if ($user_update) {
                $user_update->firstname = $request->firstname;
                $user_update->lastname = $request->lastname;
                $user_update->email = $request->email;
                $user_update->phone = $request->phone;
                $user_update->save();

                $o_files = [
                    'o_identity',
                    'o_front_photo',
                    'o_side_photo',
                ];

                $o_data = [
                    'o_bvn',
                    'o_nin',
                ];

                $d_data = [
                    'd_liscence_number',
                    'd_nin',
                    'd_bvn',
                    'd_ref1_fullname',
                    'd_ref1_phone',
                    'd_ref2_fullname',
                    'd_ref2_phone',
                ];

                $d_files = [
                    'd_driver_liscence',
                    'd_address_verification',
                    'd_front_photo',
                    'd_side_photo',
                ];

                $d_media = [];
                $o_media = [];

                $o_meta = [];
                $d_meta = [];

                foreach ($o_data as $o) {
                    if ($request->input($o)) {
                        $o_meta[$o] = $request->input($o);
                    }
                }

                foreach ($d_data as $d) {
                    if ($request->input($d)) {
                        $d_meta[$d] = $request->input($d);
                    }
                }

                if ($o_meta) {
                    $user_update->updateProfileMeta($o_meta);
                }

                if ($d_meta) {
                    $user_update->updateProfileMeta($d_meta);
                }


                foreach ($o_files as $o_f) {
                    if ($request->file($o_f)) {
                        $o_media[$o_f] = $request->file($o_f);

                        // Get file size in bytes
                        $fileSizeBytes = filesize($o_media[$o_f]->getPathname());
                        // Convert bytes to kilobytes
                        $fileSizeKB = $fileSizeBytes / 1024;

                        // Check if file size exceeds 2 MB
                        if ($fileSizeKB > 2048) {
                            return back()->with('emsg', 'File size exceeds 2 MB.');
                        }
                    }
                }

                if ($o_media) {
                    $user_update->updateProfielMedia($o_media);
                }

                foreach ($d_files as $f) {
                    if ($request->file($f)) {
                        $d_media[$f] = $request->file($f);

                        // Get file size in bytes
                        $fileSizeBytes = filesize($d_media[$f]->getPathname());
                        // Convert bytes to kilobytes
                        $fileSizeKB = $fileSizeBytes / 1024;

                        // Check if file size exceeds 2 MB
                        if ($fileSizeKB > 2048) {
                            return back()->with('emsg', 'File size exceeds 2 MB.');
                        }
                    }
                }

                if ($d_media) {
                    $user_update->updateProfielMedia($d_media);
                }
            }

            DB::commit();

            return back()->with('msg', 'User updated successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('emsg', 'User update failed: ' . $e->getMessage());
        }
    }

    public function Banks(Request $request)
    {
        $banks = Bank::all();
        return view('admin.banks', compact('banks'));
    }

    public function storeBanks(Request $request)
    {
        $banks = new Bank();
        $banks->name = $request->name;
        $banks->save();
        return back()->with('msg', 'Bank save successfully');
    }

    public function updateBanks(Request $request)
    {
        $update_bank = Bank::find($request->id);
        if ($update_bank) {
            $update_bank->name = $request->name;
            $update_bank->update();
            return back()->with('msg', 'Bank updated successfully');
        }
    }

    public function deleteBanks(Request $request)
    {
        $bank = Bank::find($request->id);

        if ($bank) {
            $bank->delete();
            return response()->json(['success' => true]);
        } else {
            return response()->json(['success' => false]);
        }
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
            return view('admin.owner-profile', compact('owner', 'owner_review', 'listing'));
        } else {
            return back()->with('emsg', "You can't view the administrator profile.");
        }
    }

    function driverProfile($id)
    {
        $title = "Driver Profile";
        $driver = User::find($id);
        $reviews = $driver->getReviews(10);
        $owner = Review::where('driver_id', $id)->first();
        $driver_review = Review::where('driver_id', $id)->get();
        return view('admin.driver-profile', compact('driver', 'reviews', 'title', 'driver_review'));
    }

    function getReferals(Request $request)
    {
        $qry = UserMeta::query()
            ->where('key', config('meta.referral.user'))
            ->where('status', 'completed');

        // Apply search filter
        if ($request->isMethod('post')) {

            if ($request->email) {
                $qry->whereHas('user', function ($query) use ($request) {
                    $query->where('email', $request->email);
                });
            }

            if ($request->ref_email) {
                $qry->whereHas('referal', function ($query) use ($request) {
                    $query->where('email', $request->ref_email);
                });
            }
        }

        $ref_users = $qry->get();
        $title = "Referrals";
        return view('admin.referals', compact('title', 'ref_users'));
    }
}
