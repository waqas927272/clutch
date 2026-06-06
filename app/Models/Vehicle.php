<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Models\User;
use App\Models\Order;


class Vehicle extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'brand',
        'model',
        'vin',
        'fuel',
        'mileage',
        'allowed_mileage',
    ];


    /************ Relationships ************/
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function orders()
    {
        return $this->hasMany(Order::class);
    }
    public function images()
    {
        return $this->morphMany(Attachment::class, 'attachment');
    }
    

    /************ Utility Functions ************/
    public function getFullName()
    {
        return $this->brand . ' ' . $this->model;
    }
}
