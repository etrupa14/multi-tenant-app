<?php

namespace Tests\Unit;

use App\Models\Organization;
use App\Models\User;
use App\Repositories\AuthRepository;
use App\Services\AuthService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthServiceTest extends TestCase
{
    use RefreshDatabase;

    private AuthService $authService;

    protected function setUp(): void
    {
        parent::setUp();

        $authRepository = new AuthRepository();
        $this->authService = new AuthService($authRepository);
    }

    public function test_login_returns_user_and_token_with_valid_credentials(): void
    {
        $organization = Organization::factory()->create();
        $user = User::factory()->create([
            'organization_id' => $organization->id,
            'email' => 'test@example.com',
            'password' => bcrypt('password123'),
        ]);

        $result = $this->authService->login([
            'email' => 'test@example.com',
            'password' => 'password123',
        ]);

        $this->assertNotNull($result);
        $this->assertArrayHasKey('user', $result);
        $this->assertArrayHasKey('token', $result);
        $this->assertEquals($user->id, $result['user']->id);
        $this->assertNotEmpty($result['token']);
    }

    public function test_login_returns_null_with_invalid_email(): void
    {
        $organization = Organization::factory()->create();
        User::factory()->create([
            'organization_id' => $organization->id,
            'email' => 'test@example.com',
            'password' => bcrypt('password123'),
        ]);

        $result = $this->authService->login([
            'email' => 'wrong@example.com',
            'password' => 'password123',
        ]);

        $this->assertNull($result);
    }

    public function test_login_returns_null_with_invalid_password(): void
    {
        $organization = Organization::factory()->create();
        User::factory()->create([
            'organization_id' => $organization->id,
            'email' => 'test@example.com',
            'password' => bcrypt('password123'),
        ]);

        $result = $this->authService->login([
            'email' => 'test@example.com',
            'password' => 'wrongpassword',
        ]);

        $this->assertNull($result);
    }

    public function test_get_current_user_returns_user_with_organization(): void
    {
        $organization = Organization::factory()->create(['name' => 'Test Org']);
        $user = User::factory()->create([
            'organization_id' => $organization->id,
        ]);

        $result = $this->authService->getCurrentUser($user);

        $this->assertEquals($user->id, $result->id);
        $this->assertTrue($result->relationLoaded('organization'));
        $this->assertEquals('Test Org', $result->organization->name);
    }

    public function test_logout_revokes_user_token(): void
    {
        $organization = Organization::factory()->create();
        $user = User::factory()->create([
            'organization_id' => $organization->id,
        ]);

        // Create a token
        $token = $user->createToken('test-token');
        $user->withAccessToken($token->accessToken);

        $result = $this->authService->logout($user);

        $this->assertTrue($result);
        $this->assertDatabaseMissing('personal_access_tokens', [
            'tokenable_id' => $user->id,
        ]);
    }
}
