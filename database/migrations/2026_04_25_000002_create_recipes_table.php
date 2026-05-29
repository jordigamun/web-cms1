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
        Schema::create('recipes', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->integer('prep_time')->nullable(); // Minuts
            $table->integer('cook_time')->nullable(); // Minuts
            $table->integer('oven_temp')->nullable(); // Graus
            $table->enum('difficulty', ['Bàsic', 'Mitja', 'Avançat'])->default('Mitja');
            $table->integer('portions')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('recipes');
    }
};
