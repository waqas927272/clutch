<?php

namespace App\Http\Controllers\images;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Intervention\Image\Facades\Image;

class ImageController extends Controller
{
    private $uploadedImageName;

    /**
     * Upload an image and compress it.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function upload(Request $request)
    {
        // Validate the incoming request
        $this->validate($request, [
            "image_format" => ["required", "string", "max:5"],
            "image" => ["required", "image"]
        ]);

        // Generate UUID for the image
        $uuid = Str::uuid();

        // Upload original image and get the original image path
        $originalPath = $this->uploadOriginal($request->image, $uuid);

        // Store the name of the uploaded image for later use
        $this->storeUploadedImageName($originalPath);

        // Compress the uploaded image
        $this->compress($originalPath, $uuid, $request->image_format);

        // Redirect back with success message
        return back()->withSuccess("Image Compressed Successfully");
    }

    /**
     * Uploads the original image and returns its path.
     *
     * @param  mixed $image
     * @param  mixed $uuid
     * @return string
     */
    private function uploadOriginal($image, $uuid): string
    {
        // Construct original image name
        $originalName = "{$uuid}_orig." . $image->getClientOriginalExtension();
        // Construct original image path
        $originalPath = "images/original/{$originalName}";
        // Remove any extra periods in the filename
        $originalPath = $this->removeExtraPeriods($originalPath);
        // Move the image to the original images directory
        $image->move(public_path('images/original/'), $originalName);
        // Return the path of the uploaded original image
        return $originalPath;
    }

    /**
     * Compresses the uploaded image.
     *
     * @param  string  $originalPath
     * @param  string  $uuid
     * @param  string  $imageFormat
     * @return string
     */
    private function compress($originalPath, $uuid, $imageFormat)
    {
        // Construct compressed image name
        $compressedName = "{$uuid}.{$imageFormat}";
        // Construct compressed image path
        $compressedPath = "images/compressed/{$compressedName}";
        // Remove any extra periods in the filename
        $compressedPath = $this->removeExtraPeriods($compressedPath);
        // Compress and save the image using Intervention Image
        Image::make(public_path($originalPath))->save(public_path($compressedPath), 40);
        // Return the path of the compressed image (optional)
        return $compressedPath;
    }

    /**
     * Removes extra periods in the filename.
     *
     * @param  string  $filename
     * @return string
     */
    private function removeExtraPeriods($filename): string
    {
        // Replace multiple periods with a single period in the filename
        return preg_replace('/\.+/', '.', $filename);
    }

    /**
     * Stores the name of the uploaded image for later use.
     *
     * @param  string  $originalPath
     * @return void
     */
    private function storeUploadedImageName($originalPath)
    {
        $this->uploadedImageName = pathinfo($originalPath, PATHINFO_BASENAME);
    }

    /**
     * Get the name of the compressed image.
     *
     * @return string|null
     */
    public function getCompressedImageName()
    {
        return $this->uploadedImageName ? str_replace('_orig.', '.', $this->uploadedImageName) : null;
    }

    /**
     * Resize uploaded image to an array of requested dimensions.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function resize(Request $request)
    {
        // Validate the incoming request
        $this->validate($request, [
            "dimensions" => ["required", "array"], // An array of dimensions is required
            "image" => ["required", "image"]
        ]);

        // Initialize an empty array to store resized image paths
        $resizedImages = [];

        // Loop through each requested dimension
        foreach ($request->dimensions as $dimension) {
            // Generate UUID for the image
            $uuid = Str::uuid();

            // Get original image name
            $originalName = "{$uuid}_orig." . $request->image->getClientOriginalExtension();

            // Upload original image
            $request->image->move(public_path('images/original/'), $originalName);
            $originalPath = public_path("images/original/{$originalName}");

            // Resize the image to the requested dimension
            $resizedImageName = "{$uuid}_{$dimension[0]}x{$dimension[1]}.{$request->image->getClientOriginalExtension()}";
            $resizedImagePath = public_path("images/resized/{$resizedImageName}");
            Image::make($originalPath)->resize($dimension[0], $dimension[1])->save($resizedImagePath);

            // Store the path of the resized image
            $resizedImages[] = $resizedImagePath;
        }

        // Return the paths of resized images
        return response()->json(['resized_images' => $resizedImages]);
    }

}
