<?php

namespace Tests\Unit;

use App\Models\Organization;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TenantScopeTest extends TestCase
{
    use RefreshDatabase;

    public function test_tenant_scope_filters_users_by_organization(): void
    {
        $org1 = Organization::factory()->create();
        $org2 = Organization::factory()->create();

        $user1 = User::factory()->create(['organization_id' => $org1->id]);
        $user2 = User::factory()->create(['organization_id' => $org2->id]);

        $this->actingAs($user1);

        $users = User::all();

        $this->assertCount(1, $users);
        $this->assertEquals($user1->id, $users->first()->id);
    }

    public function test_tenant_scope_does_not_apply_when_not_authenticated(): void
    {
        $org1 = Organization::factory()->create();
        $org2 = Organization::factory()->create();

        User::factory()->create(['organization_id' => $org1->id]);
        User::factory()->create(['organization_id' => $org2->id]);

        $users = User::all();

        $this->assertCount(2, $users);
    }

    public function test_creating_user_auto_assigns_organization_id(): void
    {
        $organization = Organization::factory()->create();
        $user = User::factory()->create(['organization_id' => $organization->id]);

        $this->actingAs($user);

        $newUser = User::factory()->make(['organization_id' => null])->toArray();
        $newUser['password'] = 'password';
        $created = User::create($newUser);

        $this->assertEquals($organization->id, $created->organization_id);
    }
}
