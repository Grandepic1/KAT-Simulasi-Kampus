<?php

namespace App\Http\Controllers;

use App\Models\CampusEvent;
use App\Models\GameSave;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class GameController extends Controller
{
    private const MAX_WEEK = 16;
    private const ACTION_POINTS = 10;

    public function index(): View
    {
        $save = $this->currentSave();

        return view('game', [
            'user' => Auth::user(),
            'save' => $save ? $this->serializeSave($save) : null,
            'leaderboard' => $this->leaderboard(),
            'majors' => $this->majors(),
        ]);
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'username' => ['required', 'alpha_dash', 'min:3', 'max:30', 'unique:users,username'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'username' => strtolower($validated['username']),
            'email' => strtolower($validated['username']).'@campus.local',
            'password' => Hash::make($validated['password']),
        ]);

        Auth::login($user);

        return redirect()->route('game.index');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt(['username' => strtolower($credentials['username']), 'password' => $credentials['password']])) {
            return back()->withErrors(['username' => 'Username atau password salah.'])->onlyInput('username');
        }

        $request->session()->regenerate();

        return redirect()->route('game.index');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('game.index');
    }

    public function start(Request $request): JsonResponse
    {
        $user = $this->requireUser();
        $validated = $request->validate([
            'major' => ['required', 'string', 'max:80'],
        ]);

        $save = GameSave::create([
            'user_id' => $user->id,
            'player_name' => $user->name,
            'major' => $validated['major'],
            'week' => 1,
            'gpa' => 3.00,
            'energy' => 100,
            'stress' => 20,
            'money' => 1000000,
            'relation' => 50,
            'action_points' => self::ACTION_POINTS,
            'assignments' => [],
            'achievements' => [],
            'history' => [[
                'week' => 1,
                'text' => 'Semester dimulai. Target: bertahan 16 minggu tanpa burnout.',
            ]],
        ]);

        return $this->payload($save, 'Game baru dimulai.');
    }

    public function action(Request $request, string $activity): JsonResponse
    {
        $save = $this->activeSave();

        if ($save->action_points <= 0) {
            return $this->payload($save, 'Action point habis. Akhiri minggu untuk lanjut.', 422);
        }

        $activities = $this->activities();
        abort_unless(isset($activities[$activity]), 404);

        $activityData = $activities[$activity];
        $message = $activityData['message'];
        $effect = $activityData['effect'];

        if ($activity === 'assignment') {
            [$effect, $message] = $this->handleAssignmentAction($save, $effect, $message);
        }

        $this->applyEffect($save, $effect);
        $this->maybeUnlockAchievement($save, $activity);
        $save->action_points -= 1;
        $this->pushHistory($save, $message);
        $this->checkInstantEnding($save);
        $save->save();

        return $this->payload($save, $message);
    }

    public function endWeek(Request $request): JsonResponse
    {
        $save = $this->activeSave();
        $event = CampusEvent::query()->inRandomOrder()->first();

        if (! $event) {
            return $this->payload($save, 'Belum ada event di database. Jalankan seeder dulu.', 422);
        }

        $request->session()->put('pending_event_id', $event->id);

        return response()->json([
            'save' => $this->serializeSave($save),
            'event' => $this->serializeEvent($event),
            'leaderboard' => $this->leaderboard(),
            'message' => 'Event mingguan muncul.',
        ]);
    }

    public function resolveEvent(Request $request): JsonResponse
    {
        $save = $this->activeSave();
        $validated = $request->validate([
            'choice' => ['required', 'in:a,b'],
        ]);

        $eventId = $request->session()->pull('pending_event_id');
        $event = CampusEvent::find($eventId);

        if (! $event) {
            return $this->payload($save, 'Tidak ada event yang menunggu dipilih.', 422);
        }

        $effect = $validated['choice'] === 'a' ? $event->effect_a : $event->effect_b;
        $choice = $validated['choice'] === 'a' ? $event->option_a : $event->option_b;

        $this->applyEffect($save, $effect);
        $this->pushHistory($save, "{$event->title}: {$choice}");
        $this->advanceWeek($save);
        $save->save();

        return $this->payload($save, 'Minggu selesai. Status sudah disimpan.');
    }

    public function state(): JsonResponse
    {
        $save = $this->currentSave();

        return response()->json([
            'save' => $save ? $this->serializeSave($save) : null,
            'leaderboard' => $this->leaderboard(),
        ]);
    }

    private function currentSave(): ?GameSave
    {
        if (! Auth::check()) {
            return null;
        }

        return GameSave::query()
            ->where('user_id', Auth::id())
            ->latest()
            ->first();
    }

    private function activeSave(): GameSave
    {
        $save = $this->currentSave();

        abort_if(! $save, 404, 'Save game tidak ditemukan.');
        abort_if($save->is_finished, 422, 'Game sudah selesai. Mulai semester baru untuk bermain lagi.');

        return $save;
    }

    private function requireUser(): User
    {
        abort_unless(Auth::check(), 401);

        /** @var User $user */
        $user = Auth::user();

        return $user;
    }

    private function handleAssignmentAction(GameSave $save, array $effect, string $message): array
    {
        $assignments = collect($save->assignments ?? [])->sortBy('weeks_left')->values();

        if ($assignments->isEmpty()) {
            $effect['gpa'] = 0.04;

            return [$effect, 'Kamu review materi dan merapikan catatan. IPK naik tipis.'];
        }

        $assignment = $assignments->shift();
        $save->assignments = $assignments->values()->all();
        $effect['gpa'] = 0.12;

        return [$effect, "Tugas {$assignment['title']} selesai sebelum deadline."];
    }

    private function advanceWeek(GameSave $save): void
    {
        $missed = [];
        $assignments = collect($save->assignments ?? [])
            ->map(function (array $assignment) {
                $assignment['weeks_left'] -= 1;

                return $assignment;
            })
            ->reject(function (array $assignment) use (&$missed) {
                if ($assignment['weeks_left'] <= 0) {
                    $missed[] = $assignment['title'];

                    return true;
                }

                return false;
            })
            ->values()
            ->all();

        foreach ($missed as $title) {
            $this->applyEffect($save, ['gpa' => -0.20, 'stress' => 8]);
            $this->pushHistory($save, "Deadline {$title} terlewat. IPK turun.");
        }

        if ($save->week < self::MAX_WEEK && in_array($save->week + 1, [2, 5, 8, 11, 14], true)) {
            $assignments[] = $this->newAssignment($save->major, $save->week + 1);
            $this->pushHistory($save, 'Tugas baru masuk ke planner.');
        }

        if ($save->week >= self::MAX_WEEK) {
            $this->finishGame($save);

            return;
        }

        $save->assignments = $assignments;
        $save->week += 1;
        $save->action_points = self::ACTION_POINTS;
        $this->checkInstantEnding($save);
    }

    private function applyEffect(GameSave $save, array $effect): void
    {
        $save->gpa = $this->clamp((float) $save->gpa + ($effect['gpa'] ?? 0), 0, 4);
        $save->energy = (int) $this->clamp($save->energy + ($effect['energy'] ?? 0), 0, 100);
        $save->stress = (int) $this->clamp($save->stress + ($effect['stress'] ?? 0), 0, 120);
        $save->money += $effect['money'] ?? 0;
        $save->relation = (int) $this->clamp($save->relation + ($effect['relation'] ?? 0), 0, 100);
    }

    private function checkInstantEnding(GameSave $save): void
    {
        if ($save->stress >= 100) {
            $this->finishGame($save, 'burnout');
        }

        if ($save->money < 0) {
            $this->finishGame($save, 'broke');
        }
    }

    private function finishGame(GameSave $save, ?string $forcedEnding = null): void
    {
        $ending = $this->endingFor($save, $forcedEnding);

        $save->is_finished = true;
        $save->ending_key = $ending['key'];
        $save->ending_text = $ending['text'];
        $save->final_score = $this->score($save);
        $save->action_points = 0;
        $this->pushHistory($save, $ending['text']);
    }

    private function endingFor(GameSave $save, ?string $forcedEnding = null): array
    {
        if ($forcedEnding === 'burnout') {
            return ['key' => 'Burnout', 'text' => 'Burnout sebelum ujian akhir. Kamu perlu cuti pemulihan.'];
        }

        if ($forcedEnding === 'broke') {
            return ['key' => 'Krisis Uang', 'text' => 'Uang habis sebelum semester selesai. Kamu harus menunda beberapa rencana kuliah.'];
        }

        if ((float) $save->gpa >= 3.75 && $save->stress < 80) {
            return ['key' => 'Sangat Baik', 'text' => 'Cumlaude dan diterima perusahaan impian. Semester ini jadi legenda kampus.'];
        }

        if ((float) $save->gpa >= 3.00) {
            return ['key' => 'Normal', 'text' => 'Lulus tepat waktu. Tidak sempurna, tapi kamu berhasil melewati semester ini.'];
        }

        if ((float) $save->gpa < 2.50) {
            return ['key' => 'Buruk', 'text' => 'Terancam mengulang mata kuliah. Strategi semester depan harus berubah.'];
        }

        return ['key' => 'Nyaris', 'text' => 'Semester selesai dengan hasil pas-pasan. Kamu selamat, tapi kalender akademik menang tipis.'];
    }

    private function score(GameSave $save): int
    {
        return (int) round(((float) $save->gpa * 1000) + ($save->money / 10000) + ($save->relation * 5) + ($save->energy * 3) - ($save->stress * 6));
    }

    private function newAssignment(string $major, int $week): array
    {
        $courses = $this->majors()[$major] ?? $this->majors()['Teknik Informatika'];
        $course = $courses[array_rand($courses)];

        return [
            'id' => uniqid('task_', true),
            'title' => "Tugas {$course}",
            'weeks_left' => 3,
            'created_week' => $week,
        ];
    }

    private function activities(): array
    {
        return [
            'study' => ['message' => 'Sesi belajar fokus selesai.', 'effect' => ['gpa' => 0.05, 'energy' => -10, 'stress' => 5]],
            'assignment' => ['message' => 'Tugas dikerjakan.', 'effect' => ['gpa' => 0.10, 'energy' => -15, 'stress' => 10]],
            'organization' => ['message' => 'Aktif organisasi dan memperluas relasi.', 'effect' => ['relation' => 15, 'stress' => 5, 'energy' => -10]],
            'game' => ['message' => 'Main game sebentar untuk melepas penat.', 'effect' => ['stress' => -15, 'energy' => 5]],
            'sleep' => ['message' => 'Tidur cukup. Badan terasa lebih siap.', 'effect' => ['energy' => 25, 'stress' => -10]],
            'parttime' => ['message' => 'Shift part time selesai. Dompet lebih aman.', 'effect' => ['money' => 300000, 'energy' => -15, 'stress' => 5]],
        ];
    }

    private function majors(): array
    {
        return [
            'Teknik Informatika' => ['Basis Data', 'Algoritma', 'Pemrograman Web', 'Jaringan Komputer'],
            'Sistem Informasi' => ['Analisis Proses Bisnis', 'Manajemen Proyek', 'ERP', 'UI/UX'],
            'Desain Komunikasi Visual' => ['Tipografi', 'Branding', 'Ilustrasi Digital', 'Fotografi'],
            'Manajemen' => ['Akuntansi Dasar', 'Pemasaran', 'Perilaku Organisasi', 'Statistika Bisnis'],
            'Psikologi' => ['Psikologi Sosial', 'Psikometri', 'Konseling Dasar', 'Perkembangan Manusia'],
        ];
    }

    private function pushHistory(GameSave $save, string $text): void
    {
        $history = $save->history ?? [];
        array_unshift($history, [
            'week' => $save->week,
            'text' => $text,
        ]);

        $save->history = array_slice($history, 0, 8);
    }

    private function maybeUnlockAchievement(GameSave $save, string $activity): void
    {
        $achievements = $save->achievements ?? [];
        $existing = collect($achievements)->pluck('title')->all();
        $newAchievement = null;

        if ($activity === 'organization' && ! in_array('Sertifikat Kepanitiaan', $existing, true) && random_int(1, 100) <= 35) {
            $newAchievement = 'Sertifikat Kepanitiaan';
        }

        if ($activity === 'parttime' && $save->money >= 2000000 && ! in_array('Tabungan Aman', $existing, true)) {
            $newAchievement = 'Tabungan Aman';
        }

        if ((float) $save->gpa >= 3.75 && ! in_array('Dean List Candidate', $existing, true)) {
            $newAchievement = 'Dean List Candidate';
        }

        if (! $newAchievement) {
            return;
        }

        $achievements[] = [
            'title' => $newAchievement,
            'week' => $save->week,
        ];
        $save->achievements = $achievements;
        $this->pushHistory($save, "Achievement terbuka: {$newAchievement}.");
    }

    private function payload(GameSave $save, string $message, int $status = 200): JsonResponse
    {
        return response()->json([
            'save' => $this->serializeSave($save->fresh()),
            'leaderboard' => $this->leaderboard(),
            'message' => $message,
        ], $status);
    }

    private function serializeSave(?GameSave $save): ?array
    {
        if (! $save) {
            return null;
        }

        return [
            'id' => $save->id,
            'player_name' => $save->player_name,
            'major' => $save->major,
            'week' => $save->week,
            'max_week' => self::MAX_WEEK,
            'gpa' => (float) $save->gpa,
            'energy' => $save->energy,
            'stress' => $save->stress,
            'money' => $save->money,
            'relation' => $save->relation,
            'action_points' => $save->action_points,
            'assignments' => $save->assignments ?? [],
            'achievements' => $save->achievements ?? [],
            'history' => $save->history ?? [],
            'is_finished' => $save->is_finished,
            'ending_key' => $save->ending_key,
            'ending_text' => $save->ending_text,
            'final_score' => $save->final_score,
        ];
    }

    private function serializeEvent(CampusEvent $event): array
    {
        return [
            'id' => $event->id,
            'title' => $event->title,
            'description' => $event->description,
            'option_a' => $event->option_a,
            'option_b' => $event->option_b,
            'effect_a' => $event->effect_a,
            'effect_b' => $event->effect_b,
        ];
    }

    private function leaderboard(): array
    {
        return GameSave::query()
            ->where('is_finished', true)
            ->orderByDesc('final_score')
            ->limit(8)
            ->get()
            ->map(fn (GameSave $save) => [
                'player_name' => $save->player_name,
                'major' => $save->major,
                'gpa' => (float) $save->gpa,
                'stress' => $save->stress,
                'ending_key' => $save->ending_key,
                'final_score' => $save->final_score,
            ])
            ->values()
            ->all();
    }

    private function clamp(float $value, float $min, float $max): float
    {
        return max($min, min($max, $value));
    }
}
