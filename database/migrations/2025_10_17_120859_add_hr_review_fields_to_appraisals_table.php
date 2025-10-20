<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('appraisals', function (Blueprint $table) {
            $table->text('hr_comments')->nullable()->after('development_recommendations');
            $table->integer('hr_overall_rating')->nullable()->after('hr_comments');
            $table->text('final_recommendation')->nullable()->after('hr_overall_rating');
            $table->decimal('salary_increase_percentage', 5, 2)->nullable()->after('final_recommendation');
            $table->boolean('promotion_recommendation')->default(false)->after('salary_increase_percentage');
            $table->boolean('performance_improvement_plan')->default(false)->after('promotion_recommendation');
            $table->decimal('training_budget_approved', 10, 2)->nullable()->after('performance_improvement_plan');
            $table->timestamp('completed_at')->nullable()->after('training_budget_approved');
        });
    }

    public function down(): void
    {
        Schema::table('appraisals', function (Blueprint $table) {
            $table->dropColumn([
                'hr_comments', 'hr_overall_rating', 'final_recommendation',
                'salary_increase_percentage', 'promotion_recommendation', 
                'performance_improvement_plan', 'training_budget_approved', 'completed_at'
            ]);
        });
    }
};