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
        Schema::create('appraisals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete(); // Employee
            $table->foreignId('template_id')->constrained('appraisal_templates')->cascadeOnDelete();
            $table->foreignId('manager_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('hr_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('ceo_id')->nullable()->constrained('users')->nullOnDelete();

            // Scores
            $table->decimal('kpi_score', 5, 2)->nullable();
            $table->decimal('competency_score', 5, 2)->nullable();
            $table->decimal('total_score', 5, 2)->nullable();

            // Workflow status
            $table->enum('status', [
                'draft',
                'submitted',
                'under_review',
                'returned',
                'manager_review',
                'hr_review',
                'ceo_review',
                'completed'
            ])->default('draft');

            // Comments
            $table->text('comments')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appraisals');
    }
};
