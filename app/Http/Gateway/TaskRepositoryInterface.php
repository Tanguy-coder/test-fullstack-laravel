<?php

namespace App\Http\Gateway;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface TaskRepositoryInterface
{
    public function paginate(int $perPage = 10): LengthAwarePaginator;
    public function getAll(): Collection;
    public function findById(int $id);
    public function create(array $data);
    public function update(int $id, array $data);
    public function delete(int $id):bool;
    public function restore(int $id):bool;
    public function getFilteredTasks(array $filters):LengthAwarePaginator;

}
