<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Attachment;
use App\Models\Vehicle;


class VehicleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Vehicle::factory(20)->create();
        foreach(Vehicle::all() as $v){
            foreach(Attachment::where('user_id', 0)->paginate(5) as $a){
                $a->update([
                    'user_id' => $v->user->id,
                    'attachment_id' => $v->id,
                    'attachment_type' => Vehicle::class,
                ]);
            }
        }
    }
}
