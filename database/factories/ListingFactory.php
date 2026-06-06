<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

use App\Models\User;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Listing>
 */
class ListingFactory extends Factory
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

        // Dummy Features
        $features = [ 'Air Conditioning', 'Power Windows', 'Power Steering', 'Cruise Control', 'Keyless Entry', 'Bluetooth Connectivity', 'Navigation System', 'Leather Seats', 'Heated Seats', 'Sunroof', 'Backup Camera', 'Parking Sensors', 'Remote Start', 'Automatic Transmission', 'Manual Transmission', 'All-Wheel Drive', 'Front-Wheel Drive', 'Rear-Wheel Drive', 'Adaptive Cruise Control', 'Lane Departure Warning', 'Blind Spot Monitoring', 'Apple CarPlay', 'Android Auto', 'Premium Sound System', 'Wireless Charging', 'Rain-Sensing Wipers', 'LED Headlights', 'Fog Lights', 'Alloy Wheels', 'Roof Rails', 'Towing Package', 'Collision Avoidance System', 'Heated Steering Wheel', 'Memory Seats', 'Power Mirrors', 'Multi-Zone Climate Control', 'Panoramic Roof', 'Third-Row Seating', 'Fold-Flat Rear Seats', 'Driver Assistance Package', 'Off-Road Package', 'Sport Package', 'Anti-Lock Brakes (ABS)', 'Electronic Stability Control', 'Traction Control', 'USB Ports', 'Satellite Radio', 'DVD Entertainment System', 'Rear Window Defroster', 'Adjustable Pedals' ];
        shuffle($features);
        $f = array_slice($features, 0, 10);

        return [
           "user_id" => $uid,
           "address" => fake()->address,
           'car_brand' => fake()->randomElement($carBrands),
           'car_model' => fake()->randomElement($carModels),
           "car_year" => fake()->numberBetween(2000, 2023),
           "car_color" => fake()->colorName,
           "car_odometer" => fake()->numberBetween(1000, 100000), 
           "car_plate_number" => fake()->regexify('[A-Z]{3}-[0-9]{3}-[A-Z]{2}'), 
           "car_description" => fake()->sentence,
           "protection_plan" => fake()->numberBetween(1,4),
           "features" => $f,
           "daily_price" => fake()->numberBetween(50, 200),
           "weekly_discount" => fake()->numberBetween(5, 20),
           "monthly_discount" => fake()->numberBetween(10, 30),
           'fuel' => fake()->randomElement($fuelTypes),
           'vin' => fake()->regexify('[A-HJ-NPR-Z0-9]{17}'),
           'mileage' => round(rand(15, 45) / 5) * 5,
           'allowed_mileage' => round(rand(50, 1000) / 5) * 5,
           "registration_expiry" => fake()->dateTimeBetween('+1 month', '+1 year')->format('Y-m-d'),
           "owner_id_expiry" => fake()->dateTimeBetween('+1 month', '+1 year')->format('Y-m-d'),
           "tracker" => fake()->boolean,
           "status" => 'complete',
       ];
   }
}
