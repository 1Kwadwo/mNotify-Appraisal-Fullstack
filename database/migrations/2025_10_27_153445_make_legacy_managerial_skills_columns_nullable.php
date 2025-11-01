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
        Schema::table('managerial_skills', function (Blueprint $table) {
            // Make legacy columns nullable for backward compatibility
            $table->string('competency')->nullable()->change();
            $table->text('assessment_of_performance')->nullable()->change();
            $table->integer('rating')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('managerial_skills', function (Blueprint $table) {
            // Revert to NOT NULL (this might fail if there are null values)
            $table->string('competency')->nullable(false)->change();
            $table->text('assessment_of_performance')->nullable(false)->change();
            $table->integer('rating')->nullable(false)->change();
        });
    }
};