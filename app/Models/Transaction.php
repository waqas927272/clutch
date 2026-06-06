<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Transaction extends Model
{
    use HasFactory, SoftDeletes;
    protected $fillable = [
        'user_id',
        'transfer_id',
        'description',
        'amount',
        'status',
        'date',
        'admin_amount',
        'owner_amount',
    ];


    /************ Relationships ************/
    public function user()
    {
        return $this->belongsTo(User::class)->withDefault();
    }

    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id')->withDefault();
    }

    public function getSenderName()
    {
        return $this->belongsTo(User::class, 'send_id')->withDefault();
    }

    public function bank_detail()
    {
        return $this->belongsTo(BankDetail::class, 'send_id', 'user_id')->withDefault();
    }

    public function transactionStatus()
    {
        if ($this->status == 'pending') {
            return 'Pending';
        } elseif ($this->status == 'reject') {
            return 'Rejected';
        } elseif ($this->status == 'refunded') {
            return 'Refunded';
        } else {
            return 'Paid';
        }
    }

    /************ Utility Functions ************/
    public function getDate($format = 'F d, Y')
    {
        return date($format, strtotime($this->date));
    }
}
