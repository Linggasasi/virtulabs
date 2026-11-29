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
        Schema::create('module_assessments', function (Blueprint $table) {
            $table->id();
            $table->string('module_slug', 50);
            $table->string('type', 16);
            $table->text('question_text');
            $table->json('options');
            $table->string('correct_option', 1);
            $table->timestamps();

            $table->index(['module_slug', 'type', 'id']);
        });

        Schema::create('student_assessment_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('module_slug', 50);
            $table->unsignedTinyInteger('pretest_score')->nullable();
            $table->unsignedTinyInteger('posttest_score')->nullable();
            $table->timestamp('pretest_submitted_at')->nullable();
            $table->timestamp('posttest_submitted_at')->nullable();
            $table->boolean('is_reward_claimed')->default(false);
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'module_slug']);
        });

        Schema::create('user_ai_tokens', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->unsignedInteger('balance')->default(0);
            $table->unsignedInteger('total_earned')->default(0);
            $table->timestamps();
        });

        Schema::create('ai_token_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('type', 32);
            $table->integer('amount');
            $table->string('reference_id', 191);
            $table->string('description');
            $table->timestamps();

            $table->unique(['user_id', 'type', 'reference_id']);
            $table->index(['user_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ai_token_transactions');
        Schema::dropIfExists('user_ai_tokens');
        Schema::dropIfExists('student_assessment_attempts');
        Schema::dropIfExists('module_assessments');
    }
};
