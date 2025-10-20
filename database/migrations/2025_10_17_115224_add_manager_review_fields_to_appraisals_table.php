<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('appraisals', function (Blueprint $table) {
            $table->integer('manager_overall_rating')->nullable()->after('manager_comments');
            $table->text('development_recommendations')->nullable()->after('manager_overall_rating');
            $table->boolean('recommend_for_promotion')->default(false)->after('development_recommendations');
        });
    }

    public function down(): void
    {
        Schema::table('appraisals', function (Blueprint $table) {
            $table->dropColumn(['manager_overall_rating', 'development_recommendations', 'recommend_for_promotion']);
        });
    }
};