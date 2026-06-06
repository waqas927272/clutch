<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Http\Controllers\AttachmentController;
use App\Models\Listing;

class ImageUploadController extends Controller
{
    function __construct()
    {
        $this->ac = new AttachmentController;
    }
    public function uploadImage(Request $request)
    {
        $uploadedImages = [];
        if($request->model == "Listing"){
            $model = Listing::find($request->id);
        }
        foreach($model->images as $i){$i->deleteSelfHard();}
        $images = $request->file('images');
        $attachments = $this->ac->attachAll($model, $images, 'gallery');

        $uploaded = [];
        foreach ($attachments as $a) {
            $uploaded[] = $a->file;
        }

        return response()->json(['uploaded_images' => $uploaded]);
    }

}
