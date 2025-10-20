<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('managerial_skills', function (Blueprint $table) {
            $table->id();
            $table->foreignId('appraisal_id')->constrained('appraisals')->cascadeOnDelete();
            $table->string('competency');
            $table->text('assessment_of_performance');
            $table->decimal('weightage', 5, 2); // percentage 0-100
            $table->integer('rating'); // 1-5 scale
            $table->integer('manager_rating')->nullable(); // manager's rating (for self-review)
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('managerial_skills');
    }
};