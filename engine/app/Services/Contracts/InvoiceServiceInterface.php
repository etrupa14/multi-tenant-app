<?php

namespace App\Services\Contracts;

use App\Models\Invoice;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface InvoiceServiceInterface
{
    /**
     * Get paginated invoices with optional filters
     *
     * @param array $filters
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function getPaginatedInvoices(array $filters = [], int $perPage = 15): LengthAwarePaginator;

    /**
     * Get a single invoice by ID
     *
     * @param int $id
     * @return Invoice|null
     */
    public function getInvoice(int $id): ?Invoice;

    /**
     * Create a new invoice
     *
     * @param array $data
     * @return Invoice
     */
    public function createInvoice(array $data): Invoice;

    /**
     * Update an existing invoice
     *
     * @param int $id
     * @param array $data
     * @return Invoice|null
     */
    public function updateInvoice(int $id, array $data): ?Invoice;

    /**
     * Delete an invoice
     *
     * @param int $id
     * @return bool
     */
    public function deleteInvoice(int $id): bool;
}
