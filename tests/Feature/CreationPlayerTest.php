<?php

namespace Tests\Feature;

use App\Models\Player;
use App\Models\Team;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CreationPlayerTest extends TestCase
{
    use RefreshDatabase;

    public function test_une_personne_connectee_peut_creer_un_joueur_sans_equipe(): void
    {
        //Preparer
        $user = User::factory()->create(['email_verified_at' => now()]);

        //Agir
        $response = $this->actingAs($user)->post(route('players.store'), [
            'name' => 'Joueur test',
        ]);

        //Verifier
        $response->assertRedirect();
        $this->assertDatabaseHas('players', [
            'name' => 'Joueur test',
            'user_id' => $user->id,
            'teams_id' => null,
        ]);
    }

    public function test_une_personne_connectee_peut_creer_un_joueur_avec_equipe(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);
        $team = Team::factory()->create();

        $response = $this->actingAs($user)->post(route('players.store'), [
            'name' => 'Joueur test',
            'teams_id' => $team->id,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('players', [
            'name' => 'Joueur test',
            'user_id' => $user->id,
            'teams_id' => $team->id,
        ]);
    }

    public function test_un_nom_vide_est_refuse(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);

        $this->actingAs($user)
            ->post(route('players.store'), [
                'name' => '',
            ])
            ->assertSessionHasErrors('name');

        $this->assertDatabaseCount('players', 0);
    }

    public function test_une_equipe_inexistante_est_refusee(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);

        $this->actingAs($user)
            ->post(route('players.store'), [
                'name' => 'Joueur test',
                'teams_id' => 999,
            ])
            ->assertSessionHasErrors('teams_id');

        $this->assertDatabaseCount('players', 0);
    }

    public function test_un_joueur_peut_etre_modifie(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);
        $player = Player::create([
            'name' => 'Ancien nom',
            'user_id' => $user->id,
        ]);
        $team = Team::factory()->create();

        $this->actingAs($user)
            ->put(route('players.update', $player), [
                'name' => 'Nouveau nom',
                'teams_id' => $team->id,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('players', [
            'id' => $player->id,
            'name' => 'Nouveau nom',
            'teams_id' => $team->id,
        ]);
    }

    public function test_la_page_de_creation_est_affichee(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);
        $team = Team::factory()->create();

        $this->actingAs($user)
            ->get(route('players.create'))
            ->assertOk()
            ->assertSee('Creer un joueur')
            ->assertSee($team->name);
    }

    public function test_l_index_des_tournois_lie_vers_la_creation_de_joueur(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);

        $this->actingAs($user)
            ->get(route('tournois.index'))
            ->assertOk()
            ->assertSee(route('players.create'));
    }

    public function test_l_index_des_tournois_lie_vers_l_index_des_joueurs(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);

        $this->actingAs($user)
            ->get(route('tournois.index'))
            ->assertOk()
            ->assertSee('href="' . route('players.index') . '"', false);
    }

    public function test_l_index_des_joueurs_est_affiche(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);
        $player = Player::create([
            'name' => 'Joueur visible',
            'user_id' => $user->id,
        ]);

        $this->actingAs($user)
            ->get(route('players.index'))
            ->assertOk()
            ->assertSee('Joueur visible');
    }

    public function test_la_page_dun_joueur_est_affichee(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);
        $team = Team::factory()->create();
        $player = Player::create([
            'name' => 'Joueur detail',
            'user_id' => $user->id,
            'teams_id' => $team->id,
        ]);

        $this->actingAs($user)
            ->get(route('players.show', $player))
            ->assertOk()
            ->assertSee('Joueur detail')
            ->assertSee($team->name);
    }

    public function test_la_page_de_modification_est_affichee(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);
        $player = Player::create([
            'name' => 'Joueur a modifier',
            'user_id' => $user->id,
        ]);

        $this->actingAs($user)
            ->get(route('players.edit', $player))
            ->assertOk()
            ->assertSee('Modifier un joueur');
    }

    public function test_une_equipe_peut_etre_ajoutee_au_joueur(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);
        $player = Player::create([
            'name' => 'Joueur sans equipe',
            'user_id' => $user->id,
        ]);
        $team = Team::factory()->create();

        $this->actingAs($user)
            ->post(route('players.addTeam', $player), [
                'teams_id' => $team->id,
            ])
            ->assertRedirect(route('players.show', $player));

        $this->assertDatabaseHas('players', [
            'id' => $player->id,
            'teams_id' => $team->id,
        ]);
    }

    public function test_l_equipe_dun_joueur_peut_etre_retiree(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);
        $team = Team::factory()->create();
        $player = Player::create([
            'name' => 'Joueur avec equipe',
            'user_id' => $user->id,
            'teams_id' => $team->id,
        ]);

        $this->actingAs($user)
            ->post(route('players.addTeam', $player), [
                'teams_id' => '',
            ])
            ->assertRedirect(route('players.show', $player));

        $this->assertDatabaseHas('players', [
            'id' => $player->id,
            'teams_id' => null,
        ]);
    }

    public function test_la_page_dun_joueur_affiche_le_menu_des_equipes(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);
        $team = Team::factory()->create(['name' => 'Equipe du menu']);
        $player = Player::create([
            'name' => 'Joueur menu',
            'user_id' => $user->id,
        ]);

        $this->actingAs($user)
            ->get(route('players.show', $player))
            ->assertOk()
            ->assertSee('Equipe du menu');
    }

    public function test_un_joueur_peut_etre_supprime(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);
        $player = Player::create([
            'name' => 'Joueur a supprimer',
            'user_id' => $user->id,
        ]);

        $this->actingAs($user)
            ->delete(route('players.destroy', $player))
            ->assertRedirect(route('players.index'));

        $this->assertDatabaseMissing('players', [
            'id' => $player->id,
        ]);
    }
}
