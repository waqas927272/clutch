<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Insurance extends Model
{
    use HasFactory;

    public function listing()
    {
        return $this->belongsTo(Listing::class)->withDefault();
    }

    public function insranceDocument()
    {
        if ($this->identity) {
            return asset($this->identity);
        }
    }
}
