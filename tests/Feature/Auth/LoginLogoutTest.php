<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class LoginLogoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_can_be_rendered(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
        $response->assertSee('Masuk ke Portal Sinau');
        $response->assertSee('MASUK SISTEM');
        $response->assertSee('Kendala Akun? Hubungi Tendik');
        $response->assertSee('UNIVERSITAS BUDIMAN');
        $response->assertDontSee('Lupa Password?');
        $response->assertDontSee('UNJANI');
    }

    public function test_public_forgot_password_route_is_disabled(): void
    {
        $this->get('/forgot-password')->assertStatus(404);
    }

    public function test_login_validation_fails_when_required_fields_are_empty(): void
    {
        $response = $this->from('/login')->post('/login', [
            'login' => '',
            'password' => '',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors(['login', 'password']);
        $this->assertGuest();
    }

    public function test_login_fails_with_invalid_credentials(): void
    {
        User::factory()->create([
            'identity_number' => '2450081136',
            'email' => 'raka@unjani.ac.id',
            'password' => Hash::make('password123'),
            'role' => 'mahasiswa',
            'is_active' => true,
        ]);

        $response = $this->from('/login')->post('/login', [
            'login' => 'raka@unjani.ac.id',
            'password' => 'wrong-password',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors([
            'login' => 'Email atau kata sandi tidak sesuai',
        ]);
        $this->assertGuest();
    }

    public function test_inactive_user_cannot_login(): void
    {
        User::factory()->create([
            'identity_number' => '2450081199',
            'email' => 'nonaktif@unjani.ac.id',
            'password' => Hash::make('password123'),
            'role' => 'mahasiswa',
            'is_active' => false,
        ]);

        $response = $this->from('/login')->post('/login', [
            'login' => 'nonaktif@unjani.ac.id',
            'password' => 'password123',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors([
            'login' => 'Akun Anda berstatus nonaktif. Silakan hubungi Tendik',
        ]);
        $this->assertGuest();
    }

    public function test_users_are_redirected_to_role_specific_dashboard_using_email_or_identity_number(): void
    {
        $tendik = User::factory()->create([
            'identity_number' => '1980010101',
            'email' => 'tendik@sinau.ac.id',
            'password' => Hash::make('password123'),
            'role' => 'tendik',
            'is_active' => true,
        ]);

        $this->post('/login', [
            'login' => 'tendik@sinau.ac.id',
            'password' => 'password123',
        ])->assertRedirect(route('tendik.dashboard'));
        $this->assertAuthenticatedAs($tendik);
        $this->post('/logout');

        $dosen = User::factory()->create([
            'identity_number' => '0412058801',
            'email' => 'dosen@sinau.ac.id',
            'password' => Hash::make('password123'),
            'role' => 'dosen',
            'is_active' => true,
        ]);

        $this->post('/login', [
            'login' => '0412058801',
            'password' => 'password123',
        ])->assertRedirect(route('dosen.dashboard'));
        $this->assertAuthenticatedAs($dosen);
        $this->post('/logout');

        $mahasiswa = User::factory()->create([
            'identity_number' => '2450081136',
            'email' => 'mhs@sinau.ac.id',
            'password' => Hash::make('password123'),
            'role' => 'mahasiswa',
            'is_active' => true,
        ]);

        $this->post('/login', [
            'login' => '2450081136',
            'password' => 'password123',
        ])->assertRedirect(route('mahasiswa.dashboard'));
        $this->assertAuthenticatedAs($mahasiswa);
    }

    public function test_logout_invalidates_session_regenerates_token_and_protects_dashboard(): void
    {
        $user = User::factory()->create([
            'identity_number' => '2450081136',
            'email' => 'mhs@sinau.ac.id',
            'password' => Hash::make('password123'),
            'role' => 'mahasiswa',
            'is_active' => true,
        ]);

        $this->actingAs($user);
        $this->get(route('mahasiswa.dashboard'))->assertStatus(200);

        $oldToken = session()->token();
        $response = $this->post(route('logout'));

        $response->assertRedirect(route('login'));
        $this->assertGuest();
        $this->assertNotEquals($oldToken, session()->token());

        $this->get(route('mahasiswa.dashboard'))->assertRedirect(route('login'));
    }

    public function test_cross_role_dashboard_access_is_forbidden(): void
    {
        $mahasiswa = User::factory()->create([
            'identity_number' => '2450081136',
            'email' => 'mhs@sinau.ac.id',
            'password' => Hash::make('password123'),
            'role' => 'mahasiswa',
            'is_active' => true,
        ]);

        $this->actingAs($mahasiswa)
            ->get(route('tendik.dashboard'))
            ->assertStatus(403);

        $this->actingAs($mahasiswa)
            ->get(route('dosen.dashboard'))
            ->assertStatus(403);
    }
}
