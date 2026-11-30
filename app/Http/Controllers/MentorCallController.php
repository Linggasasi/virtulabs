<?php

namespace App\Http\Controllers;

use App\Models\MentorCall;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class MentorCallController extends Controller
{
    public function index(Request $request): View
    {
        $activeRooms = MentorCall::query()
            ->whereIn('status', ['waiting', 'active'])
            ->latest()
            ->limit(8)
            ->get(['id', 'room_code', 'student_name', 'topic', 'status', 'created_at']);

        return view('mentor-call.index', [
            'initialTopic' => $request->string('topic')->toString(),
            'initialRoom' => $request->string('room')->toString(),
            'activeRooms' => $activeRooms,
        ]);
    }

    public function pending(): JsonResponse
    {
        $rooms = MentorCall::query()
            ->where('status', 'waiting')
            ->latest()
            ->limit(10)
            ->get(['room_code', 'student_name', 'topic', 'notes', 'created_at']);

        return response()->json([
            'rooms' => $rooms->map(fn (MentorCall $room): array => [
                'room_code' => $room->room_code,
                'student_name' => $room->student_name,
                'topic' => $room->topic,
                'notes' => $room->notes,
                'created_at_human' => $room->created_at?->diffForHumans(),
            ]),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'student_name' => ['nullable', 'string', 'max:120'],
            'topic' => ['required', 'string', 'max:160'],
            'notes' => ['nullable', 'string', 'max:500'],
            'offer_sdp' => ['nullable', 'string'],
        ]);

        $roomCode = $this->generateUniqueRoomCode();
        $user = $request->user();

        $call = MentorCall::query()->create([
            'room_code' => $roomCode,
            'student_id' => $user?->id,
            'student_name' => $validated['student_name'] ?: ($user?->name ?? 'Siswa VirtuLabs'),
            'topic' => $validated['topic'],
            'notes' => $validated['notes'] ?? null,
            'status' => 'waiting',
            'offer_sdp' => $validated['offer_sdp'] ?? null,
            'caller_ice_candidates' => [],
            'callee_ice_candidates' => [],
        ]);

        return response()->json([
            'room' => $this->serializeCall($call),
        ], 201);
    }

    public function show(string $roomCode): JsonResponse
    {
        $call = MentorCall::query()
            ->where('room_code', strtoupper($roomCode))
            ->firstOrFail();

        return response()->json([
            'room' => $this->serializeCall($call),
        ]);
    }

    public function signal(Request $request, string $roomCode): JsonResponse
    {
        $call = MentorCall::query()
            ->where('room_code', strtoupper($roomCode))
            ->firstOrFail();

        if ($call->status === 'ended') {
            return response()->json([
                'message' => 'Sesi panggilan ini sudah berakhir.',
                'room' => $this->serializeCall($call),
            ], 409);
        }

        $validated = $request->validate([
            'role' => ['required', 'in:caller,callee'],
            'offer_sdp' => ['nullable', 'string'],
            'answer_sdp' => ['nullable', 'string'],
            'candidate' => ['nullable', 'array'],
        ]);

        if (! empty($validated['offer_sdp'])) {
            $call->offer_sdp = $validated['offer_sdp'];
        }

        if (! empty($validated['answer_sdp'])) {
            $call->answer_sdp = $validated['answer_sdp'];
            $call->status = 'active';
            if ($request->user()) {
                $call->mentor_id = $request->user()->id;
            }
        }

        if (! empty($validated['candidate'])) {
            if ($validated['role'] === 'caller') {
                $candidates = $call->caller_ice_candidates ?? [];
                $candidates[] = $validated['candidate'];
                $call->caller_ice_candidates = $candidates;
            } else {
                $candidates = $call->callee_ice_candidates ?? [];
                $candidates[] = $validated['candidate'];
                $call->callee_ice_candidates = $candidates;
            }
        }

        $call->save();

        return response()->json([
            'room' => $this->serializeCall($call),
        ]);
    }

    public function end(string $roomCode): JsonResponse
    {
        $call = MentorCall::query()
            ->where('room_code', strtoupper($roomCode))
            ->firstOrFail();

        $call->update([
            'status' => 'ended',
            'ended_at' => now(),
        ]);

        return response()->json([
            'room' => $this->serializeCall($call),
        ]);
    }

    private function generateUniqueRoomCode(): string
    {
        do {
            $code = 'VLAB-'.strtoupper(Str::random(4));
        } while (MentorCall::query()->where('room_code', $code)->exists());

        return $code;
    }

    /**
     * @return array<string, mixed>
     */
    private function serializeCall(MentorCall $call): array
    {
        return [
            'room_code' => $call->room_code,
            'student_name' => $call->student_name,
            'topic' => $call->topic,
            'notes' => $call->notes,
            'status' => $call->status,
            'offer_sdp' => $call->offer_sdp,
            'answer_sdp' => $call->answer_sdp,
            'caller_ice_candidates' => $call->caller_ice_candidates ?? [],
            'callee_ice_candidates' => $call->callee_ice_candidates ?? [],
            'created_at' => $call->created_at?->toIso8601String(),
            'ended_at' => $call->ended_at?->toIso8601String(),
        ];
    }
}
