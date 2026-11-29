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
        Schema::table('practice_sessions', function (Blueprint $table) {
            $table->timestamp('practice_completed_at')->nullable();
        });

        Schema::table('ai_practice_attempts', function (Blueprint $table) {
            $table->string('quota_source', 16)->default('session');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ai_practice_attempts', function (Blueprint $table) {
            $table->dropColumn('quota_source');
        });

        Schema::table('practice_sessions', function (Blueprint $table) {
            $table->dropColumn('practice_completed_at');
        });
    }
};
