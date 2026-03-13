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
        Schema::rename('destination', 'destinations');

        Schema::table('destinations', function (Blueprint $table) {
            $table->renameColumn('renatal_adrees', 'rental_address');
        });
    }

    
    public function down(): void
    {
        Schema::table('destinations', function (Blueprint $table) {
            $table->renameColumn('rental_address', 'renatal_adrees');
        });

        Schema::rename('destinations', 'destination');
    }
};
