<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Attachment;

class AttachmentController extends Controller
{
    public function attach($model, $file, $key = null)
    {
        $user = auth()->user();
        $uid = $user ? $user->id : null;
        $attachment = Attachment::create([
            'user_id' => $uid,
            'attachment_type' => $model::class,
            'attachment_id' => $model->id,
            'file' => $file->store(array_slice(explode('\\', $model::class), -1)[0], 'public'), // will use Model name as folder
            // 'thumb',
            'type' => $file->getClientMimeType(),
            'key' => $key,
            // 'text',
        ]);
        return $attachment;
    }

    public function attachUpdate($model, $file, $key = null)
    {

        $user = auth()->user();
        $uid = $user ? $user->id : null;

        // Check if an attachment with the same key already exists for the model
        $existingAttachment = Attachment::where('attachment_type', $model::class)
            ->where('attachment_id', $model->id)
            ->where('key', $key)
            ->first();

        if ($existingAttachment) {
            // Update the existing attachment
            $existingAttachment->update([
                'file' => $file->store(array_slice(explode('\\', $model::class), -1)[0], 'public'), // will use Model name as folder
                'type' => $file->getClientMimeType(),
            ]);

            return $existingAttachment;
        } else {
            // Create a new attachment
            $attachment = Attachment::create([
                'user_id' => $uid,
                'attachment_type' => $model::class,
                'attachment_id' => $model->id,
                'file' => $file->store(array_slice(explode('\\', $model::class), -1)[0], 'public'), // will use Model name as folder
                // 'thumb',
                'type' => $file->getClientMimeType(),
                'key' => $key,
                // 'text',
            ]);
            return $attachment;
        }
    }

    public function attachAll($model, $files, $key = null)
    {
        if (!$files) {
            return [];
        }
        $attachments = [];
        foreach ($files as $f) {
            $attachments[] = $this->attach($model, $f, $key);
        }
        return $attachments;
    }
    public function delete($id)
    {
        $attachment = Attachment::find($id);
        if ($attachment) {
            $attachment->delete();
        }
        return $attachment;
    }
}
