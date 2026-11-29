<?php

namespace App\Http\Controllers;

use App\Models\SubjectVideoSession;
use App\Models\User;
use App\Services\JitsiTokenService;
use App\Services\SubjectVideoSessionService;
use App\UserRole;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SubjectVideoCallController extends Controller
{
    private const SUBJECTS = [
        'mechanics-3d' => 'Mekanika & Gerak',
        'electromagnetism-3d' => 'Listrik & Magnet',
        'optics-waves-3d' => 'Gelombang & Optik',
        'astronomy-3d' => 'Tata Surya & Astrofisika',
        'atomic-orbitals-3d' => 'Struktur Atom & Sistem Periodik',
        'molecular-geometry-3d' => 'Ikatan & Geometri Molekul',
        'organic-crystal-3d' => 'Kimia Organik & Kristalografi',
        'kinetics-equilibrium-3d' => 'Kinetika & Kesetimbangan Kimia',
        'cell-molecular-3d' => 'Biologi Sel & Molekuler',
        'human-anatomy-3d' => 'Anatomi & Fisiologi Manusia',
        'botany-ecology-3d' => 'Botani & Ekologi',
    ];

    public function join(
        Request $request,
        string $slug,
        SubjectVideoSessionService $sessions,
    ): RedirectResponse {
        $this->subjectName($slug);

        $user = $this->authenticatedUser($request);
        $role = $this->roleFor($user);

        $request->validate([
            'role' => ['required', Rule::in([$role])],
        ]);

        $session = $role === 'tutor'
            ? $sessions->startOrReuse($slug, $user)
            : $sessions->activeFor($slug);

        if ($session === null) {
            return back()->withErrors([
                'session' => 'Belum ada sesi aktif. Hubungi tutor untuk memulai video call.',
            ]);
        }

        return redirect()->route('subject-video-calls.prejoin', [
            'slug' => $slug,
            'session' => $session,
        ]);
    }

    public function prejoin(
        Request $request,
        string $slug,
        SubjectVideoSession $session,
    ): View {
        $subjectName = $this->subjectName($slug);
        $user = $this->authenticatedUser($request);
        $this->ensureActiveSessionBelongsToSubject($session, $slug);

        return view('video-calls.prejoin', [
            'roleLabel' => $this->roleLabelFor($user),
            'session' => $session,
            'subjectName' => $subjectName,
            'slug' => $slug,
        ]);
    }

    public function meeting(
        Request $request,
        string $slug,
        SubjectVideoSession $session,
        JitsiTokenService $tokenService,
    ): View {
        $subjectName = $this->subjectName($slug);
        $user = $this->authenticatedUser($request);
        $this->ensureActiveSessionBelongsToSubject($session, $slug);

        $domain = (string) config('services.jitsi.domain');
        $roomName = $tokenService->roomName($session->roomName());
        $role = $this->roleFor($user);

        return view('video-calls.show', [
            'domain' => $domain,
            'jwt' => $tokenService->createToken(
                $user,
                $roomName,
                $role === 'tutor' && $user->role === UserRole::Administrator,
            ),
            'laboratory' => null,
            'roomName' => $roomName,
            'title' => 'Video Call '.$subjectName,
            'subjectVideoSession' => $session,
            'subjectSlug' => $slug,
            'roleLabel' => $this->roleLabelFor($user),
            'canEndSession' => $session->started_by === $user->getKey(),
            'publicMeeting' => ! config('services.jitsi.jwt_enabled'),
            'subjectName' => $subjectName,
        ]);
    }

    public function enter(
        Request $request,
        string $slug,
        SubjectVideoSession $session,
    ): RedirectResponse {
        $this->authenticatedUser($request);
        $this->ensureActiveSessionBelongsToSubject($session, $slug);

        return redirect()->route('subject-video-calls.meeting', [
            'slug' => $slug,
            'session' => $session,
        ]);
    }

    public function end(
        Request $request,
        SubjectVideoSession $session,
        SubjectVideoSessionService $sessions,
    ): RedirectResponse {
        $user = $this->authenticatedUser($request);

        abort_unless(
            $user->role === UserRole::Administrator
                && $session->started_by === $user->getKey()
                && $session->status === 'active',
            403,
        );

        $sessions->end($session);

        return redirect()
            ->route('virtulab.lab', $session->subject_slug)
            ->with('status', 'Sesi video call telah diakhiri.');
    }

    private function authenticatedUser(Request $request): User
    {
        $user = $request->user();
        abort_unless($user instanceof User, 401);

        return $user;
    }

    private function ensureActiveSessionBelongsToSubject(
        SubjectVideoSession $session,
        string $slug,
    ): void {
        abort_unless(
            array_key_exists($slug, self::SUBJECTS)
                && $session->subject_slug === $slug
                && $session->active_subject_slug === $slug
                && $session->status === 'active',
            404,
        );
    }

    private function subjectName(string $slug): string
    {
        abort_unless(array_key_exists($slug, self::SUBJECTS), 404);

        return self::SUBJECTS[$slug];
    }

    private function roleFor(User $user): string
    {
        return match ($user->role) {
            UserRole::Administrator => 'tutor',
            UserRole::Student => 'student',
        };
    }

    private function roleLabelFor(User $user): string
    {
        return $this->roleFor($user) === 'tutor'
            ? 'Tutor / Specialist'
            : 'Student';
    }
}
