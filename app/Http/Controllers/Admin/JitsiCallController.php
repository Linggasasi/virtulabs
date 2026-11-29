<?php

namespace App\Http\Controllers\Admin;

use App\Enums\JitsiCallStatus;
use App\Http\Controllers\Controller;
use App\Models\JitsiCall;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JitsiCallController extends Controller
{
    public function index(): View
    {
        JitsiCall::query()
            ->where('status', JitsiCallStatus::Ringing->value)
            ->where('created_at', '<', now()->subSeconds(120))
            ->update([
                'status' => JitsiCallStatus::Missed->value,
                'ended_at' => now(),
            ]);

        $ringingCalls = JitsiCall::query()
            ->with(['student:id,name,email', 'experiment:id,title'])
            ->where('status', JitsiCallStatus::Ringing->value)
            ->orderBy('created_at')
            ->get();

        $activeCalls = JitsiCall::query()
            ->with(['student:id,name,email', 'admin:id,name', 'experiment:id,title'])
            ->where('status', JitsiCallStatus::Accepted->value)
            ->latest('started_at')
            ->get();

        $recentCalls = JitsiCall::query()
            ->with(['student:id,name,email', 'admin:id,name', 'experiment:id,title'])
            ->whereIn('status', [
                JitsiCallStatus::Rejected->value,
                JitsiCallStatus::Cancelled->value,
                JitsiCallStatus::Missed->value,
                JitsiCallStatus::Ended->value,
            ])
            ->latest('updated_at')
            ->limit(20)
            ->get();

        return view('admin.jitsi.index', [
            'ringingCalls' => $ringingCalls,
            'activeCalls' => $activeCalls,
            'recentCalls' => $recentCalls,
        ]);
    }

    public function pending(): JsonResponse
    {
        JitsiCall::query()
            ->where('status', JitsiCallStatus::Ringing->value)
            ->where('created_at', '<', now()->subSeconds(120))
            ->update([
                'status' => JitsiCallStatus::Missed->value,
                'ended_at' => now(),
            ]);

        $calls = JitsiCall::query()
            ->with(['student:id,name,email', 'experiment:id,title'])
            ->where('status', JitsiCallStatus::Ringing->value)
            ->orderBy('created_at')
            ->get()
            ->map(static function (JitsiCall $call): array {
                return [
                    'id' => $call->id,
                    'call_id' => $call->call_id,
                    'room_name' => $call->room_name,
                    'caller_name' => $call->caller_name,
                    'student_id' => $call->student_id,
                    'student_email' => $call->student?->email,
                    'experiment_title' => $call->experiment?->title,
                    'topic' => $call->topic,
                    'notes' => $call->notes,
                    'status' => $call->status->value,
                    'waiting_seconds' => max(0, (int) $call->created_at?->diffInSeconds(now())),
                    'created_at' => $call->created_at?->toIso8601String(),
                    'accept_url' => route('admin.jitsi.accept', $call),
                    'reject_url' => route('admin.jitsi.reject', $call),
                    'ignore_url' => route('admin.jitsi.ignore', $call),
                ];
            })
            ->values();

        return response()->json([
            'calls' => $calls,
            'count' => $calls->count(),
        ]);
    }

    public function accept(Request $request, JitsiCall $call): JsonResponse
    {
        $updated = JitsiCall::query()
            ->where('id', $call->id)
            ->where('status', JitsiCallStatus::Ringing->value)
            ->update([
                'status' => JitsiCallStatus::Accepted->value,
                'admin_id' => $request->user()->id,
                'started_at' => now(),
            ]);

        if ($updated === 0) {
            return response()->json([
                'message' => 'Panggilan sudah tidak berstatus menunggu.',
                'status' => $call->fresh()->status->value,
            ], 409);
        }

        return response()->json([
            'status' => JitsiCallStatus::Accepted->value,
            'room_name' => $call->room_name,
            'room_url' => route('admin.jitsi.room', $call),
        ]);
    }

    public function reject(Request $request, JitsiCall $call): JsonResponse
    {
        $validated = $request->validate([
            'reject_reason' => ['nullable', 'string', 'max:255'],
        ]);

        $updated = JitsiCall::query()
            ->where('id', $call->id)
            ->where('status', JitsiCallStatus::Ringing->value)
            ->update([
                'status' => JitsiCallStatus::Rejected->value,
                'admin_id' => $request->user()->id,
                'reject_reason' => $validated['reject_reason'] ?? 'Admin sedang tidak tersedia saat ini.',
                'ended_at' => now(),
            ]);

        if ($updated === 0) {
            return response()->json([
                'message' => 'Panggilan sudah tidak berstatus menunggu.',
                'status' => $call->fresh()->status->value,
            ], 409);
        }

        return response()->json([
            'status' => JitsiCallStatus::Rejected->value,
        ]);
    }

    public function ignore(Request $request, JitsiCall $call): JsonResponse
    {
        $updated = JitsiCall::query()
            ->where('id', $call->id)
            ->where('status', JitsiCallStatus::Ringing->value)
            ->update([
                'status' => JitsiCallStatus::Missed->value,
                'admin_id' => $request->user()->id,
                'ended_at' => now(),
            ]);

        if ($updated === 0) {
            return response()->json([
                'message' => 'Panggilan sudah tidak berstatus menunggu.',
                'status' => $call->fresh()->status->value,
            ], 409);
        }

        return response()->json([
            'status' => JitsiCallStatus::Missed->value,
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

    public function room(JitsiCall $call): View
    {
        $call->loadMissing(['student:id,name,email', 'admin:id,name', 'experiment:id,title']);

        return view('admin.jitsi.room', [
            'call' => $call,
            'jitsiDomain' => (string) config('services.jitsi.domain', 'meet.jit.si'),
        ]);
    }
}
