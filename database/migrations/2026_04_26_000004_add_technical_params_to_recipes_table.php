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
        Schema::table('recipes', function (Blueprint $table) {
            if (!Schema::hasColumn('recipes', 'category')) {
                $table->string('category')->default('Bescuits, Pà de Pessic i Masses Fornejades')->after('title');
            }
            if (!Schema::hasColumn('recipes', 'allergens')) {
                $table->json('allergens')->nullable()->after('portions');
            }
            if (!Schema::hasColumn('recipes', 'shelf_life')) {
                $table->string('shelf_life')->nullable()->after('allergens');
            }
            if (!Schema::hasColumn('recipes', 'technical_params')) {
                $table->json('technical_params')->nullable()->after('shelf_life');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('recipes', function (Blueprint $table) {
            $table->dropColumn(['category', 'allergens', 'shelf_life', 'technical_params']);
        });
    }
};
