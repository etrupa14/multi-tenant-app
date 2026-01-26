<?php

namespace App\Services;

use App\Models\Invoice;
use App\Repositories\Contracts\InvoiceRepositoryInterface;
use App\Services\Contracts\InvoiceServiceInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class InvoiceService implements InvoiceServiceInterface
{
    public function __construct(
        private InvoiceRepositoryInterface $invoiceRepository
    ) {}

    /**
     * Get paginated invoices with optional filters
     *
     * @param array $filters
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function getPaginatedInvoices(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->invoiceRepository->paginate($filters, $perPage);
    }

    /**
     * Get a single invoice by ID
     *
     * @param int $id
     * @return Invoice|null
     */
    public function getInvoice(int $id): ?Invoice
    {
        return $this->invoiceRepository->find($id);
    }

    /**
     * Create a new invoice
     *
     * @param array $data
     * @return Invoice
     */
    public function createInvoice(array $data): Invoice
    {
        return $this->invoiceRepository->create($data);
    }

    /**
     * Update an existing invoice
     *
     * @param int $id
     * @param array $data
     * @return Invoice|null
     */
    public function updateInvoice(int $id, array $data): ?Invoice
    {
        $updated = $this->invoiceRepository->update($id, $data);

        if (!$updated) {
            return null;
        }

        return $this->invoiceRepository->find($id);
    }

    /**
     * Delete an invoice
     *
     * @param int $id
     * @return bool
     */
    public function deleteInvoice(int $id): bool
    {
        return $this->invoiceRepository->delete($id);
    }
}
