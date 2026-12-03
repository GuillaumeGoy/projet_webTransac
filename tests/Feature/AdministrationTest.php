<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdministrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_un_moderateur_peut_voir_la_page_d_administration(): void
    {
        $mod = User::factory()->create(['email_verified_at' => now(), 'role' => User::ROLE_MOD]);
        $member = User::factory()->create(['name' => 'Membre visible', 'email_verified_at' => now()]);

        $this->actingAs($mod)
            ->get(route('admin.index'))
            ->assertOk()
            ->assertSee('Administration')
            ->assertSee('Membre visible');
    }

    public function test_un_membre_est_refuse(): void
    {
        $member = User::factory()->create(['email_verified_at' => now()]);

        $this->actingAs($member)
            ->get(route('admin.index'))
            ->assertForbidden();
    }

    public function test_un_moderateur_peut_promouvoir_un_utilisateur(): void
    {
        $mod = User::factory()->create(['email_verified_at' => now(), 'role' => User::ROLE_MOD]);
        $member = User::factory()->create(['email_verified_at' => now()]);

        $this->actingAs($mod)
            ->post(route('admin.updateRole', $member), [
                'role' => User::ROLE_MOD,
            ])
            ->assertRedirect(route('admin.index'));

        $this->assertDatabaseHas('users', [
            'id' => $member->id,
            'role' => User::ROLE_MOD,
        ]);
    }

    public function test_un_moderateur_peut_retirer_le_role_de_moderateur(): void
    {
        $mod = User::factory()->create(['email_verified_at' => now(), 'role' => User::ROLE_MOD]);
        $otherMod = User::factory()->create(['email_verified_at' => now(), 'role' => User::ROLE_MOD]);

        $this->actingAs($mod)
            ->post(route('admin.updateRole', $otherMod), [
                'role' => User::ROLE_MEMBER,
            ])
            ->assertRedirect(route('admin.index'));

        $this->assertDatabaseHas('users', [
            'id' => $otherMod->id,
            'role' => User::ROLE_MEMBER,
        ]);
    }

    public function test_un_role_invalide_est_refuse(): void
    {
        $mod = User::factory()->create(['email_verified_at' => now(), 'role' => User::ROLE_MOD]);
        $member = User::factory()->create(['email_verified_at' => now()]);

        $this->actingAs($mod)
            ->post(route('admin.updateRole', $member), [
                'role' => 'superadmin',
            ])
            ->assertSessionHasErrors('role');
    }
}
