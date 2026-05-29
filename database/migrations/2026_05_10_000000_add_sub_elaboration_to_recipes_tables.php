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
        Schema::table('ingredient_recipe', function (Blueprint $table) {
            $table->string('sub_elaboration')->nullable()->after('id');
        });

        Schema::table('elaboration_steps', function (Blueprint $table) {
            $table->string('sub_elaboration')->nullable()->after('id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ingredient_recipe', function (Blueprint $table) {
            $table->dropColumn('sub_elaboration');
        });

        Schema::table('elaboration_steps', function (Blueprint $table) {
            $table->dropColumn('sub_elaboration');
        });
    }
};
