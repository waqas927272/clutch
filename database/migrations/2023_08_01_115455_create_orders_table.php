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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            $table->bigInteger('user_id')->nullable();
            $table->bigInteger('listing_id')->nullable();

            $table->string('type')->nullable();
            $table->string('timeframe')->nullable();

            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->text('status')->nullable();
            $table->string('payment_status')->default('pending');
            $table->string('handover')->default('pending');
            $table->bigInteger('extend_order_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
