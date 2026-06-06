<?php

namespace Database\Seeders;

use App\Models\CarBrand;
use App\Models\CarModel;
use Illuminate\Database\Seeder;

class ModelBrandSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cars = config('car');

        foreach($cars as $each){
            $car = new CarBrand;
            $car->name = $each['title'];
            $car->save();

            foreach($each['models'] as $each_model){
                $model = new CarModel;
                $model->brand_id =$car->id;
                $model->name = $each_model['title'];
                $model->save();
            }
        }
    }
}
