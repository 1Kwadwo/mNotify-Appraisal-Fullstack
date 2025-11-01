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
            // Add new Excel format fields
            $table->string('skill')->nullable()->after('appraisal_id'); // New skill name field
            $table->text('description')->nullable()->after('skill'); // Skill description
            $table->text('self_assessment')->nullable()->after('description'); // New self assessment field
            $table->decimal('weight', 5, 2)->nullable()->after('weightage'); // Legacy weight field for compatibility
            $table->integer('self_rating')->nullable()->after('rating'); // New self rating field
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('managerial_skills', function (Blueprint $table) {
            $table->dropColumn(['skill', 'description', 'self_assessment', 'weight', 'self_rating']);
        });
    }
};