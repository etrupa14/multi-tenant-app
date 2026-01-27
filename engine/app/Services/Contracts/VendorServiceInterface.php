<?php

namespace App\Services\Contracts;

use App\Models\Vendor;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface VendorServiceInterface
{
    /**
     * Get paginated vendors with optional filters
     *
     * @param array $filters
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function getPaginatedVendors(array $filters = [], int $perPage = 15): LengthAwarePaginator;

    /**
     * Get a single vendor by ID
     *
     * @param int $id
     * @return Vendor|null
     */
    public function getVendor(int $id): ?Vendor;

    /**
     * Create a new vendor
     *
     * @param array $data
     * @return Vendor
     */
    public function createVendor(array $data): Vendor;

    /**
     * Update an existing vendor
     *
     * @param int $id
     * @param array $data
     * @return Vendor|null
     */
    public function updateVendor(int $id, array $data): ?Vendor;

    /**
     * Delete a vendor
     *
     * @param int $id
     * @return bool
     */
    public function deleteVendor(int $id): bool;

    /**
     * Search vendors by name
     *
     * @param string $search
     * @param int $limit
     * @return Collection
     */
    public function searchVendors(string $search, int $limit = 10): Collection;
}
