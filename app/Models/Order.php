<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Carbon\Carbon;


use App\Models\User;
use App\Models\Vehicle;
use App\Models\Notification;

class Order extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'listing_id',

        'type',
        'timeframe',
        //'price', // in USD/day (as a number)
        'start_date',
        'end_date',
        'handover',
        'status',
    ];


    /************ Relationships ************/
    public function user()
    {
        return $this->belongsTo(User::class)->withDefault();
    }
    public function listing()
    {
        return $this->belongsTo(Listing::class)->withDefault();
    }
    public function notifications()
    {
        return $this->morphMany(Notification::class, 'parent_object');
    }
    public function reviews()
    {
        return $this->morphOne(Attachment::class, 'reviewable');
    }
    /************ Scopes n stuff ************/
    public function scopeToday($query, $key = 'start_date')
    {
        return $query->whereDate($key, now()->format('d-m-Y'))->where('status', 'approved')->where('payment_status', 'completed');
    }
    public function scopeTomorrow($query, $key = 'start_date')
    {
        return $query->whereDate($key, now()->addDay()->format('d-m-Y'))->where('status', 'approved')->where('payment_status', 'completed');
    }
    public function scopeLastWeek($query, $key = 'start_date')
    {
        return $query->whereBetween($key, [now()->subWeek()->format('d-m-Y'), now()->format('d-m-Y')])->where('status', 'approved')->where('payment_status', 'completed');
    }
    public function scopeLastMonth($query, $key = 'start_date')
    {
        return $query->whereBetween($key, [now()->subMonth()->format('d-m-Y'), now()->format('d-m-Y')])->where('status', 'approved')->where('payment_status', 'completed');
    }
    public function scopeLastYear($query, $key = 'start_date')
    {
        return $query->whereBetween($key, [now()->subYear()->format('d-m-Y'), now()->format('d-m-Y')])->where('status', 'approved')->where('payment_status', 'completed');
    }
    public function scopeExpired($query, $key = 'end_date')
    {
        return $query->where($key, '<', now()->format('d-m-Y'))->where('status', 'pending');
    }
    public function scopeRequested($query)
    {
        return $query->where('status', 'pending');
    }
    public function scopeAccepted($query)
    {
        return $query->whereIn('status', ['approved', 'completed']);
    }
    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }
    public function scopeActive($query)
    {
        return $query->where('status', 'approved');
    }
    /************ Utility Functions ************/
    public function getPrice()
    {
        if (isset($this->listing->daily_price)) {
            
            $dailyPrice = $this->listing->daily_price;

            // Check if the value is numeric
            if (is_numeric(tm_curr() . number_format($dailyPrice))) {
                return (float) $dailyPrice;
            } else {
                return null;
            }
        } else {
            return 0.0;
        }
    }

    public function getPriceRental()
    {
        if (isset($this->listing->daily_price)) {
            
            $dailyPrice = $this->listing->daily_price;

            // Check if the value is numeric
            if (tm_curr() . number_format($dailyPrice)) {
                return (float) $dailyPrice;
            } else {
                return null;
            }
        } else {
            return 0.0;
        }
    }

    public function getEarning()
    {
        $price = 0;
        $text = '';

        if ($this->timeframe == 'indefinite') {
            $days = 7;
            $price = $this->getPriceRental() * 7;
            $text = ' (Advance)';
        } else {
            $days = intval($this->get_days());

            $price = $this->getPriceRental() * $days;
        }

        if ($days >= 7 && $days < 30) {
            $weeks = intval($days / 7);
            $weekly_discount = ($price / 100) * $this->listing->weekly_discount;
            $price -= ($weekly_discount * $weeks);
        } else if ($days >= 30) {
            $month = intval($days / 30);
            $monthly_discount = ($price / 100) * $this->listing->monthly_discount;
            $price -= ($monthly_discount * $month);
        }

        return $price . $text;
    }

    public function getType()
    {
        if ($this->timeframe == 'indefinite') {
            return "Indefinite";
        } else {
            return "Fixed";
        }
    }

    public function get_days()
    {
        return Carbon::parse($this->start_date)->diffInDays(Carbon::parse($this->end_date)) + 1;
    }
    public function get_spent_days()
    {
        return Carbon::parse($this->start_date)->diffInDays(Carbon::today());
    }
    public function get_remaining_days()
    {
        return Carbon::today()->diffInDays(Carbon::parse($this->end_date));
    }
    public function getRemainingTime()
    {
        if (Carbon::parse($this->end_date)->isPast()) {
            return "NA";
        } else {
            return Carbon::now()->diffAsCarbonInterval(Carbon::parse($this->end_date))->format('%d:%h:%i:%s');
        }
    }
    public function getRemainingSeconds()
    {
        if (Carbon::parse($this->end_date)->isPast()) {
            return "NA";
        } else {
            return Carbon::now()->diffInSeconds(Carbon::parse($this->end_date));;
        }
    }

    function getStartDate($format = "M d, Y")
    {
        return Carbon::parse($this->start_date)->format($format);
    }

    function getPaymentReceipt()
    {
        $attachment = Attachment::where('attachment_type', Order::class)
            ->where('attachment_id', $this->id)
            ->where('key', 'order_bank_receipt')->first();
        if ($attachment) {
            return $attachment->file;
        }

        return null;
    }
}
