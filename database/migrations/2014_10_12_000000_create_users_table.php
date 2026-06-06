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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('country_id')->nullable();
            $table->unsignedBigInteger('state_id')->nullable();
            $table->string('firstname')->nullable();
            $table->string('lastname')->nullable();
            $table->string('username')->unique()->nullable();
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password')->nullable();
            $table->string('last_online')->nullable();
            $table->string('role')->nullable()->default('driver');
            $table->string('owner_status')->nullable()->default('pending');
            $table->string('driver_status')->nullable()->default('pending');
            $table->string('owner_payment_status')->nullable()->default('pending');
            $table->string('driver_payment_status')->nullable()->default('pending');
            $table->string('suspend_status')->nullable();
            $table->string('listing_fee')->nullable();
            $table->string('tracker_fee')->nullable();
            $table->string('profile_fee')->nullable();
            $table->string('commission')->nullable();
            $table->string('phone')->nullable();
            $table->rememberToken();
            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
