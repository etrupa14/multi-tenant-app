<?php

namespace Tests\Feature;

use App\Models\Organization;
use App\Models\User;
use App\Models\Vendor;
use App\Models\Invoice;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class VendorApiTest extends TestCase
{
    use RefreshDatabase;

    private Organization $organization;
    private User $admin;
    private User $accountant;

    protected function setUp(): void
    {
        parent::setUp();

        $this->organization = Organization::factory()->create();
        $this->admin = User::factory()->create([
            'organization_id' => $this->organization->id,
            'role' => 'admin',
        ]);
        $this->accountant = User::factory()->create([
            'organization_id' => $this->organization->id,
            'role' => 'accountant',
        ]);
    }

    public function test_can_list_vendors(): void
    {
        Sanctum::actingAs($this->admin);

        $vendor1 = Vendor::factory()->create(['organization_id' => $this->organization->id]);
        $vendor2 = Vendor::factory()->create(['organization_id' => $this->organization->id]);

        $response = $this->getJson('/api/vendors');

        $response->assertStatus(200)
            ->assertJsonCount(2, 'data')
            ->assertJsonFragment(['name' => $vendor1->name])
            ->assertJsonFragment(['name' => $vendor2->name]);
    }

    public function test_can_search_vendors(): void
    {
        Sanctum::actingAs($this->admin);

        $vendor1 = Vendor::factory()->create([
            'organization_id' => $this->organization->id,
            'name' => 'Acme Corporation',
        ]);
        $vendor2 = Vendor::factory()->create([
            'organization_id' => $this->organization->id,
            'name' => 'Tech Solutions',
        ]);

        $response = $this->getJson('/api/vendors/search?q=Acme');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonFragment(['name' => 'Acme Corporation']);
    }

    public function test_can_show_vendor(): void
    {
        Sanctum::actingAs($this->admin);

        $vendor = Vendor::factory()->create(['organization_id' => $this->organization->id]);

        $response = $this->getJson("/api/vendors/{$vendor->id}");

        $response->assertStatus(200)
            ->assertJsonFragment([
                'id' => $vendor->id,
                'name' => $vendor->name,
            ]);
    }

    public function test_admin_can_create_vendor(): void
    {
        Sanctum::actingAs($this->admin);

        $vendorData = [
            'name' => 'New Vendor',
            'contact_email' => 'contact@newvendor.com',
            'contact_phone' => '555-1234',
        ];

        $response = $this->postJson('/api/vendors', $vendorData);

        $response->assertStatus(201)
            ->assertJsonFragment(['name' => 'New Vendor']);

        $this->assertDatabaseHas('vendors', [
            'name' => 'New Vendor',
            'organization_id' => $this->organization->id,
        ]);
    }

    public function test_accountant_cannot_create_vendor(): void
    {
        Sanctum::actingAs($this->accountant);

        $vendorData = [
            'name' => 'New Vendor',
            'contact_email' => 'contact@newvendor.com',
        ];

        $response = $this->postJson('/api/vendors', $vendorData);

        $response->assertStatus(403);
    }

    public function test_admin_can_update_vendor(): void
    {
        Sanctum::actingAs($this->admin);

        $vendor = Vendor::factory()->create(['organization_id' => $this->organization->id]);

        $response = $this->putJson("/api/vendors/{$vendor->id}", [
            'name' => 'Updated Vendor',
        ]);

        $response->assertStatus(200)
            ->assertJsonFragment(['name' => 'Updated Vendor']);

        $this->assertDatabaseHas('vendors', [
            'id' => $vendor->id,
            'name' => 'Updated Vendor',
        ]);
    }

    public function test_accountant_cannot_update_vendor(): void
    {
        Sanctum::actingAs($this->accountant);

        $vendor = Vendor::factory()->create(['organization_id' => $this->organization->id]);

        $response = $this->putJson("/api/vendors/{$vendor->id}", [
            'name' => 'Updated Vendor',
        ]);

        $response->assertStatus(403);
    }

    public function test_admin_can_delete_vendor(): void
    {
        Sanctum::actingAs($this->admin);

        $vendor = Vendor::factory()->create(['organization_id' => $this->organization->id]);

        $response = $this->deleteJson("/api/vendors/{$vendor->id}");

        $response->assertStatus(204);

        $this->assertDatabaseMissing('vendors', ['id' => $vendor->id]);
    }

    public function test_accountant_cannot_delete_vendor(): void
    {
        Sanctum::actingAs($this->accountant);

        $vendor = Vendor::factory()->create(['organization_id' => $this->organization->id]);

        $response = $this->deleteJson("/api/vendors/{$vendor->id}");

        $response->assertStatus(403);
    }

    public function test_cannot_delete_vendor_with_invoices(): void
    {
        Sanctum::actingAs($this->admin);

        $vendor = Vendor::factory()->create(['organization_id' => $this->organization->id]);
        Invoice::factory()->create([
            'organization_id' => $this->organization->id,
            'vendor_id' => $vendor->id,
        ]);

        $response = $this->deleteJson("/api/vendors/{$vendor->id}");

        // Should fail due to foreign key constraint
        $response->assertStatus(500);

        $this->assertDatabaseHas('vendors', ['id' => $vendor->id]);
    }

    public function test_tenant_isolation_for_vendors(): void
    {
        $otherOrg = Organization::factory()->create();
        $otherVendor = Vendor::factory()->create(['organization_id' => $otherOrg->id]);

        Sanctum::actingAs($this->admin);

        $response = $this->getJson('/api/vendors');

        $response->assertStatus(200)
            ->assertJsonMissing(['id' => $otherVendor->id]);
    }

    public function test_cannot_access_other_organization_vendor(): void
    {
        $otherOrg = Organization::factory()->create();
        $otherVendor = Vendor::factory()->create(['organization_id' => $otherOrg->id]);

        Sanctum::actingAs($this->admin);

        $response = $this->getJson("/api/vendors/{$otherVendor->id}");

        $response->assertStatus(404);
    }

    public function test_unauthenticated_user_cannot_access_vendors(): void
    {
        $response = $this->getJson('/api/vendors');

        $response->assertStatus(401);
    }
}
