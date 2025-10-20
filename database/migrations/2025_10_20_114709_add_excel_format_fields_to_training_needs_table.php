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
        Schema::table('training_needs', function (Blueprint $table) {
            // Check if columns exist before adding them
            if (!Schema::hasColumn('training_needs', 'skill_area')) {
                $table->string('skill_area')->nullable()->after('appraisal_id');
            }
            if (!Schema::hasColumn('training_needs', 'current_level')) {
                $table->string('current_level', 100)->nullable()->after('skill_area');
            }
            if (!Schema::hasColumn('training_needs', 'target_level')) {
                $table->string('target_level', 100)->nullable()->after('current_level');
            }
            if (!Schema::hasColumn('training_needs', 'priority')) {
                $table->enum('priority', ['High', 'Medium', 'Low'])->default('Medium')->after('target_level');
            }
            
            // Make existing fields nullable to support both formats
            $table->text('weaknesses_identified')->nullable()->change();
            $table->text('intervention_strategies')->nullable()->change();
            $table->date('deadline')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('training_needs', function (Blueprint $table) {
            // Remove new Excel format fields
            $table->dropColumn(['skill_area', 'current_level', 'target_level', 'priority']);
            
            // Restore original constraints
            $table->text('weaknesses_identified')->nullable(false)->change();
            $table->text('intervention_strategies')->nullable(false)->change();
            $table->date('deadline')->nullable(false)->change();
        });
    }
};
