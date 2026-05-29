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
        Schema::table('composition_recipe', function (Blueprint $table) {
            if (!Schema::hasColumn('composition_recipe', 'quantity')) {
                $table->decimal('quantity', 10, 3)->default(0)->after('recipe_id');
            }
            if (!Schema::hasColumn('composition_recipe', 'unit')) {
                $table->enum('unit', ['kg', 'gr', 'Litre', 'ml', 'uni', 'c/S'])->default('gr')->after('quantity');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('composition_recipe', function (Blueprint $table) {
            $table->dropColumn(['quantity', 'unit']);
        });
    }
};
