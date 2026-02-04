<?php

namespace App\Http\Services;

use App\Http\Gateway\TaskRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class TaskService
{
    public $repository;


    public function __construct(TaskRepositoryInterface $taskRepository)
    {
        $this->repository = $taskRepository;
    }

    public function paginate():LengthAwarePaginator
    {
        return $this->repository->paginate();
    }

    public function getAll(): Collection
    {
        return $this->repository->getAll();
    }
    public function findById($id)
    {
        return $this->repository->findById($id);
    }
    public function create($data)
    {
        return $this->repository->create($data);
    }
    public function update($id, $data):bool
    {
        return $this->repository->update($id, $data);
    }
    public function delete($id):bool
    {
        return $this->repository->delete($id);
    }
    public function restore($id)
    {
        return $this->repository->restore($id);
    }

    public function getFilteredTasks($filters): LengthAwarePaginator
    {
        return $this->repository->getFilteredTasks($filters);
    }

}
