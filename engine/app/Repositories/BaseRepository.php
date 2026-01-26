<?php

namespace App\Repositories;

use App\Repositories\Contracts\RepositoryInterface;
use Illuminate\Database\Eloquent\Model;

abstract class BaseRepository implements RepositoryInterface
{
    protected Model $model;

    /**
     * Relations to eager load by default.
     */
    protected array $with = [];

    /**
     * Get all records.
     */
    public function all(): mixed
    {
        return $this->model->with($this->with)->get();
    }

    /**
     * Find a record by ID.
     */
    public function find(int $id): mixed
    {
        return $this->model->with($this->with)->find($id);
    }

    /**
     * Find a record by ID with specific relations.
     */
    public function findWith(int $id, array $relations): mixed
    {
        return $this->model->with($relations)->find($id);
    }

    /**
     * Create a new record.
     */
    public function create(array $data): mixed
    {
        $record = $this->model->create($data);

        return $record->load($this->with);
    }

    /**
     * Update a record.
     */
    public function update(int $id, array $data): bool
    {
        $record = $this->find($id);

        if (!$record) {
            return false;
        }

        return $record->update($data);
    }

    /**
     * Delete a record.
     */
    public function delete(int $id): bool
    {
        $record = $this->find($id);

        if (!$record) {
            return false;
        }

        return $record->delete();
    }
}
