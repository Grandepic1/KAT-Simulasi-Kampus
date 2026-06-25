<?php

namespace Tests\Feature;

use App\Models\GameSave;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GameFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_player_can_start_take_action_and_finish_a_week(): void
    {
        $this->seed();

        $user = User::factory()->create([
            'username' => 'playerone',
        ]);

        $this->actingAs($user);

        $this->postJson('/game/start', [
            'major' => 'Teknik Informatika',
        ])
            ->assertOk()
            ->assertJsonPath('save.week', 1)
            ->assertJsonPath('save.action_points', 10);

        $this->postJson('/game/action/study')
            ->assertOk()
            ->assertJsonPath('save.action_points', 9);

        $this->postJson('/game/end-week')
            ->assertOk()
            ->assertJsonStructure(['event' => ['id', 'title', 'option_a', 'option_b']]);

        $this->postJson('/game/resolve-event', [
            'choice' => 'a',
        ])
            ->assertOk()
            ->assertJsonPath('save.week', 2)
            ->assertJsonPath('save.action_points', 10);
    }

    public function test_authenticated_stitch_pages_render_successfully(): void
    {
        $this->seed();

        $user = User::factory()->create([
            'username' => 'pageviewer',
        ]);

        $this->actingAs($user);

        foreach (['/menu', '/gameplay', '/statistics', '/leaderboard', '/ending'] as $path) {
            $this->get($path)->assertOk();
        }
    }

    public function test_weekly_living_cost_is_paid_when_week_advances(): void
    {
        $this->seed();

        $user = User::factory()->create([
            'username' => 'costplayer',
        ]);

        $this->actingAs($user);

        $this->postJson('/game/start', [
            'major' => 'Teknik Informatika',
        ])->assertOk();

        $this->withSession(['pending_event_id' => 1])
            ->postJson('/game/resolve-event', [
                'choice' => 'b',
            ])
            ->assertOk()
            ->assertJsonPath('save.week', 2)
            ->assertJsonPath('save.money', 850000);
    }

    public function test_zero_energy_triggers_ending_and_unlocks_achievement(): void
    {
        $this->seed();

        $user = User::factory()->create([
            'username' => 'tiredplayer',
        ]);

        $this->actingAs($user);

        $save = GameSave::create([
            'user_id' => $user->id,
            'player_name' => $user->name,
            'major' => 'Teknik Informatika',
            'week' => 1,
            'gpa' => 3.00,
            'energy' => 10,
            'stress' => 20,
            'money' => 1000000,
            'relation' => 50,
            'action_points' => 10,
            'assignments' => [],
            'achievements' => [],
            'history' => [],
        ]);

        $this->postJson('/game/action/study')
            ->assertOk()
            ->assertJsonPath('save.is_finished', true)
            ->assertJsonPath('save.ending_key', 'Kehabisan Energi');

        $save->refresh();

        $this->assertContains('Ending Terbuka: Kehabisan Energi', collect($save->achievements)->pluck('title'));
    }

    public function test_leaderboard_period_filters_finished_saves(): void
    {
        $this->seed();

        $viewer = User::factory()->create([
            'username' => 'rankviewer',
        ]);

        $this->createFinishedSave('This Month', now(), 900);
        $this->createFinishedSave('Last Month', now()->subMonth(), 800);
        $this->createFinishedSave('Old Semester', now()->subMonths(7), 700);

        $this->actingAs($viewer);

        $this->get('/leaderboard?period=month&sort=overall')
            ->assertOk()
            ->assertSee('This Month')
            ->assertDontSee('Last Month')
            ->assertDontSee('Old Semester');

        $this->get('/leaderboard?period=all&sort=overall')
            ->assertOk()
            ->assertSee('This Month')
            ->assertSee('Last Month')
            ->assertSee('Old Semester');
    }

    public function test_leaderboard_sort_changes_ranking_metric(): void
    {
        $this->seed();

        $viewer = User::factory()->create([
            'username' => 'sortviewer',
        ]);

        $this->createFinishedSave('Overall Winner', now(), 1200, 3.20, 900000);
        $this->createFinishedSave('IPK Star', now(), 900, 3.95, 700000);
        $this->createFinishedSave('Cash Rich', now(), 700, 3.10, 2500000);

        $this->actingAs($viewer);

        $this->get('/leaderboard?period=all&sort=gpa')
            ->assertOk()
            ->assertSeeInOrder(['IPK Star', 'Overall Winner', 'Cash Rich'])
            ->assertSee('3.95');

        $this->get('/leaderboard?period=all&sort=money')
            ->assertOk()
            ->assertSeeInOrder(['Cash Rich', 'Overall Winner', 'IPK Star'])
            ->assertSee('Rp 2.500.000');
    }

    private function createFinishedSave(
        string $playerName,
        mixed $createdAt,
        int $score,
        float $gpa = 3.50,
        int $money = 1000000
    ): GameSave {
        $user = User::factory()->create([
            'username' => strtolower(str_replace(' ', '', $playerName)),
        ]);

        $save = GameSave::create([
            'user_id' => $user->id,
            'player_name' => $playerName,
            'major' => 'Teknik Informatika',
            'week' => 16,
            'gpa' => $gpa,
            'energy' => 80,
            'stress' => 40,
            'money' => $money,
            'relation' => 70,
            'action_points' => 0,
            'assignments' => [],
            'achievements' => [],
            'history' => [],
            'is_finished' => true,
            'ending_key' => 'Normal',
            'ending_text' => 'Lulus tepat waktu.',
            'final_score' => $score,
        ]);

        $save->forceFill([
            'created_at' => $createdAt,
            'updated_at' => $createdAt,
        ])->save();

        return $save;
    }
}
