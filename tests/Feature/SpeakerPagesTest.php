<?php

namespace Tests\Feature;

use App\Models\Speaker;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SpeakerPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_and_speaker_list_pages_open(): void
    {
        $this->get('/')->assertOk();
        $this->actingAs(User::factory()->create(['is_admin' => true]))
            ->get('/pembicara')->assertOk();
    }

    public function test_a_speaker_can_be_added_edited_and_deleted(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));

        $speaker = [
            'nama' => 'Ayu Belajar',
            'keahlian' => 'Web Development',
            'institusi' => 'Kampus Contoh',
            'riwayat' => 'Kampus Contoh',
            'portofolio' => 'https://example.com/ayu',
            'foto' => 'https://example.com/ayu.jpg',
        ];

        $this->post('/pembicara', $speaker)
            ->assertRedirect('/pembicara');

        $this->assertDatabaseHas('speakers', ['nama' => 'Ayu Belajar']);
        $this->get('/pembicara')
            ->assertOk()
            ->assertSee('Ayu Belajar');

        $savedSpeaker = Speaker::where('nama', 'Ayu Belajar')->firstOrFail();
        $this->put('/pembicara/'.$savedSpeaker->id, [
            ...$speaker,
            'nama' => 'Ayu Sudah Belajar',
        ])->assertRedirect('/pembicara');

        $this->assertDatabaseHas('speakers', ['nama' => 'Ayu Sudah Belajar']);

        $this->delete('/pembicara/'.$savedSpeaker->id)
            ->assertRedirect('/pembicara');

        $this->assertDatabaseMissing('speakers', ['id' => $savedSpeaker->id]);
    }

    public function test_a_local_sample_photo_can_be_used(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));

        $this->post('/pembicara', [
            'nama' => 'Pembicara Lokal',
            'keahlian' => 'Belajar Laravel',
            'institusi' => 'Kampus Contoh',
            'riwayat' => 'Kampus Contoh',
            'portofolio' => 'https://example.com',
            'foto' => 'images/YEH.jpeg',
        ])->assertRedirect('/pembicara');

        $this->get('/pembicara')
            ->assertOk()
            ->assertSee('images/YEH.jpeg');
    }
}
