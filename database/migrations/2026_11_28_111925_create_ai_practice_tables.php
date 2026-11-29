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
        Schema::create('ai_practice_usages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('practice_session_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('used_count')->default(0);
            $table->unsignedSmallInteger('max_count')->default(3);
            $table->timestamps();

            $table->unique(['user_id', 'practice_session_id']);
        });

        Schema::create('ai_practice_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('practice_session_id')->constrained()->cascadeOnDelete();
            $table->string('status', 16)->default('pending');
            $table->timestamp('expires_at');
            $table->timestamps();

            $table->index(['practice_session_id', 'status', 'expires_at']);
        });

        Schema::create('ai_practice_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('practice_session_id')->constrained()->cascadeOnDelete();
            $table->string('role', 16);
            $table->longText('content');
            $table->string('status', 32)->nullable();
            $table->timestamps();

            $table->index(['practice_session_id', 'id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ai_practice_messages');
        Schema::dropIfExists('ai_practice_attempts');
        Schema::dropIfExists('ai_practice_usages');
    }
};
