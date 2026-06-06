<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;

use Database\Seeders\UserSeeder;



class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Artisan::call('images:copy');

        $this->call([
            AttachmentSeeder::class,
            UserSeeder::class,
            ListingSeeder::class,
            // VehicleSeeder::class,
            OrderSeeder::class,
            ReviewSeeder::class,
            //TransactionsSeeder::class,
            ChatSeeder::class,
            ModelBrandSeeder::class,
            CountriesTableSeeder::class,
            StatesTableSeeder::class,
        ]);

    }
}
