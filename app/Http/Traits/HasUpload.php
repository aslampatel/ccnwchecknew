<?php

namespace App\Http\Traits;

use Carbon\Carbon;
use App\Models\Attachment;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

trait HasUpload
{
    /**
     * Upload resource attachments
     *
     * @param  $model
     * @return \Illuminate\Http\Response
     */
    public function uploadFiles(Request $request, Model $model)
    {
        // Make sure the correct action is being processed
        if (!$request->has('action') or $request->input('action') != 'upload') {
            return back()->withErrors('Wrong Action!');
        }

        if (!$request->hasFile('files')) {
            return back()->withErrors("No files attached");
        }

        $reflect = new \ReflectionClass($model);

        // The attached files
        $files = collect($request->file('files'));

        $attachments = $files->map(function ($file) use ($request, $model, $reflect) {
            // Current time
            $time = Carbon::now()->toIso8601String();

            // File name without the extension
            $filename = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);

            // The file's base path
            $basePath = "public/{$reflect->getShortName()}/{$model->id}";

            // Upload the file to S3 and get the path
            $path = Storage::put($basePath, $file, 'public');

            // Get the URL
            $url = Storage::url($path);

            // Create an attachment object for each file
            return $model->attachments()->create([
                'name' => "$filename.{$file->extension()}",
                'path' => $path,
                'url' => $url,
                'type' => substr($file->getMimeType(), 0, 5) == 'image' ? 'image' : 'file',
                'notes' => $request->input('file.notes'),
            ]);
        });

        return $attachments;
    }

    /**
     * Delete an attachment
     *
     * @return \Illuminate\Http\Response
     */
    public function deleteFiles(Attachment $attachment)
    {
        // Delete the attachment from storage
        Storage::delete($attachment->path);

        // Delete the attachment from the database
        $attachment->delete();
    }
}
