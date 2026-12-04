<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use App\Notifications\SinauResetPasswordNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class ForgotResetPasswordTest extends TestCase
{
    use RefreshDatabase;

    public function test_forgot_password_page_can_be_rendered(): void
    {
        $response = $this->get(route('password.request'));

        $response->assertStatus(200);
        $response->assertSee('Lupa Kata Sandi?');
        $response->assertSee('Kirim Link Reset Password');
        $response->assertSee('Kembali ke Halaman Login');
    }

    public function test_login_page_contains_forgot_password_link(): void
    {
        $response = $this->get(route('login'));

        $response->assertStatus(200);
        $response->assertSee('Lupa Password?');
        $response->assertSee(route('password.request'));
    }

    public function test_forgot_password_validates_email_format(): void
    {
        $response = $this->from(route('password.request'))
            ->post(route('password.email'), [
                'email' => 'bukan-email-valid',
            ]);

        $response->assertRedirect(route('password.request'));
        $response->assertSessionHasErrors(['email']);
    }

    public function test_forgot_password_sends_notification_for_registered_email(): void
    {
        Notification::fake();

        $user = User::factory()->create([
            'identity_number' => '2450081136',
            'email' => 'raka@unjani.ac.id',
            'password' => Hash::make('OldPass123'),
            'role' => 'mahasiswa',
            'is_active' => true,
        ]);

        $response = $this->from(route('password.request'))
            ->post(route('password.email'), [
                'email' => 'raka@unjani.ac.id',
            ]);

        $response->assertRedirect(route('password.request'));
        $response->assertSessionHas('status');

        Notification::assertSentTo($user, SinauResetPasswordNotification::class);
    }

    public function test_forgot_password_does_not_leak_unregistered_email(): void
    {
        Notification::fake();

        $registered = User::factory()->create([
            'identity_number' => '2450081136',
            'email' => 'terdaftar@unjani.ac.id',
            'password' => Hash::make('OldPass123'),
            'role' => 'mahasiswa',
            'is_active' => true,
        ]);

        $registeredResponse = $this->from(route('password.request'))
            ->post(route('password.email'), ['email' => 'terdaftar@unjani.ac.id']);

        $unregisteredResponse = $this->from(route('password.request'))
            ->post(route('password.email'), ['email' => 'tidakterdaftar@unjani.ac.id']);

        $registeredResponse->assertRedirect(route('password.request'));
        $unregisteredResponse->assertRedirect(route('password.request'));

        $this->assertSame(
            $registeredResponse->getSession()->get('status'),
            $unregisteredResponse->getSession()->get('status')
        );

        Notification::assertSentTo($registered, SinauResetPasswordNotification::class);
        Notification::assertCount(1);
    }

    public function test_reset_password_page_can_be_rendered_with_token(): void
    {
        $response = $this->get(route('password.reset', [
            'token' => 'sample-token-123',
            'email' => 'raka@unjani.ac.id',
        ]));

        $response->assertStatus(200);
        $response->assertSee('Buat Kata Sandi Baru');
        $response->assertSee('Simpan Kata Sandi');
        $response->assertSee('raka@unjani.ac.id');
    }

    public function test_reset_password_fails_when_password_confirmation_does_not_match(): void
    {
        $user = User::factory()->create([
            'identity_number' => '2450081136',
            'email' => 'raka@unjani.ac.id',
            'password' => Hash::make('OldPass123'),
            'role' => 'mahasiswa',
            'is_active' => true,
        ]);

        $token = Password::createToken($user);

        $response = $this->from(route('password.reset', ['token' => $token, 'email' => $user->email]))
            ->post(route('password.update'), [
                'token' => $token,
                'email' => $user->email,
                'password' => 'NewPass123',
                'password_confirmation' => 'DifferentPass123',
            ]);

        $response->assertSessionHasErrors(['password']);
        $this->assertTrue(Hash::check('OldPass123', $user->fresh()->password));
    }

    public function test_reset_password_fails_with_invalid_token(): void
    {
        $user = User::factory()->create([
            'identity_number' => '2450081136',
            'email' => 'raka@unjani.ac.id',
            'password' => Hash::make('OldPass123'),
            'role' => 'mahasiswa',
            'is_active' => true,
        ]);

        $response = $this->from(route('password.reset', ['token' => 'invalid-token', 'email' => $user->email]))
            ->post(route('password.update'), [
                'token' => 'invalid-token',
                'email' => $user->email,
                'password' => 'NewPass123',
                'password_confirmation' => 'NewPass123',
            ]);

        $response->assertSessionHasErrors(['email']);
        $this->assertTrue(Hash::check('OldPass123', $user->fresh()->password));
    }

    public function test_reset_password_fails_with_expired_token(): void
    {
        $user = User::factory()->create([
            'identity_number' => '2450081136',
            'email' => 'raka@unjani.ac.id',
            'password' => Hash::make('OldPass123'),
            'role' => 'mahasiswa',
            'is_active' => true,
        ]);

        $token = Password::createToken($user);

        // Geser created_at token melewati batas masa berlaku (60 menit)
        DB::table('password_reset_tokens')
            ->where('email', $user->email)
            ->update(['created_at' => now()->subMinutes(65)]);

        $response = $this->from(route('password.reset', ['token' => $token, 'email' => $user->email]))
            ->post(route('password.update'), [
                'token' => $token,
                'email' => $user->email,
                'password' => 'NewPass123',
                'password_confirmation' => 'NewPass123',
            ]);

        $response->assertSessionHasErrors(['email']);
        $this->assertTrue(Hash::check('OldPass123', $user->fresh()->password));
    }

    public function test_user_can_reset_password_with_valid_token_and_login_with_new_password_only(): void
    {
        $user = User::factory()->create([
            'identity_number' => '2450081136',
            'email' => 'raka@unjani.ac.id',
            'password' => Hash::make('OldPass123'),
            'role' => 'mahasiswa',
            'is_active' => true,
        ]);

        $token = Password::createToken($user);

        $resetResponse = $this->post(route('password.update'), [
            'token' => $token,
            'email' => $user->email,
            'password' => 'NewPass123',
            'password_confirmation' => 'NewPass123',
        ]);

        $resetResponse->assertRedirect(route('login'));
        $resetResponse->assertSessionHas('status');

        $freshUser = $user->fresh();
        $this->assertTrue(Hash::check('NewPass123', $freshUser->password));
        $this->assertFalse(Hash::check('OldPass123', $freshUser->password));

        // Token tidak dapat digunakan kembali setelah berhasil reset
        $reuseResponse = $this->post(route('password.update'), [
            'token' => $token,
            'email' => $user->email,
            'password' => 'AnotherPass123',
            'password_confirmation' => 'AnotherPass123',
        ]);
        $reuseResponse->assertSessionHasErrors(['email']);

        // Password lama tidak berlaku saat login
        $this->post('/login', [
            'login' => $user->email,
            'password' => 'OldPass123',
        ])->assertSessionHasErrors(['login']);
        $this->assertGuest();

        // Password baru dapat digunakan untuk login
        $this->post('/login', [
            'login' => $user->email,
            'password' => 'NewPass123',
        ])->assertRedirect(route('mahasiswa.dashboard'));
        $this->assertAuthenticatedAs($freshUser);
    }
}
