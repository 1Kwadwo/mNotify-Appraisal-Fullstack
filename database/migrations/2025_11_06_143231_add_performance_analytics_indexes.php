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
        Schema::table('appraisals', function (Blueprint $table) {
            // Composite index for performance analytics queries (user_id + period)
            $table->index(['user_id', 'period'], 'appraisals_user_period_index');
            
            // Index for period-based queries across all users
            $table->index('period', 'appraisals_period_index');
            
            // Index for status-based filtering in analytics
            $table->index(['status', 'period'], 'appraisals_status_period_index');
            
            // Index for completed appraisals with scores
            $table->index(['user_id', 'status', 'completed_at'], 'appraisals_user_status_completed_index');
        });

        Schema::table('employee_goals', function (Blueprint $table) {
            // Composite index for OKR analytics queries (user_id + goal_template_id)
            $table->index(['user_id', 'goal_template_id'], 'employee_goals_user_template_index');
            
            // Index for status-based filtering
            $table->index(['status', 'submitted_at'], 'employee_goals_status_submitted_index');
            
            // Index for HR review queries
            $table->index(['hr_status', 'hr_reviewed_at'], 'employee_goals_hr_status_reviewed_index');
        });

        Schema::table('goal_items', function (Blueprint $table) {
            // Index for achievement status queries
            $table->index(['employee_goal_id', 'achievement_status'], 'goal_items_goal_achievement_index');
            
            // Index for performance calculations
            $table->index(['achievement_percentage', 'self_rating'], 'goal_items_performance_index');
        });

        Schema::table('goal_templates', function (Blueprint $table) {
            // Index for period-based template queries
            $table->index('period', 'goal_templates_period_index');
        });

        Schema::table('k_p_i_s', function (Blueprint $table) {
            // Index for appraisal-based KPI queries
            $table->index(['appraisal_id', 'rating'], 'kpis_appraisal_rating_index');
            
            // Index for manager rating queries
            $table->index(['appraisal_id', 'manager_rating'], 'kpis_appraisal_manager_rating_index');
        });

        Schema::table('competencies', function (Blueprint $table) {
            // Index for appraisal-based competency queries
            $table->index(['appraisal_id', 'rating'], 'competencies_appraisal_rating_index');
            
            // Index for manager rating queries
            $table->index(['appraisal_id', 'manager_rating'], 'competencies_appraisal_manager_rating_index');
        });

        Schema::table('training_needs', function (Blueprint $table) {
            // Index for appraisal-based training needs queries
            $table->index(['appraisal_id', 'priority'], 'training_needs_appraisal_priority_index');
            
            // Index for certificate completion tracking
            $table->index(['appraisal_id', 'certificate_path'], 'training_needs_appraisal_certificate_index');
        });

        Schema::table('managerial_skills', function (Blueprint $table) {
            // Index for appraisal-based managerial skills queries
            $table->index(['appraisal_id', 'self_rating'], 'managerial_skills_appraisal_rating_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('appraisals', function (Blueprint $table) {
            $table->dropIndex('appraisals_user_period_index');
            $table->dropIndex('appraisals_period_index');
            $table->dropIndex('appraisals_status_period_index');
            $table->dropIndex('appraisals_user_status_completed_index');
        });

        Schema::table('employee_goals', function (Blueprint $table) {
            $table->dropIndex('employee_goals_user_template_index');
            $table->dropIndex('employee_goals_status_submitted_index');
            $table->dropIndex('employee_goals_hr_status_reviewed_index');
        });

        Schema::table('goal_items', function (Blueprint $table) {
            $table->dropIndex('goal_items_goal_achievement_index');
            $table->dropIndex('goal_items_performance_index');
        });

        Schema::table('goal_templates', function (Blueprint $table) {
            $table->dropIndex('goal_templates_period_index');
        });

        Schema::table('k_p_i_s', function (Blueprint $table) {
            $table->dropIndex('kpis_appraisal_rating_index');
            $table->dropIndex('kpis_appraisal_manager_rating_index');
        });

        Schema::table('competencies', function (Blueprint $table) {
            $table->dropIndex('competencies_appraisal_rating_index');
            $table->dropIndex('competencies_appraisal_manager_rating_index');
        });

        Schema::table('training_needs', function (Blueprint $table) {
            $table->dropIndex('training_needs_appraisal_priority_index');
            $table->dropIndex('training_needs_appraisal_certificate_index');
        });

        Schema::table('managerial_skills', function (Blueprint $table) {
            $table->dropIndex('managerial_skills_appraisal_rating_index');
        });
    }
};