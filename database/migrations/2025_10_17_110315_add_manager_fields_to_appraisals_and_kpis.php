<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('appraisals', function (Blueprint $table) {
            $table->text('manager_comments')->nullable()->after('comments');
        });
        
        Schema::table('k_p_i_s', function (Blueprint $table) {
            $table->integer('manager_rating')->nullable()->after('rating');
        });
    }

    public function down(): void
    {
        Schema::table('appraisals', function (Blueprint $table) {
            $table->dropColumn('manager_comments');
        });
        
        Schema::table('k_p_i_s', function (Blueprint $table) {
            $table->dropColumn('manager_rating');
        });
    }
};