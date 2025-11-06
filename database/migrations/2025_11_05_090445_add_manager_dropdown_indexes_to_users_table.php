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
        Schema::table('users', function (Blueprint $table) {
            // Add indexes for better manager dropdown performance
            $table->index(['role', 'name'], 'users_role_name_index');
            $table->index(['role', 'department'], 'users_role_department_index');
            $table->index(['manager_id'], 'users_manager_id_index');
            $table->index(['name', 'email'], 'users_name_email_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex('users_role_name_index');
            $table->dropIndex('users_role_department_index');
            $table->dropIndex('users_manager_id_index');
            $table->dropIndex('users_name_email_index');
        });
    }
};