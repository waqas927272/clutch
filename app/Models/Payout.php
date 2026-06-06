<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Payout extends Model
{
    use HasFactory, SoftDeletes;
    protected $fillable = [
        'user_id',
        'transfer_id',
        'description',
        'amount',
        'status',
        'date', // Date this transaction was PROCESSED/FINALIZED on. For creation date (the date when this transaction was requested initially), use created_at.
    ];


    /************ Relationships ************/
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    /************ Utility Functions ************/
    public function getDate($format='F d, Y')
    {
        return date($format,strtotime($this->date));
    }
}
