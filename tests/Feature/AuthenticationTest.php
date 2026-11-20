<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_view_the_login_form(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Iniciar sesión');
    }

    public function test_guest_can_view_the_registration_form(): void
    {
        $this->get(route('register'))
            ->assertOk()
            ->assertSee('Crear cuenta');
    }

    public function test_registration_stores_a_hashed_password_and_authenticates_the_user(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Ana Sol',
            'email' => 'ana@example.com',
            'password' => 'energia-solar-123',
            'password_confirmation' => 'energia-solar-123',
        ]);

        $response->assertRedirect(route('vista_inicio'));
        $this->assertDatabaseHas('users', [
            'name' => 'Ana Sol',
            'email' => 'ana@example.com',
        ]);

        $user = User::where('email', 'ana@example.com')->firstOrFail();
        $this->assertAuthenticatedAs($user);
        $this->assertTrue(Hash::check('energia-solar-123', $user->password));
    }

    public function test_registration_rejects_an_existing_email(): void
    {
        User::factory()->create(['email' => 'ana@example.com']);

        $this->post(route('register.store'), [
            'name' => 'Ana Sol',
            'email' => 'ana@example.com',
            'password' => 'energia-solar-123',
            'password_confirmation' => 'energia-solar-123',
        ])->assertSessionHasErrors([
            'email' => 'Este correo ya está registrado.',
        ]);

        $this->assertDatabaseCount('users', 1);
    }

    public function test_registration_requires_matching_password_confirmation(): void
    {
        $this->post(route('register.store'), [
            'name' => 'Ana Sol',
            'email' => 'ana@example.com',
            'password' => 'energia-solar-123',
            'password_confirmation' => 'otra-contrasena',
        ])->assertSessionHasErrors([
            'password' => 'Las contraseñas no coinciden.',
        ]);

        $this->assertDatabaseCount('users', 0);
    }

    public function test_user_can_sign_in_with_valid_credentials(): void
    {
        $user = User::factory()->create([
            'email' => 'ana@example.com',
            'password' => 'energia-solar-123',
        ]);

        $this->post(route('login.store'), [
            'email' => 'ana@example.com',
            'password' => 'energia-solar-123',
        ])->assertRedirect(route('vista_inicio'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_invalid_credentials_do_not_authenticate_the_user(): void
    {
        User::factory()->create([
            'email' => 'ana@example.com',
            'password' => 'energia-solar-123',
        ]);

        $this->post(route('login.store'), [
            'email' => 'ana@example.com',
            'password' => 'contrasena-incorrecta',
        ])->assertSessionHasErrors([
            'email' => 'El correo o la contraseña no son correctos.',
        ]);

        $this->assertGuest();
    }

    public function test_authenticated_user_can_sign_out(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }
}
