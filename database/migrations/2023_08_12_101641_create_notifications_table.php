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
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();

            $table->bigInteger('user_id')->nullable();
            $table->string('type')->nullable();
            $table->boolean('seen')->nullable()->default(0);
            $table->string('parent_object_type')->nullable();
            $table->bigInteger('parent_object_id')->nullable();
            $table->bigInteger('trigger_user_id')->nullable();
            $table->text('body')->nullable();
            
            $table->text('link')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
