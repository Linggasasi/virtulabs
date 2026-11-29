<?php

namespace App\Http\Controllers;

use App\Enums\JitsiCallStatus;
use App\Models\JitsiCall;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class JitsiCallController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'caller_name' => ['nullable', 'string', 'max:100'],
            'topic' => ['required', 'string', 'max:160'],
            'notes' => ['nullable', 'string', 'max:500'],
            'experiment_id' => ['nullable', 'integer', 'exists:experiments,id'],
        ]);

        $user = $request->user();
        $callId = (string) Str::uuid();
        $roomName = 'virtulabs-call-'.Str::lower(Str::random(10));

        $call = JitsiCall::query()->create([
            'call_id' => $callId,
            'room_name' => $roomName,
            'student_id' => $user?->id,
            'experiment_id' => $validated['experiment_id'] ?? null,
            'caller_name' => trim((string) ($validated['caller_name'] ?? '')) ?: ($user?->name ?? 'Siswa VirtuLabs'),
            'topic' => $validated['topic'],
            'notes' => $validated['notes'] ?? null,
            'status' => JitsiCallStatus::Ringing,
        ]);

        return response()->json([
            'call' => [
                'id' => $call->id,
                'call_id' => $call->call_id,
                'room_name' => $call->room_name,
                'caller_name' => $call->caller_name,
                'topic' => $call->topic,
                'status' => $call->status->value,
                'created_at' => $call->created_at?->toIso8601String(),
            ],
            'jitsi_domain' => (string) config('services.jitsi.domain', 'meet.jit.si'),
        ], 201);
    }

    public function status(JitsiCall $call): JsonResponse
    {
        if ($call->status === JitsiCallStatus::Ringing && $call->created_at?->lt(now()->subSeconds(120))) {
            $call->update([
                'status' => JitsiCallStatus::Missed,
                'ended_at' => now(),
            ]);
            $call->refresh();
        }

        $call->loadMissing('admin:id,name');

        return response()->json([
            'id' => $call->id,
            'call_id' => $call->call_id,
            'room_name' => $call->room_name,
            'status' => $call->status->value,
            'reject_reason' => $call->reject_reason,
            'admin_name' => $call->admin?->name,
            'started_at' => $call->started_at?->toIso8601String(),
            'ended_at' => $call->ended_at?->toIso8601String(),
            'jitsi_domain' => (string) config('services.jitsi.domain', 'meet.jit.si'),
        ]);
    }

    public function cancel(JitsiCall $call): JsonResponse
    {
        $updated = JitsiCall::query()
            ->where('id', $call->id)
            ->where('status', JitsiCallStatus::Ringing->value)
            ->update([
                'status' => JitsiCallStatus::Cancelled->value,
                'ended_at' => now(),
            ]);

        if ($updated === 0) {
            return response()->json([
                'message' => 'Panggilan sudah diproses dan tidak dapat dibatalkan.',
                'status' => $call->fresh()->status->value,
            ], 409);
        }

        return response()->json([
            'status' => JitsiCallStatus::Cancelled->value,
        ]);
    }

    public function end(JitsiCall $call): JsonResponse
    {
        if (in_array($call->status, [JitsiCallStatus::Ringing, JitsiCallStatus::Accepted], true)) {
            $call->update([
                'status' => JitsiCallStatus::Ended,
                'ended_at' => now(),
            ]);
        }

        return response()->json([
            'status' => $call->fresh()->status->value,
        ]);
    }
}
