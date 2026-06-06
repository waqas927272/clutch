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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('type')->nullable();
            $table->bigInteger('order_id')->nullable();
            $table->bigInteger('listing_id')->nullable();
            $table->bigInteger('owner_id')->nullable();
            $table->bigInteger('send_id')->nullable();
            $table->text('transfer_id')->nullable();
            $table->text('description')->nullable();
            $table->bigInteger('amount')->nullable();
            $table->float('admin_per')->default(20);
            $table->bigInteger('admin_amount')->default(20);
            $table->bigInteger('owner_amount')->default(20);
            $table->string('status')->nullable();
            $table->date('date')->nullable();

            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
