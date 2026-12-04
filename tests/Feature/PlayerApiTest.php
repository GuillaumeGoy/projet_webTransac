<?php

namespace Tests\Feature;

use App\Models\Player;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;
use App\Models\Team;

class PlayerApiTest extends TestCase
{
    /**
     * A basic feature test example.
     */

    use RefreshDatabase;

    public function test_la_liste_exclut_les_sans_equipe(): void
    {
        $team = Team::factory()->create();

        Player::factory()->create(['name' => 'JoueurEquipe', 'teams_id' => $team->id]);
        Player::factory()->create(['name' => 'JoeurSansEquipe', 'teams_id' => null]);

        $this->getJson('/api/players')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.name', 'JoueurEquipe')
            ->assertJsonStructure(['links', 'meta']);
    }
}
