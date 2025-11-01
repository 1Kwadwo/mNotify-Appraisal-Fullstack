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
        // Add CEO rating fields to KPIs table
        Schema::table('k_p_i_s', function (Blueprint $table) {
            $table->integer('ceo_rating')->nullable()->after('manager_rating');
        });

        // Add CEO rating fields to Competencies table
        Schema::table('competencies', function (Blueprint $table) {
            $table->integer('ceo_rating')->nullable()->after('manager_rating');
        });

        // Add CEO rating fields to Managerial Skills table
        Schema::table('managerial_skills', function (Blueprint $table) {
            $table->integer('ceo_rating')->nullable()->after('manager_rating');
        });

        // Add CEO assessment fields to Appraisals table
        Schema::table('appraisals', function (Blueprint $table) {
            $table->integer('ceo_overall_rating')->nullable()->after('hr_overall_rating');
            $table->string('performance_recommendation')->nullable()->after('ceo_overall_rating');
            $table->text('strategic_notes')->nullable()->after('ceo_comments');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('k_p_i_s', function (Blueprint $table) {
            $table->dropColumn('ceo_rating');
        });

        Schema::table('competencies', function (Blueprint $table) {
            $table->dropColumn('ceo_rating');
        });

        Schema::table('managerial_skills', function (Blueprint $table) {
            $table->dropColumn('ceo_rating');
        });

        Schema::table('appraisals', function (Blueprint $table) {
            $table->dropColumn(['ceo_overall_rating', 'performance_recommendation', 'strategic_notes']);
        });
    }
};