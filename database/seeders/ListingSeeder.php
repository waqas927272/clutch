<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Attachment;
use App\Models\Listing;

class ListingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Listing::factory(50)->create();
        foreach(Listing::all() as $v){
            foreach(Attachment::where('user_id', 0)->paginate(3) as $a){
                $a->update([
                    'key' => 'gallery',
                    'user_id' => $v->user_id,
                    'attachment_id' => $v->id,
                    'attachment_type' => Listing::class,
                ]);
            }
            foreach(Attachment::where('user_id', 0)->paginate(3) as $a){
                $a->update([
                    'key' => 'registration',
                    'user_id' => $v->user_id,
                    'attachment_id' => $v->id,
                    'attachment_type' => Listing::class,
                ]);
            }
            foreach(Attachment::where('user_id', 0)->paginate(3) as $a){
                $a->update([
                    'key' => 'owner_id',
                    'user_id' => $v->user_id,
                    'attachment_id' => $v->id,
                    'attachment_type' => Listing::class,
                ]);
            }
            foreach(Attachment::where('user_id', 0)->paginate(3) as $a){
                $a->update([
                    'key' => 'owner_address',
                    'user_id' => $v->user_id,
                    'attachment_id' => $v->id,
                    'attachment_type' => Listing::class,
                ]);
            }
            
        }
    }
}
