<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('competencies', function (Blueprint $table) {
            // Add new columns for detailed competency structure
            if (!Schema::hasColumn('competencies', 'assessment_of_performance')) {
                $table->text('assessment_of_performance')->nullable()->after('description');
            }
            if (!Schema::hasColumn('competencies', 'weightage')) {
                $table->decimal('weightage', 5, 2)->nullable()->after('assessment_of_performance');
            }
            if (!Schema::hasColumn('competencies', 'rating')) {
                $table->integer('rating')->nullable()->after('weightage');
            }
            if (!Schema::hasColumn('competencies', 'manager_rating')) {
                $table->integer('manager_rating')->nullable()->after('rating');
            }
        });
    }

    public function down(): void
    {
        Schema::table('competencies', function (Blueprint $table) {
            $columns = ['assessment_of_performance', 'weightage', 'rating', 'manager_rating'];
            foreach ($columns as $column) {
                if (Schema::hasColumn('competencies', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};