<?php

namespace Tests\Unit;

use App\Enums\UserRole;
use App\Models\Invoice;
use App\Models\Organization;
use App\Models\User;
use App\Repositories\InvoiceRepository;
use App\Services\InvoiceService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InvoiceServiceTest extends TestCase
{
    use RefreshDatabase;

    private InvoiceService $invoiceService;
    private Organization $organization;
    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->organization = Organization::factory()->create();
        $this->user = User::factory()->create([
            'organization_id' => $this->organization->id,
            'role' => UserRole::ADMIN,
        ]);

        // Authenticate user to enable tenant scope
        $this->actingAs($this->user);

        $invoiceRepository = new InvoiceRepository(new Invoice());
        $this->invoiceService = new InvoiceService($invoiceRepository);
    }

    public function test_create_invoice(): void
    {
        $data = [
            'vendor_name' => 'Test Vendor',
            'amount' => 150.00,
            'status' => 'pending',
        ];

        $invoice = $this->invoiceService->createInvoice($data);

        $this->assertInstanceOf(Invoice::class, $invoice);
        $this->assertEquals('Test Vendor', $invoice->vendor_name);
        $this->assertEquals(150.00, $invoice->amount);
        $this->assertEquals('pending', $invoice->status);
        $this->assertEquals($this->organization->id, $invoice->organization_id);
    }

    public function test_get_invoice(): void
    {
        $invoice = Invoice::factory()->create([
            'organization_id' => $this->organization->id,
            'vendor_name' => 'Test Vendor',
        ]);

        $result = $this->invoiceService->getInvoice($invoice->id);

        $this->assertNotNull($result);
        $this->assertEquals($invoice->id, $result->id);
        $this->assertEquals('Test Vendor', $result->vendor_name);
    }

    public function test_get_invoice_returns_null_for_nonexistent(): void
    {
        $result = $this->invoiceService->getInvoice(9999);

        $this->assertNull($result);
    }

    public function test_update_invoice(): void
    {
        $invoice = Invoice::factory()->create([
            'organization_id' => $this->organization->id,
            'vendor_name' => 'Old Vendor',
            'amount' => 100.00,
        ]);

        $result = $this->invoiceService->updateInvoice($invoice->id, [
            'vendor_name' => 'New Vendor',
            'amount' => 200.00,
        ]);

        $this->assertNotNull($result);
        $this->assertEquals('New Vendor', $result->vendor_name);
        $this->assertEquals(200.00, $result->amount);
    }

    public function test_delete_invoice(): void
    {
        $invoice = Invoice::factory()->create([
            'organization_id' => $this->organization->id,
        ]);

        $result = $this->invoiceService->deleteInvoice($invoice->id);

        $this->assertTrue($result);
        $this->assertDatabaseMissing('invoices', ['id' => $invoice->id]);
    }

    public function test_get_paginated_invoices(): void
    {
        Invoice::factory()->count(5)->create([
            'organization_id' => $this->organization->id,
        ]);

        $result = $this->invoiceService->getPaginatedInvoices([], 10);

        $this->assertEquals(5, $result->total());
        $this->assertCount(5, $result->items());
    }

    public function test_get_paginated_invoices_with_status_filter(): void
    {
        Invoice::factory()->count(3)->create([
            'organization_id' => $this->organization->id,
            'status' => 'pending',
        ]);

        Invoice::factory()->count(2)->create([
            'organization_id' => $this->organization->id,
            'status' => 'paid',
        ]);

        $result = $this->invoiceService->getPaginatedInvoices(['status' => 'pending'], 10);

        $this->assertEquals(3, $result->total());
    }

    public function test_get_paginated_invoices_with_vendor_filter(): void
    {
        Invoice::factory()->create([
            'organization_id' => $this->organization->id,
            'vendor_name' => 'Acme Corp',
        ]);

        Invoice::factory()->create([
            'organization_id' => $this->organization->id,
            'vendor_name' => 'Other Vendor',
        ]);

        $result = $this->invoiceService->getPaginatedInvoices(['vendor_name' => 'Acme'], 10);

        $this->assertEquals(1, $result->total());
        $this->assertEquals('Acme Corp', $result->items()[0]->vendor_name);
    }
}
