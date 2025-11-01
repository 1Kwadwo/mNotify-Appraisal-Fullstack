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
        Schema::table('competencies', function (Blueprint $table) {
            // Only add appraisal_id if it doesn't already exist
            if (!Schema::hasColumn('competencies', 'appraisal_id')) {
                $table->unsignedBigInteger('appraisal_id')->after('id');
                $table->foreign('appraisal_id')->references('id')->on('appraisals')->onDelete('cascade');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('competencies', function (Blueprint $table) {
            // Only drop if the column exists and was added by this migration
            if (Schema::hasColumn('competencies', 'appraisal_id')) {
                $table->dropForeign(['appraisal_id']);
                $table->dropColumn('appraisal_id');
            }
        });
    }
};
