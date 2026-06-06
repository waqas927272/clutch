<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Listing extends Model
{
    use HasFactory, SoftDeletes;
    protected $casts = [
        'features' => 'json'
    ];
    
    protected $fillable = [
        "user_id",
        "address",
        "car_brand",
        "car_model",
        "car_year",
        "car_color",
        "car_odometer",
        "car_plate_number",
        "car_description",
        "protection_plan",
        "features",
        "daily_price",
        "weekly_discount",
        "monthly_discount",
        "vin",
        "fuel",
        "mileage",       // (integer => miles/litre)
        "allowed_mileage",       // (integer => miles/day)
        // "_registration_file_", => Attachment
        "registration_expiry",
        // "_owner_id_file_", => Attachment
        "owner_id_expiry",
        "nin_number",
        "transmission",
        // "_owner_address_file_", => Attachment
        "tracker",
        "status",
        'city',
        "secret_token",
    ];
    /*
    user_id => bigInteger
    address => text
    car_brand => text
    car_model => text
    car_year => string
    car_color => string
    car_description => text
    features => json
    daily_price => integer
    weekly_discount => integer
    monthly_discount => integer
    vin => text
    fuel => text
    mileage => integer
    allowed_mileage => integer
    registration_expiry => date
    owner_id_expiry => date
    tracker => boolean

    */

    /************ Relationships ************/
    public function user()
    {
        return $this->belongsTo(User::class)->withDefault();
    }

    public function doc_approve()
    {
        return $this->hasOne(ApprovalDocument::class, 'listing_id');
    }

    public function insurance()
    {
        return $this->hasOne(Insurance::class, 'listing_id')->withDefault();
    }

    public function registration_file()
    {
        return $this->morphOne(Attachment::class, 'attachment')->where('key', 'registration')->where('type', '!=', 'image');
    }

    public function owner_id_file()
    {
        return $this->morphOne(Attachment::class, 'attachment')->where('key', 'owner_id')->where('type', '!=', 'image');
    }

    public function owner_address_file()
    {
        return $this->morphOne(Attachment::class, 'attachment')->where('key', 'owner_address')->where('type', '!=', 'image');
    }

    public function owner_address_prof_file()
    {
        return $this->morphOne(Attachment::class, 'attachment')->where('key', 'owner_address_prof')->where('type', '!=', 'image');
    }

    public function transaction_receipt_file()
    {
        return $this->morphOne(Attachment::class, 'attachment')->where('key', 'transaction_receipt')->where('type', '!=', 'image');
    }

    public function notifications()
    {
        return $this->morphMany(Notification::class, 'parent_object');
    }
    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function images()
    {
        return $this->morphMany(Attachment::class, 'attachment')->where('key', 'gallery')->where('type', '!=', 'image');
    }

    public function scopeToday($query)
    {
        return $query->whereDate('created_at', now()->format('Y-m-d'));
    }

    /************ Utility Functions ************/
    // public function getPrice()
    // {
    //     return tm_curr() . number_format($this->daily_price);
    // }

    public function getPrice()
    {
        if (isset($this->daily_price)) {
            $dailyPrice = $this->daily_price;

            if (is_numeric(tm_curr() . $dailyPrice)) {
                return (float) $dailyPrice;
            } else {
                return null;
            }
        } else {
            return 0.0;
        }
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
        if ($role) {
            $totalPrice = $role->listing_fee;

            $totalPrice += $role->tracker_fee;

            // Assuming tm_curr() returns a currency symbol or string
            $currency = tm_curr();

            // Format the total price with the currency symbol
            $formattedTotalPrice = $currency . number_format($totalPrice, 2);
        }


        return $formattedTotalPrice;
    }

    public function getFullName()
    {
        return $this->car_brand . ' ' . $this->car_model;
    }

    public function getSlug()
    {
        $slug = strtolower($this->getFullName());

        return str_replace(' ', '-', $slug);
    }

    public function getImage()
    {
        $images = $this->images->all();
        if ($images) {
            return asset($images[0]->file);
        }
        return asset('img/car2.png');
    }

    public function getBankReceipt()
    {
        $bank_receipt = $this->transaction_receipt_file;

        if ($bank_receipt) {
            return asset($bank_receipt->file);
        }

        return asset('img/car2.png');
    }

    public function getRegistrationFile()
    {
        $attachment = $this->registration_file;

        if ($attachment) {
            return asset($attachment->file);
        }

        return asset('img/car2.png');
    }

    public function getOwnerFile()
    {
        $o_attachment = $this->owner_id_file;

        if ($o_attachment) {
            return asset($o_attachment->file);
        }

        return asset('img/car2.png');
    }

    public function getOwnerAddress()
    {
        $o_address = $this->owner_address_file;

        if ($o_address) {
            return asset($o_address->file);
        }

        return asset('img/car2.png');
    }

    public function getOwnerAddressProf()
    {
        $o_address_prof = $this->owner_address_prof_file;

        if ($o_address_prof) {
            return asset($o_address_prof->file);
        }

        return asset('img/car2.png');
    }

    public function getMultiImage()
    {
        $images = $this->images;
        if ($images->isNotEmpty()) {
            $imagePaths = $images->pluck('file')->map(function ($file) {
                return asset($file);
            });
            return $imagePaths->toArray();
        }

        return [asset('img/car2.png')];
    }


    public function getProfilePic()
    {
        return $this->getImage();
    }
    public function getStartDate()
    {
        return Carbon::parse($this->start_date)->format('M d, Y');
    }
    public function getFeaturesText()
    {
        return implode(', ', $this->features ?: []);
    }
    // public function getTotalPrice()
    // {
    //     return tm_curr() . ($this->tracker ?  tm_get_listing_fee(0) + tm_get_tracker_fee(0) : tm_get_listing_fee(0));
    // }


    public function getReviews()
    {
        return Review::where('reviewable_type', Listing::class)->where('reviewable_id', $this->id)->with('user')->latest()->get();
    }

    public function getStatusText()
    {
        if ($this->status == 'approved') {
            return 'Approved';
        } elseif ($this->status == 'snoozed') {
            return 'Snoozed';
        } elseif ($this->status == 'rented') {
            return 'Rented';
        } elseif ($this->status == 'suspend') {
            return 'Suspend';
        } else {
            return 'Pending';
        }
    }
}
