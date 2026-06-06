<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Refund extends Model
{
    use HasFactory;

    protected $fillable = ['status'];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id')->withDefault();
    }

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id')->withDefault();
    }

    public function transprice()
    {
        return $this->belongsTo(Transaction::class, 'order_id', 'order_id')->withDefault();
    }

    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id')->withDefault();
    }

    public function refundImage()
    {
        if ($this->image) {
            return asset($this->image);
        }

        return asset('img/car2.png');
    }

    public function refundStatus()
    {
        if ($this->status == 'pending') {
            return 'Pending';
        } elseif ($this->status == 'reject') {
            return 'Rejected';
        } else {
            return 'Refunded';
        }
    }
}
