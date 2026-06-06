<?php

namespace App\Models;

use App\Http\Controllers\AttachmentController;
use App\Models\Chat;
use App\Models\Listing;
use App\Models\Order;
use App\Models\Payout;
use App\Models\Review;
use App\Models\Transaction;
use App\Models\UserMeta;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Http\Request;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'state_id',
        'country_id',
        'firstname',
        'lastname',
        'username',
        'email',
        'password',
        'last_online',
        'type',
        'balance',
        'status',
        'role',
        'listing_fee',
        'tracker_fee',
        'profile_fee',
        'commission',
        'owner_status',
        'driver_status',
        'owner_payment_status',
        'driver_payment_status',
        'suspend_status',
        'phone',
    ];

    /*
    a_ => admin profile
    o_ => owner profile
    d_ => driver profile
     */
    protected $metas = [

        'd_address',
        'd_language',

        //  home_address_verification      (file)
        // - driver liscence                   (file)
        // - liscence number
        // - front_photo                       (file => image)
        // - side_photo                        (file => image)
        // - nin
        // - bvc
        // ehailing_driver
        // ehailing_driver_photo
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];
    /************ Relationships ************/
    public function metas()
    {
        return $this->hasMany(UserMeta::class);
    }

    public function attachment()
    {
        return $this->belongsTo(Attachment::class, 'user_id');
    }

    public function bankdetail()
    {
        return $this->hasOne(BankDetail::class, 'user_id', 'id');
    }

    public function refunds()
    {
        return $this->hasMany(Refund::class);
    }

    public function profile_pic()
    {
        return $this->morphOne(Attachment::class, 'attachment')->where('key', 'profile_pic');
    }
    public function orders()
    {
        return $this->hasMany(Order::class);
    }
    public function active_orders()
    {
        return $this->hasMany(Order::class)->where('status', 'approved')->where('payment_status', 'completed')->where('handover','!=', 'checkedin')->orWhere('handover', 'checkedout');
    }
    public function completed_orders()
    {
        return $this->hasMany(Order::class)->where('status', 'approved')->where('handover', 'checkedin');
    }

    public function cancel_orders()
    {
        return $this->hasMany(Order::class)->where('status', 'cancel');
    }

    public function approved_orders()
    {
        return $this->hasMany(Order::class)->where('status', 'approved')->where('payment_status', 'pending');
    }
    public function listings()
    {
        return $this->hasMany(Listing::class);
    }
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
    public function payouts()
    {
        return $this->hasMany(Payout::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function messages()
    {
        return $this->hasMany(Chat::class, 'receiver_id')->where('status', '!=', 'seen');
    }

    public function getUnseenMessages()
    {
        return $this->messages()->where('status', '!=', 'seen')->count();
    }

    public function getMessages()
    {
        return $this->messages()->orderBy('created_at', 'desc')->get();
    }

    public function triggered_notifications()
    {
        return $this->hasMany(Notification::class, 'trigger_user_id');
    }

    /* chats */
    public function sentMessages()
    {
        return $this->hasMany(Chat::class, 'sender_id');
    }
    public function receivedMessages()
    {
        return $this->hasMany(Chat::class, 'receiver_id');
    }


    public function sender()
    {
        return $this->belongsTo(Chat::class, 'sender_id');
    }
    public function posted_reviews()
    {
        return $this->hasMany(Review::class);
    }
    /************ Utility Functions ************/
    public function getFullName()
    {
        return $this->firstname . ' ' . $this->lastname;
    }

    public function getFee($type = null)
    {
        $role = User::where('role', 'admin')->first();
        if ($role) {
            switch ($type) {
                case 'listing':
                    return number_format($role->listing_fee ?? 0);
                case 'tracker':
                    return number_format($role->tracker_fee ?? 0);
                case 'profile_fee':
                    return number_format($role->profile_fee ?? 0);
                default:
                    return null;
            }
        } else {
            return null;
        }
    }

    public function getTotalPrice()
    {
        $role = User::where('role', 'admin')->first();
        $formattedTotalPrice = 0;

        if ($role) {
            $totalPrice = $role->listing_fee + $role->tracker_fee;

            // Assuming tm_curr() returns a currency symbol or string
            $currency = tm_curr();

            // Format the total price with the currency symbol
            $formattedTotalPrice = $currency . number_format($totalPrice, 2);
        }

        return $formattedTotalPrice;
    }



    public function getProfilePic()
    {
        $pp = $this->profile_pic;
        return $pp ? url($pp->file) : asset('img/dp.png');
    }


    public function getBalance()
    {
        return tm_curr() . $this->balance;
    }
    public function getRecipientCode()
    {
        $url = "https://api.paystack.co/transferrecipient";
        $bank_code = $this->getMetaValue('o_lbr_bank');
        $bank = tm_get_bank($bank_code);
        $account_name = $this->getMetaValue('o_lbr_account_name');
        $account_number = $this->getMetaValue('o_lbr_account_number');

        if (!$bank_code || !$bank || !$account_number || !$account_name) {
            // we're doing: json_decode(json_encode($data)) to get a class (instead of array)
            return json_decode(json_encode([
                'status' => false,
                'message' => 'You must add your account details first.',
            ]));
        }
        $fields = [
            "type" => $bank->type,
            "name" => $account_name,
            "account_number" => $account_number,
            "bank_code" => $bank->code,
            "currency" => "NGN",
        ];

        $fields_string = http_build_query($fields);

        $ch = curl_init();

        $tm_paystack_sk = tm_paystack_sk();
        //set the url, number of POST vars, POST data
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $fields_string);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            "Authorization: Bearer {$tm_paystack_sk}",
            "Cache-Control: no-cache",
        ));

        //So that curl_exec returns the contents of the cURL; rather than echoing it
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        //execute post
        $result = json_decode(curl_exec($ch));
        $sample_result = [
            "status" => true,
            "message" => "Transfer recipient created successfully",
            "data" => [
                "active" => true,
                "createdAt" => "2023-10-24T05:20:56.791Z",
                "currency" => "NGN",
                "domain" => "test",
                "id" => 63257337,
                "integration" => 765618,
                "name" => "JOhn Doe",
                "recipient_code" => "RCP_tf8abcj4dhsr6cq",
                "type" => "nuban",
                "updatedAt" => "2023-10-24T05:20:56.791Z",
                "is_deleted" => false,
                "isDeleted" => false,
                "details" => [
                    "authorization_code" => null,
                    "account_number" => "0000000000",
                    "account_name" => "Test",
                    "bank_code" => "057",
                    "bank_name" => "Zenith Bank",
                ],
            ],
        ];
        return $result;
    }
    public function getLatestTextReceived($id)
    {
        $user1 = auth()->user();
        $user2ID = $id;
        return Chat::where(function ($query) use ($user1, $user2ID) {
            $query->where('sender_id', $user2ID)
                ->where('receiver_id', $user1->id);
        })
            ->latest()->first();
    }
    public function getLatestText($id)
    {
        $user1 = auth()->user();
        $user2ID = $id;
        return Chat::where(function ($query) use ($user1, $user2ID) {
            $query->where('sender_id', $user2ID)
                ->where('receiver_id', $user1->id);
        })
            ->orWhere(function ($query) use ($user1, $user2ID) {
                $query->where('sender_id', $user1->id)
                    ->where('receiver_id', $user2ID);
            })

            ->latest()->first();
    }
    public function getAllUnreadTexts($user2ID)
    {
        $me = auth()->user();
        return Chat::where(function ($query) use ($me, $user2ID) {
            $query->where('sender_id', $user2ID)
                ->where('receiver_id', $me->id)
                ->where('status', '!=', 'seen');
        })
            ->latest()->get();
    }
    public function update_online()
    {
        $this->update(['last_online' => time()]);
    }
    public function check_online()
    {
        return $this->last_online > (time() - 10);
    }
    public function get_last_online()
    {
        $lo = $this->last_online;
        if ($lo > (time() - 10)) {
            return 'online';
        } elseif (!$lo) {
            return Carbon::parse($this->created_at)->diffForHumans(Carbon::now(), ['syntax' => CarbonInterface::DIFF_RELATIVE_TO_NOW]);
        }
        return Carbon::createFromTimestamp($lo)->diffForHumans(Carbon::now(), ['syntax' => CarbonInterface::DIFF_RELATIVE_TO_NOW]);
    }
    public function getNotifications()
    {
        $notis = [];
        $chats = $this->notifications()->where('type', 'chat')->get();
        $routeName = Route::currentRouteName();

        $dash = 'driver';
        if (Str::contains($routeName, 'owner.')) {
            $dash = 'owner';
        } elseif (Str::contains($routeName, 'admin.')) {
            $dash = 'admin';
        }
        $orders = $this->notifications()->whereIn('type', ['order', 'user_verification', 'profile_verification', 'user_doc_reject'])->latest()->get();
        foreach ($orders as $each) {
            $fuser = $each->trigger_user;

            // Check if $fuser exists before accessing its properties or methods
            if ($fuser) {
                array_push($notis, [
                    'dp' => $fuser->getProfilePic(),
                    'body' => $each->body,
                    'time' => Carbon::parse($each->created_at)->diffForHumans(Carbon::now(), ['syntax' => CarbonInterface::DIFF_RELATIVE_TO_NOW]),
                    'link' => $each->link,
                ]);
            }
        }

        if ($chats->count()) {
            $fuser = $chats[0]->trigger_user;
            $count = count($chats);
            $latest = $chats[$count - 1];
            if ($fuser) {
                if ($count == 1) {
                    $notis[] = [
                        'dp' => $fuser->getProfilePic(),
                        'body' => $fuser->getFullName() . " sent you a text.",
                        'time' => Carbon::parse($latest->created_at)->diffForHumans(Carbon::now(), ['syntax' => CarbonInterface::DIFF_RELATIVE_TO_NOW]),
                        'link' => route("$dash.chats", $fuser->id),
                    ];
                } else {
                    $count--;
                    $profilePic = $fuser->getProfilePic();
                    $dp = $profilePic ?? asset('img/dp.png');
                    $notis[] = [
                        'dp' => $dp,
                        'body' => $fuser->getFullName() . " and $count others sent you texts.",
                        'time' => Carbon::parse($latest->created_at)->diffForHumans(Carbon::now(), ['syntax' => CarbonInterface::DIFF_RELATIVE_TO_NOW]),
                        'link' => route("$dash.chats", $fuser->id),
                    ];
                }
            }
        }
        return $notis;
    }
    public function getUnseenNotifications()
    {
        return $this->notifications()->where('seen', false)->count();
    }
    public function getRentedCarsCount()
    {
        return $this->orders()
            ->where('type', 'booking')
            ->where(function ($query) {
                $query->where('status', 'approved')
                    ->orWhere('status', 'completed');
            })->count();
    }
    public function getMeta($key, $multiple = false)
    {
        $q = $this->metas()->where('key', $key);
        return $multiple ? $q->get() : $q->first();
    }

    public function getMetaValue($key)
    {
        $m = $this->metas()->where('key', $key)->first();
        if (!$m) {
            return '';
        }

        if ($m->type == 'file') {
            $attachment = Attachment::find($m->value);
            if ($attachment) {
                return asset($attachment->file);
            } else {
                // Handle the case when Attachment is not found
                return ''; // or any other suitable value or behavior
            }
        } else {
            return $m->value;
        }
    }

    // public function getMetaValue($key)
    // {
    //     $m = $this->metas()->where('key', $key)->first();
    //     if (!$m) {
    //         return '';
    //     }
    //     return $m->type == 'file' ? asset(Attachment::find($m->value)->file) : $m->value;
    // }

    public function updateMeta($data, $prefix = '')
    {
        foreach ($data as $key => $value) {
            $this->metas()->updateOrCreate(
                ['key' => $prefix . $key],
                [
                    'value' => $value,
                    'status' => 'pending'
                ]
            );
        }
    }

    public function updateProfileMeta($data)
    {
        foreach ($data as $key => $value) {
            $this->metas()->updateOrCreate(
                ['key' => $key],
                [
                    'value' => $value,
                    'status' => 'pending'
                ]
            );
        }
    }

    public function updateMedia($data, $prefix, $overwrite = true)
    {
        $ac = new AttachmentController;
        foreach ($data as $key => $value) {
            if ($overwrite) {
                // deleting old meta
                $old = $this->getMeta($key);
                if ($old) {
                    $old->deleteSelfHard();
                }
            }
            // updating new meta
            $att = $ac->attach($this, $value);
            $id = $att->id;
            $this->metas()->updateOrCreate(
                ['key' => $prefix . $key],
                [
                    'value' => $id,
                    'type' => 'file',
                    'status' => 'pending'
                ],
            );
        }
    }

    public function updateMediaStatusToPending()
    {
        foreach ($this->metas()->whereIn('key', ['d_driver_liscence', 'd_address_verification', 'd_front_photo', 'd_side_photo', 'd_ehailing_driver_photo', 'd_bank_receipt'])->get() as $meta) {
            $meta->status = 'pending';
            $meta->save();
        }
    }

    public function updateProfielMedia($data, $overwrite = true)
    {
        $ac = new AttachmentController;
        foreach ($data as $key => $value) {
            if ($overwrite) {
                // deleting old meta
                $old = $this->getMeta($key);
                if ($old) {
                    // $old->deleteSelfHard();
                    $old->delete();
                }
            }
            // updating new meta
            $att = $ac->attach($this, $value);
            $id = $att->id;
            $this->metas()->updateOrCreate(
                ['key' => $key],
                [
                    'value' => $id,
                    'type' => 'file',
                    'status' => 'pending'
                ],
            );
        }
    }

    public function deleteMeta($keys)
    {
        if (gettype($keys) == 'string') {
            $keys = [$keys];
        }
        $this->metas()->where('type', '!=', 'file')->whereIn('key', $keys)->delete();

        $media = $this->metas()->where('type', 'file')->whereIn('key', $keys)->get();
        foreach ($media as $m) {
            $m->deleteSelfHard();
        }
    }
    public function getReviews($paginate = 0)
    {
        // Use eager loading to retrieve reviews for all user's orders
        if ($paginate) {
            return Review::whereHasMorph('reviewable', [Order::class], function ($query, $related) {
                $query->where('user_id', $this->id);
            })->paginate($paginate);
        }
        return Review::whereHasMorph('reviewable', [Order::class], function ($query, $related) {
            $query->where('user_id', $this->id);
        })->get();
    }

    public function getAverageRating()
    {
        $reviews = $this->getReviews();
        if ($reviews->isEmpty()) {
            return 0;
        }
        $totalRatings = $reviews->sum('rating');
        $averageRating = $totalRatings / $reviews->count();

        $roundedRating = round($averageRating * 2) / 2;

        return $roundedRating;
    }
    public function getRatingHTML($return = false)
    {
        $averageRating = $this->getAverageRating();
        $fullStars = floor($averageRating);
        $halfStars = fmod($averageRating, 1) >= 0.5;
        $emptyStars = 5 - ($fullStars + $halfStars);

        $full_star = '<svg width="15" height="14" viewBox="0 0 15 14" fill="none" xmlns="http://www.w3.org/2000/svg"> <path d="M7.36842 11.2516L11.9221 14L10.7137 8.82L14.7368 5.33474L9.43895 4.88526L7.36842 0L5.29789 4.88526L0 5.33474L4.02316 8.82L2.81474 14L7.36842 11.2516Z" fill="#FFD748"/> </svg>';
        $half_star = '<svg width="15" height="14" viewBox="0 0 15 14" fill="none" xmlns="http://www.w3.org/2000/svg">  <path style="fill:#e3e3e3;stroke:none;stroke-width:1px;stroke-linecap:butt;stroke-linejoin:miter;stroke-opacity:1;fill-opacity:1" d="M 7.36842,0 9.43895,4.88526 14.7368,5.33474 10.7137,8.82 11.9221,14 7.36842,11.2516 Z" id="path3417" /> <path style="fill:#ffd748;fill-opacity:1;stroke:none;stroke-width:1px;stroke-linecap:butt;stroke-linejoin:miter;stroke-opacity:1" d="M 7.36842,0 5.29789,4.88526 4e-5,5.33474 4.02314,8.82 2.81474,14 7.36842,11.2516 Z" id="path3678" /></svg>';
        $empty_star = '<svg width="15" height="14" viewBox="0 0 15 14" fill="none" xmlns="http://www.w3.org/2000/svg"> <path d="M7.36842 11.2516L11.9221 14L10.7137 8.82L14.7368 5.33474L9.43895 4.88526L7.36842 0L5.29789 4.88526L0 5.33474L4.02316 8.82L2.81474 14L7.36842 11.2516Z" fill="#E3E3E3"/> </svg>';

        $html = '<div class="flex align-center justify-center">';

        $html .= str_repeat($full_star, $fullStars);
        $html .= str_repeat($half_star, $halfStars);
        $html .= str_repeat($empty_star, $emptyStars);

        $html .= '</div>';

        if ($return) {
            return $html;
        }
        echo $html;
    }
}
