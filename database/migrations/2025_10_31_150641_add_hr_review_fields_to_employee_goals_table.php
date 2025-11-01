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
        Schema::table('employee_goals', function (Blueprint $table) {
            $table->enum('hr_status', ['pending', 'approved', 'revision_requested'])->default('pending')->after('status');
            $table->foreignId('hr_reviewed_by')->nullable()->constrained('users')->after('hr_reviewed_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employee_goals', function (Blueprint $table) {
            $table->dropForeign(['hr_reviewed_by']);
            $table->dropColumn(['hr_status', 'hr_reviewed_by']);
        });
    }
};