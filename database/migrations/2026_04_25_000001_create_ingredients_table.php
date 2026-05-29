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
        Schema::create('ingredients', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->decimal('price', 8, 3); // Preu de cost unitari. Posem 3 decimals per exactitud.
            $table->enum('measure_unit', ['kg', 'Litre', 'uni', 'gr', 'ml', 'c/S']); // Unitat de compra/control de l'escandall base
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ingredients');
    }
};
