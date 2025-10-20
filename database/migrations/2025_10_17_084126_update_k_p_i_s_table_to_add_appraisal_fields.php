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
        Schema::table('k_p_i_s', function (Blueprint $table) {
            if (!Schema::hasColumn('k_p_i_s', 'objective')) {
                $table->text('objective')->nullable();
            }
            if (!Schema::hasColumn('k_p_i_s', 'key_results')) {
                $table->text('key_results')->nullable();
            }
            if (!Schema::hasColumn('k_p_i_s', 'assessment_of_performance')) {
                $table->text('assessment_of_performance')->nullable();
            }
            if (!Schema::hasColumn('k_p_i_s', 'weight')) {
                $table->decimal('weight', 5, 2)->nullable();
            }
            if (!Schema::hasColumn('k_p_i_s', 'rating')) {
                $table->decimal('rating', 5, 2)->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('k_p_i_s', function (Blueprint $table) {
            $columns = ['objective', 'key_results', 'assessment_of_performance', 'weight', 'rating'];
            foreach ($columns as $column) {
                if (Schema::hasColumn('k_p_i_s', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
