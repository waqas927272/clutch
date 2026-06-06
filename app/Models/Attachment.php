<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\SoftDeletes;

use App\Models\User;

class Attachment extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'attachments';
    protected $fillable = [
        'user_id',
        'attachment_type',
        'attachment_id',
        'key', 
        'file',
        'thumb',
        'type',
        'text',
    ];

    public function parent()
    {
        return $this->morphTo(__FUNCTION__, 'attachment_type', 'attachment_id');
    }
    
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    /* Utility Functions */
    public function getUrl()
    {
        return asset($this->file);
    }
    public function deleteSelf()
    {
        /***
         * SoftDelete, hence no file deletion
         * */
        if($this->trashed()){
            $this->deleteSelfHard();
        }else{
            $this->delete();
        }
    }
    public function deleteSelfHard()
    {
        if(!Storage::disk('public')->delete($this->file)){Storage::disk('public')->delete('public/'.$this->file);}
        // if(!Storage::disk('public')->delete($this->thumb)){Storage::disk('public')->delete('public/'.$this->thumb);}
        $this->parent()->detach();
        $this->forceDelete();
    }
    
    public function getVerificationString()
    {
        return hash('sha256', $this->id . getTMSalt());
    }
    public function verify($string)
    {
        return $string == $this->getVerificationString();
    }
}
