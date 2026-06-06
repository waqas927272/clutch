<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

use App\Models\User;

class Review extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'reviewable_type',
        'reviewable_id',
        'text', 
        'rating'
    ];

    /************ Relationships ************/
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function owner()
    {
        return $this->belongsTo(Listing::class, 'owner_id', 'user_id');
    }

    public function listing()
    {
        return $this->hasOne(Listing::class, 'id', 'reviewable_id');
    }

    public function reviewable()
    {
        return $this->morphTo(__FUNCTION__, 'reviewable_type', 'reviewable_id');
    }

    /************ Utility Functions ************/
    public function getDate()
    {
        $carbonDate = Carbon::parse($this->created_at);
        $now = Carbon::now();

        $diff = $carbonDate->diffForHumans($now);

        return $diff;
    }
}
