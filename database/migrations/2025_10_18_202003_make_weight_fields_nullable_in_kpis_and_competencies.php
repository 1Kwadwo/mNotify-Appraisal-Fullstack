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
        // Make weight field nullable in k_p_i_s table
        Schema::table('k_p_i_s', function (Blueprint $table) {
            $table->decimal('weight', 5, 2)->nullable()->change();
        });

        // Make weight field nullable in competencies table
        Schema::table('competencies', function (Blueprint $table) {
            $table->decimal('weight', 5, 2)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert weight field to NOT NULL in k_p_i_s table
        Schema::table('k_p_i_s', function (Blueprint $table) {
            $table->decimal('weight', 5, 2)->nullable(false)->change();
        });

        // Revert weight field to NOT NULL in competencies table
        Schema::table('competencies', function (Blueprint $table) {
            $table->decimal('weight', 5, 2)->nullable(false)->change();
        });
    }
};
