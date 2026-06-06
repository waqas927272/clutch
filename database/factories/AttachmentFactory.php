<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\File;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Attachment>
 */
class AttachmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $images = File::files(public_path('fake'));


        return [
            // to fill in later
            'user_id' => 0, 
            // 'attachment_type' => '',
            // 'attachment_id' => '',
            // 

            'file' => 'fake/' . fake()->randomElement($images)->getFilename(),
            // 'thumb' => '',
            'type' => 'image',
            // 'text' => '',
        ];
    }
}
