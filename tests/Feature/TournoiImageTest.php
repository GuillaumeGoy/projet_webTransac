<?php

namespace Tests\Feature;

use App\Models\Tournoi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TournoiImageTest extends TestCase
{
    use RefreshDatabase;

    public function test_un_tournoi_peut_recevoir_une_image(): void
    {
        Storage::fake('public');
        $user = User::factory()->create(['email_verified_at' => now()]);

        $this->actingAs($user)->post(route('tournois.store'), [
            'tour_name' => 'Tournoi image',
            'location_name' => "Exemple",
            'image' => UploadedFile::fake()->image('photo.png'),
        ])->assertRedirect();

        $tournoi = Tournoi::firstOrFail();
        $this->assertDatabaseHas('tournois', ['id' => $tournoi->id]);
        Storage::disk('public')->assertExists($tournoi->image_path);
    }
}
