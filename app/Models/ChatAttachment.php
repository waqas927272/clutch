<?php

namespace App\Models;

use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChatAttachment extends Model
{
    use HasFactory;

    public function getDate()
    {
        return Carbon::parse($this->created_at)->diffForHumans(Carbon::now(), ['syntax' => CarbonInterface::DIFF_RELATIVE_TO_NOW]);
    }

    public function getChatPic()
    {
        return url($this->file_path) ?? asset('img/dp.png');
    }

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
}
