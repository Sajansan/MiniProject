<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register_with_a_hashed_password(): void
    {
        $this->post(route('register'), [
            'name' => 'Nimal Perera',
            'email' => 'Nimal@example.test',
            'password' => 'passphrase-2026',
            'password_confirmation' => 'passphrase-2026',
        ])->assertRedirect(route('properties.index'));

        $user = User::whereEmail('nimal@example.test')->firstOrFail();
        $this->assertAuthenticatedAs($user);
        $this->assertTrue(Hash::check('passphrase-2026', $user->password));
        $this->assertNotSame('passphrase-2026', $user->password);
    }

    public function test_registration_requires_unique_email_and_matching_confirmation(): void
    {
        User::factory()->create(['email' => 'existing@example.test']);

        $this->post(route('register'), [
            'name' => 'Second User',
            'email' => 'Existing@example.test',
            'password' => 'passphrase-2026',
            'password_confirmation' => 'different-password',
        ])->assertSessionHasErrors(['email', 'password']);

        $this->assertGuest();
        $this->assertDatabaseCount('users', 1);
    }

    public function test_login_regenerates_session_and_logout_clears_it(): void
    {
        $user = User::factory()->create([
            'email' => 'member@example.test',
            'password' => 'passphrase-2026',
        ]);
        $this->withSession(['logout_check' => true]);
        $oldId = session()->getId();

        $this->post(route('login'), [
            'email' => 'MEMBER@example.test',
            'password' => 'passphrase-2026',
        ])->assertRedirect(route('properties.index'));

        $this->assertAuthenticatedAs($user);
        $this->assertNotSame($oldId, session()->getId());
        $oldToken = session()->token();

        $this->post(route('logout'))->assertRedirect(route('login'))->assertSessionMissing('logout_check');

        $this->assertGuest();
        $this->assertNotSame($oldToken, session()->token());
    }

    public function test_wrong_password_is_rejected(): void
    {
        $user = User::factory()->create();

        $this->post(route('login'), [
            'email' => $user->email,
            'password' => 'incorrect-password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_auth_pages_render_password_visibility_toggles(): void
    {
        $this->get(route('login'))->assertOk()
            ->assertSee('data-password-toggle="password"', false);

        $this->get(route('register'))->assertOk()
            ->assertSee('data-password-toggle="password"', false)
            ->assertSee('data-password-toggle="password_confirmation"', false);
    }

    public function test_registration_rejects_invalid_name_email_and_short_password(): void
    {
        $this->post(route('register'), [
            'name' => '1234',
            'email' => 'invalid@nodomain',
            'password' => 'short',
            'password_confirmation' => 'short',
        ])->assertSessionHasErrors(['name', 'email', 'password']);

        $this->assertGuest();
        $this->assertDatabaseCount('users', 0);
    }
}
