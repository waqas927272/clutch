<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

use App\Models\Attachment;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        User::factory(10)->create();
        User::find(1)->update([
        	'email' => 'taabeer@taabeer.pc',
            'firstname' => 'Test',
            'lastname' => 'User 1',
        ]);
        User::find(2)->update([
            'email' => 'test1@mail.com',
            'firstname' => 'Test',
            'lastname' => 'User 2',
        ]);
        User::find(3)->update([
            'email' => 'test2@mail.com',
            'firstname' => 'Test',
            'lastname' => 'User 3',
        ]);
        
        foreach(User::all() as $u){
            foreach(Attachment::where('user_id', 0)->paginate(1) as $a){
                $a->update([
                    'user_id' => $u->id,
                    'attachment_id' => $u->id,
                    'country_id' => 1, 
                    'state_id' => 1,   
                    'attachment_type' => User::class,
                    'key' => 'profile_pic',
                ]);
            }
            // foreach(Attachment::where('user_id', 0)->paginate(5) as $a){
            //     $a->update([
            //         'user_id' => $u->id,
            //         'attachment_id' => $u->id,
            //         'attachment_type' => User::class,
            //     ]);
            // }
        }
    }
}
