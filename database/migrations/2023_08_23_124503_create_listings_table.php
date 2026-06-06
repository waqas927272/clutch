<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('listings', function (Blueprint $table) {
            $table->id();

            $table->bigInteger("user_id")->nullable();
            $table->text("address")->nullable();
            $table->text("car_brand")->nullable();
            $table->text("car_model")->nullable();
            $table->string("car_year")->nullable();
            $table->string("car_color")->nullable();
            $table->string("car_odometer")->nullable();
            $table->string("car_plate_number")->nullable();
            $table->text("car_description")->nullable();
            $table->text("protection_plan")->nullable();
            $table->json('features')->nullable();
            $table->integer("daily_price")->nullable();
            $table->integer("weekly_discount")->nullable();
            $table->integer("monthly_discount")->nullable();
            $table->text("vin")->nullable();
            $table->text("fuel")->nullable();
            $table->integer("mileage")->nullable();
            $table->integer("allowed_mileage")->nullable();
            $table->date("registration_expiry")->nullable();
            $table->date("owner_id_expiry")->nullable();
            $table->string("nin_number")->nullable();
            $table->string("transmission")->nullable();
            $table->boolean("tracker")->nullable();
            $table->string("status")->nullable()->default('draft');
            $table->text("city")->nullable();
            $table->string("listing_fee")->default('5000')->nullable();
            $table->string("tracker_fee")->default('15000')->nullable();
            $table->text("secret_token")->nullable();
            $table->softDeletes(); 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('listings');
    }
};
