<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\AdminSeeder;
use Illuminate\Console\Command;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_login_form_is_available(): void
    {
        $this->get(route('admin.login'))
            ->assertOk()
            ->assertSee('Masuk sebagai Admin');
    }

    public function test_guest_is_redirected_to_admin_login_for_speaker_crud(): void
    {
        $this->get('/pembicara')->assertRedirect(route('admin.login'));
        $this->post('/pembicara', [])->assertRedirect(route('admin.login'));
    }

    public function test_authenticated_non_admin_is_forbidden_from_speaker_crud(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/pembicara')
            ->assertForbidden();
    }

    public function test_admin_can_log_in_and_access_speaker_crud(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@example.com',
            'password' => 'secret-password',
            'is_admin' => true,
        ]);

        $this->post(route('admin.login.store'), [
            'email' => 'admin@example.com',
            'password' => 'secret-password',
        ])->assertRedirect(route('speakers.index'));

        $this->assertAuthenticatedAs($admin);
        $this->get('/pembicara')->assertOk();
        $this->post(route('admin.logout'))->assertRedirect(route('admin.login'));
        $this->assertGuest();
    }

    public function test_non_admin_cannot_log_in_through_admin_form(): void
    {
        User::factory()->create([
            'email' => 'user@example.com',
            'password' => 'secret-password',
        ]);

        $this->from(route('admin.login'))
            ->post(route('admin.login.store'), [
                'email' => 'user@example.com',
                'password' => 'secret-password',
            ])
            ->assertRedirect(route('admin.login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_admin_seeder_creates_a_configured_admin_with_a_hashed_password(): void
    {
        config([
            'admin.name' => 'Configured Admin',
            'admin.email' => 'configured-admin@example.com',
            'admin.password' => 'a-strong-password',
        ]);

        $this->seed(AdminSeeder::class);

        $admin = User::where('email', 'configured-admin@example.com')->firstOrFail();

        $this->assertSame('Configured Admin', $admin->name);
        $this->assertTrue($admin->is_admin);
        $this->assertTrue(Hash::check('a-strong-password', $admin->password));
    }

    public function test_admin_can_be_created_with_the_interactive_artisan_command(): void
    {
        $this->artisan('admin:create')
            ->expectsQuestion('Nama admin', 'CLI Admin')
            ->expectsQuestion('Email admin', 'cli-admin@example.com')
            ->expectsQuestion('Password admin (minimal 12 karakter)', 'a-strong-password')
            ->expectsQuestion('Ulangi password admin', 'a-strong-password')
            ->expectsOutputToContain('Akun admin cli-admin@example.com berhasil disimpan.')
            ->assertExitCode(Command::SUCCESS);

        $this->assertDatabaseHas('users', [
            'email' => 'cli-admin@example.com',
            'is_admin' => true,
        ]);
    }
}
