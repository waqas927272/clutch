<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

use App\Models\User;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Vehicle>
 */
class VehicleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // random user
        $u = User::inRandomOrder()->first();
        $uid = $u ? $u->id : $u;
        // Dummy Car Brand Names
        $carBrands = [
            "Toyota", "Honda", "Ford", "Chevrolet", "Nissan", 
            "BMW", "Mercedes-Benz", "Volkswagen", "Audi", "Hyundai",
            "Mazda", "Subaru", "Lexus", "Kia", "Jeep",
            "Volvo", "Porsche", "Tesla", "Ferrari", "Lamborghini",
            "Land Rover", "Jaguar", "Chrysler", "Dodge", "Acura",
            "Mini", "Mitsubishi", "Buick", "Cadillac", "GMC",
            "Infiniti", "Lincoln", "Ram", "Alfa Romeo", "Maserati",
            "Genesis", "Smart", "Bentley", "Bugatti", "McLaren",
            "Rolls-Royce", "Koenigsegg", "Lotus", "Maybach", "Pagani",
            "Spyker", "Zenvo", "Aston Martin", "Bugatti", "Hennessey"
        ];

        // Dummy Car Model Names
        $carModels = [
            "Civic", "Corolla", "Focus", "Camry", "Sentra",
            "3 Series", "A4", "Golf", "C-Class", "Elantra",
            "Mazda3", "Impreza", "IS", "Optima", "Wrangler",
            "S60", "911", "Model S", "488", "Aventador",
            "Range Rover", "F-Type", "300", "Challenger", "MDX",
            "Cooper", "Outlander", "Enclave", "Escalade", "Sierra",
            "Q50", "Navigator", "1500", "Giulia", "GranTurismo",
            "G80", "ForTwo", "Continental", "Chiron", "P1",
            "Phantom", "Regera", "Evora", "Exelero", "Veyron",
            "C8", "One-77", "Chiron", "Venom GT", "Zonda"
        ];
        $fuelTypes = [
            "Gasoline", "Diesel", "Hybrid", "Electric", "Natural Gas",
            "Propane", "Biodiesel", "Ethanol", "Flex Fuel", "Hydrogen",
            "CNG (Compressed Natural Gas)", "LPG (Liquefied Petroleum Gas)"
        ];


        return [
            'user_id' => $uid,
            'brand' => fake()->randomElement($carBrands),
            'model' => fake()->randomElement($carModels),
            
            'fuel' => fake()->randomElement($fuelTypes),
            'vin' => fake()->regexify('[A-HJ-NPR-Z0-9]{17}'),
            'mileage' => round(rand(15,45)/5)*5,
            'allowed_mileage' => round(rand(50,1000)/5)*5,
        ];
    }
}
