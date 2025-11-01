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
        Schema::create('goal_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_goal_id')->constrained()->onDelete('cascade');
            $table->string('title'); // Goal title
            $table->text('description'); // Detailed goal description
            $table->text('success_criteria'); // How success will be measured
            $table->enum('priority', ['High', 'Medium', 'Low'])->default('Medium');
            $table->date('target_date'); // When goal should be achieved
            $table->enum('category', ['Performance', 'Development', 'Innovation', 'Leadership', 'Other'])->default('Performance');
            $table->decimal('weightage', 5, 2)->default(0); // Percentage weight (should total 100%)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('goal_items');
    }
};