<?php

namespace Database\Seeders;

use App\Models\Player;
use App\Models\User;
use App\Models\Tournoi;
use App\Models\Team;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::factory()->create([
            'name' => 'Admin du site',
            'email' => 'admin@example.test',
            'role' => User::ROLE_MOD,
        ]);

        Tournoi::factory()
            ->count(12)
            ->has(Team::factory()->count(2)->has(Player::factory()->count(5), 'players'))
            ->create();

        Tournoi::factory()->noStarted()->create(['user_id' => $admin->id]);

        //Equipes sans tournoi
        Team::factory()->count(3)->create(['tournois_id' => null]);
    }
}
