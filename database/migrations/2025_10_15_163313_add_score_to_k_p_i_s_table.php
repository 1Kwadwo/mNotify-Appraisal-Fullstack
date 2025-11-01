<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('k_p_i_s', function (Blueprint $table) {
            if (!Schema::hasColumn('k_p_i_s', 'score')) {
                $table->decimal('score', 5, 2)->default(0)->after('weight');
            }
        });
    }

    public function down(): void
    {
        Schema::table('k_p_i_s', function (Blueprint $table) {
            $table->dropColumn('score');
        });
    }
};
