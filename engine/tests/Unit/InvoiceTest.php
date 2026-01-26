<?php

namespace Tests\Unit;

use App\Models\Invoice;
use App\Models\Organization;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InvoiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_invoice_belongs_to_organization(): void
    {
        $organization = Organization::factory()->create();
        $invoice = Invoice::factory()->create(['organization_id' => $organization->id]);

        $this->assertInstanceOf(Organization::class, $invoice->organization);
        $this->assertEquals($organization->id, $invoice->organization_id);
    }

    public function test_invoice_has_fillable_attributes(): void
    {
        $invoice = new Invoice();

        $this->assertEquals(
            ['organization_id', 'vendor_name', 'amount', 'status'],
            $invoice->getFillable()
        );
    }

    public function test_invoice_amount_is_cast_to_decimal(): void
    {
        $invoice = Invoice::factory()->create(['amount' => 1234.56]);

        $this->assertIsString($invoice->amount);
        $this->assertEquals('1234.56', $invoice->amount);
    }

    public function test_tenant_scope_filters_invoices_by_organization(): void
    {
        $org1 = Organization::factory()->create();
        $org2 = Organization::factory()->create();

        $user1 = User::factory()->create(['organization_id' => $org1->id]);

        $invoice1 = Invoice::factory()->create(['organization_id' => $org1->id]);
        $invoice2 = Invoice::factory()->create(['organization_id' => $org2->id]);

        $this->actingAs($user1);

        $invoices = Invoice::all();

        $this->assertCount(1, $invoices);
        $this->assertEquals($invoice1->id, $invoices->first()->id);
    }

    public function test_creating_invoice_auto_assigns_organization_id(): void
    {
        $organization = Organization::factory()->create();
        $user = User::factory()->create(['organization_id' => $organization->id]);

        $this->actingAs($user);

        $invoice = Invoice::create([
            'vendor_name' => 'Test Vendor',
            'amount' => 1000.00,
            'status' => 'pending',
        ]);

        $this->assertEquals($organization->id, $invoice->organization_id);
    }
}
