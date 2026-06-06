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
        Schema::create('approval_documents', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('request_user_id')->nullable();
            $table->unsignedBigInteger('listing_id')->nullable();
            $table->string('bank_doc_status')->nullable()->default('pending');
            $table->string('prof_ownership_doc_status')->nullable()->default('pending');
            $table->string('reg_doc_status')->nullable()->default('pending');
            $table->string('owner_id_doc_status')->nullable()->default('pending');
            $table->string('owner_address_doc_status')->nullable()->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('approval_documents');
    }
};
