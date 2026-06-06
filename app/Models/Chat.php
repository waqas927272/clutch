<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

use Carbon\Carbon;
use Carbon\CarbonInterface;

use App\Models\User;
use App\Models\Notification;

class Chat extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'sender_id',
        'receiver_id',
        'text',
        'status',
    ];
    /************ Events ************/
    protected static function booted(): void
    {
        static::created(function (Chat $chat) {
            $sender = User::find($chat->sender_id);
            $noti = Notification::create([
                'user_id' => $chat->receiver_id,
                'type' => 'chat',
                'seen' => 0,
                'parent_object_type' => Chat::class,
                'parent_object_id' => $chat->id,
                'trigger_user_id' => $sender->id,
                'body' => $sender->getFullName() . ' sent you a text',
            ]);
        });
    }
    /************ Relationships ************/


    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function receiver()
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }

    public function notifications()
    {
        return $this->morphMany(Notification::class, 'parent_object');
    }
    /************ Utility Functions ************/
    public function getUserID()
    {
        $me = auth()->user();
        return ($this->sender_id == $me->id) ? $this->receiver_id : $this->sender_id;
    }
    public function getUser()
    {
        $me = auth()->user();
        return User::find($this->getUserID());
    }

    public function getDate()
    {
        return Carbon::parse($this->created_at)->diffForHumans(Carbon::now(), ['syntax' => CarbonInterface::DIFF_RELATIVE_TO_NOW]);
    }

    // just a shortcut
    public function getTime()
    {
        return $this->getDate();
    }
}
