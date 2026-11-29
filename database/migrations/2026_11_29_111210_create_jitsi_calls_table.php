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
        Schema::create('jitsi_calls', function (Blueprint $table) {
            $table->id();
            $table->uuid('call_id')->unique();
            $table->string('room_name')->unique();
            $table->foreignId('student_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('admin_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('experiment_id')->nullable()->constrained('experiments')->nullOnDelete();
            $table->string('caller_name');
            $table->string('topic');
            $table->text('notes')->nullable();
            $table->string('status')->default('ringing')->index();
            $table->string('reject_reason')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('ended_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jitsi_calls');
    }
};
