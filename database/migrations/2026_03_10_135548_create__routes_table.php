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
        Schema::create('_routes', function (Blueprint $table) {
            $table->id();
            $table->foreign('route_id')->references('id')->on('routes')->cascadeOnDelete();
            $table->timestamps();
            $table->string('title');
            $table->string('category');
            $table->date('start_date');
            $table->date('end_date');   });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('_routes');
    }
};
