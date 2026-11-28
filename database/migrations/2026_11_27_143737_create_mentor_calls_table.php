<?php

use App\Models\User;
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
        Schema::create('mentor_calls', function (Blueprint $table) {
            $table->id();
            $table->string('room_code', 20)->unique();
            $table->foreignIdFor(User::class, 'student_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignIdFor(User::class, 'mentor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('student_name', 120)->default('Siswa VirtuLabs');
            $table->string('topic', 160)->default('Konsultasi Sains Umum');
            $table->text('notes')->nullable();
            $table->string('status', 20)->default('waiting')->index();
            $table->longText('offer_sdp')->nullable();
            $table->longText('answer_sdp')->nullable();
            $table->json('caller_ice_candidates')->nullable();
            $table->json('callee_ice_candidates')->nullable();
            $table->timestamp('ended_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mentor_calls');
    }
};
