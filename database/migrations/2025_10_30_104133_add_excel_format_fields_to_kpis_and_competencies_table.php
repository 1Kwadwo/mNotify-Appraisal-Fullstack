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
        // Add Excel format fields to KPIs table
        Schema::table('k_p_i_s', function (Blueprint $table) {
            if (!Schema::hasColumn('k_p_i_s', 'weightage')) {
                $table->decimal('weightage', 5, 2)->nullable()->after('weight');
            }
            if (!Schema::hasColumn('k_p_i_s', 'manager_rating')) {
                $table->integer('manager_rating')->nullable()->after('rating');
            }
        });

        // Add Excel format fields to Competencies table
        Schema::table('competencies', function (Blueprint $table) {
            if (!Schema::hasColumn('competencies', 'competency_name')) {
                $table->string('competency_name')->nullable()->after('name');
            }
            if (!Schema::hasColumn('competencies', 'weightage')) {
                $table->decimal('weightage', 5, 2)->nullable()->after('weight');
            }
            if (!Schema::hasColumn('competencies', 'self_assessment')) {
                $table->text('self_assessment')->nullable()->after('assessment_of_performance');
            }
            if (!Schema::hasColumn('competencies', 'self_rating')) {
                $table->integer('self_rating')->nullable()->after('rating');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('k_p_i_s', function (Blueprint $table) {
            $columns = ['weightage', 'manager_rating'];
            foreach ($columns as $column) {
                if (Schema::hasColumn('k_p_i_s', $column)) {
                    $table->dropColumn($column);
                }
            }
        });

        Schema::table('competencies', function (Blueprint $table) {
            $columns = ['competency_name', 'weightage', 'self_assessment', 'self_rating'];
            foreach ($columns as $column) {
                if (Schema::hasColumn('competencies', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};