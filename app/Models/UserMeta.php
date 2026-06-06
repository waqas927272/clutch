<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Models\User;


class UserMeta extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'type',
        'key',
        'value',
        'status'
    ];


    /************ Relationships ************/
    public function user()
    {
        return $this->belongsTo(User::class)->withDefault();
    }

    public function referal()
    {
        return $this->belongsTo(User::class, 'value')->withDefault();
    }

    public function media()
    {
        return $this->morphMany(Attachment::class, 'attachment');
    }

    /************ Utility Functions ************/
}
