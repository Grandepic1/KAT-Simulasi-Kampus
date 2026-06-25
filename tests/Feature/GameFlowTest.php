<?php

namespace Tests\Feature;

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
}
