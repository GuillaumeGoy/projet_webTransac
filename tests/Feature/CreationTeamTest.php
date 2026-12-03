<?php

namespace Tests\Feature;

use App\Models\Player;
use App\Models\Team;
use App\Models\Tournoi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CreationTeamTest extends TestCase
{
    use RefreshDatabase;

    public function test_une_personne_connectee_peut_creer_une_equipe_sans_tournoi(): void
    {
        //Preparer
        $user = User::factory()->create(['email_verified_at' => now()]);

        //Agir
        $response = $this->actingAs($user)->post(route('teams.store'), [
            'name' => 'Equipe test',
        ]);

        //Verifier
        $response->assertRedirect();
        $this->assertDatabaseHas('teams', [
            'name' => 'Equipe test',
            'tournois_id' => null,
        ]);
    }

    public function test_une_personne_connectee_peut_creer_une_equipe_avec_tournoi(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);
        $tournoi = Tournoi::factory()->create();

        $response = $this->actingAs($user)->post(route('teams.store'), [
            'name' => 'Equipe test',
            'tournois_id' => $tournoi->id,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('teams', [
            'name' => 'Equipe test',
            'tournois_id' => $tournoi->id,
        ]);
    }

    public function test_un_nom_vide_est_refuse(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);

        $this->actingAs($user)
            ->post(route('teams.store'), [
                'name' => '',
            ])
            ->assertSessionHasErrors('name');

        $this->assertDatabaseCount('teams', 0);
    }

    public function test_un_tournoi_inexistant_est_refuse(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);

        $this->actingAs($user)
            ->post(route('teams.store'), [
                'name' => 'Equipe test',
                'tournois_id' => 999,
            ])
            ->assertSessionHasErrors('tournois_id');

        $this->assertDatabaseCount('teams', 0);
    }

    public function test_une_equipe_peut_etre_modifiee(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);
        $team = Team::factory()->create();
        $tournoi = Tournoi::factory()->create();

        $this->actingAs($user)
            ->put(route('teams.update', $team), [
                'name' => 'Nouveau nom',
                'tournois_id' => $tournoi->id,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('teams', [
            'id' => $team->id,
            'name' => 'Nouveau nom',
            'tournois_id' => $tournoi->id,
        ]);
    }

    public function test_la_page_de_creation_est_affichee(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);
        $tournoi = Tournoi::factory()->create();

        $this->actingAs($user)
            ->get(route('teams.create'))
            ->assertOk()
            ->assertSee('Creer une equipe')
            ->assertSee($tournoi->tour_name);
    }

    public function test_l_index_des_equipes_est_affiche(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);
        $team = Team::factory()->create(['name' => 'Equipe visible']);

        $this->actingAs($user)
            ->get(route('teams.index'))
            ->assertOk()
            ->assertSee('Equipe visible');
    }

    public function test_l_index_des_equipes_lie_vers_la_creation(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);

        $this->actingAs($user)
            ->get(route('teams.index'))
            ->assertOk()
            ->assertSee('href="' . route('teams.create') . '"', false);
    }

    public function test_le_bouton_d_ajout_n_est_pas_affiche_si_non_connecte(): void
    {
        $this->get(route('teams.index'))
            ->assertOk()
            ->assertDontSee('href="' . route('teams.create') . '"', false);
    }

    public function test_la_page_dune_equipe_est_affichee(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);
        $team = Team::factory()->create(['name' => 'Equipe detail']);

        $this->actingAs($user)
            ->get(route('teams.show', $team))
            ->assertOk()
            ->assertSee('Equipe detail');
    }

    public function test_la_page_de_modification_est_affichee(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);
        $team = Team::factory()->create();

        $this->actingAs($user)
            ->get(route('teams.edit', $team))
            ->assertOk()
            ->assertSee('Modifier une equipe');
    }

    public function test_l_index_des_tournois_lie_vers_l_index_des_equipes(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);

        $this->actingAs($user)
            ->get(route('tournois.index'))
            ->assertOk()
            ->assertSee('href="' . route('teams.index') . '"', false);
    }

    public function test_un_joueur_peut_etre_ajoute_a_l_equipe(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);
        $team = Team::factory()->create();
        $player = Player::create([
            'name' => 'Joueur a ajouter',
            'user_id' => $user->id,
        ]);

        $this->actingAs($user)
            ->post(route('teams.addPlayer', $team), [
                'players_id' => $player->id,
            ])
            ->assertRedirect(route('teams.show', $team));

        $this->assertDatabaseHas('players', [
            'id' => $player->id,
            'teams_id' => $team->id,
        ]);
    }

    public function test_un_joueur_inexistant_est_refuse(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);
        $team = Team::factory()->create();

        $this->actingAs($user)
            ->post(route('teams.addPlayer', $team), [
                'players_id' => 999,
            ])
            ->assertSessionHasErrors('players_id');
    }

    public function test_la_page_dune_equipe_affiche_le_menu_des_joueurs(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);
        $team = Team::factory()->create();
        $player = Player::create([
            'name' => 'Joueur du menu',
            'user_id' => $user->id,
        ]);

        $this->actingAs($user)
            ->get(route('teams.show', $team))
            ->assertOk()
            ->assertSee('Joueur du menu');
    }

    public function test_une_equipe_peut_etre_ajoutee_au_tournoi(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);
        $tournoi = Tournoi::factory()->create();
        $team = Team::factory()->create();

        $this->actingAs($user)
            ->post(route('tournois.addTeam', $tournoi), [
                'teams_id' => $team->id,
            ])
            ->assertRedirect(route('tournois.show', $tournoi));

        $this->assertDatabaseHas('teams', [
            'id' => $team->id,
            'tournois_id' => $tournoi->id,
        ]);
    }

    public function test_une_equipe_inexistante_est_refusee(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);
        $tournoi = Tournoi::factory()->create();

        $this->actingAs($user)
            ->post(route('tournois.addTeam', $tournoi), [
                'teams_id' => 999,
            ])
            ->assertSessionHasErrors('teams_id');
    }

    public function test_la_page_dun_tournoi_affiche_le_menu_des_equipes(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);
        $tournoi = Tournoi::factory()->create();
        $team = Team::factory()->create(['name' => 'Equipe du menu tournoi']);

        $this->actingAs($user)
            ->get(route('tournois.show', $tournoi))
            ->assertOk()
            ->assertSee('Equipe du menu tournoi');
    }

    public function test_une_equipe_peut_etre_supprimee(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);
        $team = Team::factory()->create();

        $this->actingAs($user)
            ->delete(route('teams.destroy', $team))
            ->assertRedirect(route('teams.index'));

        $this->assertDatabaseMissing('teams', [
            'id' => $team->id,
        ]);
    }
}
