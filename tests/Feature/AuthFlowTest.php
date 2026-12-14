<?php

namespace Larashield\Tests\Feature;

use Illuminate\Support\Facades\Hash;
use Larashield\Models\User;
use Larashield\Tests\TestCase;

class AuthFlowTest extends TestCase
{
    private function validRegistration(): array
    {
        return [
            'name' => 'Test User',
            'email' => 'user@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
            'gender' => 'male',
        ];
    }

    public function test_registration_creates_a_user_and_returns_a_token(): void
    {
        $response = $this->postJson('/api/v1/register', $this->validRegistration());

        $response->assertOk();
        $json = $response->json();

        $this->assertArrayHasKey('data', $json);
        $this->assertArrayHasKey('token', $json['data']);
        $this->assertSame('user@example.com', $json['data']['user']['email']);

        $this->assertDatabaseHas('users', ['email' => 'user@example.com']);

        $user = User::where('email', 'user@example.com')->first();
        $this->assertTrue(Hash::check('secret123', $user->password));
    }

    public function test_registration_rejects_missing_required_fields(): void
    {
        $payload = $this->validRegistration();
        unset($payload['gender']);

        $response = $this->postJson('/api/v1/register', $payload);

        $response->assertStatus(422);
        $this->assertDatabaseMissing('users', ['email' => 'user@example.com']);
    }

    public function test_login_returns_a_usable_token(): void
    {
        User::create([
            'name' => 'Login User',
            'email' => 'login@example.com',
            'password' => 'secret123',
            'status' => 1,
        ]);

        $response = $this->postJson('/api/v1/login', [
            'email' => 'login@example.com',
            'password' => 'secret123',
        ]);

        $response->assertOk();
        $json = $response->json();

        $this->assertArrayHasKey('token', $json['data']);
        $this->assertNotEmpty($json['data']['token']);

        // A successful login is written to the audit log.
        $this->assertDatabaseHas('audits', ['event' => 'login']);
    }

    public function test_login_rejects_a_wrong_password(): void
    {
        User::create([
            'name' => 'Login User',
            'email' => 'login@example.com',
            'password' => 'secret123',
            'status' => 1,
        ]);

        $response = $this->postJson('/api/v1/login', [
            'email' => 'login@example.com',
            'password' => 'wrong-password',
        ]);

        $response->assertStatus(401);
        $this->assertDatabaseMissing('audits', ['event' => 'login']);
    }

    public function test_authenticated_profile_request_works_with_the_token(): void
    {
        User::create([
            'name' => 'Profile User',
            'email' => 'profile@example.com',
            'password' => 'secret123',
            'status' => 1,
        ]);

        $login = $this->postJson('/api/v1/login', [
            'email' => 'profile@example.com',
            'password' => 'secret123',
        ]);

        $token = $login->json('data.token');
        $this->assertNotEmpty($token);

        $this->withToken($token)
            ->getJson('/api/v1/profile')
            ->assertOk()
            ->assertJsonPath('data.user.email', 'profile@example.com');
    }

    public function test_profile_request_is_rejected_without_a_token(): void
    {
        $this->getJson('/api/v1/profile')->assertStatus(401);
    }

    public function test_logout_revokes_the_token(): void
    {
        User::create([
            'name' => 'Logout User',
            'email' => 'logout@example.com',
            'password' => 'secret123',
            'status' => 1,
        ]);

        $login = $this->postJson('/api/v1/login', [
            'email' => 'logout@example.com',
            'password' => 'secret123',
        ]);

        $token = $login->json('data.token');

        $this->withToken($token)->postJson('/api/v1/logout')->assertOk();

        // The token row is gone, so a fresh request (new guard instance) is
        // rejected. Testbench reuses one guard instance across requests in a
        // single test, so the cached user must be dropped first.
        $this->assertDatabaseMissing('personal_access_tokens', [
            'token' => hash('sha256', $token),
        ]);

        $this->app['auth']->forgetGuards();

        $this->withToken($token)
            ->getJson('/api/v1/profile')
            ->assertStatus(401);
    }
}
