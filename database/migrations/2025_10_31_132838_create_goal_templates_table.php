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
        Schema::create('goal_templates', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // e.g., "Q1 2025 Goals"
            $table->string('period'); // e.g., "Q1 2025"
            $table->text('description')->nullable();
            $table->text('instructions')->nullable(); // Instructions for employees
            $table->datetime('start_date'); // When employees can start filling
            $table->datetime('deadline'); // Submission deadline
            $table->boolean('is_active')->default(false); // HR controls activation
            $table->boolean('is_published')->default(false); // HR publishes to employees
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('goal_templates');
    }
};