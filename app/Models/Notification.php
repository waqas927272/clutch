<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'type',
        'seen',
        'parent_object_type',
        'parent_object_id',
        'trigger_user_id',
        'body',
        'link',
    ];
    /************ Relationships ************/
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function trigger_user()
    {
        return $this->belongsTo(User::class, 'trigger_user_id');
    }
    public function parent()
    {
        return $this->morphTo(__FUNCTION__, 'parent_object_type', 'parent_object_id');
    }
    /************ Utility Functions ************/
}
