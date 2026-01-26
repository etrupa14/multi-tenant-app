<?php

namespace App\Repositories\Contracts;

interface RepositoryInterface
{
    /**
     * Get all records.
     */
    public function all(): mixed;

    /**
     * Find a record by ID.
     */
    public function find(int $id): mixed;

    /**
     * Find a record by ID with specific relations.
     */
    public function findWith(int $id, array $relations): mixed;

    /**
     * Create a new record.
     */
    public function create(array $data): mixed;

    /**
     * Update a record.
     */
    public function update(int $id, array $data): bool;

    /**
     * Delete a record.
     */
    public function delete(int $id): bool;
}
