<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApprovalDocument extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'request_user_id',
        'bank_doc_status',
        'prof_ownership_doc_status',
        'reg_doc_status',
        'owner_id_doc_status',
        'owner_address_doc_status',
    ];

   
}
