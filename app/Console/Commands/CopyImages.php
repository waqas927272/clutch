<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class CopyImages extends Command
{
    protected $signature = 'images:copy';
    protected $description = 'Copy images to fake folder';

    public function handle()
    {
        $targetFolder = public_path('fake');
        if (!File::exists($targetFolder)) {
            File::makeDirectory($targetFolder, 0755, true);
        }
        $sourceFolder = public_path('cars');

        $images = File::files($sourceFolder);

        foreach ($images as $image) {
            $imageName = $image->getFilename();
            $targetPath = "{$targetFolder}/{$imageName}";

            if (!File::exists($targetPath)) {
                File::copy($image->getPathname(), $targetPath);
            }
        }

        $this->info('Images copied to fake folder.');
    }
}
