<?php

namespace Tests\Unit;

use App\Models\Organization;
use App\Models\Vendor;
use App\Models\Invoice;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VendorTest extends TestCase
{
    use RefreshDatabase;

    public function test_vendor_belongs_to_organization(): void
    {
        $organization = Organization::factory()->create();
        $vendor = Vendor::factory()->create(['organization_id' => $organization->id]);

        $this->assertInstanceOf(Organization::class, $vendor->organization);
        $this->assertEquals($organization->id, $vendor->organization->id);
    }

    public function test_vendor_has_many_invoices(): void
    {
        $vendor = Vendor::factory()->create();
        $invoice1 = Invoice::factory()->create(['vendor_id' => $vendor->id, 'organization_id' => $vendor->organization_id]);
        $invoice2 = Invoice::factory()->create(['vendor_id' => $vendor->id, 'organization_id' => $vendor->organization_id]);

        $this->assertCount(2, $vendor->invoices);
        $this->assertInstanceOf(Invoice::class, $vendor->invoices->first());
    }

    public function test_vendor_has_fillable_attributes(): void
    {
        $vendor = new Vendor();
        $fillable = ['organization_id', 'name', 'contact_email', 'contact_phone'];

        $this->assertEquals($fillable, $vendor->getFillable());
    }

    public function test_vendor_scope_filters_by_tenant(): void
    {
        $org1 = Organization::factory()->create();
        $org2 = Organization::factory()->create();

        $vendor1 = Vendor::factory()->create(['organization_id' => $org1->id]);
        $vendor2 = Vendor::factory()->create(['organization_id' => $org2->id]);

        $this->actingAs($this->createUserForOrganization($org1));

        $vendors = Vendor::all();

        $this->assertCount(1, $vendors);
        $this->assertEquals($vendor1->id, $vendors->first()->id);
    }

    private function createUserForOrganization(Organization $organization)
    {
        return \App\Models\User::factory()->create([
            'organization_id' => $organization->id,
            'role' => 'admin',
        ]);
    }
}
