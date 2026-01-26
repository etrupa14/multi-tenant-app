<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Invoice;
use App\Models\Organization;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InvoiceApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_invoice(): void
    {
        $organization = Organization::factory()->create();
        $admin = User::factory()->create([
            'organization_id' => $organization->id,
            'role' => UserRole::ADMIN,
        ]);

        $response = $this->actingAs($admin)->postJson('/api/invoices', [
            'vendor_name' => 'Test Vendor',
            'amount' => 1500.50,
            'status' => 'pending',
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'data' => ['id', 'vendor_name', 'amount', 'status'],
            ]);

        $this->assertDatabaseHas('invoices', [
            'vendor_name' => 'Test Vendor',
            'amount' => 1500.50,
            'organization_id' => $organization->id,
        ]);
    }

    public function test_accountant_cannot_create_invoice(): void
    {
        $organization = Organization::factory()->create();
        $accountant = User::factory()->create([
            'organization_id' => $organization->id,
            'role' => UserRole::ACCOUNTANT,
        ]);

        $response = $this->actingAs($accountant)->postJson('/api/invoices', [
            'vendor_name' => 'Test Vendor',
            'amount' => 1500.50,
        ]);

        $response->assertStatus(403);
    }

    public function test_user_can_list_only_their_organization_invoices(): void
    {
        $org1 = Organization::factory()->create();
        $org2 = Organization::factory()->create();

        $user1 = User::factory()->create(['organization_id' => $org1->id]);

        $invoice1 = Invoice::factory()->create(['organization_id' => $org1->id]);
        $invoice2 = Invoice::factory()->create(['organization_id' => $org2->id]);

        $response = $this->actingAs($user1)->getJson('/api/invoices');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $invoice1->id);
    }

    public function test_invoices_are_paginated(): void
    {
        $organization = Organization::factory()->create();
        $user = User::factory()->create(['organization_id' => $organization->id]);

        Invoice::factory()->count(20)->create(['organization_id' => $organization->id]);

        $response = $this->actingAs($user)->getJson('/api/invoices?per_page=10');

        $response->assertStatus(200)
            ->assertJsonCount(10, 'data')
            ->assertJsonStructure([
                'data',
                'links',
                'meta' => ['current_page', 'total'],
            ]);
    }

    public function test_can_filter_invoices_by_status(): void
    {
        $organization = Organization::factory()->create();
        $user = User::factory()->create(['organization_id' => $organization->id]);

        Invoice::factory()->create(['organization_id' => $organization->id, 'status' => 'pending']);
        Invoice::factory()->create(['organization_id' => $organization->id, 'status' => 'paid']);

        $response = $this->actingAs($user)->getJson('/api/invoices?status=pending');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.status', 'pending');
    }

    public function test_can_filter_invoices_by_vendor_name(): void
    {
        $organization = Organization::factory()->create();
        $user = User::factory()->create(['organization_id' => $organization->id]);

        Invoice::factory()->create([
            'organization_id' => $organization->id,
            'vendor_name' => 'Acme Corp',
        ]);
        Invoice::factory()->create([
            'organization_id' => $organization->id,
            'vendor_name' => 'Other Vendor',
        ]);

        $response = $this->actingAs($user)->getJson('/api/invoices?vendor_name=Acme');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.vendor_name', 'Acme Corp');
    }

    public function test_user_can_view_single_invoice_from_their_organization(): void
    {
        $organization = Organization::factory()->create();
        $user = User::factory()->create(['organization_id' => $organization->id]);
        $invoice = Invoice::factory()->create(['organization_id' => $organization->id]);

        $response = $this->actingAs($user)->getJson("/api/invoices/{$invoice->id}");

        $response->assertStatus(200)
            ->assertJsonPath('data.id', $invoice->id);
    }

    public function test_user_cannot_view_invoice_from_another_organization(): void
    {
        $org1 = Organization::factory()->create();
        $org2 = Organization::factory()->create();

        $user1 = User::factory()->create(['organization_id' => $org1->id]);
        $invoice2 = Invoice::factory()->create(['organization_id' => $org2->id]);

        $response = $this->actingAs($user1)->getJson("/api/invoices/{$invoice2->id}");

        $response->assertStatus(404);
    }

    public function test_admin_can_update_invoice(): void
    {
        $organization = Organization::factory()->create();
        $admin = User::factory()->create([
            'organization_id' => $organization->id,
            'role' => UserRole::ADMIN,
        ]);
        $invoice = Invoice::factory()->create(['organization_id' => $organization->id]);

        $response = $this->actingAs($admin)->putJson("/api/invoices/{$invoice->id}", [
            'vendor_name' => 'Updated Vendor',
            'amount' => 2000.00,
            'status' => 'paid',
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('data.vendor_name', 'Updated Vendor')
            ->assertJsonPath('data.amount', '2000.00');
    }

    public function test_accountant_cannot_update_invoice(): void
    {
        $organization = Organization::factory()->create();
        $accountant = User::factory()->create([
            'organization_id' => $organization->id,
            'role' => UserRole::ACCOUNTANT,
        ]);
        $invoice = Invoice::factory()->create(['organization_id' => $organization->id]);

        $response = $this->actingAs($accountant)->putJson("/api/invoices/{$invoice->id}", [
            'vendor_name' => 'Updated Vendor',
        ]);

        $response->assertStatus(403);
    }

    public function test_admin_can_delete_invoice(): void
    {
        $organization = Organization::factory()->create();
        $admin = User::factory()->create([
            'organization_id' => $organization->id,
            'role' => UserRole::ADMIN,
        ]);
        $invoice = Invoice::factory()->create(['organization_id' => $organization->id]);

        $response = $this->actingAs($admin)->deleteJson("/api/invoices/{$invoice->id}");

        $response->assertStatus(204);
        $this->assertDatabaseMissing('invoices', ['id' => $invoice->id]);
    }

    public function test_accountant_cannot_delete_invoice(): void
    {
        $organization = Organization::factory()->create();
        $accountant = User::factory()->create([
            'organization_id' => $organization->id,
            'role' => UserRole::ACCOUNTANT,
        ]);
        $invoice = Invoice::factory()->create(['organization_id' => $organization->id]);

        $response = $this->actingAs($accountant)->deleteJson("/api/invoices/{$invoice->id}");

        $response->assertStatus(403);
        $this->assertDatabaseHas('invoices', ['id' => $invoice->id]);
    }

    public function test_create_invoice_validates_required_fields(): void
    {
        $organization = Organization::factory()->create();
        $admin = User::factory()->create([
            'organization_id' => $organization->id,
            'role' => UserRole::ADMIN,
        ]);

        $response = $this->actingAs($admin)->postJson('/api/invoices', []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['vendor_name', 'amount']);
    }

    public function test_create_invoice_validates_amount_is_positive(): void
    {
        $organization = Organization::factory()->create();
        $admin = User::factory()->create([
            'organization_id' => $organization->id,
            'role' => UserRole::ADMIN,
        ]);

        $response = $this->actingAs($admin)->postJson('/api/invoices', [
            'vendor_name' => 'Test',
            'amount' => -100,
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['amount']);
    }

    public function test_create_invoice_validates_status_values(): void
    {
        $organization = Organization::factory()->create();
        $admin = User::factory()->create([
            'organization_id' => $organization->id,
            'role' => UserRole::ADMIN,
        ]);

        $response = $this->actingAs($admin)->postJson('/api/invoices', [
            'vendor_name' => 'Test',
            'amount' => 100,
            'status' => 'invalid_status',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['status']);
    }
}
