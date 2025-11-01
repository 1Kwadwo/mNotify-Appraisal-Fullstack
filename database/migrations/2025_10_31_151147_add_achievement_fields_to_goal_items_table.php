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
        Schema::table('goal_items', function (Blueprint $table) {
            // Achievement tracking fields for appraisal
            $table->enum('achievement_status', ['pending', 'achieved', 'partially_achieved', 'not_achieved'])->default('pending')->after('weightage');
            $table->integer('achievement_percentage')->default(0)->after('achievement_status');
            $table->text('achievement_comments')->nullable()->after('achievement_percentage');
            $table->integer('self_rating')->default(0)->after('achievement_comments'); // 1-5 rating
            $table->text('achievement_evidence')->nullable()->after('self_rating');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('goal_items', function (Blueprint $table) {
            $table->dropColumn([
                'achievement_status',
                'achievement_percentage', 
                'achievement_comments',
                'self_rating',
                'achievement_evidence'
            ]);
        });
    }
};