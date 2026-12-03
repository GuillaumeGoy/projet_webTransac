<?php

namespace Tests\Feature;

use App\Models\Tournoi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CreationTournoiTest extends TestCase
{
    use RefreshDatabase;

    public function test_une_personne_connectee_peut_creer_un_tournoi(): void
    {
        //Preparer
        $user = User::factory()->create(['email_verified_at' => now()]);

        //Agir
        $response = $this->actingAs($user)->post(route('tournois.store'), [
            'tour_name' => 'Tournoi test',
            'location_name' => "Location test",
        ]);

        //Verifier
        $response->assertRedirect();
        $this->assertDatabaseHas('tournois', [
            'tour_name' => 'Tournoi test',
            'user_id' => $user->id,
        ]);
    }

    public function test_un_tour_name_vide_est_refuse(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);

        $this->actingAs($user)
            ->post(route('tournois.store'), [
                'tour_name' => '',
                'location_name' => "Location test"
            ])
            ->assertSessionHasErrors('tour_name');

        $this->assertDatabaseCount('tournois', 0);
    }


    public function test_un_autre_compte_ne_peut_pas_modifier_tournoi(): void
    {
        $tournoi = Tournoi::factory()->create();
        $otherUser = User::factory()->create();

        $this->actingAs($otherUser)
            ->put(route('tournois.update', $tournoi), [
                'tour_name' => 'tentative',
                'location_name' => $tournoi->location_name,
            ])
            ->assertForbidden();

        $this->assertDatabaseHas('tournois', [
            'id' => $tournoi->id,
            'tour_name' => $tournoi->tour_name,
            'location_name' => $tournoi->location_name,
            'user_id' => $tournoi->user_id
        ]);
    }
}
