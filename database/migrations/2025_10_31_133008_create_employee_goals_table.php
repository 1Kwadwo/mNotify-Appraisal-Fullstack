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
        Schema::create('employee_goals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('goal_template_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->enum('status', ['draft', 'submitted', 'reviewed'])->default('draft');
            $table->datetime('submitted_at')->nullable();
            $table->text('hr_comments')->nullable(); // HR feedback on goals
            $table->datetime('hr_reviewed_at')->nullable();
            $table->timestamps();
            
            // Ensure one goal submission per employee per template
            $table->unique(['goal_template_id', 'user_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_goals');
    }
};