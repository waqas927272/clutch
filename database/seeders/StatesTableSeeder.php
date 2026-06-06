<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StatesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $states = [
            ['country_id' => '1', 'name' => 'Abia', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['country_id' => '1', 'name' => 'Abuja', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['country_id' => '1', 'name' => 'Adamawa', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['country_id' => '1', 'name' => 'Akwa Ibom', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['country_id' => '1', 'name' => 'Anambra', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['country_id' => '1', 'name' => 'Bauchi', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['country_id' => '1', 'name' => 'Bayelsa', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['country_id' => '1', 'name' => 'Benue', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['country_id' => '1', 'name' => 'Borno', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['country_id' => '1', 'name' => 'Cross River', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['country_id' => '1', 'name' => 'Delta', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['country_id' => '1', 'name' => 'Ebonyi', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['country_id' => '1', 'name' => 'Edo', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['country_id' => '1', 'name' => 'Ekiti', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['country_id' => '1', 'name' => 'Enugu', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['country_id' => '1', 'name' => 'Gombe', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['country_id' => '1', 'name' => 'Imo', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['country_id' => '1', 'name' => 'Jigawa', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['country_id' => '1', 'name' => 'Kaduna', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['country_id' => '1', 'name' => 'Kano', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['country_id' => '1', 'name' => 'Katsina', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['country_id' => '1', 'name' => 'Kebbi', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['country_id' => '1', 'name' => 'Kogi', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['country_id' => '1', 'name' => 'Kwara', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['country_id' => '1', 'name' => 'Lagos', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['country_id' => '1', 'name' => 'Nassarawa', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['country_id' => '1', 'name' => 'Niger', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['country_id' => '1', 'name' => 'Ogun', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['country_id' => '1', 'name' => 'Ondo', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['country_id' => '1', 'name' => 'Osun', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['country_id' => '1', 'name' => 'Oyo', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['country_id' => '1', 'name' => 'Plateau', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['country_id' => '1', 'name' => 'Rivers', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['country_id' => '1', 'name' => 'Sokoto', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['country_id' => '1', 'name' => 'Taraba', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['country_id' => '1', 'name' => 'Yobe', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['country_id' => '1', 'name' => 'Zamfara', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],



            //Angola States
            // ['country_id' => '2', 'name' => 'Bengo', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            // ['country_id' => '2', 'name' => 'Benguela', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            // ['country_id' => '2', 'name' => 'Bengo', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            // ['country_id' => '2', 'name' => 'Bié', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            // ['country_id' => '2', 'name' => 'Cabinda', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            // ['country_id' => '2', 'name' => 'Cuando Cubango', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            // ['country_id' => '2', 'name' => 'Cuanza Norte', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            // ['country_id' => '2', 'name' => 'Cuanza Sul', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            // ['country_id' => '2', 'name' => 'Cunene', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            // ['country_id' => '2', 'name' => 'Huambo', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            // ['country_id' => '2', 'name' => 'Huíla', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            // ['country_id' => '2', 'name' => 'Luanda (Capital Province)', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            // ['country_id' => '2', 'name' => 'Lunda Norte', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            // ['country_id' => '2', 'name' => 'Lunda Sul', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            // ['country_id' => '2', 'name' => 'Malanje', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            // ['country_id' => '2', 'name' => 'Moxico', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            // ['country_id' => '2', 'name' => 'Namibe', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            // ['country_id' => '2', 'name' => 'Uíge', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            // ['country_id' => '2', 'name' => 'Zaire', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],

            // //Namibia States
            // ['country_id' => '3', 'name' => 'Zambezi', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            // ['country_id' => '3', 'name' => 'Erongo', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            // ['country_id' => '3', 'name' => 'Hardap', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            // ['country_id' => '3', 'name' => 'Karas', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            // ['country_id' => '3', 'name' => 'Kavango East', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            // ['country_id' => '3', 'name' => 'Kavango West', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            // ['country_id' => '3', 'name' => 'Khomas', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            // ['country_id' => '3', 'name' => 'Kunene', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            // ['country_id' => '3', 'name' => 'Ohangwena', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            // ['country_id' => '3', 'name' => 'Omaheke', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            // ['country_id' => '3', 'name' => 'Omaheke', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            // ['country_id' => '3', 'name' => 'Oshana', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            // ['country_id' => '3', 'name' => 'Oshikoto', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            // ['country_id' => '3', 'name' => 'Otjozondjupa', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],

            // //Botswana States
            // ['country_id' => '4', 'name' => 'Central', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            // ['country_id' => '4', 'name' => 'Chobe', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            // ['country_id' => '4', 'name' => 'Francistown', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            // ['country_id' => '4', 'name' => 'Gaborone', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            // ['country_id' => '4', 'name' => 'Ghanzi', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            // ['country_id' => '4', 'name' => 'Kgalagadi', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            // ['country_id' => '4', 'name' => 'Kgatleng', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            // ['country_id' => '4', 'name' => 'Kweneng', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            // ['country_id' => '4', 'name' => 'North East', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            // ['country_id' => '4', 'name' => 'North West', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],

            // //Botswana States
            // ['country_id' => '5', 'name' => 'Harare (Capital City)', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            // ['country_id' => '5', 'name' => 'Bulawayo', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            // ['country_id' => '5', 'name' => 'Manicaland', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            // ['country_id' => '5', 'name' => 'Mashonaland Central', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            // ['country_id' => '5', 'name' => 'Mashonaland East', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            // ['country_id' => '5', 'name' => 'Mashonaland West', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            // ['country_id' => '5', 'name' => 'Masvingo', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            // ['country_id' => '5', 'name' => 'Matabeleland North', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            // ['country_id' => '5', 'name' => 'Matabeleland South', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            // ['country_id' => '5', 'name' => 'Midlands', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],

            // //Zambia States
            // ['country_id' => '6', 'name' => 'Central', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            // ['country_id' => '6', 'name' => 'Copperbelt', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            // ['country_id' => '6', 'name' => 'Eastern', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            // ['country_id' => '6', 'name' => 'Luapula', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            // ['country_id' => '6', 'name' => 'Lusaka', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            // ['country_id' => '6', 'name' => 'Muchinga', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            // ['country_id' => '6', 'name' => 'Northern', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            // ['country_id' => '6', 'name' => 'North-Western', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            // ['country_id' => '6', 'name' => 'Southern', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            // ['country_id' => '6', 'name' => 'Western', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],

            // //Mozambique  States
            // ['country_id' => '7', 'name' => 'Cabo Delgado', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            // ['country_id' => '7', 'name' => 'Gaza', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            // ['country_id' => '7', 'name' => 'Inhambane', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            // ['country_id' => '7', 'name' => 'Manica', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            // ['country_id' => '7', 'name' => 'Maputo (City)', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            // ['country_id' => '7', 'name' => 'Maputo (Province)', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            // ['country_id' => '7', 'name' => 'Nampula', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            // ['country_id' => '7', 'name' => 'Niassa', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            // ['country_id' => '7', 'name' => 'Sofala', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            // ['country_id' => '7', 'name' => 'Tete', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],

            //  //Eswatini  States
            //  ['country_id' => '8', 'name' => 'Hhohho', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            //  ['country_id' => '8', 'name' => 'Lubombo', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            //  ['country_id' => '8', 'name' => 'Manzini', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            //  ['country_id' => '8', 'name' => 'Shiselweni', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],

            //   //Eswatini  States
            //   ['country_id' => '9', 'name' => 'Berea', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            //   ['country_id' => '9', 'name' => 'Butha-Buthe', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            //   ['country_id' => '9', 'name' => 'Leribe', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            //   ['country_id' => '9', 'name' => 'Mafeteng', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            //   ['country_id' => '9', 'name' => 'Maseru', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            //   ['country_id' => '9', 'name' => 'Mohale`s Hoek', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            //   ['country_id' => '9', 'name' => 'Mokhotlong', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            //   ['country_id' => '9', 'name' => 'Qacha`s Nek', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            //   ['country_id' => '9', 'name' => 'Quthing', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            //   ['country_id' => '9', 'name' => 'Thaba-Tseka', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
        ];

        foreach ($states as $country) {
            DB::table('states')->insert($country);
        }
    }
}
