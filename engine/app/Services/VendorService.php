<?php

namespace App\Services;

use App\Models\Vendor;
use App\Repositories\Contracts\VendorRepositoryInterface;
use App\Services\Contracts\VendorServiceInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class VendorService implements VendorServiceInterface
{
    public function __construct(
        private VendorRepositoryInterface $vendorRepository
    ) {}

    /**
     * Get paginated vendors with optional filters
     *
     * @param array $filters
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function getPaginatedVendors(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->vendorRepository->paginate($filters, $perPage);
    }

    /**
     * Get a single vendor by ID
     *
     * @param int $id
     * @return Vendor|null
     */
    public function getVendor(int $id): ?Vendor
    {
        return $this->vendorRepository->find($id);
    }

    /**
     * Create a new vendor
     *
     * @param array $data
     * @return Vendor
     */
    public function createVendor(array $data): Vendor
    {
        return $this->vendorRepository->create($data);
    }

    /**
     * Update an existing vendor
     *
     * @param int $id
     * @param array $data
     * @return Vendor|null
     */
    public function updateVendor(int $id, array $data): ?Vendor
    {
        $updated = $this->vendorRepository->update($id, $data);

        if (!$updated) {
            return null;
        }

        return $this->vendorRepository->find($id);
    }

    /**
     * Delete a vendor
     *
     * @param int $id
     * @return bool
     */
    public function deleteVendor(int $id): bool
    {
        return $this->vendorRepository->delete($id);
    }

    /**
     * Search vendors by name
     *
     * @param string $search
     * @param int $limit
     * @return Collection
     */
    public function searchVendors(string $search, int $limit = 10): Collection
    {
        return $this->vendorRepository->search($search, $limit);
    }
}
