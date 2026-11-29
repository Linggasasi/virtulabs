<?php

namespace App\Http\Controllers;

use App\Models\Laboratory;
use App\Models\User;
use App\Services\JitsiTokenService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JitsiVideoCallController extends Controller
{
    public function general(Request $request, JitsiTokenService $tokenService): View
    {
        return $this->showMeeting(
            $request,
            $tokenService,
            'virtulabs-general',
            'Video Call Regular',
            null,
        );
    }

    public function laboratory(
        Request $request,
        Laboratory $laboratory,
        JitsiTokenService $tokenService,
    ): View {
        return $this->showMeeting(
            $request,
            $tokenService,
            'virtulabs-lab-'.$laboratory->slug,
            'Video Call · '.$laboratory->name,
            $laboratory,
        );
    }

    private function showMeeting(
        Request $request,
        JitsiTokenService $tokenService,
        string $roomName,
        string $title,
        ?Laboratory $laboratory,
    ): View {
        $user = $request->user();
        abort_unless($user instanceof User, 401);

        $domain = (string) config('services.jitsi.domain');
        $jitsiRoomName = $tokenService->roomName($roomName);

        return view('video-calls.show', [
            'domain' => $domain,
            'jwt' => $tokenService->createToken($user, $jitsiRoomName),
            'laboratory' => $laboratory,
            'roomName' => $jitsiRoomName,
            'title' => $title,
            'subjectVideoSession' => null,
            'roleLabel' => null,
            'canEndSession' => false,
            'publicMeeting' => ! config('services.jitsi.jwt_enabled'),
        ]);
    }
}
