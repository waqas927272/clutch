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
    	Schema::table('users', function(Blueprint $table) {
    		$table->after('password', function (Blueprint $table) {
    			$table->double('balance')->nullable()->default(0);

    			$table->string('google_id')->nullable();
    			$table->string('google_token')->nullable();
    			$table->string('google_refresh_token')->nullable();

    			$table->string('facebook_id')->nullable();
    			$table->string('facebook_token')->nullable();
    			$table->string('facebook_refresh_token')->nullable();
    		});
    	});
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
    	Schema::table('users', function(Blueprint $table) {
    		$table->dropColumn('balance');
    		
    		$table->dropColumn('google_id');
    		$table->dropColumn('google_token');
    		$table->dropColumn('google_refresh_token');

    		$table->dropColumn('facebook_id');
    		$table->dropColumn('facebook_token');
    		$table->dropColumn('facebook_refresh_token');
    	});
    }
};
