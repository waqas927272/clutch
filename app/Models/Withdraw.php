<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Withdraw extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'amount',
        'image',
        'status'
    ];

    public function user()
    {
        return $this->belongsTo(User::class)->withDefault();
    }

    public function ownerbankdetail()
    {
        return $this->hasOne(BankDetail::class, 'user_id', 'user_id')->withDefault();
    }

    public function withdrawImage()
    {
        if ($this->image) {
            return asset($this->image);
        }

        return 'Not Uploaded';
    }

    public function withdrawStatus()
    {
        if ($this->status == 'pending') {
            return 'Pending';
        } elseif ($this->status == 'reject') {
            return 'Rejected';
        } else {
            return 'Approved';
        }
    }

    public function getDate($format = 'F d, Y')
    {
        return date($format, strtotime($this->date));
    }
}
