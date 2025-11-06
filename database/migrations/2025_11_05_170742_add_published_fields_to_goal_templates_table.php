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
        Schema::table('goal_templates', function (Blueprint $table) {
            // Check if columns don't already exist before adding them
            if (!Schema::hasColumn('goal_templates', 'published_at')) {
                $table->timestamp('published_at')->nullable()->after('is_published');
            }
            if (!Schema::hasColumn('goal_templates', 'published_by')) {
                $table->unsignedBigInteger('published_by')->nullable()->after('published_at');
            }
            if (!Schema::hasColumn('goal_templates', 'publish_message')) {
                $table->text('publish_message')->nullable()->after('published_by');
            }
            
            // Add foreign key for published_by if it doesn't exist
            if (!Schema::hasColumn('goal_templates', 'published_by')) {
                $table->foreign('published_by')->references('id')->on('users')->nullOnDelete();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('goal_templates', function (Blueprint $table) {
            if (Schema::hasColumn('goal_templates', 'published_by')) {
                $table->dropForeign(['published_by']);
                $table->dropColumn(['published_at', 'published_by', 'publish_message']);
            }
        });
    }
};