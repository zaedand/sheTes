<?php

namespace Tests\Feature\Auth;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\PersonalAccessToken;
use Tests\TestCase;

class ApiAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    private function createUserWithRole(string $roleName = 'foreman', array $overrides = []): User
    {
        $role = Role::firstOrCreate(
            ['name' => $roleName],
            ['description' => $roleName, 'permissions' => ['dashboard.view']],
        );

        return User::factory()->create(array_merge([
            'role_id' => $role->id,
            'is_active' => true,
        ], $overrides));
    }

    public function test_api_login_succeeds_and_issues_expiring_token(): void
    {
        $user = $this->createUserWithRole('supervisor');

        $response = $this->postJson('/api/v1/login', [
            'email' => strtoupper($user->email),
            'password' => 'password',
            'device_name' => 'android-patrol',
        ]);

        $response->assertOk()
            ->assertJsonStructure([
                'data' => [
                    'user' => ['id', 'name', 'email', 'role_id', 'role', 'is_active'],
                    'token',
                    'expires_at',
                ],
            ]);

        $this->assertNotNull($response->json('data.expires_at'));
        $this->assertNotNull($user->fresh()->last_login_at);

        $tokenRecord = PersonalAccessToken::first();
        $this->assertNotNull($tokenRecord);
        $this->assertNotNull($tokenRecord->expires_at);
        $this->assertSame('android-patrol', $tokenRecord->name);
    }

    public function test_api_login_fails_with_wrong_password(): void
    {
        $user = $this->createUserWithRole();

        $response = $this->postJson('/api/v1/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors('email');

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    public function test_api_login_rejects_inactive_user(): void
    {
        $user = $this->createUserWithRole('foreman', ['is_active' => false]);

        $response = $this->postJson('/api/v1/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertForbidden();
        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    public function test_web_login_rejects_inactive_user(): void
    {
        $user = $this->createUserWithRole('foreman', ['is_active' => false]);

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertGuest();
    }

    public function test_api_login_is_rate_limited_after_five_attempts(): void
    {
        $user = $this->createUserWithRole();

        for ($i = 0; $i < 5; $i++) {
            $this->postJson('/api/v1/login', [
                'email' => $user->email,
                'password' => 'wrong-password',
            ])->assertUnprocessable();
        }

        $this->postJson('/api/v1/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ])->assertTooManyRequests();
    }

    public function test_expired_sanctum_token_is_rejected(): void
    {
        $user = $this->createUserWithRole();

        $newToken = $user->createToken('expired-device', ['*'], now()->subMinute());

        $this->withHeader('Authorization', 'Bearer '.$newToken->plainTextToken)
            ->getJson('/api/v1/user')
            ->assertUnauthorized();
    }

    public function test_authenticated_api_user_can_fetch_profile_and_logout(): void
    {
        $user = $this->createUserWithRole('she');

        $loginResponse = $this->postJson('/api/v1/login', [
            'email' => $user->email,
            'password' => 'password',
        ])->assertOk();

        $token = $loginResponse->json('data.token');

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson('/api/v1/user')
            ->assertOk()
            ->assertJsonPath('data.email', $user->email)
            ->assertJsonPath('data.role.name', 'she');

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->postJson('/api/v1/logout')
            ->assertOk();

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    public function test_public_registration_endpoints_are_disabled(): void
    {
        $this->postJson('/api/v1/register', [
            'name' => 'Public User',
            'email' => 'public@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertNotFound();

        $this->get('/register')->assertNotFound();
        $this->post('/register', [
            'name' => 'Public User',
            'email' => 'public@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertNotFound();
    }
}
