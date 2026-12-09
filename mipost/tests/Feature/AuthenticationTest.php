<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_web_login_and_logout(): void
    {
        $user = $this->createUser();

        $this->get('/dashboard')->assertRedirect('/login');
        $this->post('/login', ['email' => $user->email, 'password' => 'incorrecta'])
            ->assertSessionHasErrors('email');
        $this->post('/login', ['email' => $user->email, 'password' => 'prueba-local'])
            ->assertRedirect('/dashboard');

        $this->assertAuthenticatedAs($user);
        $this->get('/dashboard')->assertOk();
        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_api_token_can_read_profile_and_be_revoked(): void
    {
        $user = $this->createUser();

        $this->get('/api/me')->assertUnauthorized()->assertJsonStructure(['message']);
        $this->postJson('/api/login', ['email' => $user->email, 'password' => 'incorrecta'])
            ->assertUnprocessable()->assertJsonValidationErrors('email');

        $token = $this->postJson('/api/login', ['email' => $user->email, 'password' => 'prueba-local'])
            ->assertOk()->assertJsonPath('token_type', 'Bearer')->json('token');
        $otherToken = $user->createToken('otro-dispositivo');

        $this->withToken($token)->getJson('/api/me')->assertExactJson([
            'id' => $user->id, 'name' => $user->name, 'email' => $user->email,
        ]);

        Auth::forgetGuards();
        $this->postJson('/api/logout')->assertNoContent();
        Auth::forgetGuards();
        $this->getJson('/api/me')->assertUnauthorized();
        $this->withToken($otherToken->plainTextToken)->getJson('/api/me')->assertOk();
    }

    public function test_api_limits_login_attempts(): void
    {
        for ($attempt = 0; $attempt < 6; $attempt++) {
            $this->postJson('/api/login')->assertUnprocessable();
        }

        $this->postJson('/api/login')->assertTooManyRequests();
    }

    private function createUser(): User
    {
        return User::create([
            'name' => 'Cuenta de prueba',
            'email' => 'prueba@example.test',
            'password' => 'prueba-local',
        ]);
    }
}
