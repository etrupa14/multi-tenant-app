<?php

namespace Tests\Unit;

use App\Models\Organization;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrganizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_organization_has_users_relationship(): void
    {
        $organization = Organization::factory()->create();

        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Collection::class, $organization->users);
    }

    public function test_organization_can_have_multiple_users(): void
    {
        $organization = Organization::factory()->create();
        User::factory()->count(3)->create(['organization_id' => $organization->id]);

        $this->assertCount(3, $organization->users);
    }

    public function test_organization_has_fillable_attributes(): void
    {
        $organization = new Organization();

        $this->assertEquals(['name'], $organization->getFillable());
    }
}
