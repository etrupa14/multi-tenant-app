<?php

namespace Tests\Unit;

use App\Enums\UserRole;
use App\Models\Organization;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_belongs_to_organization(): void
    {
        $organization = Organization::factory()->create();
        $user = User::factory()->create(['organization_id' => $organization->id]);

        $this->assertInstanceOf(Organization::class, $user->organization);
        $this->assertEquals($organization->id, $user->organization->id);
    }

    public function test_user_role_is_cast_to_enum(): void
    {
        $user = User::factory()->create(['role' => 'admin']);

        $this->assertInstanceOf(UserRole::class, $user->role);
        $this->assertEquals(UserRole::ADMIN, $user->role);
    }

    public function test_is_admin_returns_true_for_admin_user(): void
    {
        $user = User::factory()->create(['role' => UserRole::ADMIN]);

        $this->assertTrue($user->isAdmin());
        $this->assertFalse($user->isAccountant());
    }

    public function test_is_accountant_returns_true_for_accountant_user(): void
    {
        $user = User::factory()->create(['role' => UserRole::ACCOUNTANT]);

        $this->assertTrue($user->isAccountant());
        $this->assertFalse($user->isAdmin());
    }

    public function test_password_is_hidden_from_array(): void
    {
        $user = User::factory()->create();

        $this->assertArrayNotHasKey('password', $user->toArray());
    }
}
