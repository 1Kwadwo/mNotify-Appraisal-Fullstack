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
        Schema::table('appraisals', function (Blueprint $table) {
            // Add workflow status fields
            $table->boolean('is_editable_by_employee')->default(true)->after('status');
            $table->timestamp('returned_to_employee_at')->nullable()->after('is_editable_by_employee');
            $table->text('return_reason')->nullable()->after('returned_to_employee_at');
            $table->integer('returned_by_manager_id')->nullable()->after('return_reason');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('appraisals', function (Blueprint $table) {
            $table->dropColumn([
                'is_editable_by_employee',
                'returned_to_employee_at', 
                'return_reason',
                'returned_by_manager_id'
            ]);
        });
    }
};