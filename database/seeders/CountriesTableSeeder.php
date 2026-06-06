<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CountriesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $countries = [
            ['name' => 'Nigeria', 'code' => '+234', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
        ];

        foreach ($countries as $country) {
            DB::table('countries')->insert($country);
        }
    }
}
